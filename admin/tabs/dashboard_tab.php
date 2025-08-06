<?php
// Prevent direct access
if (!defined('ADMIN_PAGE')) {
    header('Location: ../index.php');
    exit();
}

// Get some statistics for the dashboard
$stats = [
    'articles' => 0,
    'events' => 0,
    'programs' => 0,
    'members' => 0,
    'advertisements' => 0,
    'ad_clicks' => 0
];

// Count articles
$stmt = $pdo->query("SELECT COUNT(*) FROM articles");
$stats['articles'] = $stmt->fetchColumn();

// Count events
$stmt = $pdo->query("SELECT COUNT(*) FROM events");
$stats['events'] = $stmt->fetchColumn();

// Count unique programs
$stmt = $pdo->query("SELECT COUNT(DISTINCT CONCAT(program_name, '|', time_slot)) FROM program_schedule");
$stats['programs'] = $stmt->fetchColumn();

// Count members
$stmt = $pdo->query("SELECT COUNT(*) FROM station_members");
$stats['members'] = $stmt->fetchColumn();

// Count active advertisements
$stmt = $pdo->query("SELECT COUNT(*) FROM advertisements WHERE status = 'active'");
$stats['advertisements'] = $stmt->fetchColumn();

// Get total ad clicks
$stmt = $pdo->query("SELECT SUM(click_count) FROM advertisements");
$stats['ad_clicks'] = $stmt->fetchColumn() ?: 0;

// Check if featured media exists
$stmt = $pdo->query("SELECT COUNT(*) FROM featured_media");
$liveStreamExists = ($stmt->fetchColumn() > 0);

// Get recent activity (last 5 articles)
$stmt = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC LIMIT 5");
$recentArticles = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get upcoming events
$stmt = $pdo->query("SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 5");
$upcomingEvents = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center">
        <div class="me-3">
            <i class="bi bi-speedometer2 fs-1 text-muted"></i>
        </div>
        <div>
            <h1 class="h3 mb-1">Dashboard</h1>
            <p class="text-muted mb-0">Overview of your radio station performance</p>
        </div>
    </div>
    <div>
        <span class="text-muted"><?php echo date('l, F j, Y'); ?></span>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">News Articles</div>
                    <div class="stat-number"><?php echo $stats['articles']; ?></div>
                </div>
                <div class="display-4">
                    <i class="bi bi-newspaper"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="index.php?tab=news" class="btn btn-sm btn-light">Manage Articles <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Programs</div>
                    <div class="stat-number"><?php echo $stats['programs']; ?></div>
                </div>
                <div class="display-4">
                    <i class="bi bi-calendar3"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="index.php?tab=schedule" class="btn btn-sm btn-light">Manage Schedule <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Events</div>
                    <div class="stat-number"><?php echo $stats['events']; ?></div>
                </div>
                <div class="display-4">
                    <i class="bi bi-calendar-event"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="index.php?tab=events" class="btn btn-sm btn-light">Manage Events <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Team Members</div>
                    <div class="stat-number"><?php echo $stats['members']; ?></div>
                </div>
                <div class="display-4">
                    <i class="bi bi-people"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="index.php?tab=members" class="btn btn-sm btn-light">Manage Members <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- Advertisement Stats Row -->
<div class="row g-4 mb-4">
    <div class="col-xl-6 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Active Advertisements</div>
                    <div class="stat-number"><?php echo $stats['advertisements']; ?></div>
                </div>
                <div class="display-4">
                    <i class="bi bi-badge-ad"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="index.php?tab=advertisements" class="btn btn-sm btn-light">Manage Ads <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    
    <div class="col-xl-6 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Total Ad Clicks</div>
                    <div class="stat-number"><?php echo number_format($stats['ad_clicks']); ?></div>
                </div>
                <div class="display-4">
                    <i class="bi bi-cursor-fill"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="index.php?tab=advertisements" class="btn btn-sm btn-light">View Analytics <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<h2 class="h4 mb-3">Quick Actions</h2>
<div class="row g-4 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card quick-link-card">
            <div class="card-body text-center">
                <div class="quick-link-icon text-primary">
                    <i class="bi bi-file-earmark-plus"></i>
                </div>
                <h3 class="h5">Add News Article</h3>
                <p class="text-muted">Create a new news article for the website</p>
                <a href="index.php?tab=news&action=add" class="btn btn-primary">Create Article</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6">
        <div class="card quick-link-card">
            <div class="card-body text-center">
                <div class="quick-link-icon text-danger">
                    <i class="bi bi-camera-video"></i>
                </div>
                <h3 class="h5">Update Live Stream</h3>
                <p class="text-muted"><?php echo $liveStreamExists ? 'Change current live stream' : 'Add a live stream video'; ?></p>
                <a href="index.php?tab=live" class="btn btn-danger">Manage Stream</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6">
        <div class="card quick-link-card">
            <div class="card-body text-center">
                <div class="quick-link-icon text-success">
                    <i class="bi bi-calendar-plus"></i>
                </div>
                <h3 class="h5">Add Program</h3>
                <p class="text-muted">Add a new program to the schedule</p>
                <a href="index.php?tab=schedule&action=add" class="btn btn-success">Add Program</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6">
        <div class="card quick-link-card">
            <div class="card-body text-center">
                <div class="quick-link-icon text-warning">
                    <i class="bi bi-badge-ad-fill"></i>
                </div>
                <h3 class="h5">Add Advertisement</h3>
                <p class="text-muted">Upload a new advertisement to monetize the website</p>
                <a href="index.php?tab=advertisements&action=add" class="btn btn-warning">Upload Ad</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Articles -->
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-newspaper me-2"></i> Recent Articles</h5>
                    <a href="index.php?tab=news" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentArticles)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-file-earmark-x" style="font-size: 3rem; color: #d9d9d9;"></i>
                        <p class="mt-3 text-muted">No articles yet</p>
                        <a href="index.php?tab=news&action=add" class="btn btn-sm btn-primary">Add First Article</a>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recentArticles as $article): ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1"><?php echo htmlspecialchars($article['title']); ?></h6>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar3"></i>
                                            <?php echo (new DateTime($article['created_at']))->format('M j, Y'); ?>
                                        </small>
                                    </div>
                                    <a href="index.php?tab=news&action=edit&id=<?php echo $article['id']; ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Upcoming Events -->
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-calendar-event me-2"></i> Upcoming Events</h5>
                    <a href="index.php?tab=events" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
            </div>
            <div class="card-body p-0">
                <?php if (empty($upcomingEvents)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-calendar-x" style="font-size: 3rem; color: #d9d9d9;"></i>
                        <p class="mt-3 text-muted">No upcoming events</p>
                        <a href="index.php?tab=events&action=add" class="btn btn-sm btn-primary">Add First Event</a>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($upcomingEvents as $event): ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1"><?php echo htmlspecialchars($event['title']); ?></h6>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar3"></i>
                                            <?php 
                                                $eventDate = new DateTime($event['event_date']);
                                                echo $eventDate->format('M j, Y');
                                                
                                                if (!empty($event['event_time'])) {
                                                    $eventTime = new DateTime($event['event_time']);
                                                    echo ' at ' . $eventTime->format('g:i A');
                                                }
                                            ?>
                                        </small>
                                    </div>
                                    <a href="index.php?tab=events&action=edit&id=<?php echo $event['id']; ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
