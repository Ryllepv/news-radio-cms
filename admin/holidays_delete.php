<?php
session_start();
require_once '../config/db.php';
require_once '../includes/auth.php';

// Check if the user is logged in
if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}
// Redirect to the new tabbed interface
// Preserve query parameters
$params = [];
if (isset($_GET['id'])) {
    $params[] = 'id=' . urlencode($_GET['id']);
}
// Add any other GET parameters that might be needed
foreach ($_GET as $key => $value) {
    if (!in_array($key, ['id'])) {
        $params[] = $key . '=' . urlencode($value);
    }
}

// Construct the redirect URL
$redirectURL = 'index.php?tab=holidays'
 . '&action=delete';
if (!empty($params)) {
    $redirectURL .= '&' . implode('&', $params);
}

header('Location: ' . $redirectURL);
exit();
?>
