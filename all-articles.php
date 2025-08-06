<?php
/**
 * K5 News Radio Website - All Articles Page
 * 
 * This file displays all articles with sorting and filtering options.
 * All date and time operations use the Asia/Manila timezone.
 * 
 * @version 1.0
 * @date July 13, 2025
 */

// Set default timezone for all date/time functions
date_default_timezone_set('Asia/Manila');

require_once 'config/db.php';

// Fetch site settings
try {
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM system_settings");
    $settingsArr = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
} catch (PDOException $e) {
    $settingsArr = [];
}

// Create a settings array with default fallbacks
$settings = [
    'site_name' => $settingsArr['site_name'] ?? 'K5 News Radio',
    'site_description' => $settingsArr['site_description'] ?? 'Your Source for News and Information',
    'footer_copyright' => $settingsArr['footer_copyright'] ?? '© ' . date('Y') . ' K5 News Radio. All Rights Reserved.',
    'meta_title' => $settingsArr['meta_title'] ?? 'All Articles - K5 News Radio'
];

// Get sorting parameters
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$category = isset($_GET['category']) ? $_GET['category'] : '';

// Prepare the SQL query based on sorting and filtering options
$sql = "SELECT a.*, GROUP_CONCAT(t.name) AS tags FROM articles a LEFT JOIN article_tags at ON a.id = at.article_id LEFT JOIN tags t ON at.tag_id = t.id";

// Add category filter if specified
if (!empty($category)) {
    $sql .= " WHERE EXISTS (SELECT 1 FROM article_tags at2 JOIN tags t2 ON at2.tag_id = t2.id WHERE at2.article_id = a.id AND t2.name = ?)";
}

$sql .= " GROUP BY a.id";

// Add sorting
switch ($sort) {
    case 'oldest':
        $sql .= " ORDER BY a.created_at ASC";
        break;
    case 'az':
        $sql .= " ORDER BY a.title ASC";
        break;
    case 'za':
        $sql .= " ORDER BY a.title DESC";
        break;
    case 'newest':
    default:
        $sql .= " ORDER BY a.created_at DESC";
        break;
}

// Execute query
$stmt = $pdo->prepare($sql);
if (!empty($category)) {
    $stmt->execute([$category]);
} else {
    $stmt->execute();
}
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all tags for filter dropdown
$stmt = $pdo->query("SELECT * FROM tags ORDER BY name ASC");
$tags = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Debug - Make sure the categories are in the array
$tag_names = array_column($tags, 'name');
// This will display at the top for debugging purposes only
// Comment out in production
$debug_message = "Available tags: " . implode(', ', $tag_names);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($settings['meta_title']); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($settings['site_description']); ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        :root {
            --primary-color: #2c3e8e;
            --secondary-color: #e63946;
            --accent-color: #ff4500;
            --light-bg: #f8f9fa;
            --dark-bg: #212529;
        }
        
        .navbar-brand {
            display: flex;
            align-items: center;
        }
        
        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }
        
        .brand-name {
            font-weight: 700;
            font-size: 1.1rem;
        }
        
        .brand-tagline {
            font-size: 0.7rem;
            opacity: 0.8;
        }
        
        .page-header {
            color: var(--dark-color);
            padding: 1.5rem 0;
            margin-bottom: 0.5rem;
        }
        
        .filter-section {
            background-color: var(--light-bg);
            padding: 0.75rem 0;
            border-bottom: 1px solid #dee2e6;
            margin-bottom: 1rem;
        }
        
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(44, 62, 142, 0.25);
        }
        
        .pagination .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .pagination .page-link {
            color: var(--primary-color);
        }
        
        .pagination .page-link:hover {
            color: #1a2456;
            background-color: #e9ecef;
        }
        
        .footer {
            background-color: var(--dark-bg);
            color: white;
            padding: 3rem 0;
            margin-top: 3rem;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="assets/K5 LOGO OLONGAPO.png" alt="<?php echo htmlspecialchars($settings['site_name']); ?>" height="50" class="me-2">
                <div class="brand-text">
                    <span class="brand-name"><?php echo htmlspecialchars($settings['site_name']); ?></span>
                    <span class="brand-tagline"><?php echo htmlspecialchars($settings['site_description']); ?></span>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="all-articles.php">Articles</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#programs">Programs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#weather">Weather</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#community">Community</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <?php if (isset($debug_message)): ?>
    <div class="alert alert-info alert-dismissible fade show m-2">
        <small><?php echo htmlspecialchars($debug_message); ?></small>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>
    
    <!-- Page Header -->
    <header class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="h2 fw-bold mb-1">Articles</h1>
                    <p class="text-muted mb-0">Browse our complete collection of news and features</p>
                </div>
                <div class="col-lg-4 text-end">
                    <a href="index.php" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left"></i> Return to Main Page
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Filter and Sort Options -->
    <section class="filter-section">
        <div class="container">
            <div class="row g-2">
                <div class="col-12">
                    <form action="all-articles.php?<?php echo time(); ?>" method="get" class="d-flex flex-wrap align-items-center">
                        <div class="d-flex align-items-center me-4 mb-2">
                            <span class="me-2"><i class="bi bi-filter-circle-fill text-primary"></i> Filter:</span>
                            <select name="category" class="form-select me-3 border-primary" style="width: auto;" onchange="this.form.submit()">
                                <option value="">All Categories</option>
                                <?php 
                                $highlight_categories = ['national', 'local', 'regional'];
                                foreach ($tags as $tag): 
                                    $is_new = in_array($tag['name'], $highlight_categories);
                                ?>
                                    <option value="<?php echo htmlspecialchars($tag['name']); ?>" 
                                            <?php echo $category === $tag['name'] ? 'selected' : ''; ?>
                                            <?php echo $is_new ? 'style="font-weight: bold; color: #2c3e8e;"' : ''; ?>>
                                        <?php echo htmlspecialchars(ucfirst($tag['name'])); ?>
                                        <?php echo $is_new ? ' (New)' : ''; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <span class="me-2"><i class="bi bi-sort-down text-primary"></i> Sort by:</span>
                            <select name="sort" class="form-select border-primary" style="width: auto;" onchange="this.form.submit()">
                                <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                                <option value="oldest" <?php echo $sort === 'oldest' ? 'selected' : ''; ?>>Oldest First</option>
                                <option value="az" <?php echo $sort === 'az' ? 'selected' : ''; ?>>A-Z</option>
                                <option value="za" <?php echo $sort === 'za' ? 'selected' : ''; ?>>Z-A</option>
                            </select>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Articles Section -->
    <section class="articles-section py-4">
        <div class="container">
            
            <?php if (empty($articles)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-newspaper" style="font-size: 4rem; color: var(--primary-color); opacity: 0.5;"></i>
                    <h3 class="mt-3" style="color: var(--primary-color);">No Articles Found</h3>
                    <p class="text-muted">Try changing your filter or check back later for new content.</p>
                </div>
            <?php else: ?>
                <?php foreach ($articles as $index => $article): ?>
                    <!-- Article Container -->
                    <article class="news-article mb-5" style="max-width: 900px; margin-left: auto; margin-right: auto;">
                        <!-- Horizontal divider lines above article - fixed at 3px -->
                        <div style="height: 3px; background-color: #2c3e8e; width: 100%; margin-bottom: 30px;"></div>
                        
                        <!-- Article Header with Date -->
                        <div style="position: relative; margin-bottom: 20px;">
                            <!-- Article Date - Upper Right -->
                            <div style="position: absolute; top: 0; right: 0;">
                                <span style="font-size: 14px; color: #ff4500; font-weight: 600; background-color: #f8f9fa; padding: 5px 10px; border-radius: 4px; border-left: 3px solid #ff4500;">
                                    <?php echo date('F j, Y', strtotime($article['created_at'])); ?>
                                </span>
                            </div>
                        </div>
                        
                        <!-- Article Image - 35% Width -->
                        <div style="text-align: center; margin-bottom: 25px;">
                            <img src="<?php echo !empty($article['image_path']) && file_exists($article['image_path']) ? htmlspecialchars($article['image_path']) : 'assets/placeholder.png'; ?>" 
                                 alt="<?php echo htmlspecialchars($article['title']); ?>"
                                 style="width: 35%; height: auto; display: inline-block; box-shadow: 0 3px 10px rgba(0,0,0,0.1);">
                        </div>
                        
                        <!-- Article Title - More Compact Bold Text, Centered -->
                        <h1 style="font-size: 28px; font-weight: 700; margin-top: 5px; margin-bottom: 20px; color: #222; padding: 0 15px; text-align: center; letter-spacing: -0.5px;">
                            <?php echo htmlspecialchars($article['title']); ?>
                        </h1>
                        
                        <!-- Article Content -->
                        <div style="padding: 0 25px; margin-bottom: 25px; text-align: center;">
                            <p style="font-size: 16px; line-height: 1.5; color: #444; margin: 0 auto; max-width: 700px; margin-bottom: 20px;">
                                <?php
                                $excerpt = strip_tags($article['content']);
                                echo htmlspecialchars(strlen($excerpt) > 180 ? substr($excerpt, 0, 180) . '...' : $excerpt);
                                ?>
                            </p>
                            
                            <!-- Read More Button -->
                            <div style="margin: 20px 0;">
                                <a href="article.php?id=<?php echo $article['id']; ?>" class="btn btn-sm btn-primary" style="background-color: #2c3e8e; border: none; padding: 8px 20px; font-weight: 500; letter-spacing: 0.5px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                    Read More
                                </a>
                            </div>
                        </div>
                        
                        <!-- Bottom divider line - fixed at 3px -->
                        <div style="height: 3px; background-color: #2c3e8e; width: 100%; margin-top: 20px;"></div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
            
            <!-- Pagination -->
            <nav aria-label="Article pagination" class="my-5">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled">
                        <span class="page-link"><i class="bi bi-chevron-left"></i> Previous</span>
                    </li>
                    <li class="page-item active">
                        <span class="page-link">1</span>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">2</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">3</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">Next <i class="bi bi-chevron-right"></i></a>
                    </li>
                </ul>
            </nav>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row mb-4">
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="mb-3">About <?php echo htmlspecialchars($settings['site_name']); ?></h5>
                    <p class="mb-3"><?php echo htmlspecialchars($settings['site_description']); ?></p>
                    <div class="social-icons">
                        <?php if (!empty($settings['facebook_url'])): ?>
                        <a href="<?php echo htmlspecialchars($settings['facebook_url']); ?>" target="_blank" class="me-2 text-white"><i class="bi bi-facebook fs-5"></i></a>
                        <?php endif; ?>
                        
                        <?php if (!empty($settings['twitter_url'])): ?>
                        <a href="<?php echo htmlspecialchars($settings['twitter_url']); ?>" target="_blank" class="me-2 text-white"><i class="bi bi-twitter fs-5"></i></a>
                        <?php endif; ?>
                        
                        <?php if (!empty($settings['instagram_url'])): ?>
                        <a href="<?php echo htmlspecialchars($settings['instagram_url']); ?>" target="_blank" class="me-2 text-white"><i class="bi bi-instagram fs-5"></i></a>
                        <?php endif; ?>
                        
                        <?php if (!empty($settings['youtube_url'])): ?>
                        <a href="<?php echo htmlspecialchars($settings['youtube_url']); ?>" target="_blank" class="text-white"><i class="bi bi-youtube fs-5"></i></a>
                        <?php endif; ?>
                        
                        <?php if (!empty($settings['tiktok_url'])): ?>
                        <a href="<?php echo htmlspecialchars($settings['tiktok_url']); ?>" target="_blank" class="ms-2 text-white"><i class="bi bi-tiktok fs-5"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php" class="text-white text-decoration-none">Home</a></li>
                        <li class="mb-2"><a href="all-articles.php" class="text-white text-decoration-none">Articles</a></li>
                        <li class="mb-2"><a href="index.php#programs" class="text-white text-decoration-none">Programs</a></li>
                        <li class="mb-2"><a href="index.php#contact" class="text-white text-decoration-none">Contact Us</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 class="mb-3">Contact Info</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-geo-alt me-2"></i><?php echo htmlspecialchars($settings['station_address'] ?? '123 Rizal Avenue, Olongapo City'); ?></li>
                        <li class="mb-2"><i class="bi bi-telephone me-2"></i><?php echo htmlspecialchars($settings['station_phone'] ?? '(047) 224-5678'); ?></li>
                        <li class="mb-2"><i class="bi bi-envelope me-2"></i><?php echo htmlspecialchars($settings['contact_email'] ?? 'info@k5newsradio.com'); ?></li>
                    </ul>
                </div>
            </div>
            <div class="row">
                <div class="col-12 text-center border-top border-secondary pt-4">
                    <p class="mb-0"><?php echo htmlspecialchars($settings['footer_copyright']); ?></p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add fade-in animation for articles
        document.addEventListener('DOMContentLoaded', function() {
            const articles = document.querySelectorAll('.news-article');
            articles.forEach((article, index) => {
                article.style.opacity = '0';
                article.style.transform = 'translateY(20px)';
                article.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                
                setTimeout(() => {
                    article.style.opacity = '1';
                    article.style.transform = 'translateY(0)';
                }, 100 * (index + 1));
            });
            
            // Smooth scroll for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        window.scrollTo({
                            top: target.offsetTop - 80,
                            behavior: 'smooth'
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>
