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

// Redirect to the new tabbed interface, preserving query parameters for editing
$params = [];
if (isset($_GET['program'])) {
    $params[] = 'program=' . urlencode($_GET['program']);
}
if (isset($_GET['time'])) {
    $params[] = 'time=' . urlencode($_GET['time']);
}
if (isset($_GET['message'])) {
    $params[] = 'message=' . urlencode($_GET['message']);
}

// Construct the redirect URL
$redirectURL = 'index.php?tab=schedule&action=edit';
if (!empty($params)) {
    $redirectURL .= '&' . implode('&', $params);
}

header('Location: ' . $redirectURL);
exit();

if (isset($_GET['program']) && isset($_GET['time'])) {
    $editMode = true;
    $programName = $_GET['program'];
    $timeSlot = $_GET['time'];
    
    // Fetch existing program data
    $stmt = $pdo->prepare("SELECT * FROM program_schedule WHERE program_name = ? AND time_slot = ? ORDER BY 
        CASE 
            WHEN day_of_week = 'Monday' THEN 1
            WHEN day_of_week = 'Tuesday' THEN 2
            WHEN day_of_week = 'Wednesday' THEN 3
            WHEN day_of_week = 'Thursday' THEN 4
            WHEN day_of_week = 'Friday' THEN 5
            WHEN day_of_week = 'Saturday' THEN 6
            WHEN day_of_week = 'Sunday' THEN 7
        END");
    $stmt->execute([$programName, $timeSlot]);
    $programData = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($programData)) {
        $error = "Program not found.";
        $editMode = false;
    } else {
        // Get the description from the first record
        $description = $programData[0]['description'] ?? 'Tune in for the latest updates.';
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $programName = trim($_POST['program_name'] ?? '');
    $timeSlot = trim($_POST['time_slot'] ?? '');
    $selectedDays = $_POST['days'] ?? [];
    $oldProgramName = $_POST['old_program_name'] ?? '';
    $oldTimeSlot = $_POST['old_time_slot'] ?? '';
    $description = trim($_POST['description'] ?? 'Tune in for the latest updates.');

    if ($programName && $timeSlot && !empty($selectedDays)) {
        try {
            $pdo->beginTransaction();

            // Handle image upload
            $image_path = null;
            if (isset($_FILES['program_image']) && $_FILES['program_image']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = '../uploads/programs/';
                
                // Create directory if it doesn't exist
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                // Get file info
                $file_info = pathinfo($_FILES['program_image']['name']);
                $file_ext = strtolower($file_info['extension']);
                
                // Validate image extension
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                if (!in_array($file_ext, $allowed_extensions)) {
                    throw new Exception("Invalid file type. Allowed types: " . implode(', ', $allowed_extensions));
                }
                
                // Generate a clean filename with original extension
                $clean_filename = preg_replace('/[^a-z0-9]+/', '-', strtolower($programName));
                $filename = uniqid() . '_' . $clean_filename . '.' . $file_ext;
                $target_path = $upload_dir . $filename;
                $db_image_path = 'uploads/programs/' . $filename; // Store path relative to root directory
                
                if (move_uploaded_file($_FILES['program_image']['tmp_name'], $target_path)) {
                    $image_path = $db_image_path;
                }
            } else if ($editMode && isset($_POST['current_image_path']) && !empty($_POST['current_image_path'])) {
                // Keep existing image if no new one uploaded
                $image_path = $_POST['current_image_path'];
            }

            // If editing, handle differently to prevent duplication
            if ($editMode && $oldProgramName && $oldTimeSlot) {
                // Get existing days in the database
                $stmt = $pdo->prepare("SELECT id, day_of_week FROM program_schedule WHERE program_name = ? AND time_slot = ?");
                $stmt->execute([$oldProgramName, $oldTimeSlot]);
                $existingEntries = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                // Create maps for easier access
                $existingDayMap = [];
                foreach ($existingEntries as $entry) {
                    $existingDayMap[$entry['day_of_week']] = $entry['id'];
                }
                
                // Update existing entries and add new ones if needed
                foreach ($selectedDays as $day) {
                    if (isset($existingDayMap[$day])) {
                        // Update existing entry
                        $stmt = $pdo->prepare("UPDATE program_schedule SET 
                            program_name = ?, 
                            time_slot = ?,
                            description = ?
                            " . ($image_path ? ", image_path = ?" : "") . "
                            WHERE id = ?");
                        
                        $params = [$programName, $timeSlot, $description];
                        if ($image_path) {
                            $params[] = $image_path;
                        }
                        $params[] = $existingDayMap[$day];
                        
                        $stmt->execute($params);
                        
                        // Remove from map to track which ones were updated
                        unset($existingDayMap[$day]);
                    } else {
                        // Insert new day
                        $stmt = $pdo->prepare("INSERT INTO program_schedule (program_name, day_of_week, time_slot, image_path, description) VALUES (?, ?, ?, ?, ?)");
                        $stmt->execute([$programName, $day, $timeSlot, $image_path, $description]);
                    }
                }
                
                // Delete days that are no longer selected
                foreach ($existingDayMap as $day => $id) {
                    $stmt = $pdo->prepare("DELETE FROM program_schedule WHERE id = ?");
                    $stmt->execute([$id]);
                }
            } else {
                // For new program, simply insert
                $stmt = $pdo->prepare("INSERT INTO program_schedule (program_name, day_of_week, time_slot, image_path, description) VALUES (?, ?, ?, ?, ?)");
                
                foreach ($selectedDays as $day) {
                    $stmt->execute([$programName, $day, $timeSlot, $image_path, $description]);
                }
            }

            $pdo->commit();
            $message = $editMode ? "Program updated successfully!" : "Program added successfully!";
            
            // Redirect to program list after successful edit
            header("Location: schedule_manage.php?message=" . urlencode($message));
            exit();
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Error saving program: " . $e->getMessage();
        }
    } else {
        if (!$programName) $error = "Program name is required.";
        elseif (!$timeSlot) $error = "Time slot is required.";
        elseif (empty($selectedDays)) $error = "At least one day must be selected.";
    }
}

// Get current selected days and image path for edit mode
$selectedDays = [];
$currentImagePath = '';
if ($editMode && !empty($programData)) {
    $selectedDays = array_column($programData, 'day_of_week');
    $programName = $programData[0]['program_name'];
    $timeSlot = $programData[0]['time_slot'];
    $currentImagePath = $programData[0]['image_path'] ?? '';
    $description = $programData[0]['description'] ?? 'Tune in for the latest updates.';
}

$daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $editMode ? 'Edit' : 'Add'; ?> Program Schedule - Admin</title>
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
            max-width: 900px;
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
        .btn-outline-primary {
            color: #003366;
            border-color: #003366;
        }
        .btn-outline-primary:hover {
            background-color: #003366;
            color: white;
        }
        .image-upload-preview {
            width: 100%;
            height: 200px;
            border: 1px solid #ddd;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            background-color: #f9f9f9;
            position: relative;
            margin-bottom: 10px;
            border-radius: 4px;
        }
        .preview-image {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        .no-image {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #aaa;
        }
        .form-check-input:checked {
            background-color: #003366;
            border-color: #003366;
        }
        .days-container {
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 15px;
            background-color: #f9f9f9;
            margin-bottom: 20px;
        }
        .day-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .day-check {
            flex: 1;
            min-width: 120px;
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
        <h1 class="h3"><?php echo $editMode ? 'Edit' : 'Add'; ?> Program Schedule</h1>
        <a href="schedule_manage.php" class="btn btn-outline-primary">
            <i class="bi bi-arrow-left"></i> Back to Schedule
        </a>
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

    <div class="card">
        <div class="card-header py-3">
            <i class="bi bi-calendar-check"></i> Program Details
        </div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <?php if ($editMode): ?>
                    <input type="hidden" name="old_program_name" value="<?php echo htmlspecialchars($programData[0]['program_name']); ?>">
                    <input type="hidden" name="old_time_slot" value="<?php echo htmlspecialchars($programData[0]['time_slot']); ?>">
                    <?php if (!empty($currentImagePath)): ?>
                        <input type="hidden" name="current_image_path" value="<?php echo htmlspecialchars($currentImagePath); ?>">
                    <?php endif; ?>
                <?php endif; ?>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="program_name" class="form-label">Program Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="program_name" name="program_name" required value="<?php echo htmlspecialchars($programName ?? ''); ?>" placeholder="Enter program name">
                    </div>
                    
                    <div class="col-md-6">
                        <label for="time_slot" class="form-label">Time Slot <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="time_slot" name="time_slot" required value="<?php echo htmlspecialchars($timeSlot ?? ''); ?>" placeholder="e.g., 6:00 AM - 9:00 AM">
                        <div class="form-text">Format: "6:00 AM - 9:00 AM" or "18:00 - 21:00"</div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Program Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($description); ?></textarea>
                    <div class="form-text">Brief description of the program that will be displayed on the website</div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Program Image</label>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="image-upload-preview">
                                <?php if ($editMode && !empty($currentImagePath)): ?>
                                    <img src="../<?php echo htmlspecialchars($currentImagePath); ?>" alt="Program Image" class="preview-image">
                                <?php else: ?>
                                    <div class="no-image">
                                        <i class="bi bi-image" style="font-size: 48px;"></i>
                                        <p>No image selected</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <input type="file" class="form-control" name="program_image" id="program_image" accept="image/*">
                            <div class="form-text">Recommended size: 400x300 pixels. Allowed types: JPG, PNG, GIF, WebP</div>
                            
                            <?php if ($editMode && !empty($currentImagePath)): ?>
                                <div class="form-text mt-2">Current image: <?php echo basename($currentImagePath); ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Days <span class="text-danger">*</span></label>
                    <div class="days-container">
                        <div class="row mb-2">
                            <?php foreach ($daysOfWeek as $day): ?>
                                <div class="col-md-4 col-sm-6 mb-2">
                                    <div class="form-check">
                                        <input type="checkbox" 
                                               class="form-check-input" 
                                               name="days[]" 
                                               value="<?php echo $day; ?>" 
                                               id="day_<?php echo strtolower($day); ?>"
                                               <?php echo in_array($day, $selectedDays) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="day_<?php echo strtolower($day); ?>">
                                            <?php echo $day; ?>
                                        </label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="mt-3">
                            <strong>Quick Select:</strong>
                            <div class="btn-group mt-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="selectDays(['Monday','Tuesday','Wednesday','Thursday','Friday'])">Weekdays (Mon-Fri)</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="selectDays(['Saturday','Sunday'])">Weekends</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="selectDays(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'])">All Days</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearDays()">Clear All</button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> <?php echo $editMode ? 'Update' : 'Add'; ?> Program
                    </button>
                    <a href="schedule_manage.php" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
    
    <div class="card mt-4">
        <div class="card-header py-3">
            <i class="bi bi-lightbulb"></i> Tips
        </div>
        <div class="card-body">
            <ul class="mb-0">
                <li>Use clear, descriptive program names</li>
                <li>Include AM/PM in time slots for clarity (e.g., "6:00 AM - 9:00 AM")</li>
                <li>Use consistent time format across all programs</li>
                <li>Upload program-specific images when available for better branding</li>
                <li>Select the exact days this program airs for accurate scheduling</li>
            </ul>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function selectDays(days) {
    // Clear all checkboxes first
    const checkboxes = document.querySelectorAll('input[name="days[]"]');
    checkboxes.forEach(cb => cb.checked = false);
    
    // Check selected days
    days.forEach(day => {
        const checkbox = document.getElementById('day_' + day.toLowerCase());
        if (checkbox) checkbox.checked = true;
    });
}

function clearDays() {
    const checkboxes = document.querySelectorAll('input[name="days[]"]');
    checkboxes.forEach(cb => cb.checked = false);
}

document.getElementById('program_image').onchange = function(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewContainer = document.querySelector('.image-upload-preview');
            previewContainer.innerHTML = `<img src="${e.target.result}" alt="Preview" class="preview-image">`;
        };
        reader.readAsDataURL(file);
    }
};
</script>
</body>
</html>
