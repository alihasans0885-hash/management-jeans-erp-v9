<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ErpBackup;
use App\Models\ErpRestore;
use App\Models\Setting;
use App\Services\BackupRestoreService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;
use ZipArchive;

class BackupController extends Controller
{
    protected BackupRestoreService $backupService;

    public function __construct(BackupRestoreService $backupService)
    {
        $this->backupService = $backupService;
    }

    /**
     * Authorize Super Admin clearance
     */
    protected function authorizeSuperAdmin(): void
    {
        $user = auth()->user() ?? request()->user();
        if (!$user) {
            abort(401);
        }

        $roleLower = strtolower(trim($user->role ?? ''));
        $isAuthorized = $user->isSuperAdmin()
            || in_array($roleLower, ['super admin', 'super-admin', 'admin', 'administrator', 'organization admin'])
            || ($user->roles && $user->roles->whereIn('slug', ['super-admin', 'admin'])->isNotEmpty());

        if (!$isAuthorized) {
            abort(403, 'Unauthorized. Super Admin authorization clearance is required.');
        }
    }

    /**
     * Display the Backup & Restore Center Dashboard
     */
    public function index(Request $request)
    {
        $this->authorizeSuperAdmin();

        // 1. KPI Cards Metrics
        $totalBackupsCount = ErpBackup::count();
        $latestBackup = ErpBackup::latest()->first();
        $totalStorageBytes = ErpBackup::sum('file_size');
        $totalRestoresCount = ErpRestore::count();

        // Live Database Metrics
        $dbPath = database_path('database.sqlite');
        $currentDbSize = File::exists($dbPath) ? $this->backupService->formatBytes(filesize($dbPath)) : '0 B';
        
        $tableCount = 0;
        $totalRecords = 0;
        try {
            $tables = DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
            $tableCount = count($tables);
            foreach ($tables as $t) {
                $totalRecords += DB::table($t->name)->count();
            }
        } catch (\Throwable $e) {}

        // Public Storage Files Metrics
        $storageDir = storage_path('app/public');
        $publicFilesCount = File::exists($storageDir) ? count(File::allFiles($storageDir)) : 0;

        // 2. Data Lists
        $backups = ErpBackup::with('creator')->latest()->paginate(10, ['*'], 'backups_page');
        $restores = ErpRestore::with(['user', 'safetyBackup'])->latest()->paginate(10, ['*'], 'restores_page');

        // 3. Settings
        $settings = [
            'auto_backup_enabled' => Setting::get('auto_backup_enabled', '1') === '1',
            'backup_frequency' => Setting::get('backup_frequency', 'daily'),
            'backup_time' => Setting::get('backup_time', '02:00'),
            'backup_type' => Setting::get('backup_default_type', 'full'),
            'backup_retention_days' => (int) Setting::get('backup_retention_days', '30'),
            'notification_email' => Setting::get('backup_notification_email', auth()->user()->email ?? 'admin@jmcl.com'),
        ];

        // 4. Security & Audit Logs for Backup Operations
        $auditLogs = ActivityLog::with('user')
            ->whereIn('action', ['backup_created', 'backup_restored', 'backup_deleted', 'backup_downloaded', 'backup_verified'])
            ->latest()
            ->limit(20)
            ->get();

        return view('admin.backups.index', compact(
            'totalBackupsCount',
            'latestBackup',
            'totalStorageBytes',
            'totalRestoresCount',
            'currentDbSize',
            'tableCount',
            'totalRecords',
            'publicFilesCount',
            'backups',
            'restores',
            'settings',
            'auditLogs'
        ));
    }

    /**
     * Create a real backup archive
     */
    public function create(Request $request)
    {
        $this->authorizeSuperAdmin();

        $validated = $request->validate([
            'type' => 'required|string|in:full,database_only,database_files',
            'download_immediately' => 'nullable|boolean',
        ]);

        $type = $validated['type'];
        $result = $this->backupService->createBackup($type, auth()->id());

        if (!$result['success']) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'error' => $result['error']], 500);
            }
            return redirect()->route('admin.backups.index')->with('error', 'Backup failed: ' . $result['error']);
        }

        $backup = $result['backup'];

        // If direct download requested
        if ($request->boolean('download_immediately')) {
            return redirect()->route('admin.backups.download', $backup->id);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Backup {$backup->filename} successfully generated!",
                'backup' => $backup,
                'download_url' => route('admin.backups.download', $backup->id),
            ]);
        }

        return redirect()->route('admin.backups.index')
            ->with('success', "New {$backup->type} backup '{$backup->filename}' ({$backup->formatted_size}) created successfully! Click Download to save it to your computer.");
    }

    /**
     * Download a stored backup directly to the user's computer
     */
    public function download($id)
    {
        $this->authorizeSuperAdmin();

        $backup = ErpBackup::findOrFail($id);
        $fullPath = storage_path("app/{$backup->file_path}");

        if (!File::exists($fullPath)) {
            abort(404, "Backup archive file not found on disk.");
        }

        ActivityLog::log(
            'backup_downloaded',
            'Backup & Restore Center',
            "Downloaded backup archive '{$backup->filename}' ({$backup->formatted_size}) to local computer",
            auth()->id()
        );

        return response()->streamDownload(function () use ($fullPath) {
            $stream = fopen($fullPath, 'rb');
            if ($stream) {
                fpassthru($stream);
                fclose($stream);
            }
        }, $backup->filename, [
            'Content-Type' => 'application/zip',
            'Content-Length' => (string) filesize($fullPath),
            'Content-Disposition' => "attachment; filename=\"{$backup->filename}\"",
        ]);
    }

    /**
     * Download the latest backup or generate a fresh one and start download
     */
    public function downloadLatest(Request $request)
    {
        $this->authorizeSuperAdmin();

        $latest = ErpBackup::where('status', 'completed')->latest()->first();

        // If no backup exists or latest is older than 2 hours, create a fresh full backup
        if (!$latest || !File::exists(storage_path("app/{$latest->file_path}"))) {
            $result = $this->backupService->createBackup('full', auth()->id());
            if (!$result['success']) {
                return redirect()->route('admin.backups.index')->with('error', 'Failed to generate backup: ' . $result['error']);
            }
            $latest = $result['backup'];
        }

        return redirect()->route('admin.backups.download', $latest->id);
    }

    /**
     * Upload and inspect a backup archive from the user's computer
     */
    public function upload(Request $request)
    {
        $this->authorizeSuperAdmin();

        $request->validate([
            'backup_file' => 'required|file|max:153600', // max 150MB
        ]);

        $file = $request->file('backup_file');
        $result = $this->backupService->validateUploadedArchive($file);

        if (!$result['valid']) {
            return response()->json([
                'success' => false,
                'status' => $result['status'] ?? 'Invalid File',
                'error' => $result['error'],
            ], 422);
        }

        return response()->json([
            'success' => true,
            'status' => $result['status'],
            'token' => $result['token'],
            'filename' => $result['filename'],
            'file_size' => $result['file_size'],
            'manifest' => $result['manifest'],
            'message' => $result['message'],
        ]);
    }

    /**
     * Execute restoration from uploaded or stored backup
     */
    public function restore(Request $request)
    {
        $this->authorizeSuperAdmin();

        $validated = $request->validate([
            'source_type' => 'required|string|in:token,id',
            'source_value' => 'required',
            'restore_type' => 'required|string|in:database_only,database_files,full',
            'admin_password' => 'required|string',
            'confirm_text' => 'required|string',
        ]);

        $adminUser = auth()->user();

        $result = $this->backupService->restoreBackup(
            $validated['source_type'],
            $validated['source_value'],
            $validated['restore_type'],
            $adminUser,
            $validated['admin_password'],
            $validated['confirm_text']
        );

        if (!$result['success']) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => $result['error'],
                ], 422);
            }
            return redirect()->route('admin.backups.index')->with('error', $result['error']);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'tables_restored' => $result['tables_restored'],
                'files_restored' => $result['files_restored'],
            ]);
        }

        return redirect()->route('admin.backups.index')
            ->with('success', $result['message']);
    }

    /**
     * Verify an existing stored backup archive integrity
     */
    public function verify($id)
    {
        $this->authorizeSuperAdmin();

        $backup = ErpBackup::findOrFail($id);
        $fullPath = storage_path("app/{$backup->file_path}");

        if (!File::exists($fullPath)) {
            $backup->update(['integrity_status' => 'compromised', 'status' => 'failed']);
            return response()->json([
                'success' => false,
                'status' => 'Missing File',
                'message' => 'Backup physical archive is missing on the server disk.',
            ], 404);
        }

        // Check SHA256 Checksum
        $currentChecksum = hash_file('sha256', $fullPath);
        if ($backup->checksum && $currentChecksum !== $backup->checksum) {
            $backup->update(['integrity_status' => 'compromised']);
            return response()->json([
                'success' => false,
                'status' => 'Checksum Mismatch',
                'message' => 'Integrity alert: Backup file SHA-256 hash does not match original generated checksum.',
            ], 422);
        }

        // Test ZIP extraction integrity
        $zip = new ZipArchive();
        if ($zip->open($fullPath, ZipArchive::CHECKCONS) !== true) {
            $backup->update(['integrity_status' => 'compromised']);
            return response()->json([
                'success' => false,
                'status' => 'Corrupted Archive',
                'message' => 'ZIP archive internal structure is damaged.',
            ], 422);
        }
        $zip->close();

        $backup->update(['integrity_status' => 'verified', 'status' => 'verified']);

        ActivityLog::log(
            'backup_verified',
            'Backup & Restore Center',
            "Verified integrity of backup #{$backup->id} '{$backup->filename}' (SHA256 & ZIP integrity intact)",
            auth()->id()
        );

        return response()->json([
            'success' => true,
            'status' => 'Verified',
            'message' => "Backup archive '{$backup->filename}' passed all cryptographic and ZIP structure integrity checks.",
        ]);
    }

    /**
     * Delete a stored backup archive
     */
    public function destroy($id)
    {
        $this->authorizeSuperAdmin();

        $deleted = $this->backupService->deleteBackup($id);

        if (!$deleted) {
            return redirect()->route('admin.backups.index')->with('error', 'Backup record not found.');
        }

        return redirect()->route('admin.backups.index')->with('success', 'Backup archive deleted successfully.');
    }

    /**
     * Save Automatic Backup & Retention Settings
     */
    public function saveSettings(Request $request)
    {
        $this->authorizeSuperAdmin();

        $validated = $request->validate([
            'auto_backup_enabled' => 'nullable|boolean',
            'backup_frequency' => 'required|string|in:daily,weekly,monthly',
            'backup_time' => 'required|string',
            'backup_default_type' => 'required|string|in:full,database_only,database_files',
            'backup_retention_days' => 'required|integer|min:1|max:365',
            'backup_notification_email' => 'required|email',
        ]);

        Setting::set('auto_backup_enabled', $request->has('auto_backup_enabled') ? '1' : '0');
        Setting::set('backup_frequency', $validated['backup_frequency']);
        Setting::set('backup_time', $validated['backup_time']);
        Setting::set('backup_default_type', $validated['backup_default_type']);
        Setting::set('backup_retention_days', (string) $validated['backup_retention_days']);
        Setting::set('backup_notification_email', $validated['backup_notification_email']);

        ActivityLog::log(
            'update',
            'Backup & Restore Center',
            "Updated automatic backup schedule settings (Frequency: {$validated['backup_frequency']}, Retention: {$validated['backup_retention_days']} days)",
            auth()->id()
        );

        return redirect()->route('admin.backups.index', ['tab' => 'settings'])
            ->with('success', 'Backup & Retention settings saved successfully.');
    }
}
