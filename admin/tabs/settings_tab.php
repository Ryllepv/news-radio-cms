<?php
// Prevent direct access
if (!defined('ADMIN_PAGE')) {
    header('Location: ../index.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // General settings
    if (isset($_POST['update_general'])) {
        $settings = [
            'site_name' => trim($_POST['site_name'] ?? ''),
            'site_description' => trim($_POST['site_description'] ?? ''),
            'contact_email' => trim($_POST['contact_email'] ?? ''),
            'station_phone' => trim($_POST['station_phone'] ?? ''),
            'station_address' => trim($_POST['station_address'] ?? ''),
            'timezone' => trim($_POST['timezone'] ?? 'Asia/Manila')
        ];
        
        try {
            foreach ($settings as $key => $value) {
                $stmt = $pdo->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) 
                                      ON DUPLICATE KEY UPDATE setting_value = ?");
                $stmt->execute([$key, $value, $value]);
            }
            $message = "General settings updated successfully!";
        } catch (Exception $e) {
            $error = "Error updating general settings: " . $e->getMessage();
        }
    }
    
    // Social media settings
    elseif (isset($_POST['update_social'])) {
        $settings = [
            'facebook_url' => trim($_POST['facebook_url'] ?? ''),
            'twitter_url' => trim($_POST['twitter_url'] ?? ''),
            'instagram_url' => trim($_POST['instagram_url'] ?? ''),
            'youtube_url' => trim($_POST['youtube_url'] ?? ''),
            'tiktok_url' => trim($_POST['tiktok_url'] ?? '')
        ];
        
        try {
            foreach ($settings as $key => $value) {
                $stmt = $pdo->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) 
                                      ON DUPLICATE KEY UPDATE setting_value = ?");
                $stmt->execute([$key, $value, $value]);
            }
            $message = "Social media settings updated successfully!";
        } catch (Exception $e) {
            $error = "Error updating social media settings: " . $e->getMessage();
        }
    }
    
    // API settings
    elseif (isset($_POST['update_api'])) {
        $settings = [
            'holiday_api_key' => trim($_POST['holiday_api_key'] ?? ''),
            'maps_api_key' => trim($_POST['maps_api_key'] ?? '')
        ];
        
        try {
            foreach ($settings as $key => $value) {
                $stmt = $pdo->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) 
                                      ON DUPLICATE KEY UPDATE setting_value = ?");
                $stmt->execute([$key, $value, $value]);
            }
            $message = "API settings updated successfully!";
        } catch (Exception $e) {
            $error = "Error updating API settings: " . $e->getMessage();
        }
    }
    
    // Footer settings
    elseif (isset($_POST['update_footer'])) {
        $settings = [
            'footer_text' => trim($_POST['footer_text'] ?? ''),
            'copyright_text' => trim($_POST['copyright_text'] ?? ''),
            'advertise_url' => trim($_POST['advertise_url'] ?? ''),
            'hero_heading' => trim($_POST['hero_heading'] ?? ''),
            'hero_description' => trim($_POST['hero_description'] ?? ''),
            'hero_cta_text' => trim($_POST['hero_cta_text'] ?? ''),
            'hero_badge_text' => trim($_POST['hero_badge_text'] ?? ''),
            'stat_item_1_number' => trim($_POST['stat_item_1_number'] ?? ''),
            'stat_item_1_label' => trim($_POST['stat_item_1_label'] ?? ''),
            'stat_item_2_number' => trim($_POST['stat_item_2_number'] ?? ''),
            'stat_item_2_label' => trim($_POST['stat_item_2_label'] ?? ''),
            'stat_item_3_number' => trim($_POST['stat_item_3_number'] ?? ''),
            'stat_item_3_label' => trim($_POST['stat_item_3_label'] ?? '')
        ];
        
        try {
            foreach ($settings as $key => $value) {
                $stmt = $pdo->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) 
                                      ON DUPLICATE KEY UPDATE setting_value = ?");
                $stmt->execute([$key, $value, $value]);
            }
            $message = "Footer and hero settings updated successfully!";
        } catch (Exception $e) {
            $error = "Error updating footer and hero settings: " . $e->getMessage();
        }
    }
    
    // SEO settings
    elseif (isset($_POST['update_seo'])) {
        $settings = [
            'meta_title' => trim($_POST['meta_title'] ?? ''),
            'meta_description' => trim($_POST['meta_description'] ?? ''),
            'meta_keywords' => trim($_POST['meta_keywords'] ?? ''),
            'meta_author' => trim($_POST['meta_author'] ?? '')
        ];
        
        try {
            foreach ($settings as $key => $value) {
                $stmt = $pdo->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) 
                                      ON DUPLICATE KEY UPDATE setting_value = ?");
                $stmt->execute([$key, $value, $value]);
            }
            $message = "SEO settings updated successfully!";
        } catch (Exception $e) {
            $error = "Error updating SEO settings: " . $e->getMessage();
        }
    }
}

// Fetch all settings
$stmt = $pdo->query("SELECT setting_key, setting_value FROM system_settings");
$settingsArray = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

// Settings with default values
$settings = [
    'site_name' => $settingsArray['site_name'] ?? 'K5 News Radio',
    'site_description' => $settingsArray['site_description'] ?? 'Bringing you the latest news and updates from Olongapo City',
    'contact_email' => $settingsArray['contact_email'] ?? 'info@k5newsradio.com',
    'station_phone' => $settingsArray['station_phone'] ?? '+63 (47) 123-4567',
    'station_address' => $settingsArray['station_address'] ?? '123 Main Street, Olongapo City, Philippines',
    'timezone' => $settingsArray['timezone'] ?? 'Asia/Manila',
    'facebook_url' => $settingsArray['facebook_url'] ?? 'https://facebook.com/',
    'twitter_url' => $settingsArray['twitter_url'] ?? 'https://twitter.com/',
    'instagram_url' => $settingsArray['instagram_url'] ?? 'https://instagram.com/',
    'youtube_url' => $settingsArray['youtube_url'] ?? 'https://youtube.com/',
    'tiktok_url' => $settingsArray['tiktok_url'] ?? 'https://tiktok.com/',
    'holiday_api_key' => $settingsArray['holiday_api_key'] ?? '',
    'maps_api_key' => $settingsArray['maps_api_key'] ?? '',
    'footer_text' => $settingsArray['footer_text'] ?? 'K5 News Radio is your trusted source for local news, weather updates, and community events in Olongapo City.',
    'copyright_text' => $settingsArray['copyright_text'] ?? '© 2023 K5 News Radio. All Rights Reserved.',
    'advertise_url' => $settingsArray['advertise_url'] ?? '#advertise',
    'meta_title' => $settingsArray['meta_title'] ?? 'K5 News Radio - Olongapo City News & Updates',
    'meta_description' => $settingsArray['meta_description'] ?? 'K5 News Radio brings you the latest news, weather, and traffic updates from Olongapo City and surrounding areas.',
    'meta_keywords' => $settingsArray['meta_keywords'] ?? 'news,radio,olongapo,k5,philippines,weather,traffic',
    'meta_author' => $settingsArray['meta_author'] ?? 'K5 News Radio Team',
    'hero_heading' => $settingsArray['hero_heading'] ?? 'News & Information When You Need It',
    'hero_description' => $settingsArray['hero_description'] ?? 'Tune in for the latest news, weather, traffic updates and community information from Olongapo City.',
    'hero_cta_text' => $settingsArray['hero_cta_text'] ?? 'Listen Now',
    'hero_badge_text' => $settingsArray['hero_badge_text'] ?? '',
    'stat_item_1_number' => $settingsArray['stat_item_1_number'] ?? '24/7',
    'stat_item_1_label' => $settingsArray['stat_item_1_label'] ?? 'Live Coverage',
    'stat_item_2_number' => $settingsArray['stat_item_2_number'] ?? '50K+',
    'stat_item_2_label' => $settingsArray['stat_item_2_label'] ?? 'Daily Listeners',
    'stat_item_3_number' => $settingsArray['stat_item_3_number'] ?? '15+',
    'stat_item_3_label' => $settingsArray['stat_item_3_label'] ?? 'Years Serving'
];

// Get PHP timezone options
$timezones = DateTimeZone::listIdentifiers();

// Check for debug mode
$debugMode = isset($_GET['debug']) && $_GET['debug'] === 'true';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center">
        <div class="me-3">
            <i class="bi bi-sliders fs-1 text-muted"></i>
        </div>
        <div>
            <h1 class="h3 mb-1">System Settings</h1>
            <p class="text-muted mb-0">Configure your K5 News Radio platform</p>
        </div>
    </div>
</div>

<style>
/* Fix for excessive padding/margins */
.settings-section {
    margin-bottom: 1.5rem !important;
}
.settings-section-title {
    margin-top: 0 !important;
    padding-top: 0 !important;
    margin-bottom: 1rem !important;
}
.tab-content {
    padding-top: 1rem !important;
}
.tab-pane {
    margin-bottom: 0 !important;
}
.card-header-tabs {
    margin-bottom: 0 !important;
}
.system-info-container {
    margin-top: 1.5rem !important;
}
/* Ensure proper spacing in forms */
.form-group, .mb-3, .mb-4 {
    margin-bottom: 1rem !important;
}
/* Ensure tabs are visible and properly sized */
.nav-tabs .nav-link {
    padding: 0.5rem 1rem !important;
    cursor: pointer;
}
.spin {
    animation: spin 1s linear infinite;
}
@keyframes spin {
    from {transform: rotate(0deg);}
    to {transform: rotate(360deg);}
}
</style>

<div class="card mb-4 border-0 shadow">
    <div class="card-header bg-white">
        <ul class="nav nav-tabs card-header-tabs nav-fill" id="settingsTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link active" id="general-tab" data-bs-toggle="tab" href="#general" role="tab" aria-controls="general" aria-selected="true">
                    <i class="bi bi-gear-fill me-1"></i> General
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" id="social-tab" data-bs-toggle="tab" href="#social" role="tab" aria-controls="social" aria-selected="false">
                    <i class="bi bi-share-fill me-1"></i> Social Media
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" id="api-tab" data-bs-toggle="tab" href="#api" role="tab" aria-controls="api" aria-selected="false">
                    <i class="bi bi-cloud-fill me-1"></i> API Settings
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" id="footer-tab" data-bs-toggle="tab" href="#footer" role="tab" aria-controls="footer" aria-selected="false">
                    <i class="bi bi-type-underline me-1"></i> Footer
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" id="seo-tab" data-bs-toggle="tab" href="#seo" role="tab" aria-controls="seo" aria-selected="false">
                    <i class="bi bi-search me-1"></i> SEO
                </a>
            </li>
        </ul>
    </div>
    <div class="card-body p-4">
        <div class="tab-content" id="settingsTabsContent">
            <!-- General Settings Tab -->
            <div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">
                <form action="index.php?tab=settings" method="post">
                    <div class="settings-section mb-3">
                        <h5 class="settings-section-title border-start border-primary border-4 ps-2 mb-3">Website Information</h5>
                        
                        <div class="mb-3">
                            <label for="site_name" class="form-label fw-medium">Site Name</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text bg-light"><i class="bi bi-globe"></i></span>
                                <input type="text" class="form-control shadow-sm" id="site_name" name="site_name" 
                                       value="<?= htmlspecialchars($settings['site_name']) ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="site_description" class="form-label fw-medium">Site Description</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-info-circle"></i></span>
                                <input type="text" class="form-control shadow-sm" id="site_description" name="site_description" 
                                       value="<?= htmlspecialchars($settings['site_description']) ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="settings-section mb-3">
                        <h5 class="settings-section-title border-start border-primary border-4 ps-2 mb-3">Contact Information</h5>
                        
                        <div class="mb-3">
                            <label for="contact_email" class="form-label fw-medium">Contact Email</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control shadow-sm" id="contact_email" name="contact_email" 
                                       value="<?= htmlspecialchars($settings['contact_email']) ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="station_phone" class="form-label fw-medium">Station Phone</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text bg-light"><i class="bi bi-telephone"></i></span>
                                <input type="text" class="form-control shadow-sm" id="station_phone" name="station_phone" 
                                       value="<?= htmlspecialchars($settings['station_phone']) ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="station_address" class="form-label fw-medium">Station Address</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text bg-light"><i class="bi bi-geo-alt"></i></span>
                                <input type="text" class="form-control shadow-sm" id="station_address" name="station_address" 
                                       value="<?= htmlspecialchars($settings['station_address']) ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="settings-section mb-3">
                        <h5 class="settings-section-title border-start border-primary border-4 ps-2 mb-3">Timezone Setting</h5>
                        
                        <div class="mb-3">
                            <label for="timezone" class="form-label fw-medium">Default Timezone</label>
                            <select class="form-select shadow-sm" id="timezone" name="timezone">
                                <?php foreach ($timezones as $tz): ?>
                                    <option value="<?= htmlspecialchars($tz) ?>" <?= $settings['timezone'] === $tz ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($tz) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Current server time: <?= date('Y-m-d H:i:s') ?></div>
                        </div>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" name="update_general" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Save General Settings
                        </button>
                    </div>
                </form>
                
                <!-- System Information for General Tab -->
                <div class="mt-4 pt-3 border-top">
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3">
                            <i class="bi bi-shield-check fs-3 text-primary"></i>
                        </div>
                        <div>
                            <h5 class="mb-0">System Information</h5>
                            <p class="text-muted mb-0">Technical details about your installation</p>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="fw-medium">Server Information</h6>
                            <ul class="list-group mb-4 shadow-sm">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>PHP Version:</span>
                                    <span class="badge bg-info"><?= PHP_VERSION ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>Server Software:</span>
                                    <span class="badge bg-secondary"><?= $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown' ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>Database Version:</span>
                                    <?php 
                                    try {
                                        $dbVersion = $pdo->query('SELECT version()')->fetchColumn();
                                        echo '<span class="badge bg-info">' . $dbVersion . '</span>';
                                    } catch (Exception $e) {
                                        echo '<span class="badge bg-danger">Error fetching version</span>';
                                    }
                                    ?>
                                </li>
                            </ul>
                        </div>
                        
                        <div class="col-md-6">
                            <h6 class="fw-medium">Application Information</h6>
                            <ul class="list-group mb-4 shadow-sm">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>Current Timezone:</span>
                                    <span class="badge bg-primary"><?= date_default_timezone_get() ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>Current Time:</span>
                                    <span class="badge bg-success"><?= date('Y-m-d H:i:s') ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>Memory Usage:</span>
                                    <span class="badge bg-warning"><?= round(memory_get_usage() / 1024 / 1024, 2) ?> MB</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Social Media Tab -->
            <div class="tab-pane fade" id="social" role="tabpanel" aria-labelledby="social-tab">
                <form action="index.php?tab=settings" method="post">
                    <div class="settings-section mb-4">
                        <h5 class="settings-section-title border-start border-primary border-4 ps-2 mb-3">Social Media Links</h5>
                        <p class="text-muted mb-4">Add your social media links to connect with your audience across platforms.</p>
                        
                        <div class="mb-3">
                            <label for="facebook_url" class="form-label fw-medium">Facebook</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text bg-light"><i class="bi bi-facebook"></i></span>
                                <input type="url" class="form-control shadow-sm" id="facebook_url" name="facebook_url" 
                                       value="<?= htmlspecialchars($settings['facebook_url']) ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="twitter_url" class="form-label fw-medium">Twitter</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text bg-light"><i class="bi bi-twitter-x"></i></span>
                                <input type="url" class="form-control shadow-sm" id="twitter_url" name="twitter_url" 
                                       value="<?= htmlspecialchars($settings['twitter_url']) ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="instagram_url" class="form-label fw-medium">Instagram</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text bg-light"><i class="bi bi-instagram"></i></span>
                                <input type="url" class="form-control shadow-sm" id="instagram_url" name="instagram_url" 
                                       value="<?= htmlspecialchars($settings['instagram_url']) ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="youtube_url" class="form-label fw-medium">YouTube</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text bg-light"><i class="bi bi-youtube"></i></span>
                                <input type="url" class="form-control shadow-sm" id="youtube_url" name="youtube_url" 
                                       value="<?= htmlspecialchars($settings['youtube_url']) ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="tiktok_url" class="form-label fw-medium">TikTok</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text bg-light"><i class="bi bi-tiktok"></i></span>
                                <input type="url" class="form-control shadow-sm" id="tiktok_url" name="tiktok_url" 
                                       value="<?= htmlspecialchars($settings['tiktok_url']) ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" name="update_social" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Save Social Media Settings
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- API Settings Tab -->
            <div class="tab-pane fade" id="api" role="tabpanel" aria-labelledby="api-tab">
                <form action="index.php?tab=settings" method="post">
                    <div class="settings-section mb-4">
                        <h5 class="settings-section-title border-start border-primary border-4 ps-2 mb-3">API Integration</h5>
                        <p class="text-muted mb-4">Configure API keys for external service integration.</p>
                        
                        <div class="mb-3">
                            <label for="holiday_api_key" class="form-label fw-medium">
                                Holiday API Key
                                <a href="https://holidayapi.com/" target="_blank" class="text-decoration-none ms-1">
                                    <i class="bi bi-box-arrow-up-right small"></i>
                                </a>
                            </label>
                            <div class="input-group mb-2">
                                <span class="input-group-text bg-light"><i class="bi bi-calendar-event"></i></span>
                                <input type="text" class="form-control shadow-sm" id="holiday_api_key" name="holiday_api_key" 
                                       value="<?= htmlspecialchars($settings['holiday_api_key']) ?>">
                            </div>
                            <div class="form-text">Used for syncing Philippine holidays. Get your key at <a href="https://holidayapi.com/" target="_blank">HolidayAPI.com</a></div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="maps_api_key" class="form-label fw-medium">
                                Google Maps API Key
                                <a href="https://developers.google.com/maps" target="_blank" class="text-decoration-none ms-1">
                                    <i class="bi bi-box-arrow-up-right small"></i>
                                </a>
                            </label>
                            <div class="input-group mb-2">
                                <span class="input-group-text bg-light"><i class="bi bi-geo"></i></span>
                                <input type="text" class="form-control shadow-sm" id="maps_api_key" name="maps_api_key" 
                                       value="<?= htmlspecialchars($settings['maps_api_key']) ?>">
                            </div>
                            <div class="form-text">Used for displaying maps on the contact page and for event locations.</div>
                        </div>
                    </div>
                    
                    <div class="text-end">
                        <button type="button" class="btn btn-outline-secondary me-2" id="testHolidayApiBtn">
                            <i class="bi bi-shield-check me-2"></i>Test Holiday API
                        </button>
                        <button type="submit" name="update_api" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Save API Settings
                        </button>
                    </div>
                </form>
                
                <div id="apiTestResult" class="mt-3"></div>
            </div>
            
            <!-- Footer Settings Tab -->
            <div class="tab-pane fade" id="footer" role="tabpanel" aria-labelledby="footer-tab">
                <form action="index.php?tab=settings" method="post">
                    <div class="settings-section mb-4">
                        <h5 class="settings-section-title border-start border-primary border-4 ps-2 mb-3">Footer Content</h5>
                        
                        <div class="mb-3">
                            <label for="footer_text" class="form-label fw-medium">Footer Text</label>
                            <textarea class="form-control shadow-sm" id="footer_text" name="footer_text" rows="3"><?= htmlspecialchars($settings['footer_text']) ?></textarea>
                            <div class="form-text">This text appears in the site footer above the copyright.</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="copyright_text" class="form-label fw-medium">Copyright Text</label>
                            <input type="text" class="form-control shadow-sm" id="copyright_text" name="copyright_text" 
                                   value="<?= htmlspecialchars($settings['copyright_text']) ?>">
                            <div class="form-text">Copyright text displayed at the bottom of the website.</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="advertise_url" class="form-label fw-medium">Advertise URL</label>
                            <input type="text" class="form-control shadow-sm" id="advertise_url" name="advertise_url" 
                                   value="<?= htmlspecialchars($settings['advertise_url']) ?>">
                            <div class="form-text">Link for the "Advertise with Us" button in the footer.</div>
                        </div>
                    </div>
                    
                    <div class="settings-section mb-4">
                        <h5 class="settings-section-title border-start border-primary border-4 ps-2 mb-3">Hero Section</h5>
                        
                        <div class="mb-3">
                            <label for="hero_heading" class="form-label fw-medium">Hero Heading</label>
                            <input type="text" class="form-control shadow-sm" id="hero_heading" name="hero_heading" 
                                   value="<?= htmlspecialchars($settings['hero_heading']) ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="hero_description" class="form-label fw-medium">Hero Description</label>
                            <textarea class="form-control shadow-sm" id="hero_description" name="hero_description" rows="2"><?= htmlspecialchars($settings['hero_description']) ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="hero_cta_text" class="form-label fw-medium">CTA Button Text</label>
                            <input type="text" class="form-control shadow-sm" id="hero_cta_text" name="hero_cta_text" 
                                   value="<?= htmlspecialchars($settings['hero_cta_text']) ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="hero_badge_text" class="form-label fw-medium">Badge Text</label>
                            <input type="text" class="form-control shadow-sm" id="hero_badge_text" name="hero_badge_text" 
                                   value="<?= htmlspecialchars($settings['hero_badge_text']) ?>">
                        </div>
                    </div>
                    
                    <div class="settings-section mb-4">
                        <h5 class="settings-section-title border-start border-primary border-4 ps-2 mb-3">Statistics Section</h5>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="stat_item_1_number" class="form-label fw-medium">Statistic 1 Number</label>
                                    <input type="text" class="form-control shadow-sm" id="stat_item_1_number" name="stat_item_1_number" 
                                           value="<?= htmlspecialchars($settings['stat_item_1_number']) ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="stat_item_1_label" class="form-label fw-medium">Statistic 1 Label</label>
                                    <input type="text" class="form-control shadow-sm" id="stat_item_1_label" name="stat_item_1_label" 
                                           value="<?= htmlspecialchars($settings['stat_item_1_label']) ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="stat_item_2_number" class="form-label fw-medium">Statistic 2 Number</label>
                                    <input type="text" class="form-control shadow-sm" id="stat_item_2_number" name="stat_item_2_number" 
                                           value="<?= htmlspecialchars($settings['stat_item_2_number']) ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="stat_item_2_label" class="form-label fw-medium">Statistic 2 Label</label>
                                    <input type="text" class="form-control shadow-sm" id="stat_item_2_label" name="stat_item_2_label" 
                                           value="<?= htmlspecialchars($settings['stat_item_2_label']) ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="stat_item_3_number" class="form-label fw-medium">Statistic 3 Number</label>
                                    <input type="text" class="form-control shadow-sm" id="stat_item_3_number" name="stat_item_3_number" 
                                           value="<?= htmlspecialchars($settings['stat_item_3_number']) ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="stat_item_3_label" class="form-label fw-medium">Statistic 3 Label</label>
                                    <input type="text" class="form-control shadow-sm" id="stat_item_3_label" name="stat_item_3_label" 
                                           value="<?= htmlspecialchars($settings['stat_item_3_label']) ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" name="update_footer" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Save Footer & Hero Settings
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- SEO Settings Tab -->
            <div class="tab-pane fade" id="seo" role="tabpanel" aria-labelledby="seo-tab">
                <form action="index.php?tab=settings" method="post">
                    <div class="settings-section mb-4">
                        <h5 class="settings-section-title border-start border-primary border-4 ps-2 mb-3">Search Engine Optimization</h5>
                        <p class="text-muted mb-4">Configure metadata for better search engine visibility.</p>
                        
                        <div class="mb-3">
                            <label for="meta_title" class="form-label fw-medium">Meta Title</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text bg-light"><i class="bi bi-type"></i></span>
                                <input type="text" class="form-control shadow-sm" id="meta_title" name="meta_title" 
                                       value="<?= htmlspecialchars($settings['meta_title']) ?>">
                            </div>
                            <div class="form-text">The title tag that appears in search engine results (50-60 characters recommended).</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="meta_description" class="form-label fw-medium">Meta Description</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text bg-light"><i class="bi bi-file-text"></i></span>
                                <textarea class="form-control shadow-sm" id="meta_description" name="meta_description" rows="3"><?= htmlspecialchars($settings['meta_description']) ?></textarea>
                            </div>
                            <div class="form-text">The description that appears in search engine results (150-160 characters recommended).</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="meta_keywords" class="form-label fw-medium">Meta Keywords</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text bg-light"><i class="bi bi-tags"></i></span>
                                <input type="text" class="form-control shadow-sm" id="meta_keywords" name="meta_keywords" 
                                       value="<?= htmlspecialchars($settings['meta_keywords']) ?>">
                            </div>
                            <div class="form-text">Comma-separated keywords related to your website.</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="meta_author" class="form-label fw-medium">Meta Author</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control shadow-sm" id="meta_author" name="meta_author" 
                                       value="<?= htmlspecialchars($settings['meta_author']) ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" name="update_seo" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Save SEO Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if ($debugMode): ?>
<div class="alert alert-info mt-3">
    <h5><i class="bi bi-bug me-2"></i>Debug Mode Active</h5>
    <p>Debug tools are enabled to help troubleshoot tab issues.</p>
    <button id="debugFixTabsBtn" class="btn btn-sm btn-outline-primary">Fix Tabs</button>
    <button id="debugLogTabStructureBtn" class="btn btn-sm btn-outline-secondary ms-2">Log Tab Structure</button>
</div>
<?php endif; ?>

<script>
// Initialize tabs with direct tab handling instead of relying on Bootstrap's tab functionality
document.addEventListener('DOMContentLoaded', function() {
    // Get all tab links
    const tabLinks = document.querySelectorAll('#settingsTabs .nav-link');
    
    // Function to activate a tab
    function activateTab(tabLink) {
        // Deactivate all tabs
        tabLinks.forEach(link => {
            link.classList.remove('active');
            link.setAttribute('aria-selected', 'false');
        });
        
        // Deactivate all panes
        document.querySelectorAll('.tab-pane').forEach(pane => {
            pane.classList.remove('show', 'active');
        });
        
        // Activate the clicked tab
        tabLink.classList.add('active');
        tabLink.setAttribute('aria-selected', 'true');
        
        // Get the target pane and activate it
        const target = tabLink.getAttribute('href');
        const targetPane = document.querySelector(target);
        if (targetPane) {
            targetPane.classList.add('show', 'active');
        }
    }
    
    // Add click handlers to all tabs
    tabLinks.forEach(tabLink => {
        tabLink.addEventListener('click', function(e) {
            e.preventDefault();
            activateTab(this);
        });
    });
    
    // Set up Holiday API test button
    const testApiBtn = document.getElementById('testHolidayApiBtn');
    if (testApiBtn) {
        testApiBtn.addEventListener('click', async function() {
            const apiKey = document.getElementById('holiday_api_key').value;
            if (!apiKey) {
                document.getElementById('apiTestResult').innerHTML = '<div class="alert alert-warning"><i class="bi bi-exclamation-triangle-fill me-2"></i>Please enter an API key first</div>';
                return;
            }
            
            const resultDiv = document.getElementById('apiTestResult');
            resultDiv.innerHTML = '<div class="alert alert-info"><i class="bi bi-arrow-clockwise spin me-2"></i>Testing API connection...</div>';
            
            try {
                // Simple test of the API
                const response = await fetch(`../admin/holidays_sync.php?test=1&key=${encodeURIComponent(apiKey)}`, {
                    method: 'GET'
                });
                
                const data = await response.json();
                
                if (data.success) {
                    resultDiv.innerHTML = '<div class="alert alert-success"><i class="bi bi-check-circle-fill me-2"></i>API connection successful! ' + data.message + '</div>';
                } else {
                    resultDiv.innerHTML = '<div class="alert alert-danger"><i class="bi bi-x-circle-fill me-2"></i>API connection failed: ' + data.message + '</div>';
                }
            } catch (error) {
                resultDiv.innerHTML = '<div class="alert alert-danger mt-3"><i class="bi bi-x-circle-fill me-2"></i>Error testing connection: ' + error.message + '</div>';
            }
        });
    }
    
    // Set up debug buttons if in debug mode
    if (document.getElementById('debugFixTabsBtn')) {
        document.getElementById('debugFixTabsBtn').addEventListener('click', function() {
            console.log('Manual tab fix triggered');
            // Get the currently active tab or default to first tab
            const activeTabLink = document.querySelector('#settingsTabs .nav-link.active') || 
                               document.querySelector('#settingsTabs .nav-link');
            if (activeTabLink) {
                activateTab(activeTabLink);
                console.log('Activated tab:', activeTabLink.id);
            }
        });
    }
    
    if (document.getElementById('debugLogTabStructureBtn')) {
        document.getElementById('debugLogTabStructureBtn').addEventListener('click', function() {
            console.group('Tab Structure Debug');
            
            console.log('Tabs container:', document.getElementById('settingsTabs'));
            
            const tabs = document.querySelectorAll('#settingsTabs .nav-link');
            console.log(`Found ${tabs.length} tabs`);
            
            tabs.forEach(tab => {
                console.log(`Tab ${tab.id}:`, {
                    'text': tab.textContent.trim(),
                    'href': tab.getAttribute('href'),
                    'isActive': tab.classList.contains('active')
                });
                
                const targetId = tab.getAttribute('href');
                const targetPane = document.querySelector(targetId);
                
                console.log(`  Target pane ${targetId}:`, targetPane ? {
                    'exists': !!targetPane,
                    'isActive': targetPane.classList.contains('active'),
                    'isShown': targetPane.classList.contains('show')
                } : 'NOT FOUND');
            });
            
            console.groupEnd();
        });
    }
    
    // Test audio stream connection function
    function testStreamConnection(url) {
        return new Promise((resolve, reject) => {
            const audio = new Audio();
            audio.src = url;
            
            // Set a timeout in case the stream doesn't respond
            const timeout = setTimeout(() => {
                audio.pause();
                reject(new Error("Stream connection timed out"));
            }, 10000);
            
            audio.addEventListener('canplay', () => {
                clearTimeout(timeout);
                // Check if audio is actually playing
                if (!audio.paused) {
                    resolve("Stream connected successfully");
                } else {
                    reject(new Error("Stream loaded but not playing"));
                }
                audio.pause();
            });
            
            audio.addEventListener('error', () => {
                clearTimeout(timeout);
                reject(new Error(`Error loading stream: ${audio.error?.message || 'Unknown error'}`));
                audio.pause();
            });
            
            // Try to play
            audio.play().catch(error => {
                clearTimeout(timeout);
                reject(new Error(`Error playing stream: ${error.message}`));
                audio.pause();
            });
        });
    }
});
</script>
