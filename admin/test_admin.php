<?php
// Simple test page to verify admin navigation is working properly
// Place this in the admin folder to test tab navigation

echo "<h2>Admin Page Tester</h2>";
echo "<p>This page checks if the admin page tab navigation is working correctly.</p>";

echo "<h3>Checking tab files:</h3>";
$tabFiles = [
    'dashboard_tab.php',
    'news_tab.php',
    'news_edit_tab.php',
    'schedule_tab.php',
    'schedule_edit_tab.php', 
    'live_tab.php',
    'members_tab.php',
    'events_tab.php',
    'events_edit_tab.php',
    'holidays_tab.php',
    'holidays_edit_tab.php',
    'holidays_sync_tab.php',
    'settings_tab.php'
];

echo "<ul>";
foreach ($tabFiles as $file) {
    $filePath = __DIR__ . '/tabs/' . $file;
    if (file_exists($filePath)) {
        echo "<li style='color:green'>✓ {$file} exists</li>";
    } else {
        echo "<li style='color:red'>✗ {$file} missing</li>";
    }
}
echo "</ul>";

echo "<h3>Checking include files:</h3>";
$includeFiles = [
    'admin_header.php',
    'admin_footer.php'
];

echo "<ul>";
foreach ($includeFiles as $file) {
    $filePath = __DIR__ . '/includes/' . $file;
    if (file_exists($filePath)) {
        echo "<li style='color:green'>✓ {$file} exists</li>";
    } else {
        echo "<li style='color:red'>✗ {$file} missing</li>";
    }
}
echo "</ul>";

echo "<h3>Test Links:</h3>";
echo "<ul>";
echo "<li><a href='index.php?tab=dashboard'>Dashboard</a></li>";
echo "<li><a href='index.php?tab=news'>News Articles</a></li>";
echo "<li><a href='index.php?tab=schedule'>Program Schedule</a></li>";
echo "<li><a href='index.php?tab=live'>Live Updates</a></li>";
echo "<li><a href='index.php?tab=members'>Station Members</a></li>";
echo "<li><a href='index.php?tab=events'>Events</a></li>";
echo "<li><a href='index.php?tab=holidays'>Holidays</a></li>";
echo "<li><a href='index.php?tab=settings'>Settings</a></li>";
echo "</ul>";

echo "<p>Click on each link to test if the tabs are loading correctly.</p>";
?>
