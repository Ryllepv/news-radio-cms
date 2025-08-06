<?php
// Prevent direct access
if (!defined('ADMIN_PAGE')) {
    header('Location: ../index.php');
    exit();
}

// Set default timezone
date_default_timezone_set('Asia/Manila');

// Get current tab for highlighting
$current_tab = $_GET['tab'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - K5 News FM 88.7 Olongapo<?php echo ucfirst($current_tab); ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <?php if ($current_tab === 'settings'): ?>
    <!-- Settings Page CSS -->
    <link href="css/settings.css" rel="stylesheet">
    <?php endif; ?>
    <!-- Custom Admin CSS -->
    <style>
        :root {
            --primary-color: #dc3545; /* Primary red from the landing page */
            --primary-dark: #c82333;
            --secondary-color: #007bff; /* Secondary blue from the landing page */
            --accent-color: #28a745; /* Success color for some accents */
            --dark-bg: #212529;
            --light-bg: #f8f9fa;
            --text-dark: #212529;
            --text-light: #6c757d;
            --border-color: #dee2e6;
            --font-primary: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            --font-heading: 'Roboto Slab', serif;
        }
        
        body {
            font-family: var(--font-primary);
            background-color: var(--light-bg);
        }
        
        .navbar-dark {
            background-color: var(--dark-bg) !important;
        }
        
        .brand-name {
            font-weight: 700;
            letter-spacing: 0.5px;
            font-family: var(--font-heading);
            color: #fff;
        }
        
        .brand-tagline {
            font-size: 0.7rem;
            letter-spacing: 0.5px;
        }
        
        .sidebar {
            background-color: white;
            border-right: 1px solid var(--border-color);
            height: calc(100vh - 56px); 
            position: fixed;
            width: inherit;
            max-width: inherit;
            overflow-y: auto;
            top: 56px;
            padding-top: 1rem;
            overflow-y: auto;
        }
        
        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: #333;
            text-decoration: none;
            transition: all 0.2s;
            border-left: 4px solid transparent;
            gap: 0.75rem;
        }
        
        .sidebar-link:first-child {
            margin-top: 0.5rem;
        }
        
        .sidebar-link:hover {
            background-color: rgba(220, 53, 69, 0.05);
            color: var(--primary-color);
        }
        
        .sidebar-link.active {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--primary-color);
            font-weight: 500;
            border-left: 4px solid var(--primary-color);
        }
        
        .sidebar-link i {
            font-size: 1.25rem;
        }
        
        .sidebar .nav-link {
            color: var(--text-dark);
            border-radius: 0;
            padding: 0.75rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.2s;
        }
        
        .sidebar .nav-link:hover {
            background-color: rgba(220, 53, 69, 0.05);
            color: var(--primary-color);
        }
        
        .sidebar .nav-link.active {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--primary-color);
            font-weight: 500;
            border-left: 4px solid var(--primary-color);
        }
        
        .sidebar .nav-link i {
            font-size: 1.25rem;
        }
        
        .content-area {
            padding: 2rem;
        }
        
        /* Proper responsive margin for content area */
        @media (min-width: 768px) {
            .content-area {
                margin-left: 25%; /* For md screens (col-md-9) */
            }
        }
        
        @media (min-width: 992px) {
            .content-area {
                margin-left: 16.666667%; /* For lg screens (col-lg-10) */
            }
        }
        
        .card {
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            margin-bottom: 1.5rem;
        }
        
        .card-header {
            background-color: white;
            border-bottom: 2px solid var(--light-bg);
            font-weight: 600;
            color: var(--text-dark);
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }
        
        .btn-danger {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-success {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
        }
        
        .table > :not(:first-child) {
            border-top: none;
        }
        
        .stat-card {
            border-radius: 8px;
            padding: 1.5rem;
            background-image: linear-gradient(to right, var(--primary-color), var(--primary-dark));
            color: white;
            transition: transform 0.2s;
            box-shadow: var(--shadow-md);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
        }
        
        .program-days {
            background-color: rgba(0, 123, 255, 0.1);
            color: var(--secondary-color);
            border-radius: 4px;
            padding: 0.25rem 0.5rem;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        /* Dashboard quick links */
        .quick-link-card {
            border-radius: 10px;
            overflow: hidden;
            border: none;
            transition: transform 0.2s, box-shadow 0.2s;
            height: 100%;
        }
        
        .quick-link-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .quick-link-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .spinner-border-sm {
            width: 1rem;
            height: 1rem;
            border-width: 0.2em;
        }
        
        .toast-container {
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 1100;
        }
        
        /* Custom styles to match the K5 News Radio frontend */
        .table-hover tbody tr:hover {
            background-color: rgba(220, 53, 69, 0.05);
        }
        
        .badge.bg-primary {
            background-color: var(--secondary-color) !important;
        }
        
        .badge.bg-danger {
            background-color: var(--primary-color) !important;
        }
        
        .nav-tabs .nav-link.active {
            color: var(--primary-color);
            border-color: var(--border-color) var(--border-color) #fff;
            border-top: 3px solid var(--primary-color);
        }
        
        .nav-tabs .nav-link:hover {
            color: var(--primary-color);
            border-color: transparent;
        }
        
        .page-link {
            color: var(--primary-color);
        }
        
        .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        /* Shadow effects for cards and content areas */
        .card {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        
        .card:hover {
            box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.15);
        }
        
        /* Mobile optimizations */
        @media (max-width: 992px) {
            .sidebar {
                position: static;
                height: auto;
            }
            
            .content-area {
                margin-left: 0 !important;
                padding: 1rem;
            }
        }
        
        @media (max-width: 768px) {
            .content-area {
                padding: 0.75rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <i class="bi bi-broadcast text-danger me-2"></i>
                <div class="brand-text">
                    <span class="brand-name">K5 NEWS FM 88.7 Olongapo</span>
                    <span class="brand-tagline small d-block text-light opacity-75">Admin Dashboard</span>
                </div>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php" target="_blank">
                            <i class="bi bi-eye me-1"></i> View Website
                        </a>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link">
                            <i class="bi bi-person-circle me-1"></i>
                            <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-2 col-md-3 px-0 d-none d-md-block sidebar">
                <div class="list-group list-group-flush">
                    <a href="index.php?tab=dashboard" class="nav-link <?php echo $current_tab == 'dashboard' ? 'active' : ''; ?>">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a href="index.php?tab=news" class="nav-link <?php echo $current_tab == 'news' ? 'active' : ''; ?>">
                        <i class="bi bi-newspaper"></i> News Articles
                    </a>
                    <a href="index.php?tab=live" class="nav-link <?php echo $current_tab == 'live' ? 'active' : ''; ?>">
                        <i class="bi bi-camera-video"></i> Live Stream
                    </a>
                    <a href="index.php?tab=schedule" class="nav-link <?php echo $current_tab == 'schedule' ? 'active' : ''; ?>">
                        <i class="bi bi-calendar3"></i> Program Schedule
                    </a>
                    <a href="index.php?tab=members" class="nav-link <?php echo $current_tab == 'members' ? 'active' : ''; ?>">
                        <i class="bi bi-people"></i> Station Members
                    </a>
                    <a href="index.php?tab=events" class="nav-link <?php echo $current_tab == 'events' ? 'active' : ''; ?>">
                        <i class="bi bi-calendar-event"></i> Events & Holidays
                    </a>
                    <a href="index.php?tab=advertisements" class="nav-link <?php echo $current_tab == 'advertisements' ? 'active' : ''; ?>">
                        <i class="bi bi-badge-ad"></i> Advertisements
                    </a>
                    <a href="index.php?tab=settings" class="nav-link <?php echo $current_tab == 'settings' ? 'active' : ''; ?>">
                        <i class="bi bi-gear"></i> Settings
                    </a>
                </div>
            </div>
            
            <!-- Mobile Navigation -->
            <div class="d-md-none my-3 px-3 w-100">
                <select class="form-select" id="mobile-nav" onchange="window.location.href=this.value">
                    <option value="index.php?tab=dashboard" <?php echo $current_tab == 'dashboard' ? 'selected' : ''; ?>>Dashboard</option>
                    <option value="index.php?tab=news" <?php echo $current_tab == 'news' ? 'selected' : ''; ?>>News Articles</option>
                    <option value="index.php?tab=live" <?php echo $current_tab == 'live' ? 'selected' : ''; ?>>Live Stream</option>
                    <option value="index.php?tab=schedule" <?php echo $current_tab == 'schedule' ? 'selected' : ''; ?>>Program Schedule</option>
                    <option value="index.php?tab=members" <?php echo $current_tab == 'members' ? 'selected' : ''; ?>>Station Members</option>
                    <option value="index.php?tab=events" <?php echo $current_tab == 'events' ? 'selected' : ''; ?>>Events & Holidays</option>
                    <option value="index.php?tab=advertisements" <?php echo $current_tab == 'advertisements' ? 'selected' : ''; ?>>Advertisements</option>
                    <option value="index.php?tab=settings" <?php echo $current_tab == 'settings' ? 'selected' : ''; ?>>Settings</option>
                </select>
            </div>

            <!-- Content Area -->
            <div class="col-lg-10 col-md-9 ms-sm-auto content-area">
                <!-- Toast container for notifications -->
                <div class="toast-container position-fixed top-0 end-0 p-3"></div>
                
                <?php if (isset($message) && !empty($message)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> <?php echo htmlspecialchars($message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>
                
                <?php if (isset($error) && !empty($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo htmlspecialchars($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>
                
                <!-- Tab Content Starts -->
                <div class="dashboard-wrapper">
