<?php
// Prevent direct access
if (!defined('ADMIN_PAGE')) {
    header('Location: ../index.php');
    exit();
}

// Handle holiday deletion
if (isset($_GET['delete'])) {
    $holidayId = intval($_GET['delete']);
    
    try {
        $stmt = $pdo->prepare("DELETE FROM philippine_holidays WHERE id = ?");
        $stmt->execute([$holidayId]);
        $message = "Holiday deleted successfully!";
    } catch (Exception $e) {
        $error = "Error deleting holiday: " . $e->getMessage();
    }
}

// Fetch all holidays grouped by year
$stmt = $pdo->query("SELECT * FROM philippine_holidays ORDER BY date DESC");
$allHolidays = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Group holidays by year for easier display
$holidaysByYear = [];
foreach ($allHolidays as $holiday) {
    $year = date('Y', strtotime($holiday['date']));
    $holidaysByYear[$year][] = $holiday;
}

// Reverse years so most recent are first
krsort($holidaysByYear);

// Get stats
$totalHolidays = count($allHolidays);
$currentYear = date('Y');
$currentYearHolidays = count($holidaysByYear[$currentYear] ?? []);
$nextYear = $currentYear + 1;
$nextYearHolidays = count($holidaysByYear[$nextYear] ?? []);

// Get next upcoming holiday
$upcomingHoliday = null;
$stmt = $pdo->query("SELECT * FROM philippine_holidays WHERE date >= CURDATE() ORDER BY date ASC LIMIT 1");
$upcomingHoliday = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center">
        <div class="me-3">
            <i class="bi bi-calendar-heart fs-1 text-muted"></i>
        </div>
        <div>
            <h1 class="h3 mb-1">Holidays Management</h1>
            <p class="text-muted mb-0">Manage official holidays and observances</p>
        </div>
    </div>
    <div>
        <a href="index.php?tab=holidays&action=add" class="btn btn-primary me-2">
            <i class="bi bi-plus-circle"></i> Add Holiday
        </a>
        <a href="index.php?tab=holidays&action=sync" class="btn btn-success">
            <i class="bi bi-arrow-repeat"></i> Sync with API
        </a>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="card bg-primary text-white h-100">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">Total Holidays</h5>
                <p class="card-text display-4 mt-2"><?= $totalHolidays ?></p>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="card bg-success text-white h-100">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title"><?= $currentYear ?> Holidays</h5>
                <p class="card-text display-4 mt-2"><?= $currentYearHolidays ?></p>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="card bg-info text-white h-100">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title"><?= $nextYear ?> Holidays</h5>
                <p class="card-text display-4 mt-2"><?= $nextYearHolidays ?></p>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="card bg-warning h-100">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">Next Holiday</h5>
                <?php if ($upcomingHoliday): ?>
                    <p class="card-text mt-2">
                        <strong><?= htmlspecialchars($upcomingHoliday['name']) ?></strong><br>
                        <span><?= date('F j, Y', strtotime($upcomingHoliday['date'])) ?></span>
                    </p>
                <?php else: ?>
                    <p class="card-text mt-2">No upcoming holidays</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Holiday Accordion -->
<div class="accordion" id="holidaysAccordion">
    <?php if (empty($holidaysByYear)): ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> No holidays found. Add holidays manually or sync with the API.
        </div>
    <?php else: ?>
        <?php $isFirst = true; foreach ($holidaysByYear as $year => $holidays): ?>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button <?= $isFirst ? '' : 'collapsed' ?>" type="button" 
                            data-bs-toggle="collapse" data-bs-target="#collapse<?= $year ?>">
                        <i class="bi bi-calendar-event me-2"></i>
                        <?= $year ?> Holidays
                        <span class="badge bg-primary ms-2"><?= count($holidays) ?></span>
                    </button>
                </h2>
                <div id="collapse<?= $year ?>" class="accordion-collapse collapse <?= $isFirst ? 'show' : '' ?>" 
                     data-bs-parent="#holidaysAccordion">
                    <div class="accordion-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Description</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($holidays as $holiday): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($holiday['name']) ?></td>
                                        <td><?= date('F j, Y', strtotime($holiday['date'])) ?></td>
                                        <td>
                                            <?php 
                                            switch ($holiday['type']) {
                                                case 'national':
                                                    echo '<span class="badge bg-danger">National</span>';
                                                    break;
                                                case 'local':
                                                    echo '<span class="badge bg-success">Local</span>';
                                                    break;
                                                case 'religious':
                                                    echo '<span class="badge bg-info">Religious</span>';
                                                    break;
                                                case 'special_non_working':
                                                    echo '<span class="badge bg-warning">Special Non-working</span>';
                                                    break;
                                                default:
                                                    echo '<span class="badge bg-secondary">Other</span>';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($holiday['description'])): ?>
                                                <?= htmlspecialchars(substr($holiday['description'], 0, 50)) ?>
                                                <?= strlen($holiday['description']) > 50 ? '...' : '' ?>
                                            <?php else: ?>
                                                <span class="text-muted">No description</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="index.php?tab=holidays&action=edit&id=<?= $holiday['id'] ?>" class="btn btn-outline-primary" title="Edit Holiday">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="index.php?tab=holidays&delete=<?= $holiday['id'] ?>" class="btn btn-outline-danger"
                                                   onclick="return confirm('Are you sure you want to delete this holiday?')" title="Delete Holiday">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <?php $isFirst = false; endforeach; ?>
    <?php endif; ?>
</div>

<div class="card mt-4">
    <div class="card-header">
        <i class="bi bi-info-circle me-2"></i>About Holidays
    </div>
    <div class="card-body">
        <p>Holidays are displayed on the website calendar and can be used for planning station events and special broadcasts.</p>
        <p>You can add holidays manually or use the <a href="index.php?tab=holidays&action=sync">API Sync</a> feature to automatically populate Philippine holidays.</p>
        <p><strong>Types of holidays:</strong></p>
        <ul>
            <li><span class="badge bg-danger">National</span> - Regular nationwide holidays</li>
            <li><span class="badge bg-success">Local</span> - Regional or city-specific holidays</li>
            <li><span class="badge bg-info">Religious</span> - Religious observances</li>
            <li><span class="badge bg-warning">Special Non-working</span> - Special non-working days</li>
        </ul>
    </div>
</div>
