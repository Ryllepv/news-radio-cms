<?php
// Prevent direct access
if (!defined('ADMIN_PAGE')) {
    header('Location: ../index.php');
    exit();
}

// Include the HolidayAPI class
require_once '../includes/HolidayAPI.php';

$message = '';
$error = '';
$syncResults = [];

$holidayAPI = new HolidayAPI($pdo);

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['sync_year'])) {
        $year = intval($_POST['year']);
        if ($year >= 2020 && $year <= 2030) {
            try {
                $results = $holidayAPI->autoSyncHolidays($year, $year);
                $syncResults = $results;
                $message = "Holiday sync completed for $year!";
            } catch (Exception $e) {
                $error = "Sync failed: " . $e->getMessage();
            }
        } else {
            $error = "Invalid year. Please enter a year between 2020 and 2030.";
        }
    } elseif (isset($_POST['sync_range'])) {
        $startYear = intval($_POST['start_year']);
        $endYear = intval($_POST['end_year']);
        
        if ($startYear >= 2020 && $endYear <= 2030 && $startYear <= $endYear) {
            try {
                $results = $holidayAPI->autoSyncHolidays($startYear, $endYear);
                $syncResults = $results;
                $message = "Holiday sync completed for $startYear-$endYear!";
            } catch (Exception $e) {
                $error = "Sync failed: " . $e->getMessage();
            }
        } else {
            $error = "Invalid year range. Please enter valid years between 2020 and 2030.";
        }
    } elseif (isset($_POST['predict_only'])) {
        $year = intval($_POST['predict_year']);
        
        if ($year >= 2020 && $year <= 2030) {
            try {
                $predictedHolidays = $holidayAPI->predictHolidaysForYear($year);
                $syncResults = ['predicted' => $predictedHolidays];
                $message = "Successfully predicted holidays for $year (no changes made to database).";
            } catch (Exception $e) {
                $error = "Prediction failed: " . $e->getMessage();
            }
        } else {
            $error = "Invalid year. Please enter a year between 2020 and 2030.";
        }
    }
}

// Get API configuration
$stmt = $pdo->query("SELECT * FROM system_settings WHERE setting_key = 'holiday_api_key'");
$apiKeySetting = $stmt->fetch(PDO::FETCH_ASSOC);
$apiKeyExists = !empty($apiKeySetting['setting_value']);

// Get years that already have holidays
$stmt = $pdo->query("SELECT DISTINCT YEAR(date) as year FROM philippine_holidays ORDER BY year ASC");
$existingYears = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Current year and next year for default values
$currentYear = date('Y');
$nextYear = $currentYear + 1;
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center">
        <div class="me-3">
            <i class="bi bi-cloud-arrow-down fs-1 text-muted"></i>
        </div>
        <div>
            <h1 class="h3 mb-1">Holiday API Synchronization</h1>
            <p class="text-muted mb-0">Import holidays from external API services</p>
        </div>
    </div>
    <div>
        <a href="index.php?tab=holidays" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Holidays
        </a>
    </div>
</div>

<?php if (!$apiKeyExists): ?>
<div class="alert alert-warning">
    <i class="bi bi-exclamation-triangle me-2"></i>
    <strong>API Key Not Found</strong> - Please configure your Holiday API key in settings first.
    <a href="index.php?tab=settings" class="alert-link">Go to Settings</a>
</div>
<?php endif; ?>

<div class="row">
    <!-- Sync Tools -->
    <div class="col-lg-7 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-arrow-repeat me-2"></i>Synchronize Holidays
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <!-- Sync Single Year -->
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header bg-light">
                                <i class="bi bi-calendar me-2"></i>Sync Single Year
                            </div>
                            <div class="card-body">
                                <form action="index.php?tab=holidays&action=sync" method="post">
                                    <div class="mb-3">
                                        <label for="year" class="form-label">Select Year</label>
                                        <select class="form-select" id="year" name="year" required>
                                            <?php for ($y = 2020; $y <= 2030; $y++): ?>
                                                <option value="<?= $y ?>" <?= $y == $nextYear ? 'selected' : '' ?>><?= $y ?></option>
                                            <?php endfor; ?>
                                        </select>
                                    </div>
                                    <button type="submit" name="sync_year" class="btn btn-primary w-100" <?= !$apiKeyExists ? 'disabled' : '' ?>>
                                        <i class="bi bi-cloud-download"></i> Sync Holidays
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sync Range of Years -->
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header bg-light">
                                <i class="bi bi-calendar-range me-2"></i>Sync Multiple Years
                            </div>
                            <div class="card-body">
                                <form action="index.php?tab=holidays&action=sync" method="post">
                                    <div class="mb-3">
                                        <label for="start_year" class="form-label">Start Year</label>
                                        <select class="form-select" id="start_year" name="start_year" required>
                                            <?php for ($y = 2020; $y <= 2030; $y++): ?>
                                                <option value="<?= $y ?>" <?= $y == $currentYear ? 'selected' : '' ?>><?= $y ?></option>
                                            <?php endfor; ?>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="end_year" class="form-label">End Year</label>
                                        <select class="form-select" id="end_year" name="end_year" required>
                                            <?php for ($y = 2020; $y <= 2030; $y++): ?>
                                                <option value="<?= $y ?>" <?= $y == $nextYear + 1 ? 'selected' : '' ?>><?= $y ?></option>
                                            <?php endfor; ?>
                                        </select>
                                    </div>
                                    <button type="submit" name="sync_range" class="btn btn-primary w-100" <?= !$apiKeyExists ? 'disabled' : '' ?>>
                                        <i class="bi bi-cloud-download"></i> Sync Range
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Predict Holidays (No API) -->
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header bg-light">
                                <i class="bi bi-calendar-event me-2"></i>Predict Holidays (No API Required)
                            </div>
                            <div class="card-body">
                                <form action="index.php?tab=holidays&action=sync" method="post" class="row align-items-end">
                                    <div class="col-md-6 mb-3">
                                        <label for="predict_year" class="form-label">Year to Predict</label>
                                        <select class="form-select" id="predict_year" name="predict_year" required>
                                            <?php for ($y = 2020; $y <= 2030; $y++): ?>
                                                <option value="<?= $y ?>" <?= $y == $nextYear ? 'selected' : '' ?>><?= $y ?></option>
                                            <?php endfor; ?>
                                        </select>
                                        <small class="form-text text-muted">Predicts regular holidays based on patterns</small>
                                    </div>
                                    <div class="col-md-6">
                                        <button type="submit" name="predict_only" class="btn btn-outline-primary w-100">
                                            <i class="bi bi-eye"></i> Preview Predicted Holidays
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sync Status -->
    <div class="col-lg-5 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i>Sync Status
            </div>
            <div class="card-body">
                <h5>Years with Holiday Data</h5>
                <div class="mb-4">
                    <?php if (!empty($existingYears)): ?>
                        <?php foreach ($existingYears as $year): ?>
                            <span class="badge bg-success me-2 mb-2"><?= $year ?></span>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">No holiday data yet. Use the sync tools to add holidays.</p>
                    <?php endif; ?>
                </div>
                
                <h5>About Holiday Sync</h5>
                <ul>
                    <li>Uses <a href="https://holidayapi.com" target="_blank">HolidayAPI.com</a> to fetch Philippine holidays</li>
                    <li>Synced holidays will be added to the website calendar</li>
                    <li>Duplicate holidays will be updated, not duplicated</li>
                    <li>"Predict" feature can be used when API limit is reached</li>
                </ul>
                
                <div class="alert alert-info">
                    <i class="bi bi-lightbulb me-2"></i>
                    The free API plan has a limit of 10 requests per month. Use the predict feature for future years to save API calls.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Results Section -->
<?php if (!empty($syncResults)): ?>
<div class="card mt-2">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="bi bi-list-check me-2"></i>Sync Results
        </div>
    </div>
    <div class="card-body">
        <?php if (isset($syncResults['added']) && count($syncResults['added']) > 0): ?>
            <h5 class="text-success"><i class="bi bi-plus-circle"></i> Added Holidays (<?= count($syncResults['added']) ?>)</h5>
            <div class="table-responsive mb-4">
                <table class="table table-sm table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Holiday Name</th>
                            <th>Date</th>
                            <th>Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($syncResults['added'] as $holiday): ?>
                            <tr>
                                <td><?= htmlspecialchars($holiday['name']) ?></td>
                                <td><?= date('F j, Y', strtotime($holiday['date'])) ?></td>
                                <td><?= ucfirst($holiday['type']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
        
        <?php if (isset($syncResults['updated']) && count($syncResults['updated']) > 0): ?>
            <h5 class="text-primary"><i class="bi bi-pencil"></i> Updated Holidays (<?= count($syncResults['updated']) ?>)</h5>
            <div class="table-responsive mb-4">
                <table class="table table-sm table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Holiday Name</th>
                            <th>Date</th>
                            <th>Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($syncResults['updated'] as $holiday): ?>
                            <tr>
                                <td><?= htmlspecialchars($holiday['name']) ?></td>
                                <td><?= date('F j, Y', strtotime($holiday['date'])) ?></td>
                                <td><?= ucfirst($holiday['type']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
        
        <?php if (isset($syncResults['unchanged']) && count($syncResults['unchanged']) > 0): ?>
            <h5 class="text-secondary"><i class="bi bi-dash-circle"></i> Unchanged Holidays (<?= count($syncResults['unchanged']) ?>)</h5>
            <div class="table-responsive mb-4">
                <table class="table table-sm table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Holiday Name</th>
                            <th>Date</th>
                            <th>Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($syncResults['unchanged'] as $holiday): ?>
                            <tr>
                                <td><?= htmlspecialchars($holiday['name']) ?></td>
                                <td><?= date('F j, Y', strtotime($holiday['date'])) ?></td>
                                <td><?= ucfirst($holiday['type']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
        
        <?php if (isset($syncResults['predicted']) && count($syncResults['predicted']) > 0): ?>
            <h5 class="text-warning"><i class="bi bi-eye"></i> Predicted Holidays (<?= count($syncResults['predicted']) ?>)</h5>
            <div class="alert alert-info">These are predicted holidays based on patterns. Click "Add to Database" to save them.</div>
            <div class="table-responsive mb-4">
                <table class="table table-sm table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Holiday Name</th>
                            <th>Date</th>
                            <th>Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($syncResults['predicted'] as $holiday): ?>
                            <tr>
                                <td><?= htmlspecialchars($holiday['name']) ?></td>
                                <td><?= date('F j, Y', strtotime($holiday['date'])) ?></td>
                                <td><?= ucfirst($holiday['type']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <form action="index.php?tab=holidays&action=sync" method="post">
                    <input type="hidden" name="add_predicted" value="1">
                    <input type="hidden" name="year" value="<?= $year ?? $currentYear ?>">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-plus-circle"></i> Add These Predictions to Database
                    </button>
                </form>
            </div>
        <?php endif; ?>
        
        <?php if (isset($syncResults['errors']) && count($syncResults['errors']) > 0): ?>
            <h5 class="text-danger"><i class="bi bi-exclamation-triangle"></i> Errors</h5>
            <ul class="list-group mb-4">
                <?php foreach ($syncResults['errors'] as $error): ?>
                    <li class="list-group-item list-group-item-danger"><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>
