# InoManage Cloud ERP - Staging Deployment Script (PowerShell)
param(
    [switch]$SkipTests = $false
)

Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host "       INOMANAGE ERP - STAGING DEPLOYMENT RUNNER          " -ForegroundColor Cyan
Write-Host "==========================================================" -ForegroundColor Cyan

$ErrorActionPreference = "Stop"

try {
    # Step 1: Pre-flight snapshot backup
    Write-Host "`n[1/6] Generating pre-deployment database snapshot..." -ForegroundColor Yellow
    php artisan db:backup

    # Step 2: Environment configuration verification
    Write-Host "`n[2/6] Verifying environment and maintenance status..." -ForegroundColor Yellow
    if (Test-Path ".env.staging") {
        Write-Host "Staging environment profile (.env.staging) is ready." -ForegroundColor Green
    }

    # Step 3: Run database migrations
    Write-Host "`n[3/6] Running pending database migrations..." -ForegroundColor Yellow
    php artisan migrate --force

    # Step 4: Optimize & cache configuration, routes, and views
    Write-Host "`n[4/6] Optimizing configuration and caching compiled routes..." -ForegroundColor Yellow
    php artisan optimize:clear
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache

    # Step 5: Compile production frontend assets
    Write-Host "`n[5/6] Compiling optimized frontend bundles with Vite..." -ForegroundColor Yellow
    npm run build

    # Step 6: Post-deployment health verification
    if (-not $SkipTests) {
        Write-Host "`n[6/6] Executing automated staging verification suite..." -ForegroundColor Yellow
        php artisan erp:audit
    }

    Write-Host "`n==========================================================" -ForegroundColor Green
    Write-Host "  STAGING DEPLOYMENT COMPLETED & VERIFIED SUCCESSFULLY!    " -ForegroundColor Green
    Write-Host "==========================================================" -ForegroundColor Green
}
catch {
    Write-Host "`n[DEPLOYMENT FAILED] Error: $_" -ForegroundColor Red
    Write-Host "Please initiate rollback using scripts/rollback-staging.ps1" -ForegroundColor Red
    exit 1
}
