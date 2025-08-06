<?php
// Start output buffering to prevent "headers already sent" issues
ob_start();

session_start();
require_once '../config/db.php';
require_once '../includes/auth.php';

// Define constant to allow admin_header.php to be included
define('ADMIN_PAGE', true);

// Check if the user is logged in
if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

// Tab logic
$tab = $_GET['tab'] ?? 'dashboard';
$action = $_GET['action'] ?? null;

// Common variables for all tabs
$message = '';
$error = '';

// Check for debug mode
$debug = isset($_GET['debug']) && $_GET['debug'] === 'true';

// Include admin header
require_once 'includes/admin_header.php';

// Load debug scripts if needed
if ($debug): 
?>
<!-- Debug Tools -->
<?php if ($tab === 'settings'): ?>
<script src="js/tab-debug.js"></script>
<script src="js/settings-tabs-debug.js"></script>
<?php endif; ?>
<?php endif; ?>

<?php
// The sidebar is already included via admin_header.php, no additional wrappers needed
// Tab content will be loaded directly into the content area

// Display any URL parameters for messages/errors
?>
                <?php if (isset($_GET['message']) && !empty($_GET['message'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle-fill me-2"></i> <?php echo htmlspecialchars($_GET['message']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['error']) && !empty($_GET['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo htmlspecialchars($_GET['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php
                // Load the appropriate tab content based on the tab parameter
                switch ($tab) {
                    case 'dashboard':
                        include 'tabs/dashboard_tab.php';
                        break;
                    case 'news':
                        if ($action === 'edit' || $action === 'add') {
                            include 'tabs/news_edit_tab.php';
                        } else {
                            include 'tabs/news_tab.php';
                        }
                        break;
                    case 'schedule':
                        if ($action === 'edit' || $action === 'add') {
                            include 'tabs/schedule_edit_tab.php';
                        } else {
                            include 'tabs/schedule_tab.php';
                        }
                        break;
                    case 'live':
                        include 'tabs/live_tab.php';
                        break;
                    case 'members':
                        if ($action === 'edit' || $action === 'add') {
                            include 'tabs/members_edit_tab.php';
                        } else {
                            include 'tabs/members_tab.php';
                        }
                        break;
                    case 'events':
                        if ($action === 'edit' || $action === 'add') {
                            include 'tabs/events_edit_tab.php';
                        } else {
                            include 'tabs/events_tab.php';
                        }
                        break;
                    case 'advertisements':
                        if ($action === 'edit' || $action === 'add') {
                            include 'tabs/advertisements_edit_tab.php';
                        } else {
                            include 'tabs/advertisements_tab.php';
                        }
                        break;
                    case 'holidays':
                        // Redirect old holiday URLs to events page
                        header('Location: index.php?tab=events');
                        exit();
                    case 'settings':
                        include 'tabs/settings_tab.php';
                        break;
                    default:
                        // Default to dashboard if tab parameter is invalid
                        include 'tabs/dashboard_tab.php';
                        break;
                }
                ?>

<?php
// Include admin footer
require_once 'includes/admin_footer.php';

// Flush the output buffer to send all content to the browser
ob_end_flush();
?>
