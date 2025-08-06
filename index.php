<?php
/**
 * K5 News Radio Website
 * 
 * This file contains the main front-end code for the K5 News Radio website.
 * All date and time operations use the Asia/Manila timezone.
 * 
 * @version 1.0
 * @date July 9, 2025
 */

// Set default timezone for all date/time functions
date_default_timezone_set('Asia/Manila');

// Check if debug mode is enabled
$debug = isset($_GET['debug']) && $_GET['debug'] == '1';
$debugOutput = [];

if ($debug) {
    $debugOutput[] = "DEBUG MODE ENABLED";
    $debugOutput[] = "Loading database configuration...";
}

require_once 'config/db.php';

if ($debug) {
    $debugOutput[] = "Database config loaded. Host: $host, DB: $dbname, User: $username";
    $debugOutput[] = "Fetching settings from system_settings table...";
}

// Fetch site settings
try {
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM system_settings");
    $settingsArr = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    
    if ($debug) {
        $debugOutput[] = "Found " . count($settingsArr) . " settings in database";
    }
} catch (PDOException $e) {
    if ($debug) {
        $debugOutput[] = "ERROR: Could not fetch settings: " . $e->getMessage();
    }
    $settingsArr = [];
}

// Create a settings array with default fallbacks
$settings = [
    // General settings
    'site_name' => $settingsArr['site_name'] ?? 'K5 News Radio',
    'site_description' => $settingsArr['site_description'] ?? 'Your Source for News and Information',
    'contact_email' => $settingsArr['contact_email'] ?? 'info@k5newsradio.com',
    'station_phone' => $settingsArr['station_phone'] ?? '(047) 224-5678',
    'station_address' => $settingsArr['station_address'] ?? '123 Rizal Avenue, Olongapo City',
    
    // Social media
    'facebook_url' => $settingsArr['facebook_url'] ?? '',
    'twitter_url' => $settingsArr['twitter_url'] ?? '',
    'instagram_url' => $settingsArr['instagram_url'] ?? '',
    'youtube_url' => $settingsArr['youtube_url'] ?? '',
    'tiktok_url' => $settingsArr['tiktok_url'] ?? '',
    
    // Station name
    'radio_station_name' => $settingsArr['radio_station_name'] ?? 'K5 News Radio 88.7 FM',
    
    // Hero section content
    'hero_heading' => $settingsArr['hero_heading'] ?? 'ANG KAMPEON NA ISTASYON!',
    'hero_description' => $settingsArr['hero_description'] ?? '88.7 K5 NEWS FM OLONGAPO is one of the new and fastest growing broadcasting networks in the country today, with more than 56 radio stations nationwide located in different parts of the country. We have just conquered and hit the airwaves of Olongapo City at 88.7 MHZ on your FM radio dial with a wider and stronger signal that covers the whole of Subic Bay Freeport Zone (which covers Olongapo City, Subic, Morong and Hermosa) and can reach other towns of the provinces of Zambales and Bataan including portions of Pampanga.',
    'hero_cta_text' => $settingsArr['hero_cta_text'] ?? 'Listen Now',
    'hero_badge_text' => $settingsArr['hero_badge_text'] ?? '',
    
    // Footer
    'footer_copyright' => $settingsArr['footer_copyright'] ?? '© ' . date('Y') . ' K5 News FM 88.7 Olongapo. All Rights Reserved.',
    'privacy_policy_url' => $settingsArr['privacy_policy_url'] ?? '#',
    'terms_url' => $settingsArr['terms_url'] ?? '#',
    'advertise_url' => $settingsArr['advertise_url'] ?? '#',
    
    // Contact form settings
    'contact_form_email' => $settingsArr['contact_form_email'] ?? 'contact@k5newsradio.com',
    'news_tip_email' => $settingsArr['news_tip_email'] ?? 'news@k5newsradio.com',
    'advertising_email' => $settingsArr['advertising_email'] ?? 'ads@k5newsradio.com',
    
    // Meta tags
    'meta_description' => $settingsArr['meta_description'] ?? 'K5 News Radio 88.7 FM - Your trusted source for breaking news, local updates, and community coverage in Olongapo. Listen live 24/7.',
    'meta_keywords' => $settingsArr['meta_keywords'] ?? 'K5 News Radio, 88.7 FM, Olongapo news, breaking news, local radio, Philippines news, live radio',
    'meta_author' => $settingsArr['meta_author'] ?? 'K5 News Radio',
    'meta_title' => $settingsArr['meta_title'] ?? 'K5 News Radio 88.7 FM - Breaking News & Local Coverage | Olongapo'
];

// Fetch latest news articles (limited to 5 for the homepage)
$stmt = $pdo->prepare("SELECT a.*, GROUP_CONCAT(t.name) AS tags FROM articles a LEFT JOIN article_tags at ON a.id = at.article_id LEFT JOIN tags t ON at.tag_id = t.id GROUP BY a.id ORDER BY a.created_at DESC LIMIT 5");
$stmt->execute();
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch live updates
$stmt = $pdo->query("SELECT * FROM live_updates ORDER BY created_at DESC LIMIT 5");
$liveUpdates = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch tags
$stmt = $pdo->query("SELECT * FROM tags ORDER BY name ASC");
$tags = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch radio station members for About section
$stmt = $pdo->query("SELECT * FROM station_members ORDER BY id ASC");
$members = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch program schedule, ordered by start time
$stmt = $pdo->query("SELECT * FROM program_schedule ORDER BY STR_TO_DATE(SUBSTRING_INDEX(time_slot, ' - ', 1), '%l:%i %p')");
$schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Group programs by name and time slot to aggregate days
$groupedPrograms = [];
// Create a map of programs to member details for easy lookup
$memberProgramMap = [];
foreach ($members as $member) {
    if (!empty($member['program'])) {
        // Allow for multiple hosts per program
        $memberProgramMap[$member['program']][] = $member;
    }
}

foreach ($schedules as $schedule) {
    $key = $schedule['program_name'] . '|' . $schedule['time_slot'];
    if (!isset($groupedPrograms[$key])) {
        $programName = $schedule['program_name'];
        $programMembers = isset($memberProgramMap[$programName]) ? $memberProgramMap[$programName] : [];
        
        // Aggregate anchors and get the first image_url found
        $anchors = [];
        $imageUrl = '';
        foreach ($programMembers as $pMember) {
            $anchors[] = $pMember['name'];
            if (empty($imageUrl) && !empty($pMember['image_url'])) {
                $imageUrl = $pMember['image_url'];
            }
        }

        $groupedPrograms[$key] = [
            'program_name' => $programName,
            'time_slot'    => $schedule['time_slot'],
            'anchor'       => !empty($anchors) ? implode(' & ', $anchors) : '',
            'description'  => $schedule['description'] ?? 'Tune in for the latest updates.',
            'image_path'   => $schedule['image_path'] ?? '',  // Get the program's image path from schedule
            'image_url'    => $imageUrl,                      // Keep member image as fallback
            'days'         => [],
        ];
    }
    $groupedPrograms[$key]['days'][] = $schedule['day_of_week'];
}

// Function to check if a program is currently live
function isProgramLive($time_slot, $days) {
    // Timezone is already set globally
    $now = new DateTime();
    $currentDay = $now->format('l');
    $currentTime = $now->format('H:i');

    if (!in_array($currentDay, $days)) {
        return false;
    }

    list($start, $end) = explode(' - ', $time_slot);
    try {
        $startTime = (new DateTime($start))->format('H:i');
        $endTime = (new DateTime($end))->format('H:i');
        if ($endTime < $startTime) { // Overnight
            return ($currentTime >= $startTime || $currentTime < $endTime);
        }
        return ($currentTime >= $startTime && $currentTime < $endTime);
    } catch (Exception $e) {
        return false;
    }
}

// Function to format day ranges
function formatDayRange($days) {
    $dayOrder = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    $dayAbbr = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

    // Sort days according to week order
    usort($days, function($a, $b) use ($dayOrder) {
        return array_search($a, $dayOrder) - array_search($b, $dayOrder);
    });

    // Convert to abbreviations
    $abbrDays = array_map(function($day) use ($dayOrder, $dayAbbr) {
        return $dayAbbr[array_search($day, $dayOrder)];
    }, $days);

    // Create ranges
    if (count($abbrDays) == 1) {
        return $abbrDays[0];
    } elseif (count($abbrDays) == 7) {
        return 'Daily';
    } elseif (array_slice($abbrDays, 0, 5) == ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'] && count($abbrDays) == 5) {
        return 'Mon-Fri';
    } elseif (array_slice($abbrDays, 5, 2) == ['Sat', 'Sun'] && count($abbrDays) == 2) {
        return 'Sat-Sun';
    } else {
        // Check for consecutive ranges
        $ranges = [];
        $start = 0;
        for ($i = 1; $i <= count($abbrDays); $i++) {
            if ($i == count($abbrDays) || array_search($abbrDays[$i], $dayAbbr) != array_search($abbrDays[$i-1], $dayAbbr) + 1) {
                if ($i - $start > 2) {
                    $ranges[] = $abbrDays[$start] . '-' . $abbrDays[$i-1];
                } elseif ($i - $start == 2) {
                    $ranges[] = $abbrDays[$start] . ', ' . $abbrDays[$i-1];
                } else {
                    $ranges[] = $abbrDays[$start];
                }
                $start = $i;
            }
        }
        return implode(', ', $ranges);
    }
}

// --- Weather API (Open-Meteo) ---
$weather = null;
$weatherError = null;
$forecast = [];
$city = 'Olongapo City';

// Olongapo City coordinates
$latitude = 14.8292;
$longitude = 120.2828;

// Fetch current weather and 5-day forecast
$weatherUrl = "https://api.open-meteo.com/v1/forecast?latitude=$latitude&longitude=$longitude"
    . "&current_weather=true"
    . "&hourly=temperature_2m,weathercode,relative_humidity_2m,pressure_msl,visibility,apparent_temperature,windspeed_10m"
    . "&daily=temperature_2m_max,temperature_2m_min,weathercode,sunrise,sunset"
    . "&timezone=Asia/Manila";

// Create a context for file_get_contents with timeout
$context = stream_context_create([
    'http' => [
        'timeout' => 10, // 10 seconds timeout
        'user_agent' => 'Mozilla/5.0 (compatible; Weather App)',
        'method' => 'GET'
    ]
]);

$weatherResponse = @file_get_contents($weatherUrl, false, $context);

if ($weatherResponse !== false) {
    $weatherData = json_decode($weatherResponse, true);

    if ($weatherData && isset($weatherData['current_weather'])) {
        $weather = [
            'temp' => $weatherData['current_weather']['temperature'],
            'windspeed' => $weatherData['current_weather']['windspeed'],
            'weathercode' => $weatherData['current_weather']['weathercode'],
            'time' => $weatherData['current_weather']['time']
        ];

        // Build forecast array
        $forecast = [];
        if (isset($weatherData['daily']['time']) && is_array($weatherData['daily']['time'])) {
            for ($i = 0; $i < min(5, count($weatherData['daily']['time'])); $i++) {
                $forecast[] = [
                    'date' => $weatherData['daily']['time'][$i] ?? '',
                    'max' => $weatherData['daily']['temperature_2m_max'][$i] ?? 'N/A',
                    'min' => $weatherData['daily']['temperature_2m_min'][$i] ?? 'N/A',
                    'weathercode' => $weatherData['daily']['weathercode'][$i] ?? 0,
                    'sunrise' => $weatherData['daily']['sunrise'][$i] ?? '',
                    'sunset' => $weatherData['daily']['sunset'][$i] ?? '',
                ];
            }
        }

        // Get extra details for current hour
        $hourlyIndex = null;
        if (isset($weatherData['hourly']['time']) && is_array($weatherData['hourly']['time'])) {
            $hourlyIndex = array_search($weather['time'], $weatherData['hourly']['time']);
        }

        $weather['humidity'] = ($hourlyIndex !== false && $hourlyIndex !== null && isset($weatherData['hourly']['relative_humidity_2m'][$hourlyIndex]))
            ? $weatherData['hourly']['relative_humidity_2m'][$hourlyIndex] : 'N/A';
        $weather['pressure'] = ($hourlyIndex !== false && $hourlyIndex !== null && isset($weatherData['hourly']['pressure_msl'][$hourlyIndex]))
            ? $weatherData['hourly']['pressure_msl'][$hourlyIndex] : 'N/A';
        $weather['visibility'] = ($hourlyIndex !== false && $hourlyIndex !== null && isset($weatherData['hourly']['visibility'][$hourlyIndex]))
            ? $weatherData['hourly']['visibility'][$hourlyIndex] : 'N/A';

    } else {
        $weatherError = "Weather data format not recognized.";
        // For debugging - you can remove this in production
        if ($weatherData && isset($weatherData['error'])) {
            $weatherError .= " API Error: " . $weatherData['reason'];
        }
    }
} else {
    $weatherError = "Could not fetch weather data. Please check your internet connection.";
    // Check if it's a network issue
    if (!function_exists('file_get_contents')) {
        $weatherError = "file_get_contents function is not available.";
    } elseif (!ini_get('allow_url_fopen')) {
        $weatherError = "URL fopen is disabled. Please enable allow_url_fopen in PHP settings.";
    }
}

// Weather code to emoji and description
function weather_icon($code) {
    // Open-Meteo weather codes: https://open-meteo.com/en/docs
    $map = [
        0 => ['☀️', 'Clear sky'],
        1 => ['⛅', 'Mainly clear'],
        2 => ['⛅', 'Partly cloudy'],
        3 => ['☁️', 'Overcast'],
        45 => ['🌫️', 'Fog'],
        48 => ['🌫️', 'Depositing rime fog'],
        51 => ['🌦️', 'Light drizzle'],
        53 => ['🌦️', 'Drizzle'],
        55 => ['🌦️', 'Dense drizzle'],
        56 => ['🌧️', 'Freezing drizzle'],
        57 => ['🌧️', 'Freezing drizzle'],
        61 => ['🌦️', 'Slight rain'],
        63 => ['🌧️', 'Rain'],
        65 => ['🌧️', 'Heavy rain'],
        66 => ['🌧️', 'Freezing rain'],
        67 => ['🌧️', 'Freezing rain'],
        71 => ['🌨️', 'Slight snow'],
        73 => ['🌨️', 'Snow'],
        75 => ['🌨️', 'Heavy snow'],
        77 => ['🌨️', 'Snow grains'],
        80 => ['🌧️', 'Rain showers'],
        81 => ['🌧️', 'Rain showers'],
        82 => ['🌧️', 'Violent rain showers'],
        85 => ['🌨️', 'Snow showers'],
        86 => ['🌨️', 'Heavy snow showers'],
        95 => ['⛈️', 'Thunderstorm'],
        96 => ['⛈️', 'Thunderstorm with hail'],
        99 => ['⛈️', 'Thunderstorm with hail'],
    ];
    return $map[$code] ?? ['❓', 'Unknown'];
}

// Traffic tip fallback
$trafficTip = "Drive safely and follow local traffic rules in Olongapo City.";

// Fetch featured media (admin can add links to this table: featured_media)
$stmt = $pdo->query("SELECT * FROM featured_media ORDER BY id DESC LIMIT 6");
$featuredMedia = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch radio station members for About section
$stmt = $pdo->query("SELECT * FROM station_members ORDER BY id ASC");
$members = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch upcoming events
$stmt = $pdo->query("SELECT * FROM events WHERE event_date >= CURDATE() AND status IN ('upcoming', 'ongoing') ORDER BY event_date ASC, event_time ASC LIMIT 6");
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch current month's Philippine holidays
$now = new DateTime();
$currentMonth = $now->format('m');
$currentYear = $now->format('Y');
$stmt = $pdo->prepare("SELECT * FROM philippine_holidays WHERE MONTH(date) = ? AND YEAR(date) = ? ORDER BY date ASC");
$stmt->execute([$currentMonth, $currentYear]);
$holidays = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($settings['meta_description'] ?? $settings['site_description'] ?? 'K5 News Radio 88.7 FM - Your trusted source for breaking news, local updates, and community coverage in Olongapo. Listen live 24/7.'); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($settings['meta_keywords'] ?? 'K5 News Radio, 88.7 FM, Olongapo news, breaking news, local radio, Philippines news, live radio'); ?>">
    <meta name="author" content="<?php echo htmlspecialchars($settings['meta_author'] ?? $settings['site_name'] ?? 'K5 News Radio'); ?>">

    <title><?php echo htmlspecialchars($settings['meta_title'] ?? $settings['site_name'] . ' - ' . $settings['site_description'] ?? 'K5 News Radio 88.7 FM - Breaking News & Local Coverage | Olongapo'); ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Roboto+Slab:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="css/k5-news-radio.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="css/k5-news-radio.css" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/K5 LOGO K5 LANG.png">
    
    <style>
        /* Navbar brand text responsive styling */
        .navbar-brand {
            display: flex !important;
            align-items: center;
            flex-wrap: nowrap;
        }
        
        .brand-text {
            display: flex;
            flex-direction: column;
            margin-left: 10px;
            line-height: 1.2;
        }
        
        .brand-name {
            font-weight: bold;
            font-size: 1.1rem;
            color: #fff;
            white-space: nowrap;
        }
        
        .brand-tagline {
            font-size: 0.75rem;
            color: #dee2e6;
            white-space: nowrap;
        }
        
        /* Responsive adjustments for mobile */
        @media (max-width: 767px) {
            .navbar-brand {
                flex: 1;
                max-width: calc(100% - 50px); /* Leave space for toggler button */
            }
            
            .brand-text {
                margin-left: 8px;
            }
            
            .brand-name {
                font-size: 0.95rem;
                line-height: 1.1;
            }
            
            .brand-tagline {
                font-size: 0.65rem;
                line-height: 1.1;
                color: #adb5bd;
            }
            
            .navbar-brand img {
                height: 40px !important; /* Slightly smaller logo on mobile */
            }
        }
        
        /* Extra small screens */
        @media (max-width: 480px) {
            .brand-name {
                font-size: 0.85rem;
            }
            
            .brand-tagline {
                font-size: 0.6rem;
            }
            
            .navbar-brand img {
                height: 35px !important;
            }
        }
        
        /* Typewriter font styling for articles */
        .articles-section .typewriter-title {
            font-family: 'Courier New', 'Lucida Console', 'Monaco', 'Consolas', monospace !important;
            letter-spacing: 0.5px;
            font-weight: 700; /* Increased from 600 to 700 for better readability */
        }
        
        .articles-section .typewriter-content {
            font-family: 'Courier New', 'Lucida Console', 'Monaco', 'Consolas', monospace !important;
            letter-spacing: 0.3px;
            line-height: 1.8;
            font-weight: 600; /* Added font-weight for better readability */
        }
        
        .articles-section .typewriter-date {
            font-family: 'Courier New', 'Lucida Console', 'Monaco', 'Consolas', monospace !important;
            letter-spacing: 0.2px;
            font-weight: 500; /* Added font-weight for better readability */
        }
        
        /* Hero Section Social Media Links */
        .social-links-hero .social-link {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .social-links-hero .facebook {
            background: #1877f2;
        }
        
        .social-links-hero .twitter {
            background: #1da1f2;
        }
        
        .social-links-hero .instagram {
            background: #e4405f;
        }
        
        .social-links-hero .youtube {
            background: #ff0000;
        }
        
        .social-links-hero .tiktok {
            background: #000000;
        }
        
        .social-links-hero .social-link:hover {
            transform: translateY(-3px) scale(1.1);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        
        /* Custom height class to reduce space between navbar and content */
        .min-vh-90 {
            min-height: 90vh;
            padding-top: 2rem;
        }
        
        /* Adjust hero section padding */
        .hero-section {
            padding-top: 1rem;
        }
        
        /* Enhanced Featured Carousel Styles - Full Height Version */
        .sponsors-section {
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 58, 138, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .sponsors-carousel-container {
            position: relative;
            background-color: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 24px;
        }
        
        .sponsor-slide {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .sponsor-card-carousel {
            position: relative;
            z-index: 1;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .sponsor-image {
            filter: drop-shadow(0 10px 15px rgba(0, 0, 0, 0.1));
            transition: all 0.5s ease;
            transform: translateY(0) scale(1);
        }
        
        .sponsor-image:hover {
            filter: drop-shadow(0 20px 25px rgba(0, 0, 0, 0.2));
            transform: translateY(-10px) scale(1.05);
        }
        
        /* Carousel Controls */
        .carousel-control {
            cursor: pointer;
            opacity: 0.8;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        .carousel-control:hover {
            opacity: 1;
            transform: translateY(-50%) scale(1.1);
        }
        
        .carousel-control i {
            font-size: 1.5rem;
        }
        
        .carousel-indicators {
            position: relative;
            z-index: 10;
        }
        
        .carousel-indicators .indicator {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .carousel-indicators .indicator.active {
            transform: scale(1.2);
            background: rgba(30, 58, 138, 1) !important;
            width: 14px !important;
            height: 14px !important;
        }
        
        /* Animation for full height sponsors section */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .sponsor-title {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        
        .sponsors-carousel-container {
            animation: fadeInUp 1s ease-out 0.2s forwards;
            opacity: 0;
            animation-fill-mode: both;
        }
        
        /* Responsive adjustments for full height carousel */
        @media (max-width: 767px) {
            .sponsors-section {
                min-height: calc(100vh - 56px) !important; /* Smaller navbar on mobile */
            }
            
            .sponsors-carousel-container {
                border-radius: 16px;
                max-width: 95% !important;
            }
            
            .sponsor-title {
                font-size: 1.5rem !important;
                margin-bottom: 1.5rem !important;
            }
            
            .sponsor-card-carousel {
                height: min(50vh, 350px) !important;
                padding: 15px !important;
            }
            
            .sponsor-image {
                max-height: calc(min(50vh, 350px) - 50px) !important;
                max-width: 95% !important;
            }
            
            .carousel-control {
                width: 40px !important;
                height: 40px !important;
                display: flex !important; /* Always show controls on mobile */
            }
            
            .carousel-control i {
                font-size: 1.2rem !important;
            }
            
            .carousel-control.prev {
                left: 10px !important;
            }
            
            .carousel-control.next {
                right: 10px !important;
            }
            
            .carousel-indicators {
                margin: 0.5rem 0 !important;
            }
            
            .carousel-indicators .indicator {
                width: 10px !important;
                height: 10px !important;
            }
        }
        
        @media (min-width: 768px) and (max-width: 991px) {
            .sponsor-card-carousel {
                height: min(55vh, 400px) !important;
                padding: 20px !important;
            }
            
            .sponsor-image {
                max-height: calc(min(55vh, 400px) - 60px) !important;
                max-width: 90% !important;
            }
            
            .carousel-control {
                width: 45px !important;
                height: 45px !important;
            }
        }
    </style>
</head>

<body>


    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#home">
                <img src="assets/K5 LOGO OLONGAPO.png" alt="<?php echo htmlspecialchars($settings['site_name']); ?>" height="50" class="me-2 flex-shrink-0">
                <div class="brand-text d-none d-sm-flex">
                    <span class="brand-name"><?php echo htmlspecialchars($settings['site_name']); ?></span>
                    <span class="brand-tagline"><?php echo htmlspecialchars($settings['site_description']); ?></span>
                </div>
                <div class="brand-text d-flex d-sm-none">
                    <span class="brand-name">K5 News FM 88.7</span>
                    <span class="brand-tagline">Olongapo</span>
                </div>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#articles">Articles</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#programs">Programs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#featured">Featured</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#community">Community</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#weather">Weather</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">K5 Team</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section" style="min-height: 90vh;">
        <div class="hero-background">
            <div class="hero-overlay"></div>
        </div>
        
        <div class="container">
            <div class="row align-items-center min-vh-90">
                <!-- Left side: Hero Content -->
                <div class="col-lg-7">
                    <div class="hero-content">

                        <h1 class="hero-title">
                            <?php
                            // Parse hero heading to maintain "Breaking News" styling
                            $heroHeading = $settings['hero_heading'];
                            $heroHeading = str_replace('Breaking News', '<span class="text-danger">Breaking News</span>', $heroHeading);
                            echo $heroHeading;
                            ?>
                        </h1>
                        
                        <p class="hero-description">
                            <?php echo htmlspecialchars($settings['hero_description']); ?>
                        </p>
                        
                        <div class="hero-cta mt-4 d-flex justify-content-center">
                            <a href="#articles" class="btn btn-danger btn-lg">
                                <i class="bi bi-newspaper me-2"></i> Latest News
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Right side: Live Video -->
                <div class="col-lg-5 d-flex justify-content-center">
                    <?php if (!empty($featuredMedia)): 
                        $heroMedia = reset($featuredMedia); // Get the first featured media item
                    ?>
                            <?php
                            // Direct YouTube embed with proper sizing
                            if (preg_match('/youtu\.be\/([^\?&]+)/', $heroMedia['url'], $yt) || preg_match('/youtube\.com.*v=([^\?&]+)/', $heroMedia['url'], $yt)) {
                                $ytId = $yt[1];
                                echo '<style>
                                    /* Responsive iframe styling */
                                    .hero-iframe {
                                        width: 100%;
                                        height: 315px;
                                        border-radius: 8px;
                                        border: none;
                                        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
                                    }
                                    
                                    /* Social row below iframe with clear separation */
                                    .social-row {
                                        display: flex;
                                        flex-direction: row;
                                        justify-content: center;
                                        align-items: center;
                                        flex-wrap: nowrap;
                                        gap: 20px;
                                        width: 100%;
                                        padding: 10px 0;
                                        margin-top: 20px;
                                        clear: both;
                                        float: none;
                                    }
                                    
                                    .social-row a {
                                        width: 40px;
                                        height: 40px;
                                        border-radius: 50%;
                                        display: inline-flex;
                                        align-items: center;
                                        justify-content: center;
                                        color: white;
                                        text-decoration: none;
                                        transition: transform 0.2s;
                                        margin: 0 10px;
                                    }
                                    
                                    .social-row a:hover {
                                        transform: translateY(-3px);
                                    }
                                    
                                    .social-link:hover {
                                        transform: scale(1.1) !important;
                                    }
                                    
                                    /* Responsive adjustments */
                                    @media (max-width: 1024px) {
                                        .hero-iframe {
                                            height: 280px;
                                        }
                                        .social-row a {
                                            width: 36px;
                                            height: 36px;
                                            font-size: 0.95rem;
                                            margin: 0 8px;
                                        }
                                    }
                                    
                                    @media (max-width: 425px) {
                                        .hero-iframe {
                                            height: 200px;
                                        }
                                        .social-row {
                                            margin-top: 15px;
                                            padding: 5px 0;
                                            gap: 10px;
                                        }
                                        .social-row a {
                                            width: 30px;
                                            height: 30px;
                                            font-size: 0.8rem;
                                            margin: 0 5px;
                                        }
                                    }
                                </style>
                                <iframe 
                                    class="hero-iframe"
                                    src="https://www.youtube.com/embed/live_stream?channel=UCkHb0VVKHmKx7Ff2OHUDt_w" 
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen>
                                </iframe>';
                                ?>
                                
                                <!-- Social Media Icons directly below iframe -->
                                <div class="social-row" style="width: 100%; display: flex; justify-content: center; margin-top: 20px; padding-top: 15px; border-top: 1px solid #eee;">
                                    <!-- Facebook -->
                                    <a href="https://facebook.com/k5newsradio" target="_blank" class="social-link facebook" style="background-color: #1877f2; width: 50px; height: 50px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: white; text-decoration: none; margin: 0 10px; transition: transform 0.2s; font-weight: bold; font-size: 18px;" title="Follow us on Facebook">
                                        <i class="bi bi-facebook"></i>
                                    </a>
                                    
                                    <!-- X (Twitter) -->
                                    <a href="https://twitter.com/k5newsradio" target="_blank" class="social-link twitter" style="background-color: #000000; width: 50px; height: 50px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: white; text-decoration: none; margin: 0 10px; transition: transform 0.2s; font-weight: bold; font-size: 18px;" title="Follow us on X">
                                        <i class="bi bi-twitter-x"></i>
                                    </a>
                                    
                                    <!-- Instagram -->
                                    <a href="https://instagram.com/k5newsradio" target="_blank" class="social-link instagram" style="background: linear-gradient(45deg, #405de6, #5851db, #833ab4, #c13584, #e1306c, #fd1d1d); width: 50px; height: 50px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: white; text-decoration: none; margin: 0 10px; transition: transform 0.2s; font-weight: bold; font-size: 18px;" title="Follow us on Instagram">
                                        <i class="bi bi-instagram"></i>
                                    </a>
                                    
                                    <!-- YouTube -->
                                    <a href="https://youtube.com/@k5newsradio" target="_blank" class="social-link youtube" style="background-color: #ff0000; width: 50px; height: 50px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: white; text-decoration: none; margin: 0 10px; transition: transform 0.2s; font-weight: bold; font-size: 18px;" title="Subscribe to our YouTube">
                                        <i class="bi bi-youtube"></i>
                                    </a>
                                    
                                    <!-- TikTok -->
                                    <a href="https://tiktok.com/@k5newsradio" target="_blank" class="social-link tiktok" style="background: linear-gradient(45deg, #25F4EE, #000000, #FE2C55); width: 50px; height: 50px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: white; text-decoration: none; margin: 0 10px; transition: transform 0.2s; font-weight: bold; font-size: 18px;" title="Follow us on TikTok">
                                        <i class="bi bi-tiktok"></i>
                                    </a>
                                </div>
                                <?php
                            }
                            // Facebook video - improved container sizing
                            elseif (strpos($heroMedia['url'], 'facebook.com') !== false || strpos($heroMedia['url'], 'fb.watch') !== false) {
                                // Check if this is already a full iframe/embed code
                                if (preg_match("/<iframe|<div class=\"fb-/", $heroMedia['url'])) {
                                    echo $heroMedia['url']; // Return the embed code as-is with no container
                                } else {
                                    // Fix Facebook URL function - replaced with simple handling to fix error
                                    $fbUrl = $heroMedia['url'];
                                    // Basic FB URL normalization (instead of using fixFacebookUrl)
                                    if (strpos($fbUrl, 'fb.watch') !== false) {
                                        // Keep FB watch URL as is - Facebook embed will handle it
                                    }
                                    
                                    echo '<div class="fb-video" data-href="' . htmlspecialchars($fbUrl) . '" 
                                             data-width="500" data-height="280" data-allowfullscreen="true" 
                                             data-autoplay="false" data-show-captions="true"></div>
                                          <div id="fb-root"></div>';
                                    
                                    // Add fallback message in case the embed doesn't load
                                    echo '<div class="fb-embed-fallback text-center mt-2 small">
                                            <a href="' . htmlspecialchars($fbUrl) . '" target="_blank" class="btn btn-sm btn-outline-danger mt-2">
                                                <i class="bi bi-facebook me-1"></i> Watch on Facebook
                                            </a>
                                            <p class="text-muted small mt-1">If the video doesn\'t appear, it may be private or region-restricted</p>
                                          </div>';
                                }
                            }
                            // TikTok embed - no container
                            elseif (strpos($heroMedia['url'], 'tiktok.com') !== false) {
                                echo '<blockquote class="tiktok-embed" cite="' . htmlspecialchars($heroMedia['url']) . '" data-video-id=""></blockquote>';
                            }
                            // Generic video link
                            else {
                                echo '<div class="text-center">
                                        <i class="bi bi-play-circle-fill text-danger"></i>
                                        <h4>' . htmlspecialchars($settings['site_name']) . ' Live</h4>
                                        <a href="' . htmlspecialchars($heroMedia['url']) . '" target="_blank" class="btn btn-danger">Watch Live</a>
                                      </div>';
                            }
                            ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Articles Section -->
    <section id="articles" class="articles-section py-5">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title">
                    <i class="bi bi-newspaper text-primary me-2"></i>
                    Latest Articles
                </h2>
                <p class="section-subtitle">Stay informed with our most recent news and updates</p>
            </div>
            
            <?php if (empty($articles)): ?>
                <div style="padding: 40px; text-align: center; color: #6b7280;">
                    <i class="bi bi-newspaper" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                    <p class="typewriter-content">No articles found.</p>
                </div>
            <?php else: ?>
                <?php foreach ($articles as $index => $article): ?>
                    <!-- Horizontal Rule -->
                    <hr style="height: 3px; background-color: #2c3e8e; border: none; margin: 30px 0;">
                    
                    <!-- Article Image -->
                    <div class="text-center mb-4">
                        <img src="<?php echo !empty($article['image_path']) && file_exists($article['image_path']) ? htmlspecialchars($article['image_path']) : 'assets/placeholder.png'; ?>" 
                             alt="<?php echo htmlspecialchars($article['title']); ?>"
                             class="img-fluid" style="max-width: 400px; height: auto; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                    </div>
                    
                    <!-- Article Title -->
                    <h2 class="text-center mb-3 typewriter-title" style="font-family: 'Courier New', 'Lucida Console', monospace; font-size: 24px; font-weight: 600; color: #333; letter-spacing: 0.5px;">
                        <?php echo htmlspecialchars($article['title']); ?>
                    </h2>
                    
                    <!-- Article Date -->
                    <div class="text-center mb-3">
                        <small class="text-muted typewriter-date">
                            <i class="bi bi-calendar me-1"></i>
                            <?php echo date('F j, Y', strtotime($article['created_at'])); ?>
                        </small>
                    </div>
                    
                    <!-- Article Content -->
                    <div class="text-center mb-4">
                        <p class="mx-auto typewriter-content" style="max-width: 700px; font-family: 'Courier New', 'Lucida Console', monospace; font-size: 16px; line-height: 1.8; color: #555; letter-spacing: 0.3px;">
                            <?php
                            $excerpt = strip_tags($article['content']);
                            echo htmlspecialchars(strlen($excerpt) > 200 ? substr($excerpt, 0, 200) . '...' : $excerpt);
                            ?>
                        </p>
                        
                        <!-- Read More Button -->
                        <a href="article.php?id=<?php echo $article['id']; ?>" class="btn btn-primary mt-2">
                            <i class="bi bi-arrow-right me-1"></i> Read More
                        </a>
                    </div>
                <?php endforeach; ?>
                
                <!-- Final Horizontal Rule -->
                <hr style="height: 3px; background-color: #2c3e8e; border: none; margin: 30px 0;">
            <?php endif; ?>
                <!-- View All Articles Link -->
                <div class="text-center mt-4 mb-5">
                    <a href="all-articles.php" class="btn btn-primary">
                        <i class="bi bi-newspaper me-2"></i>View All Articles
                    </a>
                </div>
            </div>
        </div>
    </section>
            
            <!-- Featured Carousel Section - Clean 80vh height -->
            <div class="row" id="featured">
                <div class="col-12 px-0">
                    <div class="sponsors-section d-flex flex-column justify-content-center" style="min-height: 80vh; background: linear-gradient(135deg, rgba(29, 78, 216, 0.04) 0%, rgba(30, 58, 138, 0.08) 100%); position: relative; overflow: hidden; margin-top: -1px;">
                        <div class="section-header text-center mb-4">
                            <h2 class="section-title">
                                <i class="bi bi-stars text-primary me-2"></i>
                                Featured Partners
                            </h2>
                            <p class="section-subtitle">Our valued media and business partners</p>
                        </div>
                        
                        <!-- Simplified carousel directly showing images -->
                        <div class="sponsors-carousel d-flex" id="sponsorsCarousel" style="transition: transform 0.5s cubic-bezier(0.215, 0.610, 0.355, 1.000); height: 65vh; position: relative;">
                            <!-- Slide 1 -->
                            <div class="sponsor-slide d-flex align-items-center justify-content-center" style="min-width: 100%; flex: 0 0 100%;">
                                <img src="assets/goldenk5.png" alt="Golden K5" class="sponsor-image img-fluid" style="max-height: 55vh; max-width: 90%; object-fit: contain; filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.15)); transition: transform 0.5s ease;" onmouseover="this.style.transform='scale(1.05)';" onmouseout="this.style.transform='scale(1)';">
                            </div>
                            <!-- Slide 2 -->
                            <div class="sponsor-slide d-flex align-items-center justify-content-center" style="min-width: 100%; flex: 0 0 100%;">
                                <img src="assets/dtx500.jpg" alt="DTX 500" class="sponsor-image img-fluid" style="max-height: 55vh; max-width: 90%; object-fit: contain; filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.15)); transition: transform 0.5s ease;" onmouseover="this.style.transform='scale(1.05)';" onmouseout="this.style.transform='scale(1)';">
                            </div>
                            <!-- Slide 3 -->
                            <div class="sponsor-slide d-flex align-items-center justify-content-center" style="min-width: 100%; flex: 0 0 100%;">
                                <img src="assets/dtxcoffee.jpg" alt="DTX Coffee Mix" class="sponsor-image img-fluid" style="max-height: 55vh; max-width: 90%; object-fit: contain; filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.15)); transition: transform 0.5s ease;" onmouseover="this.style.transform='scale(1.05)';" onmouseout="this.style.transform='scale(1)';">
                            </div>
                            <!-- Slide 4 -->
                            <div class="sponsor-slide d-flex align-items-center justify-content-center" style="min-width: 100%; flex: 0 0 100%;">
                                <img src="assets/mightyc.jpg" alt="Mighty C Vitamin" class="sponsor-image img-fluid" style="max-height: 55vh; max-width: 90%; object-fit: contain; filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.15)); transition: transform 0.5s ease;" onmouseover="this.style.transform='scale(1.05)';" onmouseout="this.style.transform='scale(1)';">
                            </div>
                        </div>
                        
                        <!-- Streamlined Carousel Controls -->
                        <button class="carousel-control prev d-flex" onclick="changeSlide(-1)" style="background: rgba(30, 58, 138, 0.8); position: absolute; left: 20px; top: 50%; transform: translateY(-50%); border: none; color: white; width: 45px; height: 45px; border-radius: 50%; align-items: center; justify-content: center; z-index: 10; box-shadow: 0 5px 15px rgba(0,0,0,0.15); opacity: 0.7; transition: all 0.3s ease;" onmouseover="this.style.opacity='1';" onmouseout="this.style.opacity='0.7';">
                            <i class="bi bi-chevron-left" style="font-size: 1.4rem;"></i>
                        </button>
                        <button class="carousel-control next d-flex" onclick="changeSlide(1)" style="background: rgba(30, 58, 138, 0.8); position: absolute; right: 20px; top: 50%; transform: translateY(-50%); border: none; color: white; width: 45px; height: 45px; border-radius: 50%; align-items: center; justify-content: center; z-index: 10; box-shadow: 0 5px 15px rgba(0,0,0,0.15); opacity: 0.7; transition: all 0.3s ease;" onmouseover="this.style.opacity='1';" onmouseout="this.style.opacity='0.7';">
                            <i class="bi bi-chevron-right" style="font-size: 1.4rem;"></i>
                        </button>
                        
                        <!-- Simplified Indicators -->
                        <div class="carousel-indicators d-flex justify-content-center mt-2" style="gap: 10px; position: relative; z-index: 2;">
                            <button class="indicator active" onclick="currentSlide(1)" style="background: rgba(30, 58, 138, 0.5); border: none; width: 10px; height: 10px; border-radius: 50%; transition: all 0.3s ease; padding: 0;" onmouseover="this.style.transform='scale(1.2)';" onmouseout="if(!this.classList.contains('active')) this.style.transform='scale(1)'"></button>
                            <button class="indicator" onclick="currentSlide(2)" style="background: rgba(30, 58, 138, 0.5); border: none; width: 10px; height: 10px; border-radius: 50%; transition: all 0.3s ease; padding: 0;" onmouseover="this.style.transform='scale(1.2)';" onmouseout="if(!this.classList.contains('active')) this.style.transform='scale(1)'"></button>
                            <button class="indicator" onclick="currentSlide(3)" style="background: rgba(30, 58, 138, 0.5); border: none; width: 10px; height: 10px; border-radius: 50%; transition: all 0.3s ease; padding: 0;" onmouseover="this.style.transform='scale(1.2)';" onmouseout="if(!this.classList.contains('active')) this.style.transform='scale(1)'"></button>
                            <button class="indicator" onclick="currentSlide(4)" style="background: rgba(30, 58, 138, 0.5); border: none; width: 10px; height: 10px; border-radius: 50%; transition: all 0.3s ease; padding: 0;" onmouseover="this.style.transform='scale(1.2)';" onmouseout="if(!this.classList.contains('active')) this.style.transform='scale(1)'"></button>
                        </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section id="programs" class="programs-section py-4">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title">
                    <i class="bi bi-calendar3 text-primary me-2"></i>
                    Daily Programs
                </h2>
                <p class="section-subtitle">Meet our news anchors and discover their programs</p>
            </div>

            <div class="programs-grid">
                <?php if (empty($groupedPrograms)): ?>
                    <p class="text-center">Program schedule is not available at the moment. Please check back later.</p>
                <?php else: ?>
                    <?php foreach ($groupedPrograms as $program): ?>
                        <?php $isLive = isProgramLive($program['time_slot'], $program['days']); ?>
                        <div class="program-card <?php echo $isLive ? 'current-program' : ''; ?>">
                            <div class="program-card-header">
                                <div class="program-time">
                                    <i class="bi bi-clock"></i>
                                    <span><?php echo htmlspecialchars($program['time_slot']); ?></span>
                                </div>
                                <?php if ($isLive): ?>
                                    <div class="program-status live">
                                        <i class="bi bi-broadcast"></i>
                                        <span>LIVE NOW</span>
                                    </div>
                                <?php else: ?>
                                    <div class="program-status upcoming">
                                        <i class="bi bi-calendar-event"></i>
                                        <span><?php echo formatDayRange($program['days']); ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="program-thumbnail">
                                <?php 
                                // First try program's image_path if it exists and file exists
                                if (!empty($program['image_path']) && file_exists($program['image_path'])) {
                                    $imageSrc = htmlspecialchars($program['image_path']);
                                // Then try member's image_url if it exists and file exists
                                } elseif (!empty($program['image_url']) && file_exists($program['image_url'])) {
                                    $imageSrc = htmlspecialchars($program['image_url']);
                                // Finally, fall back to placeholder
                                } else {
                                    $imageSrc = 'assets/placeholder.png';
                                }
                                ?>
                                <img src="<?php echo $imageSrc; ?>" alt="<?php echo !empty($program['anchor']) ? htmlspecialchars($program['anchor']) : htmlspecialchars($program['program_name']); ?>">
                                <div class="program-overlay">
                                    <?php if (!empty($program['anchor'])): ?>
                                    <div class="anchor-names"><?php echo htmlspecialchars($program['anchor']); ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="program-content">
                                <h3><?php echo htmlspecialchars($program['program_name']); ?></h3>
                                <p class="program-description"><?php echo htmlspecialchars($program['description']); ?></p>
                                <!-- Tags can be dynamically generated if available -->
                                <div class="program-features">
                                    <span class="feature-tag">News</span>
                                    <span class="feature-tag">Local</span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Community Section -->
    <section id="community" class="community-section py-5 bg-light">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title">
                    <i class="bi bi-people text-success me-2"></i>
                    Community Hub
                </h2>
                <p class="section-subtitle">Connecting Olongapo through news, events, and stories</p>
            </div>

            <div class="row">
                <!-- Upcoming Events Column -->
                <div class="col-lg-7">
                    <div class="community-events">
                        <h3>Upcoming Events</h3>
                        <div class="events-grid">
                            <?php if (empty($events)): ?>
                                <p class="text-center">No upcoming events at the moment. Check back soon!</p>
                            <?php else: ?>
                                <?php foreach ($events as $event): ?>
                                    <div class="event-card">
                                        <div class="event-date">
                                            <?php $eventDate = new DateTime($event['event_date']); ?>
                                            <span class="month"><?php echo $eventDate->format('M'); ?></span>
                                            <span class="day"><?php echo $eventDate->format('d'); ?></span>
                                        </div>
                                        <div class="event-info">
                                            <h4><?php echo htmlspecialchars($event['title']); ?></h4>
                                            <p><?php echo htmlspecialchars(substr($event['description'], 0, 100)); ?>...</p>
                                            <div class="event-meta">
                                                <span><i class="bi bi-clock"></i> <?php echo (new DateTime($event['event_time']))->format('g:i A'); ?></span>
                                                <span><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($event['location']); ?></span>
                                            </div>
                                        </div>
                                        <div class="event-actions">
                                            <button class="btn btn-outline-primary btn-sm">Learn More</button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Live Updates Column -->
                <div class="col-lg-5">
                    <section id="live" class="ms-lg-4">
                        <h3 class="mb-4">Live Updates</h3>
                        <div class="live-updates card shadow">
                            <ul class="list-group list-group-flush">
                            <?php if (empty($liveUpdates)): ?>
                                <li class="list-group-item">No live updates available.</li>
                            <?php else: ?>
                                <?php foreach ($liveUpdates as $update): ?>
                                    <li class="list-group-item">
                                        <div class="d-flex w-100 justify-content-between">
                                            <p class="mb-1"><?php echo htmlspecialchars($update['message']); ?></p>
                                            <?php if (!empty($update['created_at'])): ?>
                                                <small class="text-muted"><?php echo (new DateTime($update['created_at']))->format('g:i A'); ?></small>
                                            <?php endif; ?>
                                        </div>
                                        <?php if (!empty($update['source'])): ?>
                                            <small class="d-block text-muted">Source: <?php echo htmlspecialchars($update['source']); ?></small>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            </ul>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </section>

    <!-- Weather Section -->
    <section id="weather" class="weather-section py-5">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="section-title">
                    <i class="bi bi-cloud-sun text-primary me-2"></i>Weather Update
                </h2>
                <p class="section-subtitle">Current conditions and forecast for Olongapo City</p>
            </div>

            <div class="row g-4">
                <!-- Current Conditions Card -->
                <div class="col-md-5">
                    <div class="card shadow h-100">
                        <div class="card-body p-4">
                            <h3 class="mb-4">Current Conditions</h3>
                            
                            <?php if ($weather): ?>
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="bi bi-brightness-high text-danger" style="font-size: 3rem;"></i>
                                    </div>
                                    <div>
                                        <h2 class="display-4 mb-0 fw-bold text-danger"><?php echo round($weather['temp']); ?></h2>
                                    </div>
                                    <div class="ms-2">
                                        <span class="fs-5"><?php echo weather_icon($weather['weathercode'])[1]; ?></span>
                                    </div>
                                </div>

                                <hr class="my-4">

                                <div class="row">
                                    <div class="col-6 mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="text-danger me-2">
                                                <i class="bi bi-droplet"></i>
                                            </div>
                                            <div>
                                                <div class="text-muted small">Humidity</div>
                                                <div class="fw-bold"><?php echo $weather['humidity']; ?>%</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="text-danger me-2">
                                                <i class="bi bi-wind"></i>
                                            </div>
                                            <div>
                                                <div class="text-muted small">Wind Speed</div>
                                                <div class="fw-bold"><?php echo $weather['windspeed']; ?> km/h</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="text-danger me-2">
                                                <i class="bi bi-thermometer-half"></i>
                                            </div>
                                            <div>
                                                <div class="text-muted small">Real Feel</div>
                                                <div class="fw-bold">
                                                    <?php 
                                                    $apparentTemp = ($hourlyIndex !== false && $hourlyIndex !== null && isset($weatherData['hourly']['apparent_temperature'][$hourlyIndex])) 
                                                        ? round($weatherData['hourly']['apparent_temperature'][$hourlyIndex]) : round($weather['temp']); 
                                                    echo $apparentTemp;
                                                    ?>°C
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="text-danger me-2">
                                                <i class="bi bi-umbrella"></i>
                                            </div>
                                            <div>
                                                <div class="text-muted small">Precipitation</div>
                                                <div class="fw-bold">0%</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-warning">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <?php echo htmlspecialchars($weatherError ?? 'Weather data unavailable'); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- 5-Day Forecast Card -->
                <div class="col-md-7">
                    <div class="card shadow h-100">
                        <div class="card-body p-4">
                            <h3 class="mb-4">5-Day Forecast</h3>
                            
                            <?php if (!empty($forecast)): ?>
                                <div class="row text-center">
                                    <?php 
                                    $daysOfWeek = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                                    foreach ($forecast as $index => $day): 
                                        if ($index >= 5) continue; // Only show 5 days
                                        $date = new DateTime($day['date']);
                                        $dayOfWeek = $daysOfWeek[$date->format('w')];
                                        // If today's forecast is included
                                        if ($index === 0 && $date->format('Y-m-d') === date('Y-m-d')) {
                                            $dayOfWeek = 'Today';
                                        }
                                        
                                        // Format the date as "Day Month"
                                        $formattedDate = $date->format('j M');

                                        // Determine background color based on temperature
                                        $maxTemp = round($day['max']);
                                        $bgColor = '';
                                        $textClass = '';
                                        
                                        if ($maxTemp >= 35) {
                                            $bgColor = 'bg-danger bg-opacity-10';
                                            $textClass = 'text-danger'; // Keep the red color
                                        } elseif ($maxTemp >= 30) {
                                            $bgColor = 'bg-warning bg-opacity-10';
                                            $textClass = ''; // Replace with inline style
                                        } elseif ($maxTemp >= 25) {
                                            $bgColor = 'bg-success bg-opacity-10';
                                            $textClass = ''; // Replace with inline style
                                        } elseif ($maxTemp < 20) {
                                            $bgColor = 'bg-info bg-opacity-10';
                                            $textClass = ''; // Replace with inline style
                                        }
                                        
                                        // Get the weather condition
                                        $weatherCode = $day['weathercode'];
                                        $weatherCondition = weather_icon($weatherCode)[1];
                                    ?>
                                        <div class="col px-1">
                                            <div class="forecast-day rounded border shadow-sm p-2 h-100 <?php echo $bgColor; ?>" 
                                                 style="transition: all 0.2s ease-in-out;">
                                                
                                                <div class="day-header border-bottom pb-1 mb-2">
                                                    <h5 class="mb-0 fw-bold <?php echo $index === 0 ? 'text-danger' : 'text-dark'; ?>">
                                                        <?php echo $dayOfWeek; ?>
                                                    </h5>
                                                    <p class="text-dark small mb-0"><?php echo $formattedDate; ?></p>
                                                </div>
                                                
                                                <div class="weather-icon my-2">
                                                    <?php
                                                    // Weather code to appropriate icon
                                                    if ($weatherCode == 0) { // Clear sky
                                                        echo '<i class="bi bi-sun-fill text-warning" style="font-size: 2.5rem; filter: drop-shadow(0 0 3px rgba(255,193,7,0.5));"></i>';
                                                    } elseif (in_array($weatherCode, [1, 2])) { // Partly cloudy
                                                        echo '<i class="bi bi-cloud-sun-fill text-secondary" style="font-size: 2.5rem; filter: drop-shadow(0 0 2px rgba(108,117,125,0.5));"></i>';
                                                    } elseif ($weatherCode == 3) { // Overcast
                                                        echo '<i class="bi bi-cloud-fill text-secondary" style="font-size: 2.5rem; filter: drop-shadow(0 0 2px rgba(108,117,125,0.5));"></i>';
                                                    } elseif (in_array($weatherCode, [45, 48])) { // Fog
                                                        echo '<i class="bi bi-cloud-fog-fill text-secondary" style="font-size: 2.5rem; filter: drop-shadow(0 0 2px rgba(108,117,125,0.5));"></i>';
                                                    } elseif (in_array($weatherCode, [51, 53, 55, 56, 57])) { // Drizzle
                                                        echo '<i class="bi bi-cloud-drizzle-fill text-info" style="font-size: 2.5rem; filter: drop-shadow(0 0 2px rgba(13,202,240,0.5));"></i>';
                                                    } elseif (in_array($weatherCode, [61, 63, 65, 66, 67, 80, 81, 82])) { // Rain
                                                        echo '<i class="bi bi-cloud-rain-fill text-info" style="font-size: 2.5rem; filter: drop-shadow(0 0 2px rgba(13,202,240,0.5));"></i>';
                                                    } elseif (in_array($weatherCode, [71, 73, 75, 77, 85, 86])) { // Snow
                                                        echo '<i class="bi bi-cloud-snow-fill text-info" style="font-size: 2.5rem; filter: drop-shadow(0 0 2px rgba(13,202,240,0.5));"></i>';
                                                    } elseif (in_array($weatherCode, [95, 96, 99])) { // Thunderstorm
                                                        echo '<i class="bi bi-cloud-lightning-rain-fill text-danger" style="font-size: 2.5rem; filter: drop-shadow(0 0 2px rgba(220,53,69,0.5));"></i>';
                                                    } else { // Default
                                                        echo '<i class="bi bi-cloud-fill text-secondary" style="font-size: 2.5rem; filter: drop-shadow(0 0 2px rgba(108,117,125,0.5));"></i>';
                                                    }
                                                    ?>
                                                </div>
                                                
                                                <p class="condition-text small mb-2 text-dark"><?php echo $weatherCondition; ?></p>
                                                
                                                <div class="temperature-container py-1">
                                                    <?php if ($maxTemp >= 35): ?>
                                                        <span class="fw-bold fs-4 text-danger"><?php echo round($day['max']); ?>°</span>
                                                    <?php elseif ($maxTemp >= 30): ?>
                                                        <span class="fw-bold fs-4" style="color: #996600;"><?php echo round($day['max']); ?>°</span>
                                                    <?php elseif ($maxTemp >= 25): ?>
                                                        <span class="fw-bold fs-4" style="color: #1a5928;"><?php echo round($day['max']); ?>°</span>
                                                    <?php else: ?>
                                                        <span class="fw-bold fs-4" style="color: #0a4b6c;"><?php echo round($day['max']); ?>°</span>
                                                    <?php endif; ?>
                                                
                                                    <div class="temp-range d-flex align-items-center justify-content-center gap-2">
                                                        <span class="text-dark small">Low: <?php echo round($day['min']); ?>°</span>
                                                        <div class="temp-bar" 
                                                             style="height: 4px; width: 40%; background: linear-gradient(to right, #8fbafe, #dc3545); 
                                                                    border-radius: 2px;"></div>
                                                        <span class="text-dark small">High: <?php echo round($day['max']); ?>°</span>
                                                    </div>
                                                </div>
                                                
                                                <?php if (isset($day['sunrise']) && isset($day['sunset'])): ?>
                                                <div class="sun-times d-flex justify-content-around mt-2 pt-2 border-top small">
                                                    <div class="sunrise">
                                                        <i class="bi bi-sunrise text-warning"></i>
                                                        <span class="text-dark"><?php echo (new DateTime($day['sunrise']))->format('g:i a'); ?></span>
                                                    </div>
                                                    <div class="sunset">
                                                        <i class="bi bi-sunset text-danger"></i>
                                                        <span class="text-dark"><?php echo (new DateTime($day['sunset']))->format('g:i a'); ?></span>
                                                    </div>
                                                </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-warning">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    Forecast data unavailable
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

        <!-- About Section -->
    <section id="about" class="about-section py-5">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title"><i class="bi bi-people-fill text-primary me-2"></i>Meet the K5 Team</h2>
                <p class="section-subtitle">The voices behind your favorite station</p>
            </div>
            <div class="members-grid">
                <?php foreach ($members as $member): ?>
                    <div class="member-card">
                        <?php 
                        // Check if image URL exists and file exists
                        $imageUrl = !empty($member['image_url']) && file_exists($member['image_url']) 
                            ? htmlspecialchars($member['image_url']) 
                            : 'assets/placeholder.png'; 
                        ?>
                        <img src="<?php echo $imageUrl; ?>" alt="<?php echo htmlspecialchars($member['name']); ?>">
                        <div class="member-name"><?php echo htmlspecialchars($member['name']); ?></div>
                        <div class="member-position"><?php echo htmlspecialchars($member['position']); ?></div>
                        <?php if (!empty($member['program'])): ?>
                            <div class="member-program">Host: <?php echo htmlspecialchars($member['program']); ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section py-5 bg-dark text-white">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title">
                    <i class="bi bi-telephone text-danger me-2"></i>
                    Contact <?php echo htmlspecialchars($settings['site_name']); ?>
                </h2>
                <p class="section-subtitle">Get in touch with our news team</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-12">
                    <h3 class="text-center mb-4">Contact Information</h3>
                </div>
                
                <div class="col-md-5 col-lg-3 mb-4">
                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <div class="contact-details text-center">
                            <h5>Address</h5>
                            <p><?php echo nl2br(htmlspecialchars($settings['station_address'])); ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-5 col-lg-3 mb-4">
                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <i class="bi bi-telephone"></i>
                        </div>
                        <div class="contact-details text-center">
                            <h5>Phone</h5>
                            <p><?php echo htmlspecialchars($settings['station_phone']); ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-5 col-lg-3 mb-4">
                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <div class="contact-details text-center">
                            <h5>Email</h5>
                            <p><?php echo htmlspecialchars($settings['contact_email']); ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-5 col-lg-3 mb-4">
                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <i class="bi bi-broadcast"></i>
                        </div>
                        <div class="contact-details text-center">
                            <h5>Frequency</h5>
                            <p>FM 88.7 Olongapo<br>Online Stream Available<br>24/7 Broadcasting</p>
                        </div>
                    </div>
                </div>
                
                <!-- Social Media Links Section -->
                <div class="col-12 mt-4">
                    <div class="text-center">
                        <h4 class="mb-3">Follow Us</h4>
                        <div class="contact-social-links d-flex justify-content-center gap-3 flex-wrap">
                            <?php if (!empty($settings['facebook_url'])): ?>
                            <a href="<?php echo htmlspecialchars($settings['facebook_url']); ?>" target="_blank" class="btn btn-outline-light" title="Follow us on Facebook">
                                <i class="bi bi-facebook me-2"></i>Facebook
                            </a>
                            <?php endif; ?>
                            
                            <?php if (!empty($settings['twitter_url'])): ?>
                            <a href="<?php echo htmlspecialchars($settings['twitter_url']); ?>" target="_blank" class="btn btn-outline-light" title="Follow us on X">
                                <i class="bi bi-twitter-x me-2"></i>X
                            </a>
                            <?php endif; ?>
                            
                            <?php if (!empty($settings['instagram_url'])): ?>
                            <a href="<?php echo htmlspecialchars($settings['instagram_url']); ?>" target="_blank" class="btn btn-outline-light" title="Follow us on Instagram">
                                <i class="bi bi-instagram me-2"></i>Instagram
                            </a>
                            <?php endif; ?>
                            
                            <?php if (!empty($settings['youtube_url'])): ?>
                            <a href="<?php echo htmlspecialchars($settings['youtube_url']); ?>" target="_blank" class="btn btn-outline-light" title="Subscribe to our YouTube">
                                <i class="bi bi-youtube me-2"></i>YouTube
                            </a>
                            <?php endif; ?>
                            
                            <?php if (!empty($settings['tiktok_url'])): ?>
                            <a href="<?php echo htmlspecialchars($settings['tiktok_url']); ?>" target="_blank" class="btn btn-outline-light" title="Follow us on TikTok">
                                <i class="bi bi-tiktok me-2"></i>TikTok
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                

            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer bg-dark text-white py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-5">
                    <div class="footer-info">
                        <div class="footer-frequency"><?php echo htmlspecialchars($settings['radio_station_name']); ?></div>
                        <span><?php echo htmlspecialchars($settings['footer_copyright']); ?></span>
                    </div>
                </div>
                <div class="col-md-4 text-md-center my-3 my-md-0">
                    <div class="footer-social mb-2">
                        <div class="social-icons justify-content-md-center">
                            <?php if (!empty($settings['facebook_url'])): ?>
                            <a href="<?php echo htmlspecialchars($settings['facebook_url']); ?>" target="_blank" class="social-link facebook">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <?php endif; ?>
                            
                            <?php if (!empty($settings['twitter_url'])): ?>
                            <a href="<?php echo htmlspecialchars($settings['twitter_url']); ?>" target="_blank" class="social-link twitter" title="Follow us on X">
                                <i class="bi bi-twitter-x"></i>
                            </a>
                            <?php endif; ?>
                            
                            <?php if (!empty($settings['instagram_url'])): ?>
                            <a href="<?php echo htmlspecialchars($settings['instagram_url']); ?>" target="_blank" class="social-link instagram">
                                <i class="bi bi-instagram"></i>
                            </a>
                            <?php endif; ?>
                            
                            <?php if (!empty($settings['youtube_url'])): ?>
                            <a href="<?php echo htmlspecialchars($settings['youtube_url']); ?>" target="_blank" class="social-link youtube">
                                <i class="bi bi-youtube"></i>
                            </a>
                            <?php endif; ?>
                            
                            <?php if (!empty($settings['tiktok_url'])): ?>
                            <a href="<?php echo htmlspecialchars($settings['tiktok_url']); ?>" target="_blank" class="social-link tiktok">
                                <i class="bi bi-tiktok"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="footer-links">
                        <a href="<?php echo htmlspecialchars($settings['privacy_policy_url'] ?? '#'); ?>" class="footer-link me-3">Privacy Policy</a>
                        <a href="<?php echo htmlspecialchars($settings['terms_url'] ?? '#'); ?>" class="footer-link">Terms of Service</a>
                    </div>
                </div>
                <div class="col-md-3 text-end d-flex align-items-center justify-content-end">
                    <div class="footer-logo">
                        <img src="assets/K5 LOGO K5 LANG.png" alt="<?php echo htmlspecialchars($settings['site_name']); ?>" height="60" class="logo-blue">
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- News Alerts Modal -->
    <div class="modal fade" id="newsAlertsModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">News Alerts Subscription</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Stay informed with breaking news alerts delivered directly to your phone or email.</p>
                    <form id="alertsForm">
                        <div class="mb-3">
                            <label for="alertEmail" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="alertEmail" required>
                        </div>
                        <div class="mb-3">
                            <label for="alertPhone" class="form-label">Phone Number (Optional)</label>
                            <input type="tel" class="form-control" id="alertPhone">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alert Types</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="breakingNews" checked>
                                <label class="form-check-label" for="breakingNews">Breaking News</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="weatherAlerts">
                                <label class="form-check-label" for="weatherAlerts">Weather Alerts</label>
                            </div>

                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger">Subscribe to Alerts</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Facebook SDK for video embeds -->
    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v19.0"></script>
    
    <!-- TikTok embed script -->
    <script async src="https://www.tiktok.com/embed.js"></script>
    
    <!-- Sponsors Carousel JavaScript -->
    <script>
        console.log('Enhanced Sponsors Carousel Loading...');
        
        // Sponsors Carousel Functionality
        let currentSlideIndex = 0;
        let slides = [];
        let indicators = [];
        let carousel = null;
        let autoAdvanceInterval = null;
        let isAnimating = false;
        
        function initializeCarousel() {
            slides = document.querySelectorAll('.sponsor-slide');
            indicators = document.querySelectorAll('.carousel-indicators .indicator');
            carousel = document.getElementById('sponsorsCarousel');
            
            console.log('Carousel initialized:', {
                slides: slides.length,
                indicators: indicators.length,
                carousel: carousel ? 'found' : 'not found'
            });
            
            if (slides.length > 0) {
                // Set initial active indicator
                updateIndicators();
                startAutoAdvance();
            }
        }
        
        function updateIndicators() {
            // Remove active class from all indicators
            indicators.forEach((indicator, idx) => {
                if (idx === currentSlideIndex) {
                    indicator.classList.add('active');
                    indicator.style.background = 'rgba(30, 58, 138, 1)';
                    indicator.style.width = '14px';
                    indicator.style.height = '14px';
                    indicator.style.transform = 'scale(1.1)';
                } else {
                    indicator.classList.remove('active');
                    indicator.style.background = 'rgba(30, 58, 138, 0.5)';
                    indicator.style.width = '10px';
                    indicator.style.height = '10px';
                    indicator.style.transform = 'scale(1)';
                }
            });
        }
        
        function showSlide(index, animated = true) {
            if (isAnimating) return;
            isAnimating = animated;
            
            // Update current slide index with bounds checking
            if (index >= slides.length) {
                index = 0;
            } else if (index < 0) {
                index = slides.length - 1;
            }
            
            currentSlideIndex = index;
            
            // Move carousel with animation
            if (carousel) {
                // Add smooth animation class if animated
                if (animated) {
                    carousel.style.transition = 'transform 0.5s cubic-bezier(0.215, 0.610, 0.355, 1.000)';
                } else {
                    carousel.style.transition = 'none';
                }
                
                carousel.style.transform = `translateX(-${currentSlideIndex * 100}%)`;
                
                // Reset animation flag after transition completes
                if (animated) {
                    setTimeout(() => {
                        isAnimating = false;
                    }, 550); // Wait slightly longer than the animation
                } else {
                    isAnimating = false;
                }
            }
            
            // Update indicators
            updateIndicators();
        }
        
        function changeSlide(direction) {
            if (isAnimating) return;
            
            // Add slide entrance animation for better UX
            const newIndex = currentSlideIndex + direction;
            
            // Animate the slide change
            showSlide(newIndex, true);
            
            // Reset auto-advance timer for smoother experience
            if (autoAdvanceInterval) {
                clearInterval(autoAdvanceInterval);
                startAutoAdvance();
            }
        }
        
        function currentSlide(index) {
            if (isAnimating) return;
            
            // Go to specific slide (1-based index)
            showSlide(index - 1, true);
            
            // Reset auto-advance timer
            if (autoAdvanceInterval) {
                clearInterval(autoAdvanceInterval);
                startAutoAdvance();
            }
        }
        
        function startAutoAdvance() {
            if (autoAdvanceInterval) {
                clearInterval(autoAdvanceInterval);
            }
            
            // Auto-advance carousel every 5 seconds
            autoAdvanceInterval = setInterval(() => {
                const sponsorsContainer = document.querySelector('.sponsors-carousel-container');
                if (!sponsorsContainer || sponsorsContainer.dataset.paused !== 'true') {
                    if (!isAnimating) {
                        changeSlide(1);
                    }
                }
            }, 5000); // Longer interval for better UX
        }
        
        // Touch/swipe support for mobile devices with better handling
        let startX = 0;
        let startY = 0;
        let endX = 0;
        let touchStartTime = 0;
        
        function setupTouchEvents() {
            if (!carousel) return;
            
            carousel.addEventListener('touchstart', (e) => {
                startX = e.touches[0].clientX;
                startY = e.touches[0].clientY;
                touchStartTime = new Date().getTime();
                
                // Pause auto-advance during touch
                const sponsorsContainer = document.querySelector('.sponsors-carousel-container');
                if (sponsorsContainer) {
                    sponsorsContainer.dataset.paused = 'true';
                }
            }, { passive: true });
            
            carousel.addEventListener('touchend', (e) => {
                endX = e.changedTouches[0].clientX;
                const touchEndTime = new Date().getTime();
                const touchDuration = touchEndTime - touchStartTime;
                
                // Calculate distance and velocity
                const difference = startX - endX;
                const touchVelocity = Math.abs(difference) / touchDuration;
                
                // Resume auto-advance
                const sponsorsContainer = document.querySelector('.sponsors-carousel-container');
                if (sponsorsContainer) {
                    sponsorsContainer.dataset.paused = 'false';
                }
                
                // Process swipe if fast enough or long enough
                if ((Math.abs(difference) > 50 && touchDuration < 300) || Math.abs(difference) > 100) {
                    if (difference > 0) {
                        changeSlide(1); // Swipe left - next slide
                    } else {
                        changeSlide(-1); // Swipe right - previous slide
                    }
                }
            }, { passive: true });
        }
        
        function setupHoverEvents() {
            // Pause auto-advance on hover and show controls
            const sponsorsContainer = document.querySelector('.sponsors-carousel-container');
            const prevButton = document.querySelector('.carousel-control.prev');
            const nextButton = document.querySelector('.carousel-control.next');
            
            if (sponsorsContainer) {
                sponsorsContainer.addEventListener('mouseenter', () => {
                    sponsorsContainer.dataset.paused = 'true';
                    
                    // Enhance controls on hover
                    if (prevButton && nextButton) {
                        prevButton.style.opacity = '1';
                        nextButton.style.opacity = '1';
                    }
                });
                
                sponsorsContainer.addEventListener('mouseleave', () => {
                    sponsorsContainer.dataset.paused = 'false';
                    
                    // Reset controls on leave
                    if (prevButton && nextButton) {
                        prevButton.style.opacity = '0.8';
                        nextButton.style.opacity = '0.8';
                    }
                });
            }
        }
        
        // Make functions globally available
        window.changeSlide = changeSlide;
        window.currentSlide = currentSlide;
        
        // Initialize carousel when DOM is ready
        document.addEventListener('DOMContentLoaded', () => {
            console.log('DOM Content Loaded, initializing enhanced carousel...');
            setTimeout(() => {
                initializeCarousel();
                setupTouchEvents();
                setupHoverEvents();
            }, 100);
        });
        
        // Fallback initialization
        window.addEventListener('load', () => {
            console.log('Window loaded, checking carousel...');
            setTimeout(() => {
                if (slides.length === 0) {
                    initializeCarousel();
                    setupTouchEvents();
                    setupHoverEvents();
                }
            }, 200);
        });
    </script>
    
    <!-- Custom JS -->
    <script src="js/k5-news-radio.js"></script>
    
    <?php if (isset($debug) && $debug): ?>
    <!-- Debug Information -->
    <div style="position: fixed; bottom: 0; right: 0; background: rgba(0,0,0,0.8); color: #00ff00; padding: 15px; max-width: 500px; max-height: 400px; overflow: auto; font-family: monospace; font-size: 12px; z-index: 9999;">
        <h4 style="margin-top: 0; color: #fff;">Debug Information</h4>
        <?php foreach ($debugOutput as $line): ?>
            <div><?= htmlspecialchars($line) ?></div>
        <?php endforeach; ?>
        
        <h4 style="margin-top: 10px; color: #fff;">Settings</h4>
        <?php foreach ($settings as $key => $value): ?>
            <div><?= htmlspecialchars($key) ?>: <?= htmlspecialchars(substr($value, 0, 50)) ?><?= strlen($value) > 50 ? '...' : '' ?></div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</body>
</html>