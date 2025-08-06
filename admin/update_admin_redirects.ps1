# Update Admin Files with Redirects to Tabbed Interface
# This script processes admin PHP files and adds redirects to the tabbed interface

$adminFileMappings = @{
    "live_edit.php" = @{
        tab = "live"
        action = "edit"
        params = @("id")
    }
    "live_delete.php" = @{
        tab = "live"
        action = "delete"
        params = @("id")
    }
    "members.php" = @{
        tab = "members"
    }
    "holidays_add.php" = @{
        tab = "holidays"
        action = "add"
    }
    "holidays_edit.php" = @{
        tab = "holidays"
        action = "edit"
        params = @("id")
    }
    "holidays_delete.php" = @{
        tab = "holidays"
        action = "delete"
        params = @("id")
    }
    "holidays_sync.php" = @{
        tab = "holidays"
        action = "sync"
    }
    "events_add.php" = @{
        tab = "events"
        action = "add"
    }
    "events_edit.php" = @{
        tab = "events"
        action = "edit"
        params = @("id")
    }
    "events_delete.php" = @{
        tab = "events"
        action = "delete"
        params = @("id")
    }
    "featured_media.php" = @{
        tab = "media"
        action = "featured"
    }
}

$basePath = "c:\xampp\htdocs\rylle\new backend\admin"

foreach ($file in $adminFileMappings.Keys) {
    $filePath = Join-Path $basePath $file
    
    if (Test-Path $filePath) {
        Write-Host "Processing $file..."
        
        $config = $adminFileMappings[$file]
        
        # Create the redirect code based on config
        $redirectCode = @"
<?php
session_start();
require_once '../config/db.php';
require_once '../includes/auth.php';

// Check if the user is logged in
if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

"@
        
        # Add parameter preservation if needed
        if ($config.ContainsKey('params') -and $config.params.Count -gt 0) {
            $redirectCode += @"
// Redirect to the new tabbed interface
// Preserve query parameters
`$params = [];

"@
            
            foreach ($param in $config.params) {
                $redirectCode += @"
if (isset(`$_GET['$param'])) {
    `$params[] = '$param=' . urlencode(`$_GET['$param']);
}

"@
            }
            
            $redirectCode += @"
// Add any other GET parameters that might be needed
foreach (`$_GET as `$key => `$value) {
    if (!in_array(`$key, ['$($config.params -join "', '")'])) {
        `$params[] = `$key . '=' . urlencode(`$value);
    }
}

// Construct the redirect URL
`$redirectURL = 'index.php?tab=$($config.tab)'

"@
            
            if ($config.ContainsKey('action')) {
                $redirectCode += " . '&action=$($config.action)'"
            }
            
            $redirectCode += @"
;
if (!empty(`$params)) {
    `$redirectURL .= '&' . implode('&', `$params);
}

header('Location: ' . `$redirectURL);
exit();
?>
"@
        } else {
            # Simple redirect with no parameters
            $redirectCode += @"
// Redirect to the new tabbed interface
header('Location: index.php?tab=$($config.tab)
"@
            
            if ($config.ContainsKey('action')) {
                $redirectCode += "&action=$($config.action)"
            }
            
            $redirectCode += @"
');
exit();
?>
"@
        }
        
        # Write the redirect code to the file
        Set-Content -Path $filePath -Value $redirectCode -Force
        
        Write-Host "Updated $file with redirect to tab=$($config.tab), action=$($config.action)"
    } else {
        Write-Host "File $file not found. Skipping..."
    }
}

Write-Host "All admin files updated with redirects to the tabbed interface."
