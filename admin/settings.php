<?php
// Force no output buffering to prevent any header issues
if (ob_get_level()) ob_end_clean();

// Dedicated settings page script
define('ADMIN_PAGE', true);
require_once('../config/db.php');
session_start();

// Check login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$page_title = "Settings";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>K5 Admin - Settings</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        /* Base admin styles */
        body {
            background-color: #f5f5f5;
        }
        .settings-section {
            margin-bottom: 2rem;
        }
        .settings-section-title {
            margin-top: 0;
            padding-top: 0;
        }
        .tab-content {
            padding-top: 1.5rem;
        }
        .tab-pane {
            margin-bottom: 1rem;
        }
        /* Fix for excessive padding/margins */
        .settings-section {
            margin-bottom: 2rem;
        }
        .form-label {
            margin-bottom: 0.5rem;
        }
        /* Navbar styles */
        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }
        .sidebar {
            min-height: calc(100vh - 56px);
            background-color: #212529;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.75);
            padding: .75rem 1rem;
        }
        .sidebar .nav-link:hover {
            color: #fff;
        }
        .sidebar .nav-link.active {
            color: #fff;
            background-color: rgba(255,255,255,.1);
            border-left: 4px solid #e63946;
        }
    </style>
</head>
<body>

    <!-- Top Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <img src="../assets/K5 LOGO OLONGAPO.png" alt="K5 Logo">
                <span>K5 Admin</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php" target="_blank">
                            <i class="bi bi-globe"></i> View Site
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> Admin
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="index.php?tab=profile">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar Navigation -->
            <nav class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?tab=dashboard">
                                <i class="bi bi-speedometer2 me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?tab=articles">
                                <i class="bi bi-file-earmark-text me-2"></i> Articles
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?tab=programs">
                                <i class="bi bi-calendar-week me-2"></i> Programs
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?tab=events">
                                <i class="bi bi-calendar-event me-2"></i> Events
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?tab=holidays">
                                <i class="bi bi-calendar-check me-2"></i> Holidays
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?tab=live">
                                <i class="bi bi-broadcast me-2"></i> Live Status
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="settings.php">
                                <i class="bi bi-gear-fill me-2"></i> Settings
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <!-- Page Header -->
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <div>
                        <h1 class="h3 mb-1">System Settings</h1>
                        <p class="mb-0">Configure your K5 News Radio platform</p>
                    </div>
                </div>

                <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>

                <!-- Settings Card with Tabs -->
                <div class="card mb-4 border-0 shadow">
                    <div class="card-header bg-white">
                        <ul class="nav nav-tabs" id="settingsTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab" aria-controls="general" aria-selected="true">
                                    <i class="bi bi-gear-fill me-1"></i> General
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="social-tab" data-bs-toggle="tab" data-bs-target="#social" type="button" role="tab" aria-controls="social" aria-selected="false">
                                    <i class="bi bi-share-fill me-1"></i> Social Media
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="stream-tab" data-bs-toggle="tab" data-bs-target="#stream" type="button" role="tab" aria-controls="stream" aria-selected="false">
                                    <i class="bi bi-broadcast me-1"></i> Radio Stream
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="api-tab" data-bs-toggle="tab" data-bs-target="#api" type="button" role="tab" aria-controls="api" aria-selected="false">
                                    <i class="bi bi-cloud-fill me-1"></i> API Settings
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="footer-tab" data-bs-toggle="tab" data-bs-target="#footer" type="button" role="tab" aria-controls="footer" aria-selected="false">
                                    <i class="bi bi-type-underline me-1"></i> Footer
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="seo-tab" data-bs-toggle="tab" data-bs-target="#seo" type="button" role="tab" aria-controls="seo" aria-selected="false">
                                    <i class="bi bi-search me-1"></i> SEO
                                </button>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body p-4">
                        <!-- Tab Content -->
                        <div class="tab-content">
                            <!-- General Settings Tab -->
                            <div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">
                                <h5 class="border-start border-primary border-4 ps-2 mb-4">Website Information</h5>
                                
                                <form action="process_settings.php" method="post" class="mb-4">
                                    <input type="hidden" name="settings_type" value="general">
                                    
                                    <div class="mb-3">
                                        <label for="site_name" class="form-label">Site Name</label>
                                        <input type="text" class="form-control" id="site_name" name="site_name" value="K5 News Radio" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="site_description" class="form-label">Site Description</label>
                                        <textarea class="form-control" id="site_description" name="site_description" rows="2">Your Source for News and Information</textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="contact_email" class="form-label">Contact Email</label>
                                        <input type="email" class="form-control" id="contact_email" name="contact_email" value="info@k5newsradio.com">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="station_phone" class="form-label">Station Phone</label>
                                        <input type="text" class="form-control" id="station_phone" name="station_phone" value="(047) 224-5678">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="station_address" class="form-label">Station Address</label>
                                        <textarea class="form-control" id="station_address" name="station_address" rows="2">123 Rizal Avenue, Olongapo City</textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="timezone" class="form-label">Timezone</label>
                                        <select class="form-select" id="timezone" name="timezone">
                                            <option value="Asia/Manila" selected>Philippines (Asia/Manila)</option>
                                            <option value="Asia/Singapore">Singapore (Asia/Singapore)</option>
                                            <option value="Asia/Tokyo">Japan (Asia/Tokyo)</option>
                                            <option value="Asia/Hong_Kong">Hong Kong (Asia/Hong_Kong)</option>
                                            <option value="America/New_York">US Eastern (America/New_York)</option>
                                            <option value="America/Los_Angeles">US Pacific (America/Los_Angeles)</option>
                                            <option value="Europe/London">UK (Europe/London)</option>
                                        </select>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save me-1"></i> Save General Settings
                                    </button>
                                </form>
                                
                                <hr>
                                
                                <h5 class="border-start border-primary border-4 ps-2 mb-4">System Information</h5>
                                <ul class="list-group">
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>PHP Version:</span>
                                        <span class="badge bg-secondary"><?= phpversion() ?></span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>Current Timezone:</span>
                                        <span class="badge bg-primary"><?= date_default_timezone_get() ?></span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>Current Time:</span>
                                        <span class="badge bg-success"><?= date('Y-m-d H:i:s') ?></span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>Memory Usage:</span>
                                        <span class="badge bg-warning"><?= round(memory_get_usage() / 1024 / 1024, 2) ?> MB</span>
                                    </li>
                                </ul>
                            </div>
                            
                            <!-- Social Media Tab -->
                            <div class="tab-pane fade" id="social" role="tabpanel" aria-labelledby="social-tab">
                                <h5 class="border-start border-primary border-4 ps-2 mb-4">Social Media Links</h5>
                                
                                <form action="process_settings.php" method="post">
                                    <input type="hidden" name="settings_type" value="social">
                                    
                                    <div class="mb-3">
                                        <label for="facebook_url" class="form-label">
                                            <i class="bi bi-facebook me-1"></i> Facebook URL
                                        </label>
                                        <input type="url" class="form-control" id="facebook_url" name="facebook_url" value="https://facebook.com/k5newsradio">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="twitter_url" class="form-label">
                                            <i class="bi bi-twitter me-1"></i> Twitter URL
                                        </label>
                                        <input type="url" class="form-control" id="twitter_url" name="twitter_url" value="https://twitter.com/k5newsradio">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="instagram_url" class="form-label">
                                            <i class="bi bi-instagram me-1"></i> Instagram URL
                                        </label>
                                        <input type="url" class="form-control" id="instagram_url" name="instagram_url" value="https://instagram.com/k5newsradio">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="youtube_url" class="form-label">
                                            <i class="bi bi-youtube me-1"></i> YouTube Channel URL
                                        </label>
                                        <input type="url" class="form-control" id="youtube_url" name="youtube_url" value="https://youtube.com/k5newsradio">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="tiktok_url" class="form-label">
                                            <i class="bi bi-tiktok me-1"></i> TikTok URL
                                        </label>
                                        <input type="url" class="form-control" id="tiktok_url" name="tiktok_url" value="">
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save me-1"></i> Save Social Media Settings
                                    </button>
                                </form>
                            </div>
                            
                            <!-- Radio Stream Tab -->
                            <div class="tab-pane fade" id="stream" role="tabpanel" aria-labelledby="stream-tab">
                                <h5 class="border-start border-primary border-4 ps-2 mb-4">Radio Stream Settings</h5>
                                
                                <form action="process_settings.php" method="post">
                                    <input type="hidden" name="settings_type" value="stream">
                                    
                                    <div class="mb-3">
                                        <label for="radio_stream_url" class="form-label">Stream URL</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-broadcast"></i></span>
                                            <input type="url" class="form-control" id="radio_stream_url" name="radio_stream_url" 
                                                   value="https://stream.zeno.fm/k5newsradio">
                                            <button class="btn btn-outline-primary" type="button" onclick="testStreamConnection()">
                                                Test Connection
                                            </button>
                                        </div>
                                        <div class="form-text">Enter your radio stream URL (e.g., Shoutcast, Icecast, or other streaming service)</div>
                                        <div id="streamTestResult"></div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="stream_autoplay" class="form-check-label">Stream Autoplay</label>
                                        <div class="form-check form-switch mt-2">
                                            <input class="form-check-input" type="checkbox" id="stream_autoplay" name="stream_autoplay" value="1">
                                            <label class="form-check-label" for="stream_autoplay">
                                                Automatically play the radio stream when the site loads
                                            </label>
                                        </div>
                                        <div class="form-text">Note: Modern browsers may block autoplay without user interaction</div>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save me-1"></i> Save Stream Settings
                                    </button>
                                </form>
                            </div>
                            
                            <!-- API Settings Tab -->
                            <div class="tab-pane fade" id="api" role="tabpanel" aria-labelledby="api-tab">
                                <h5 class="border-start border-primary border-4 ps-2 mb-4">API Integration Settings</h5>
                                
                                <form action="process_settings.php" method="post">
                                    <input type="hidden" name="settings_type" value="api">
                                    
                                    <div class="mb-3">
                                        <label for="holiday_api_key" class="form-label">Holiday API Key</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                                            <input type="text" class="form-control" id="holiday_api_key" name="holiday_api_key" 
                                                  value="123456789abcdef" autocomplete="off">
                                            <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('holiday_api_key')">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                        <div class="form-text">Used to fetch Philippine holidays automatically</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="weather_api_key" class="form-label">Weather API Key</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-cloud-sun"></i></span>
                                            <input type="text" class="form-control" id="weather_api_key" name="weather_api_key" 
                                                  value="" autocomplete="off">
                                            <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('weather_api_key')">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                        <div class="form-text">For local weather information on the website</div>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save me-1"></i> Save API Settings
                                    </button>
                                </form>
                            </div>
                            
                            <!-- Footer Tab -->
                            <div class="tab-pane fade" id="footer" role="tabpanel" aria-labelledby="footer-tab">
                                <h5 class="border-start border-primary border-4 ps-2 mb-4">Footer Settings</h5>
                                
                                <form action="process_settings.php" method="post">
                                    <input type="hidden" name="settings_type" value="footer">
                                    
                                    <div class="mb-3">
                                        <label for="footer_copyright" class="form-label">Copyright Text</label>
                                        <input type="text" class="form-control" id="footer_copyright" name="footer_copyright" 
                                               value="© <?php echo date('Y'); ?> K5 News Radio. All Rights Reserved.">
                                        <div class="form-text">Use {year} to automatically insert the current year</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="footer_about" class="form-label">About Text</label>
                                        <textarea class="form-control" id="footer_about" name="footer_about" rows="3">K5 News Radio is the leading source of news and information in Olongapo City, bringing you the latest updates in local, national, and international news.</textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label d-block">Footer Quick Links</label>
                                        <div class="card bg-light">
                                            <div class="card-body" id="quickLinksContainer">
                                                <div class="quick-link-item mb-2">
                                                    <div class="input-group">
                                                        <input type="text" class="form-control form-control-sm me-2" name="link_text[]" placeholder="Link Text" value="Home">
                                                        <input type="text" class="form-control form-control-sm" name="link_url[]" placeholder="URL" value="index.php">
                                                        <button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="removeQuickLink(this)">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer bg-light border-0 pt-0">
                                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="addQuickLink()">
                                                    <i class="bi bi-plus-circle me-1"></i> Add Link
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save me-1"></i> Save Footer Settings
                                    </button>
                                </form>
                            </div>
                            
                            <!-- SEO Tab -->
                            <div class="tab-pane fade" id="seo" role="tabpanel" aria-labelledby="seo-tab">
                                <h5 class="border-start border-primary border-4 ps-2 mb-4">SEO Settings</h5>
                                
                                <form action="process_settings.php" method="post">
                                    <input type="hidden" name="settings_type" value="seo">
                                    
                                    <div class="mb-3">
                                        <label for="meta_title" class="form-label">Default Meta Title</label>
                                        <input type="text" class="form-control" id="meta_title" name="meta_title" value="K5 News Radio | Your Source for News and Information">
                                        <div class="form-text">This will be used as the default page title</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="meta_description" class="form-label">Default Meta Description</label>
                                        <textarea class="form-control" id="meta_description" name="meta_description" rows="2">K5 News Radio brings you the latest news, weather updates, and community information for Olongapo City and surrounding areas.</textarea>
                                        <div class="form-text">A brief description of your website for search engines</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="meta_keywords" class="form-label">Default Meta Keywords</label>
                                        <input type="text" class="form-control" id="meta_keywords" name="meta_keywords" value="news, radio, k5, olongapo, philippines, broadcasting">
                                        <div class="form-text">Comma-separated keywords related to your website</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="google_analytics" class="form-label">Google Analytics Tracking ID</label>
                                        <input type="text" class="form-control" id="google_analytics" name="google_analytics" value="">
                                        <div class="form-text">Enter your Google Analytics tracking ID (e.g., UA-XXXXXXXXX-X or G-XXXXXXXXXX)</div>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save me-1"></i> Save SEO Settings
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Admin Footer -->
                <footer class="mt-5 pt-4 border-top text-center text-muted">
                    <div class="d-flex align-items-center justify-content-center mb-2">
                        <i class="bi bi-broadcast text-danger me-2"></i>
                        <span class="fw-bold">K5 News Radio</span>
                    </div>
                    <p class="small">Admin Dashboard &copy; <?php echo date('Y'); ?> - 88.7 FM • Olongapo's Voice</p>
                </footer>
            </main>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom Scripts -->
    <script>
    // Function to toggle password visibility
    function togglePasswordVisibility(inputId) {
        const input = document.getElementById(inputId);
        const button = input.nextElementSibling;
        const icon = button.querySelector('i');
        
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("bi-eye");
            icon.classList.add("bi-eye-slash");
        } else {
            input.type = "password";
            icon.classList.remove("bi-eye-slash");
            icon.classList.add("bi-eye");
        }
    }
    
    // Function to test stream connection
    function testStreamConnection() {
        const streamUrl = document.getElementById('radio_stream_url').value;
        const resultDiv = document.getElementById('streamTestResult');
        
        if (!streamUrl) {
            resultDiv.innerHTML = '<div class="alert alert-warning mt-3"><i class="bi bi-exclamation-triangle-fill me-2"></i>Please enter a stream URL first.</div>';
            return;
        }
        
        resultDiv.innerHTML = '<div class="alert alert-info mt-3"><i class="bi bi-hourglass-split me-2"></i>Testing connection to stream...</div>';
        
        // Create a temporary audio element to test the connection
        const audio = new Audio();
        let connectionTimeout;
        
        audio.addEventListener('canplay', function() {
            clearTimeout(connectionTimeout);
            resultDiv.innerHTML = '<div class="alert alert-success mt-3"><i class="bi bi-check-circle-fill me-2"></i>Connection successful! The stream URL is valid.</div>';
            audio.pause();
            audio.src = '';
        });
        
        audio.addEventListener('error', function() {
            resultDiv.innerHTML = '<div class="alert alert-danger mt-3"><i class="bi bi-x-circle-fill me-2"></i>Connection failed. Please verify the stream URL and try again.</div>';
        });
        
        // Set a timeout in case the stream doesn't respond
        connectionTimeout = setTimeout(function() {
            if (!audio.paused) {
                audio.pause();
                audio.src = '';
                resultDiv.innerHTML = '<div class="alert alert-warning mt-3"><i class="bi bi-exclamation-triangle-fill me-2"></i>Connection timed out. The stream might be valid but took too long to respond.</div>';
            }
        }, 5000);
        
        // Try to load and play the stream
        try {
            audio.src = streamUrl;
            audio.volume = 0; // Mute the audio during testing
            audio.play().catch(function(error) {
                // Modern browsers require user interaction to play audio/video
                resultDiv.innerHTML = '<div class="alert alert-info mt-3"><i class="bi bi-info-circle-fill me-2"></i>Stream URL format seems valid, but playback requires user interaction due to browser policies.</div>';
            });
        } catch (error) {
            resultDiv.innerHTML = '<div class="alert alert-danger mt-3"><i class="bi bi-x-circle-fill me-2"></i>Error testing connection: ' + error.message + '</div>';
        }
    }
    
    // Quick links functions
    function addQuickLink() {
        const container = document.getElementById('quickLinksContainer');
        const newLink = document.createElement('div');
        newLink.className = 'quick-link-item mb-2';
        newLink.innerHTML = `
            <div class="input-group">
                <input type="text" class="form-control form-control-sm me-2" name="link_text[]" placeholder="Link Text">
                <input type="text" class="form-control form-control-sm" name="link_url[]" placeholder="URL">
                <button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="removeQuickLink(this)">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(newLink);
    }
    
    function removeQuickLink(button) {
        const linkItem = button.closest('.quick-link-item');
        linkItem.remove();
    }
    </script>
</body>
</html>
