<?php
require_once 'config/db.php';

// Get article ID from URL
$articleId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($articleId <= 0) {
    header('Location: index.php');
    exit();
}

// Fetch article with tags
$stmt = $pdo->prepare("
    SELECT a.*, GROUP_CONCAT(t.name) AS tags 
    FROM articles a 
    LEFT JOIN article_tags at ON a.id = at.article_id 
    LEFT JOIN tags t ON at.tag_id = t.id 
    WHERE a.id = ? 
    GROUP BY a.id
");
$stmt->execute([$articleId]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {
    header('Location: index.php');
    exit();
}

// Fetch advertisements for article sidebar
$stmt = $pdo->prepare("
    SELECT * FROM advertisements 
    WHERE status = 'active' 
    AND position = 'article_sidebar'
    AND (start_date IS NULL OR start_date <= CURDATE())
    AND (end_date IS NULL OR end_date >= CURDATE())
    ORDER BY RAND()
    LIMIT 3
");
$stmt->execute();
$advertisements = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch related articles (same tags)
$stmt = $pdo->prepare("
    SELECT DISTINCT a.*, GROUP_CONCAT(t.name) AS tags 
    FROM articles a 
    LEFT JOIN article_tags at ON a.id = at.article_id 
    LEFT JOIN tags t ON at.tag_id = t.id 
    WHERE a.id != ? AND at.tag_id IN (
        SELECT tag_id FROM article_tags WHERE article_id = ?
    )
    GROUP BY a.id 
    ORDER BY a.created_at DESC 
    LIMIT 3
");
$stmt->execute([$articleId, $articleId]);
$relatedArticles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($article['title']); ?> - K5 News Radio</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php echo htmlspecialchars(substr(strip_tags($article['content']), 0, 160)); ?>">
    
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
    
    <link rel="icon" type="image/png" href="assets/K5 LOGO K5 LANG.png">
    
    <style>
        /* Article-specific styles */
        .article-container {
            max-width: 800px;
            margin: 3rem auto;
            background: #fff;
            padding: 2rem;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-md);
        }
        .article-header {
            margin-bottom: 2rem;
        }
        .article-title {
            color: var(--text-dark);
            margin: 0 0 1rem 0;
            font-size: 2.5rem;
            line-height: 1.2;
            font-family: var(--font-heading);
            font-weight: 700;
        }
        .article-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            color: var(--text-light);
            align-items: center;
        }
        .article-date {
            color: var(--primary-red);
            font-weight: 500;
        }
        .article-tags {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        .article-tag {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            background: rgba(0,123,255,0.1);
            color: var(--secondary-blue);
            border-radius: 1rem;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .article-featured-image {
            width: 100%;
            margin-bottom: 2rem;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-md);
        }
        .article-featured-image img {
            width: 100%;
            height: auto;
            display: block;
        }
        .article-body {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--text-dark);
            font-family: var(--font-primary);
        }
        .article-body p {
            margin-bottom: 1.5rem;
        }
        .related-articles {
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid var(--border-color);
        }
        .related-articles h3 {
            font-family: var(--font-heading);
            color: var(--text-dark);
            margin-bottom: 1.5rem;
            font-weight: 700;
            position: relative;
            padding-left: 1rem;
            border-left: 4px solid var(--primary-red);
        }
        .related-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }
        .related-card {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
            transition: var(--transition);
            padding: 1.25rem;
        }
        .related-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }
        .related-card h4 {
            margin: 0 0 0.75rem 0;
            font-family: var(--font-heading);
            font-weight: 600;
            line-height: 1.3;
            font-size: 1.1rem;
        }
        .related-card a {
            color: var(--text-dark);
            text-decoration: none;
        }
        .related-card a:hover {
            color: var(--primary-red);
        }
        .related-meta {
            font-size: 0.8rem;
            color: var(--text-light);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 2rem;
            color: var(--secondary-blue);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }
        .back-link:hover {
            color: var(--primary-red);
        }
        
        /* Advertisement section styles */
        .ad-section {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 1px solid var(--border-color);
        }
        
        .ad-section h4 {
            font-family: var(--font-heading);
            color: var(--text-dark);
            margin-bottom: 1rem;
            font-weight: 600;
            font-size: 1.1rem;
            text-align: center;
            border-bottom: 2px solid var(--primary-red);
            padding-bottom: 0.5rem;
        }
        
        .ad-placeholder {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 2px dashed #dee2e6;
            border-radius: var(--border-radius);
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        
        .ad-placeholder:hover {
            border-color: var(--primary-red);
            background: linear-gradient(135deg, #fff5f5 0%, #fee);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.15);
        }
        
        .ad-placeholder:last-child {
            margin-bottom: 0;
        }
        
        .ad-content {
            text-align: center;
            color: #6c757d;
        }
        
        .ad-content i {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            opacity: 0.7;
        }
        
        .ad-content p {
            margin: 0;
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .ad-content small {
            display: block;
            margin-top: 0.25rem;
            opacity: 0.8;
        }
        
        /* Responsive adjustments */
        @media (max-width: 991px) {
            .ad-section {
                margin-top: 2rem;
            }
            
            .ad-placeholder {
                height: 150px;
            }
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="assets/K5 LOGO OLONGAPO.png" alt="K5 News Radio" height="50" class="me-2">
            <div class="brand-text">
                <span class="brand-name">K5 NEWS RADIO</span>
                <span class="brand-tagline">88.7 FM • Olongapo's Voice</span>
            </div>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php#home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="index.php#articles">Articles</a>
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

<div class="container article-container">
    <a href="index.php#articles" class="back-link">
        <i class="bi bi-arrow-left"></i> Back to Articles
    </a>
    
    <div class="row">
        <!-- Main Article Content -->
        <div class="col-lg-8">
            <article>
                <div class="article-header">
                    <h1 class="article-title"><?php echo htmlspecialchars($article['title']); ?></h1>
                    <div class="article-meta">
                        <span class="article-date"><i class="bi bi-calendar3"></i> <?php echo date('F j, Y', strtotime($article['created_at'])); ?></span>
                        <span class="article-time"><i class="bi bi-clock"></i> <?php echo date('g:i A', strtotime($article['created_at'])); ?></span>
                        
                        <?php if ($article['tags']): ?>
                            <div class="article-tags">
                                <?php 
                                $tagsArray = explode(',', $article['tags']);
                                foreach ($tagsArray as $tag): ?>
                                    <span class="article-tag"><?php echo htmlspecialchars(trim($tag)); ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if ($article['image_path'] && file_exists($article['image_path'])): ?>
                    <div class="article-featured-image">
                        <img src="<?php echo htmlspecialchars($article['image_path']); ?>" alt="<?php echo htmlspecialchars($article['title']); ?>">
                    </div>
                <?php endif; ?>
                
                <div class="article-body">
                    <?php echo nl2br(htmlspecialchars($article['content'])); ?>
                </div>
            </article>
            
            <?php if (!empty($relatedArticles)): ?>
                <div class="related-articles">
                    <h3><i class="bi bi-journal-text me-2"></i>Related Articles</h3>
                    <div class="related-grid">
                        <?php foreach ($relatedArticles as $related): ?>
                            <div class="related-card">
                                <div class="related-meta">
                                    <i class="bi bi-calendar3"></i> <?php echo date('M j, Y', strtotime($related['created_at'])); ?>
                                </div>
                                <h4>
                                    <a href="article.php?id=<?php echo $related['id']; ?>">
                                        <?php echo htmlspecialchars($related['title']); ?>
                                    </a>
                                </h4>
                                <?php if ($related['tags']): ?>
                                    <div class="related-meta">
                                        <i class="bi bi-tags"></i>
                                        <?php 
                                        $tagsArray = explode(',', $related['tags']);
                                        echo htmlspecialchars(implode(', ', array_map('trim', $tagsArray)));
                                        ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="mt-3">
                                    <a href="article.php?id=<?php echo $related['id']; ?>" class="btn btn-sm btn-outline-danger">
                                        Read More <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Advertisement Sidebar -->
        <div class="col-lg-4">
            <div class="ad-section">
                <h4><i class="bi bi-megaphone me-2"></i>Advertisement</h4>
                
                <?php if (!empty($advertisements)): ?>
                    <?php foreach ($advertisements as $index => $ad): ?>
                        <?php 
                        // Track advertisement view
                        $updateViewStmt = $pdo->prepare("UPDATE advertisements SET view_count = view_count + 1 WHERE id = ?");
                        $updateViewStmt->execute([$ad['id']]);
                        ?>
                        <div class="ad-placeholder" onclick="handleAdClick(<?php echo $ad['id']; ?>, '<?php echo htmlspecialchars($ad['click_url'] ?: '#', ENT_QUOTES); ?>')">
                            <?php if (!empty($ad['image_path']) && file_exists($ad['image_path'])): ?>
                                <img src="<?php echo htmlspecialchars($ad['image_path']); ?>" 
                                     alt="<?php echo htmlspecialchars($ad['title']); ?>"
                                     style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px;">
                            <?php else: ?>
                                <div class="ad-content">
                                    <i class="bi bi-image text-primary"></i>
                                    <p><?php echo htmlspecialchars($ad['title']); ?></p>
                                    <small>300 x 200 pixels</small>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                    
                    <!-- Fill remaining slots with placeholders if needed -->
                    <?php for ($i = count($advertisements); $i < 3; $i++): ?>
                        <div class="ad-placeholder" onclick="window.open('#', '_blank')">
                            <div class="ad-content">
                                <i class="bi bi-plus-circle text-muted"></i>
                                <p>Advertisement Space Available</p>
                                <small>300 x 200 pixels</small>
                            </div>
                        </div>
                    <?php endfor; ?>
                <?php else: ?>
                    <!-- Show placeholder ads if no database ads are available -->
                    <div class="ad-placeholder" onclick="window.open('#', '_blank')">
                        <div class="ad-content">
                            <i class="bi bi-image text-primary"></i>
                            <p>Advertisement Space</p>
                            <small>300 x 200 pixels</small>
                        </div>
                    </div>
                    
                    <div class="ad-placeholder" onclick="window.open('#', '_blank')">
                        <div class="ad-content">
                            <i class="bi bi-card-image text-success"></i>
                            <p>Sponsored Content</p>
                            <small>300 x 200 pixels</small>
                        </div>
                    </div>
                    
                    <div class="ad-placeholder" onclick="window.open('#', '_blank')">
                        <div class="ad-content">
                            <i class="bi bi-badge-ad text-warning"></i>
                            <p>Partner Advertisement</p>
                            <small>300 x 200 pixels</small>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Additional promotional section -->
            <div class="ad-section">
                <h4><i class="bi bi-broadcast me-2"></i>Listen Live</h4>
                <div class="text-center">
                    <p class="text-muted mb-3">Tune in to K5 News Radio</p>
                    <div class="mb-3">
                        <span class="badge bg-danger fs-6 px-3 py-2">FM 88.7</span>
                    </div>
                    <p class="small text-muted">Broadcasting 24/7 from Olongapo City</p>
                    <a href="index.php#home" class="btn btn-danger btn-sm">
                        <i class="bi bi-play-circle me-1"></i> Listen Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="footer bg-dark text-white py-4 mt-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="footer-brand">
                    <img src="assets/K5 LOGO K5 LANG.png" alt="K5 News Radio" height="40" class="me-2">
                    <div class="footer-info">
                        <div class="copyright small">© <?php echo date('Y'); ?> K5 News Radio. All rights reserved.</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="footer-links">
                    <a href="#" class="footer-link">Privacy Policy</a>
                    <a href="#" class="footer-link">Terms of Service</a>
                    <a href="#" class="footer-link">Advertise With Us</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function handleAdClick(adId, clickUrl) {
    // Track the click via AJAX
    fetch('track_ad_click.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ ad_id: adId })
    })
    .then(response => response.json())
    .then(data => {
        // Open the URL if it's valid
        if (clickUrl && clickUrl !== '#') {
            window.open(clickUrl, '_blank');
        }
    })
    .catch(error => {
        console.error('Error tracking ad click:', error);
        // Still open the URL even if tracking fails
        if (clickUrl && clickUrl !== '#') {
            window.open(clickUrl, '_blank');
        }
    });
}
</script>

</body>
</html>
