<?php
// Prevent direct access
if (!defined('ADMIN_PAGE')) {
    header('Location: ../index.php');
    exit();
}

// Handle advertisement deletion if requested
if (isset($_GET['delete'])) {
    $adId = intval($_GET['delete']);
    
    try {
        // Get the image path before deletion for cleanup
        $stmt = $pdo->prepare("SELECT image_path FROM advertisements WHERE id = ?");
        $stmt->execute([$adId]);
        $ad = $stmt->fetch();
        
        if ($ad) {
            // Delete the image file if it exists and is not a placeholder
            if (!empty($ad['image_path']) && $ad['image_path'] !== 'assets/placeholder.png' && file_exists('../' . $ad['image_path'])) {
                unlink('../' . $ad['image_path']);
            }
            
            // Delete advertisement from database
            $stmt = $pdo->prepare("DELETE FROM advertisements WHERE id = ?");
            $stmt->execute([$adId]);
            
            $message = "Advertisement deleted successfully!";
        } else {
            $error = "Advertisement not found.";
        }
    } catch (Exception $e) {
        $error = "Error deleting advertisement: " . $e->getMessage();
    }
}

// Handle status toggle
if (isset($_GET['toggle_status'])) {
    $adId = intval($_GET['toggle_status']);
    
    try {
        // Get current status
        $stmt = $pdo->prepare("SELECT status FROM advertisements WHERE id = ?");
        $stmt->execute([$adId]);
        $ad = $stmt->fetch();
        
        if ($ad) {
            $newStatus = ($ad['status'] === 'active') ? 'inactive' : 'active';
            
            // Update status
            $stmt = $pdo->prepare("UPDATE advertisements SET status = ? WHERE id = ?");
            $stmt->execute([$newStatus, $adId]);
            
            $message = "Advertisement status updated to " . $newStatus . "!";
        }
    } catch (Exception $e) {
        $error = "Error updating advertisement status: " . $e->getMessage();
    }
}

// Fetch all advertisements
$stmt = $pdo->query("
    SELECT 
        *,
        CASE 
            WHEN end_date IS NOT NULL AND end_date < CURDATE() THEN 'expired'
            WHEN start_date IS NOT NULL AND start_date > CURDATE() THEN 'scheduled'
            ELSE status
        END as display_status
    FROM 
        advertisements 
    ORDER BY 
        created_at DESC
");
$advertisements = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get statistics
$statsStmt = $pdo->query("
    SELECT 
        COUNT(*) as total_ads,
        SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active_ads,
        SUM(CASE WHEN status = 'inactive' THEN 1 ELSE 0 END) as inactive_ads,
        SUM(click_count) as total_clicks,
        SUM(view_count) as total_views
    FROM advertisements
");
$stats = $statsStmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-badge-ad text-primary me-2"></i>Advertisement Management</h2>
    <a href="index.php?tab=advertisements&action=add" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Add New Advertisement
    </a>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?php echo $stats['total_ads']; ?></h4>
                        <p class="mb-0">Total Ads</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-badge-ad-fill" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?php echo $stats['active_ads']; ?></h4>
                        <p class="mb-0">Active Ads</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-check-circle-fill" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?php echo number_format($stats['total_clicks']); ?></h4>
                        <p class="mb-0">Total Clicks</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-cursor-fill" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?php echo number_format($stats['total_views']); ?></h4>
                        <p class="mb-0">Total Views</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-eye-fill" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Advertisements Table -->
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">All Advertisements</h5>
    </div>
    <div class="card-body">
        <?php if (empty($advertisements)): ?>
            <div class="text-center py-4">
                <i class="bi bi-badge-ad text-muted" style="font-size: 3rem;"></i>
                <h4 class="text-muted mt-3">No advertisements found</h4>
                <p class="text-muted">Start by adding your first advertisement.</p>
                <a href="index.php?tab=advertisements&action=add" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Add First Advertisement
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Preview</th>
                            <th>Title</th>
                            <th>Position</th>
                            <th>Status</th>
                            <th>Schedule</th>
                            <th>Clicks</th>
                            <th>Views</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($advertisements as $ad): ?>
                            <tr>
                                <td>
                                    <img src="../<?php echo htmlspecialchars($ad['image_path']); ?>" 
                                         alt="<?php echo htmlspecialchars($ad['title']); ?>"
                                         class="img-thumbnail" style="width: 80px; height: 60px; object-fit: cover;">
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($ad['title']); ?></strong>
                                    <?php if (!empty($ad['description'])): ?>
                                        <br><small class="text-muted"><?php echo htmlspecialchars(substr($ad['description'], 0, 50)) . (strlen($ad['description']) > 50 ? '...' : ''); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?php echo ucfirst(str_replace('_', ' ', $ad['position'])); ?></span>
                                </td>
                                <td>
                                    <?php
                                    $statusClass = '';
                                    $statusText = '';
                                    switch ($ad['display_status']) {
                                        case 'active':
                                            $statusClass = 'success';
                                            $statusText = 'Active';
                                            break;
                                        case 'inactive':
                                            $statusClass = 'secondary';
                                            $statusText = 'Inactive';
                                            break;
                                        case 'expired':
                                            $statusClass = 'danger';
                                            $statusText = 'Expired';
                                            break;
                                        case 'scheduled':
                                            $statusClass = 'warning';
                                            $statusText = 'Scheduled';
                                            break;
                                    }
                                    ?>
                                    <span class="badge bg-<?php echo $statusClass; ?>"><?php echo $statusText; ?></span>
                                </td>
                                <td>
                                    <?php if (!empty($ad['start_date']) || !empty($ad['end_date'])): ?>
                                        <small>
                                            <?php if (!empty($ad['start_date'])): ?>
                                                From: <?php echo date('M j, Y', strtotime($ad['start_date'])); ?><br>
                                            <?php endif; ?>
                                            <?php if (!empty($ad['end_date'])): ?>
                                                To: <?php echo date('M j, Y', strtotime($ad['end_date'])); ?>
                                            <?php endif; ?>
                                        </small>
                                    <?php else: ?>
                                        <span class="text-muted">No schedule</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo number_format($ad['click_count']); ?></td>
                                <td><?php echo number_format($ad['view_count']); ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="index.php?tab=advertisements&action=edit&id=<?php echo $ad['id']; ?>" 
                                           class="btn btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="index.php?tab=advertisements&toggle_status=<?php echo $ad['id']; ?>" 
                                           class="btn btn-outline-<?php echo $ad['status'] === 'active' ? 'warning' : 'success'; ?>" 
                                           title="<?php echo $ad['status'] === 'active' ? 'Deactivate' : 'Activate'; ?>"
                                           onclick="return confirm('Are you sure you want to <?php echo $ad['status'] === 'active' ? 'deactivate' : 'activate'; ?> this advertisement?')">
                                            <i class="bi bi-<?php echo $ad['status'] === 'active' ? 'pause' : 'play'; ?>"></i>
                                        </a>
                                        <a href="index.php?tab=advertisements&delete=<?php echo $ad['id']; ?>" 
                                           class="btn btn-outline-danger" title="Delete"
                                           onclick="return confirm('Are you sure you want to delete this advertisement? This action cannot be undone.')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
