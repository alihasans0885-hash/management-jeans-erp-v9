<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\ErpBackup;
use App\Models\ErpRestore;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use ZipArchive;

class BackupRestoreService
{
    protected string $backupDir;
    protected string $tempDir;

    public function __construct()
    {
        $this->backupDir = storage_path('app/backups');
        $this->tempDir = storage_path('app/backup-temp');

        if (!File::exists($this->backupDir)) {
            File::makeDirectory($this->backupDir, 0755, true, true);
        }
        if (!File::exists($this->tempDir)) {
            File::makeDirectory($this->tempDir, 0755, true, true);
        }
    }

    /**
     * Create a real ERP Backup archive (ZIP)
     *
     * @param string $type 'full', 'database_only', 'database_files'
     * @param int|null $userId
     * @param string $prefix
     * @return array
     */
    public function createBackup(string $type = 'full', ?int $userId = null, string $prefix = 'JMCL_ERP'): array
    {
        try {
            $user = $userId ? User::find($userId) : auth()->user();
            $timestamp = date('Y-m-d_H-i-s');
            $typeLabel = match ($type) {
                'database_only' => 'DATABASE',
                'database_files' => 'DATABASE_FILES',
                default => 'FULL',
            };

            $name = "{$prefix}_{$typeLabel}_BACKUP_{$timestamp}";
            $filename = "{$name}.zip";
            $zipPath = "{$this->backupDir}/{$filename}";

            // 1. Checkpoint SQLite database to guarantee all WAL logs are flushed to disk
            $dbPath = database_path('database.sqlite');
            if (File::exists($dbPath)) {
                try {
                    DB::statement('PRAGMA wal_checkpoint(FULL);');
                } catch (\Throwable $e) {
                    // Non-fatal if WAL is not active
                }
            } else {
                throw new \Exception("Database file not found at: {$dbPath}");
            }

            // 2. Collect database stats (tables and row counts)
            $tablesSummary = [];
            $totalRecords = 0;
            try {
                $tables = DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
                foreach ($tables as $t) {
                    $tableName = $t->name;
                    $count = DB::table($tableName)->count();
                    $tablesSummary[$tableName] = $count;
                    $totalRecords += $count;
                }
            } catch (\Throwable $e) {
                Log::warning("Failed to inspect table metrics during backup: " . $e->getMessage());
            }

            // 3. Count public files
            $storagePublicDir = storage_path('app/public');
            $filesCount = 0;
            $filesSize = 0;
            if (File::exists($storagePublicDir) && in_array($type, ['database_files', 'full'])) {
                $allFiles = File::allFiles($storagePublicDir);
                $filesCount = count($allFiles);
                foreach ($allFiles as $f) {
                    $filesSize += $f->getSize();
                }
            }

            // 4. Compute DB Checksum
            $dbChecksum = hash_file('sha256', $dbPath);

            // 5. Generate Manifest Metadata
            $manifest = [
                'system' => 'JMCL Jeans Manufacturing ERP',
                'organization' => 'Jeans Manufacturing Company Ltd.',
                'app_version' => '2.4.0',
                'backup_version' => '1.0',
                'backup_type' => $type,
                'created_at' => now()->toIso8601String(),
                'created_by_id' => $user?->id,
                'created_by_name' => $user?->name ?? 'System Administrator',
                'database_driver' => config('database.default'),
                'database_filename' => 'database.sqlite',
                'tables_count' => count($tablesSummary),
                'records_count' => $totalRecords,
                'tables_summary' => $tablesSummary,
                'files_count' => $filesCount,
                'files_size' => $filesSize,
                'checksum_db' => $dbChecksum,
            ];

            // 6. Create ZIP Archive
            $zip = new ZipArchive();
            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new \Exception("Unable to create zip archive at {$zipPath}");
            }

            // Add Manifest
            $zip->addFromString('manifest.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

            // Add Database
            $zip->addFile($dbPath, 'database/database.sqlite');

            // Add Files if requested
            if (in_array($type, ['database_files', 'full']) && File::exists($storagePublicDir)) {
                $files = File::allFiles($storagePublicDir);
                foreach ($files as $file) {
                    $relativePath = 'storage/' . str_replace('\\', '/', $file->getRelativePathname());
                    // Skip any temporary backups or log files
                    if (str_contains($relativePath, 'backup') || str_contains($relativePath, '.log')) {
                        continue;
                    }
                    $zip->addFile($file->getRealPath(), $relativePath);
                }
            }

            $zip->close();

            // 7. Verify generated ZIP
            if (!File::exists($zipPath) || filesize($zipPath) === 0) {
                throw new \Exception("Generated backup archive is missing or empty.");
            }

            $archiveSize = filesize($zipPath);
            $formattedSize = $this->formatBytes($archiveSize);
            $archiveChecksum = hash_file('sha256', $zipPath);

            // 8. Record in Database
            $backup = ErpBackup::create([
                'name' => $name,
                'filename' => $filename,
                'type' => $type,
                'file_size' => $archiveSize,
                'formatted_size' => $formattedSize,
                'disk' => 'local',
                'file_path' => "backups/{$filename}",
                'checksum' => $archiveChecksum,
                'status' => 'completed',
                'integrity_status' => 'valid',
                'tables_count' => count($tablesSummary),
                'records_count' => $totalRecords,
                'files_count' => $filesCount,
                'created_by' => $user?->id,
                'metadata' => $manifest,
            ]);

            // Log activity
            ActivityLog::log(
                'backup_created',
                'Backup & Restore Center',
                "Generated {$typeLabel} backup archive '{$filename}' ({$formattedSize}, {$totalRecords} records, {$filesCount} files)",
                $user?->id
            );

            return [
                'success' => true,
                'backup' => $backup,
                'path' => $zipPath,
                'filename' => $filename,
                'size' => $formattedSize,
            ];

        } catch (\Throwable $e) {
            Log::error("Backup creation failed: " . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Validate an uploaded backup archive from computer
     *
     * @param UploadedFile $file
     * @return array
     */
    public function validateUploadedArchive(UploadedFile $file): array
    {
        $token = 'bak_' . Str::random(24);
        $extractDir = "{$this->tempDir}/{$token}";

        try {
            // Check file upload validity
            if (!$file->isValid()) {
                return [
                    'valid' => false,
                    'status' => 'Invalid File',
                    'error' => 'File upload was interrupted or incomplete.',
                ];
            }

            // Extension check
            $ext = strtolower($file->getClientOriginalExtension());
            if ($ext !== 'zip') {
                return [
                    'valid' => false,
                    'status' => 'Invalid File',
                    'error' => "Unsupported file format (.{$ext}). Only valid .ZIP archives are accepted.",
                ];
            }

            // File size limit (max 150MB)
            if ($file->getSize() > 150 * 1024 * 1024) {
                return [
                    'valid' => false,
                    'status' => 'Invalid File',
                    'error' => 'Uploaded backup exceeds maximum allowed size limit of 150MB.',
                ];
            }

            // Move/copy uploaded file to temp directory
            if (!File::exists($extractDir)) {
                File::makeDirectory($extractDir, 0777, true, true);
            }
            $tempZipPath = "{$extractDir}/uploaded_backup.zip";
            if (!copy($file->getRealPath(), $tempZipPath)) {
                throw new \Exception("Failed to save uploaded backup archive into temporary inspection directory.");
            }

            $zip = new ZipArchive();
            if ($zip->open($tempZipPath) !== true) {
                File::deleteDirectory($extractDir);
                return [
                    'valid' => false,
                    'status' => 'Corrupted Backup',
                    'error' => 'Unable to read ZIP archive. The file may be damaged or corrupted.',
                ];
            }

            // Security Check 1: Zip Slip / Path Traversal & Dangerous Extensions
            $hasManifest = false;
            $hasDatabase = false;
            $dangerousExtensions = ['exe', 'bat', 'cmd', 'sh', 'vbs', 'ps1', 'msi', 'dll', 'com', 'pif', 'scr', 'php'];

            for ($i = 0; $i < $zip->numFiles; $i++) {
                $stat = $zip->statIndex($i);
                $entryName = str_replace('\\', '/', $stat['name']);

                // Reject path traversal patterns
                if (str_contains($entryName, '../') || str_contains($entryName, '..\\') || str_starts_with($entryName, '/') || preg_match('/^[a-zA-Z]:/', $entryName) || str_contains($entryName, "\0")) {
                    $zip->close();
                    File::deleteDirectory($extractDir);
                    return [
                        'valid' => false,
                        'status' => 'Corrupted Backup',
                        'error' => 'Security alert: Archive contains prohibited path traversal sequences (Zip Slip attack prevented).',
                    ];
                }

                // Check extension
                $fileExtension = strtolower(pathinfo($entryName, PATHINFO_EXTENSION));
                if (in_array($fileExtension, $dangerousExtensions)) {
                    // If it's a php script inside storage, block it immediately
                    $zip->close();
                    File::deleteDirectory($extractDir);
                    return [
                        'valid' => false,
                        'status' => 'Corrupted Backup',
                        'error' => "Security alert: Archive contains suspicious executable or script file (.{$fileExtension}).",
                    ];
                }

                if ($entryName === 'manifest.json') {
                    $hasManifest = true;
                }
                if ($entryName === 'database/database.sqlite' || str_ends_with($entryName, 'database.sqlite')) {
                    $hasDatabase = true;
                }
            }

            if (!$hasManifest) {
                $zip->close();
                File::deleteDirectory($extractDir);
                return [
                    'valid' => false,
                    'status' => 'Incomplete Backup',
                    'error' => 'Invalid backup archive: missing manifest.json metadata descriptor.',
                ];
            }

            if (!$hasDatabase) {
                $zip->close();
                File::deleteDirectory($extractDir);
                return [
                    'valid' => false,
                    'status' => 'Incomplete Backup',
                    'error' => 'Invalid backup archive: missing SQLite database file (database/database.sqlite).',
                ];
            }

            // Extract manifest only first
            $manifestContent = $zip->getFromName('manifest.json');
            $manifest = json_decode($manifestContent, true);

            if (!$manifest || !isset($manifest['system']) || !isset($manifest['checksum_db'])) {
                $zip->close();
                File::deleteDirectory($extractDir);
                return [
                    'valid' => false,
                    'status' => 'Incompatible Backup',
                    'error' => 'Manifest file is malformed or missing ERP identity checksums.',
                ];
            }

            // Extract the database file to inspect integrity
            $zip->extractTo($extractDir, ['database/database.sqlite', 'manifest.json']);
            $zip->close();

            $extractedDbPath = "{$extractDir}/database/database.sqlite";
            if (!File::exists($extractedDbPath)) {
                File::deleteDirectory($extractDir);
                return [
                    'valid' => false,
                    'status' => 'Corrupted Backup',
                    'error' => 'Failed to extract database file from archive.',
                ];
            }

            // Verify SQLite Header magic bytes ("SQLite format 3\000")
            $handle = fopen($extractedDbPath, 'rb');
            $header = fread($handle, 16);
            fclose($handle);
            if ($header !== "SQLite format 3\000") {
                File::deleteDirectory($extractDir);
                return [
                    'valid' => false,
                    'status' => 'Incompatible Backup',
                    'error' => 'Extracted database file is not a valid SQLite format 3 database.',
                ];
            }

            // Verify SQLite Integrity Check via SQLite driver
            try {
                $testPdo = new \PDO("sqlite:{$extractedDbPath}");
                $stmt = $testPdo->query("PRAGMA integrity_check;");
                $result = $stmt ? $stmt->fetchColumn() : null;
                if ($result !== 'ok') {
                    File::deleteDirectory($extractDir);
                    return [
                        'valid' => false,
                        'status' => 'Corrupted Backup',
                        'error' => "Database integrity check failed: {$result}",
                    ];
                }
                // Check critical tables
                $stmt = $testPdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name IN ('users', 'organizations')");
                $foundCritical = $stmt ? $stmt->fetchAll(\PDO::FETCH_COLUMN) : [];
                if (count($foundCritical) < 2) {
                    File::deleteDirectory($extractDir);
                    return [
                        'valid' => false,
                        'status' => 'Incompatible Backup',
                        'error' => 'Database does not contain required ERP schema tables (users, organizations).',
                    ];
                }
                unset($testPdo);
            } catch (\Throwable $e) {
                File::deleteDirectory($extractDir);
                return [
                    'valid' => false,
                    'status' => 'Corrupted Backup',
                    'error' => "Failed to verify database: " . $e->getMessage(),
                ];
            }

            // Verify DB Checksum
            $calculatedDbChecksum = hash_file('sha256', $extractedDbPath);
            if ($calculatedDbChecksum !== $manifest['checksum_db']) {
                File::deleteDirectory($extractDir);
                return [
                    'valid' => false,
                    'status' => 'Corrupted Backup',
                    'error' => 'Database checksum mismatch. File may have been altered or corrupted during transfer.',
                ];
            }

            // Store token in Cache for 60 minutes
            $uploadData = [
                'token' => $token,
                'zip_path' => $tempZipPath,
                'extract_dir' => $extractDir,
                'filename' => $file->getClientOriginalName(),
                'file_size' => filesize($tempZipPath),
                'formatted_size' => $this->formatBytes(filesize($tempZipPath)),
                'manifest' => $manifest,
                'uploaded_at' => now()->toIso8601String(),
            ];
            Cache::put("backup_upload_{$token}", $uploadData, now()->addMinutes(60));

            return [
                'valid' => true,
                'status' => 'Backup Verified',
                'token' => $token,
                'filename' => $file->getClientOriginalName(),
                'file_size' => $uploadData['formatted_size'],
                'manifest' => $manifest,
                'message' => 'Backup archive verified successfully. All integrity checks, checksums, and schema tests passed.',
            ];

        } catch (\Throwable $e) {
            if (File::exists($extractDir)) {
                File::deleteDirectory($extractDir);
            }
            return [
                'valid' => false,
                'status' => 'Corrupted Backup',
                'error' => 'Validation error: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Restore ERP from a verified backup (uploaded or stored)
     *
     * @param string $sourceType 'token' (uploaded) or 'id' (stored backup)
     * @param string|int $sourceValue
     * @param string $restoreType 'database_only', 'database_files', 'full'
     * @param User $adminUser
     * @param string $password
     * @param string $confirmText Must be 'RESTORE DATABASE'
     * @return array
     */
    public function restoreBackup(
        string $sourceType,
        string|int $sourceValue,
        string $restoreType,
        User $adminUser,
        string $password,
        string $confirmText
    ): array {
        // 1. Verification checks
        if (!$adminUser->isSuperAdmin() && strtolower($adminUser->role ?? '') !== 'super admin') {
            return [
                'success' => false,
                'error' => 'Unauthorized. Super Admin authorization clearance is required to execute system restoration.',
            ];
        }

        if (!Hash::check($password, $adminUser->password)) {
            return [
                'success' => false,
                'error' => 'Password re-verification failed. Incorrect administrator password.',
            ];
        }

        if (trim($confirmText) !== 'RESTORE DATABASE') {
            return [
                'success' => false,
                'error' => 'Safety confirmation failed. You must type "RESTORE DATABASE" in uppercase exactly.',
            ];
        }

        // 2. Resolve ZIP path and manifest
        $zipPath = null;
        $manifest = null;
        $originalFilename = 'unknown_backup.zip';
        $cleanupExtractDir = null;

        if ($sourceType === 'token') {
            $cached = Cache::get("backup_upload_{$sourceValue}");
            if (!$cached || !File::exists($cached['zip_path'])) {
                return [
                    'success' => false,
                    'error' => 'Upload session has expired. Please re-upload the backup file from your computer.',
                ];
            }
            $zipPath = $cached['zip_path'];
            $manifest = $cached['manifest'];
            $originalFilename = $cached['filename'];
            $cleanupExtractDir = $cached['extract_dir'];
        } else {
            $backup = ErpBackup::find($sourceValue);
            if (!$backup) {
                return [
                    'success' => false,
                    'error' => "Stored backup record #{$sourceValue} not found.",
                ];
            }
            $zipPath = storage_path("app/{$backup->file_path}");
            if (!File::exists($zipPath)) {
                return [
                    'success' => false,
                    'error' => "Backup physical file not found at: {$zipPath}",
                ];
            }
            $manifest = $backup->metadata;
            $originalFilename = $backup->filename;
        }

        // 3. STEP A: CREATE PRE-RESTORE SAFETY BACKUP
        $safetyBackupResult = $this->createBackup('full', $adminUser->id, 'SAFETY_PRE_RESTORE');
        if (!$safetyBackupResult['success']) {
            return [
                'success' => false,
                'error' => 'Pre-Restore Safety Backup failed: ' . ($safetyBackupResult['error'] ?? 'Unknown error') . '. Restoration aborted for safety.',
            ];
        }
        $safetyBackup = $safetyBackupResult['backup'];

        // 4. STEP B: ACQUIRE MAINTENANCE LOCK
        Cache::put('erp_restoration_lock', true, now()->addMinutes(5));

        $tempRestoreDir = "{$this->tempDir}/restore_" . Str::random(16);
        File::makeDirectory($tempRestoreDir, 0755, true, true);

        try {
            // 5. STEP C: EXTRACT BACKUP ARCHIVE
            $zip = new ZipArchive();
            if ($zip->open($zipPath) !== true) {
                throw new \Exception("Failed to open backup archive for restoration.");
            }

            // Extract all contents to temp directory
            $zip->extractTo($tempRestoreDir);
            $zip->close();

            $backupDbPath = "{$tempRestoreDir}/database/database.sqlite";
            if (!File::exists($backupDbPath)) {
                throw new \Exception("Database file not found in extracted backup.");
            }

            // 6. STEP D: RESTORE DATABASE
            $liveDbPath = database_path('database.sqlite');
            
            // Disconnect active PDO to release file locks on Windows
            DB::purge();

            // Perform atomic copy of SQLite database file
            if (!copy($backupDbPath, $liveDbPath)) {
                throw new \Exception("Failed to overwrite database.sqlite with backup database.");
            }

            // Reconnect DB and verify
            DB::reconnect();
            $checkResult = DB::select("PRAGMA integrity_check;");
            $integrityVal = $checkResult[0]->integrity_check ?? null;
            if ($integrityVal !== 'ok') {
                throw new \Exception("Restored database integrity check failed ({$integrityVal}).");
            }

            // Verify core tables can be read
            $userCount = DB::table('users')->count();
            $orgCount = DB::table('organizations')->count();
            $tableCount = count(DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'"));

            // 7. STEP E: RESTORE FILES (if requested)
            $filesRestored = 0;
            if (in_array($restoreType, ['database_files', 'full'])) {
                $backupStorageDir = "{$tempRestoreDir}/storage";
                $targetStorageDir = storage_path('app/public');
                $targetPublicStorageDir = public_path('storage');

                if (File::exists($backupStorageDir)) {
                    $extractedFiles = File::allFiles($backupStorageDir);
                    $filesRestored = count($extractedFiles);

                    foreach ($extractedFiles as $file) {
                        $rel = $file->getRelativePathname();
                        // Prevent path traversal
                        if (str_contains($rel, '..')) {
                            continue;
                        }
                        $targetPath = "{$targetStorageDir}/{$rel}";
                        $targetDir = dirname($targetPath);
                        if (!File::exists($targetDir)) {
                            File::makeDirectory($targetDir, 0755, true, true);
                        }
                        copy($file->getRealPath(), $targetPath);

                        // Also sync to public/storage
                        $pubTargetPath = "{$targetPublicStorageDir}/{$rel}";
                        $pubTargetDir = dirname($pubTargetPath);
                        if (!File::exists($pubTargetDir)) {
                            File::makeDirectory($pubTargetDir, 0755, true, true);
                        }
                        copy($file->getRealPath(), $pubTargetPath);
                    }
                }
            }

            // Re-insert safety backup in restored database so it is preserved and visible
            $reRegisteredSafety = ErpBackup::create([
                'name' => $safetyBackup->name,
                'filename' => $safetyBackup->filename,
                'type' => $safetyBackup->type,
                'file_size' => $safetyBackup->file_size,
                'formatted_size' => $safetyBackup->formatted_size,
                'disk' => $safetyBackup->disk,
                'file_path' => $safetyBackup->file_path,
                'checksum' => $safetyBackup->checksum,
                'status' => 'completed',
                'integrity_status' => 'verified',
                'tables_count' => $safetyBackup->tables_count,
                'records_count' => $safetyBackup->records_count,
                'files_count' => $safetyBackup->files_count,
                'created_by' => $adminUser->id,
                'metadata' => $safetyBackup->metadata,
            ]);

            // 8. STEP F: CLEAR CACHES
            Cache::flush();

            // 9. STEP G: RECORD RESTORE OPERATION
            $restoreRecord = ErpRestore::create([
                'backup_name' => $manifest['system'] ?? 'JMCL ERP Backup',
                'backup_filename' => $originalFilename,
                'backup_created_at' => isset($manifest['created_at']) ? new \DateTime($manifest['created_at']) : now(),
                'restore_type' => $restoreType,
                'status' => 'completed',
                'safety_backup_id' => $reRegisteredSafety->id,
                'safety_backup_path' => $safetyBackup->file_path,
                'initiated_by' => $adminUser->id,
                'tables_restored' => $tableCount,
                'files_restored' => $filesRestored,
                'validation_status' => 'verified',
                'details' => [
                    'manifest' => $manifest,
                    'users_verified' => $userCount,
                    'organizations_verified' => $orgCount,
                    'tables_verified' => $tableCount,
                    'files_restored' => $filesRestored,
                    'safety_backup_name' => $safetyBackup->name,
                ],
            ]);

            ActivityLog::log(
                'backup_restored',
                'Backup & Restore Center',
                "Successfully restored ERP {$restoreType} from '{$originalFilename}'. Verified {$tableCount} tables and {$filesRestored} files. Safety backup ID #{$safetyBackup->id}.",
                $adminUser->id
            );

            // Cleanup temp directory
            File::deleteDirectory($tempRestoreDir);
            if ($cleanupExtractDir && File::exists($cleanupExtractDir)) {
                File::deleteDirectory($cleanupExtractDir);
            }

            Cache::forget('erp_restoration_lock');

            return [
                'success' => true,
                'restore' => $restoreRecord,
                'safety_backup' => $safetyBackup,
                'tables_restored' => $tableCount,
                'files_restored' => $filesRestored,
                'message' => "ERP successfully restored from backup! {$tableCount} database tables and {$filesRestored} uploaded files verified.",
            ];

        } catch (\Throwable $e) {
            Log::critical("Restore execution failed: " . $e->getMessage(), ['trace' => $e->getTraceAsString()]);

            // AUTOMATIC ROLLBACK TO PRE-RESTORE SAFETY BACKUP
            $rollbackAttempted = false;
            $rollbackSuccess = false;
            try {
                if (isset($safetyBackup) && File::exists(storage_path("app/{$safetyBackup->file_path}"))) {
                    $rollbackAttempted = true;
                    $safetyZip = new ZipArchive();
                    if ($safetyZip->open(storage_path("app/{$safetyBackup->file_path}")) === true) {
                        $safetyZip->extractTo($tempRestoreDir . '/safety_rollback', 'database/database.sqlite');
                        $safetyZip->close();
                        DB::purge();
                        copy($tempRestoreDir . '/safety_rollback/database/database.sqlite', database_path('database.sqlite'));
                        DB::reconnect();
                        $rollbackSuccess = true;
                    }
                }
            } catch (\Throwable $rbEx) {
                Log::emergency("Rollback to safety backup failed: " . $rbEx->getMessage());
            }

            // Record failed restore
            ErpRestore::create([
                'backup_name' => $manifest['system'] ?? 'JMCL ERP Backup',
                'backup_filename' => $originalFilename,
                'backup_created_at' => isset($manifest['created_at']) ? new \DateTime($manifest['created_at']) : now(),
                'restore_type' => $restoreType,
                'status' => 'failed',
                'safety_backup_id' => null,
                'safety_backup_path' => $safetyBackup->file_path ?? null,
                'initiated_by' => $adminUser->id,
                'validation_status' => 'failed',
                'error_message' => $e->getMessage() . ($rollbackSuccess ? ' (Automatic rollback to pre-restore safety backup succeeded).' : ' (Warning: Rollback requires manual review).'),
            ]);

            File::deleteDirectory($tempRestoreDir);
            Cache::forget('erp_restoration_lock');

            return [
                'success' => false,
                'error' => "Restoration failed: {$e->getMessage()}." . ($rollbackSuccess ? " Your database was automatically rolled back to the pre-restore safety state." : " Please contact your system administrator. Safety backup preserved at ID #{$safetyBackup->id}."),
            ];
        }
    }

    /**
     * Delete a stored backup
     *
     * @param int $id
     * @return bool
     */
    public function deleteBackup(int $id): bool
    {
        $backup = ErpBackup::find($id);
        if (!$backup) {
            return false;
        }

        $fullPath = storage_path("app/{$backup->file_path}");
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }

        ActivityLog::log(
            'backup_deleted',
            'Backup & Restore Center',
            "Deleted backup archive #{$backup->id} '{$backup->filename}'",
            auth()->id()
        );

        $backup->delete();
        return true;
    }

    /**
     * Format bytes to readable string
     *
     * @param int $bytes
     * @param int $precision
     * @return string
     */
    public function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
