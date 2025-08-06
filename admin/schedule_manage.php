<?php
session_start();
require_once '../config/db.php';
require_once '../includes/auth.php';

// Set timezone to Asia/Manila
date_default_timezone_set('Asia/Manila');

// Check if the user is logged in
if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

// Redirect to the new tabbed interface
header('Location: index.php?tab=schedule');
exit();

// Fetch and group program schedule
$stmt = $pdo->query("SELECT * FROM program_schedule ORDER BY 
    STR_TO_DATE(SUBSTRING_INDEX(time_slot, ' - ', 1), '%l:%i %p'),
    program_name,
    CASE 
        WHEN day_of_week = 'Monday' THEN 1
        WHEN day_of_week = 'Tuesday' THEN 2
        WHEN day_of_week = 'Wednesday' THEN 3
        WHEN day_of_week = 'Thursday' THEN 4
        WHEN day_of_week = 'Friday' THEN 5
        WHEN day_of_week = 'Saturday' THEN 6
        WHEN day_of_week = 'Sunday' THEN 7
        ELSE 8
    END");
$schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Group programs by name and time slot
$groupedPrograms = [];
foreach ($schedules as $schedule) {
    $key = $schedule['program_name'] . '|' . $schedule['time_slot'];
    $groupedPrograms[$key]['program_name'] = $schedule['program_name'];
    $groupedPrograms[$key]['time_slot'] = $schedule['time_slot'];
    $groupedPrograms[$key]['description'] = $schedule['description'] ?? 'Tune in for the latest updates.';
    $groupedPrograms[$key]['image_path'] = $schedule['image_path'] ?? '';
    $groupedPrograms[$key]['days'][] = $schedule['day_of_week'];
    $groupedPrograms[$key]['ids'][] = $schedule['id'];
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Program Schedule - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }
        .navbar {
            background-color: #003366 !important;
        }
        .container {
            max-width: 1200px;
        }
        .card {
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            margin-bottom: 20px;
        }
        .card-header {
            background-color: #fff;
            border-bottom: 2px solid #f0f0f0;
            font-weight: bold;
            color: #003366;
        }
        .btn-primary {
            background-color: #003366;
            border-color: #003366;
        }
        .btn-primary:hover {
            background-color: #1890ff;
            border-color: #1890ff;
        }
        .program-days {
            background-color: #e6f7ff;
            color: #1890ff;
            border-radius: 4px;
            padding: 4px 8px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .table-hover tbody tr:hover {
            background-color: rgba(0, 51, 102, 0.05);
        }
        .stat-card {
            border-radius: 8px;
            padding: 20px;
            background: linear-gradient(to right, #003366, #1890ff);
            color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
        }
        .program-image-thumbnail {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 4px;
        }
        .program-image-container {
            width: 40px;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-broadcast"></i> K5 Admin
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="schedule_manage.php">Program Schedule</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../index.php" target="_blank">View Website</a>
                </li>
            </ul>
            <div class="navbar-nav">
                <a class="nav-link" href="logout.php">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </div>
</nav>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Program Schedule Management</h1>
        <div>
            <a href="schedule_edit.php" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Add New Program
            </a>
            <a href="../index.php#schedule" class="btn btn-outline-primary ms-2" target="_blank">
                <i class="bi bi-eye"></i> View Public Schedule
            </a>
        </div>
    </div>
    
    <?php if ($message): ?>
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill"></i> <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle-fill"></i> <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($groupedPrograms); ?></div>
                <div class="stat-label">Total Programs</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($schedules); ?></div>
                <div class="stat-label">Schedule Entries</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-number">
                    <?php 
                    $uniqueDays = [];
                    foreach ($schedules as $schedule) {
                        $uniqueDays[$schedule['day_of_week']] = true;
                    }
                    echo count($uniqueDays);
                    ?>
                </div>
                <div class="stat-label">Days Covered</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header py-3">
            <i class="bi bi-calendar-week"></i> Program Schedule
        </div>
        <div class="card-body p-0">
            <?php if (!empty($groupedPrograms)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th width="40"></th>
                                <th>Program Name</th>
                                <th>Days</th>
                                <th>Time Slot</th>
                                <th>Description</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($groupedPrograms as $program): ?>
                                <tr>
                                    <td class="program-image-container">
                                        <?php if (!empty($program['image_path'])): ?>
                                            <img src="../<?php echo htmlspecialchars($program['image_path']); ?>" 
                                                alt="<?php echo htmlspecialchars($program['program_name']); ?>" 
                                                class="program-image-thumbnail"
                                                data-bs-toggle="tooltip"
                                                title="Program Image">
                                        <?php else: ?>
                                            <i class="bi bi-image text-muted" data-bs-toggle="tooltip" title="No image"></i>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong><?php echo htmlspecialchars($program['program_name']); ?></strong></td>
                                    <td><span class="program-days"><?php echo formatDayRange($program['days']); ?></span></td>
                                    <td><code><?php echo htmlspecialchars($program['time_slot']); ?></code></td>
                                    <td>
                                        <?php 
                                            $desc = htmlspecialchars($program['description'] ?? 'Tune in for the latest updates.');
                                            echo (strlen($desc) > 50) ? substr($desc, 0, 50) . '...' : $desc;
                                        ?>
                                    </td>
                                    <td class="text-end">
                                        <a href="schedule_edit.php?program=<?php echo urlencode($program['program_name']); ?>&time=<?php echo urlencode($program['time_slot']); ?>" 
                                           class="btn btn-sm btn-warning me-1">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <a href="?delete=1&program=<?php echo urlencode($program['program_name']); ?>&time=<?php echo urlencode($program['time_slot']); ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Are you sure you want to delete the program \'<?php echo addslashes($program['program_name']); ?>\'?\n\nThis will remove all schedule entries for this program.')">
                                            <i class="bi bi-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-calendar-x" style="font-size: 3rem; color: #d9d9d9;"></i>
                    <p class="mt-3 text-muted">No programs scheduled yet.</p>
                    <a href="schedule_edit.php" class="btn btn-primary mt-2">Add Your First Program</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header py-3">
            <i class="bi bi-lightbulb"></i> Schedule Management Tips
        </div>
        <div class="card-body">
            <ul class="mb-0">
                <li><strong>Consistent Timing:</strong> Use consistent time formats (e.g., "6:00 AM - 9:00 AM")</li>
                <li><strong>Clear Names:</strong> Use descriptive program names that reflect content</li>
                <li><strong>Day Ranges:</strong> The system automatically groups consecutive days (Mon-Fri, Sat-Sun)</li>
                <li><strong>Program Images:</strong> Add images to make your programs stand out on the website</li>
                <li><strong>Descriptions:</strong> Write engaging descriptions to inform your audience about each program</li>
            </ul>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>
</body>
</html>
