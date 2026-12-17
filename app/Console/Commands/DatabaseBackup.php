<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class DatabaseBackup extends Command
{
    protected $signature = 'db:backup {--restore= : Path to backup file to restore}';
    protected $description = 'Create a secure snapshot backup or restore of the database for staging/production deployments.';

    public function handle()
    {
        $backupDir = storage_path('app/backups');
        if (!File::isDirectory($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $restoreFile = $this->option('restore');
        if ($restoreFile) {
            return $this->performRestore($restoreFile);
        }

        return $this->performBackup($backupDir);
    }

    private function performBackup(string $backupDir): int
    {
        $this->info("Initiating InoManage database snapshot backup...");

        $connection = config('database.default');
        $timestamp = date('Ymd_His');

        if ($connection === 'sqlite') {
            $dbPath = config('database.connections.sqlite.database');
            if (!File::exists($dbPath)) {
                $this->error("Database file not found at: {$dbPath}");
                return 1;
            }

            $backupPath = "{$backupDir}/inomanage_backup_{$timestamp}.sqlite";
            File::copy($dbPath, $backupPath);

            $sha256 = hash_file('sha256', $backupPath);
            $size = File::size($backupPath);

            $meta = [
                'timestamp' => $timestamp,
                'connection' => $connection,
                'file' => basename($backupPath),
                'size_bytes' => $size,
                'sha256' => $sha256,
                'tables' => [
                    'users' => DB::table('users')->count(),
                    'products' => DB::table('products')->count(),
                    'sales' => DB::table('sales')->count(),
                    'purchases' => DB::table('purchases')->count(),
                    'accounts' => DB::table('accounts')->count(),
                    'inventories' => DB::table('inventories')->count(),
                ],
            ];

            File::put("{$backupPath}.meta.json", json_encode($meta, JSON_PRETTY_PRINT));

            $this->info("✓ Snapshot created: {$backupPath}");
            $this->line("  File Size: " . round($size / 1024, 2) . " KB");
            $this->line("  SHA256: {$sha256}");
            $this->line("  Metadata saved to: {$backupPath}.meta.json");

            return 0;
        }

        $this->error("Backup driver for connection [{$connection}] requires mysqldump or pg_dump.");
        return 1;
    }

    private function performRestore(string $restorePath): int
    {
        if (!File::exists($restorePath)) {
            $this->error("Target backup file does not exist: {$restorePath}");
            return 1;
        }

        $this->warn("Restoring database from: {$restorePath}");

        $connection = config('database.default');
        if ($connection === 'sqlite') {
            $dbPath = config('database.connections.sqlite.database');
            File::copy($restorePath, $dbPath);
            $this->info("✓ Database restored successfully from backup.");
            return 0;
        }

        $this->error("Unsupported restore driver.");
        return 1;
    }
}
