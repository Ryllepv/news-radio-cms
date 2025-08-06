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
header('Location: index.php?tab=media&action=featured');
exit();
?>
