<?php
// Process settings form submissions
session_start();
require_once('../config/db.php');

// Prevent direct access if not coming from settings form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: settings.php');
    exit();
}

$settings_type = $_POST['settings_type'] ?? '';

// Function to save settings to database
function save_settings($pdo, $settings) {
    try {
        foreach ($settings as $key => $value) {
            // Skip settings_type
            if ($key === 'settings_type') continue;
            
            $stmt = $pdo->prepare("INSERT INTO system_settings (setting_key, setting_value) 
                                  VALUES (?, ?) 
                                  ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->execute([$key, $value, $value]);
        }
        return true;
    } catch (PDOException $e) {
        $_SESSION['error'] = "Database error: " . $e->getMessage();
        return false;
    }
}

// Process based on settings type
switch ($settings_type) {
    case 'general':
        if (save_settings($pdo, $_POST)) {
            $_SESSION['message'] = "General settings updated successfully!";
        }
        break;
        
    case 'social':
        if (save_settings($pdo, $_POST)) {
            $_SESSION['message'] = "Social media settings updated successfully!";
        }
        break;
        
    case 'stream':
        $stream_autoplay = isset($_POST['stream_autoplay']) ? '1' : '0';
        $_POST['stream_autoplay'] = $stream_autoplay;
        
        if (save_settings($pdo, $_POST)) {
            $_SESSION['message'] = "Radio stream settings updated successfully!";
        }
        break;
        
    case 'api':
        if (save_settings($pdo, $_POST)) {
            $_SESSION['message'] = "API settings updated successfully!";
        }
        break;
        
    case 'footer':
        // Process quick links
        if (isset($_POST['link_text']) && isset($_POST['link_url'])) {
            $links = [];
            for ($i = 0; $i < count($_POST['link_text']); $i++) {
                if (!empty($_POST['link_text'][$i]) && !empty($_POST['link_url'][$i])) {
                    $links[] = [
                        'text' => $_POST['link_text'][$i],
                        'url' => $_POST['link_url'][$i]
                    ];
                }
            }
            $_POST['footer_quick_links'] = json_encode($links);
        }
        
        // Replace {year} with current year in copyright
        $_POST['footer_copyright'] = str_replace('{year}', date('Y'), $_POST['footer_copyright']);
        
        if (save_settings($pdo, $_POST)) {
            $_SESSION['message'] = "Footer settings updated successfully!";
        }
        break;
        
    case 'seo':
        if (save_settings($pdo, $_POST)) {
            $_SESSION['message'] = "SEO settings updated successfully!";
        }
        break;
        
    default:
        $_SESSION['error'] = "Invalid settings type.";
        break;
}

// Redirect back to settings page
header('Location: settings.php');
exit();
