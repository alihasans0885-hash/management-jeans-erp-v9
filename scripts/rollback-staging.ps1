# InoManage Cloud ERP - Staging Rollback Script (PowerShell)
param(
    [string]$BackupFile = ""
)

Write-Host "==========================================================" -ForegroundColor Red
Write-Host "       INOMANAGE ERP - STAGING ROLLBACK RUNNER            " -ForegroundColor Red
Write-Host "==========================================================" -ForegroundColor Red

$ErrorActionPreference = "Stop"

try {
    # Step 1: Locate latest snapshot if not specified
    if ([string]::IsNullOrEmpty($BackupFile)) {
        $backupDir = "storage/app/backups"
        $latest = Get-ChildItem -Path $backupDir -Filter "*.sqlite" | Sort-Object LastWriteTime -Descending | Select-Object -First 1
        if ($null -eq $latest) {
            Write-Host "No backup snapshot found in $backupDir to restore." -ForegroundColor Red
            exit 1
        }
        $BackupFile = $latest.FullName
    }

    Write-Host "`n[1/3] Restoring database state from: $BackupFile" -ForegroundColor Yellow
    php artisan db:backup --restore="$BackupFile"

    # Step 2: Flush caches and reset optimization
    Write-Host "`n[2/3] Flushing compiled configuration, route, and view caches..." -ForegroundColor Yellow
    php artisan optimize:clear

    # Step 3: Run quick verification
    Write-Host "`n[3/3] Running quick health check..." -ForegroundColor Yellow
    php artisan erp:verify

    Write-Host "`n==========================================================" -ForegroundColor Green
    Write-Host "  STAGING ROLLBACK COMPLETED SUCCESSFULLY!                " -ForegroundColor Green
    Write-Host "==========================================================" -ForegroundColor Green
}
catch {
    Write-Host "`n[ROLLBACK FAILED] Error: $_" -ForegroundColor Red
    exit 1
}
