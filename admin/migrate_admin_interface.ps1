# Admin Interface Migration Script
# This script helps finalize the migration from the old admin interface to the new tabbed interface

# Set the working directory to the admin folder
$adminDir = "c:\xampp\htdocs\rylle\new backend\admin"
Set-Location $adminDir

# Backup the original index.php
Write-Host "Creating backup of original index.php..." -ForegroundColor Yellow
Copy-Item -Path "index.php" -Destination "index.php.original" -Force
if (Test-Path "index.php.original") {
    Write-Host "Backup created successfully: index.php.original" -ForegroundColor Green
} else {
    Write-Host "Failed to create backup!" -ForegroundColor Red
    exit
}

# Replace the old index.php with the new version
Write-Host "Replacing index.php with new tabbed interface..." -ForegroundColor Yellow
Copy-Item -Path "index.php.new" -Destination "index.php" -Force
if (Test-Path "index.php") {
    Write-Host "New admin interface deployed successfully!" -ForegroundColor Green
} else {
    Write-Host "Failed to deploy new interface!" -ForegroundColor Red
    exit
}

# Create a backup folder for old admin files
if (-not (Test-Path "legacy_backup")) {
    Write-Host "Creating backup folder for legacy admin files..." -ForegroundColor Yellow
    New-Item -Path "legacy_backup" -ItemType Directory
}

# List of files that have been migrated to tabs
$migratedFiles = @(
    "news_add.php",
    "news_edit.php",
    "live_add.php",
    "live_edit.php",
    "schedule_edit.php",
    "schedule_manage.php",
    "events_add.php",
    "events_edit.php",
    "holidays_add.php",
    "holidays_edit.php",
    "holidays_sync.php"
)

# Offer to backup migrated files
$backup = Read-Host "Would you like to backup migrated individual files to legacy_backup? (y/n)"
if ($backup -eq "y") {
    foreach ($file in $migratedFiles) {
        if (Test-Path $file) {
            Write-Host "Backing up $file..." -ForegroundColor Yellow
            Copy-Item -Path $file -Destination "legacy_backup\$file" -Force
        }
    }
    Write-Host "All migrated files backed up successfully!" -ForegroundColor Green
}

# Final message
Write-Host "`nAdmin interface migration completed successfully!" -ForegroundColor Green
Write-Host "You can now access the new interface at: http://localhost/rylle/new%20backend/admin/" -ForegroundColor Cyan
Write-Host "`nIf you need to revert back to the original interface:" -ForegroundColor Yellow
Write-Host "1. Copy-Item -Path 'index.php.original' -Destination 'index.php' -Force" -ForegroundColor Gray

# Open readme
$openReadme = Read-Host "Would you like to open the migration documentation? (y/n)"
if ($openReadme -eq "y") {
    Start-Process "notepad.exe" -ArgumentList "../ADMIN_INTERFACE_MIGRATION.md"
}
