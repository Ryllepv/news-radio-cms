<?php
// Prevent direct access
if (!defined('ADMIN_PAGE')) {
    header('Location: ../index.php');
    exit();
}

$editMode = false;
$programData = [];    // Check if editing existing program
$description = 'Tune in for the latest updates.';
$selectedDays = [];
$imagePath = '';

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
    
    if (!empty($programData)) {
        // Get program details from first row (should be the same for all days)
        $description = $programData[0]['description'] ?? 'Tune in for the latest updates.';
        $imagePath = $programData[0]['image_path'] ?? '';
        
        // Build selected days array
        foreach ($programData as $program) {
            $selectedDays[] = $program['day_of_week'];
        }
    } else {
        header('Location: index.php?tab=schedule&error=Program not found');
        exit();
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $programName = trim($_POST['program_name'] ?? '');
    $timeSlot = trim($_POST['time_slot'] ?? '');
    $description = trim($_POST['description'] ?? 'Tune in for the latest updates.');
    $selectedDays = $_POST['days'] ?? [];
    $oldProgramName = trim($_POST['old_program_name'] ?? '');
    $oldTimeSlot = trim($_POST['old_time_slot'] ?? '');
    
    // Validate inputs
    if (empty($programName) || empty($timeSlot) || empty($selectedDays)) {
        $error = "Please fill in all required fields and select at least one day.";
    } else {
        try {
            // Begin transaction
            $pdo->beginTransaction();
            
            // Handle image upload
            $uploadedImagePath = '';
            if (isset($_FILES['program_image']) && $_FILES['program_image']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = '../uploads/program_images/';
                // Create directory if it doesn't exist
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $filename = uniqid() . '_' . basename($_FILES['program_image']['name']);
                $target_path = $upload_dir . $filename;
                
                if (move_uploaded_file($_FILES['program_image']['tmp_name'], $target_path)) {
                    $uploadedImagePath = 'uploads/program_images/' . $filename;
                } else {
                    throw new Exception("Failed to upload image.");
                }
            }
            
            // If editing, delete the old program entries
            if ($editMode) {
                $stmt = $pdo->prepare("DELETE FROM program_schedule WHERE program_name = ? AND time_slot = ?");
                $stmt->execute([$oldProgramName, $oldTimeSlot]);
            }
            
            // Insert new program entries for each selected day
            $stmt = $pdo->prepare("INSERT INTO program_schedule (program_name, day_of_week, time_slot, description, image_path) VALUES (?, ?, ?, ?, ?)");
            
            foreach ($selectedDays as $day) {
                // Use uploaded image if available, otherwise keep existing or none
                $finalImagePath = !empty($uploadedImagePath) ? $uploadedImagePath : $imagePath;
                
                $stmt->execute([
                    $programName,
                    $day,
                    $timeSlot,
                    $description,
                    $finalImagePath
                ]);
            }
            
            // Commit the transaction
            $pdo->commit();
            
            header('Location: index.php?tab=schedule&message=' . urlencode("Program " . ($editMode ? "updated" : "added") . " successfully!"));
            exit();
            
        } catch (Exception $e) {
            // Rollback on error
            $pdo->rollBack();
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center">
        <div class="me-3">
            <i class="bi bi-calendar3-week fs-1 text-muted"></i>
        </div>
        <div>
            <h1 class="h3 mb-1"><?php echo $editMode ? 'Edit' : 'Add'; ?> Program</h1>
            <p class="text-muted mb-0">Manage program details and schedule</p>
        </div>
    </div>
    <a href="index.php?tab=schedule" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back to Program Schedule
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-header py-3">
        <h5 class="card-title mb-0">
            <i class="bi bi-calendar-plus text-primary"></i>
            <?php echo $editMode ? 'Update Program Details' : 'Enter Program Details'; ?>
        </h5>
    </div>
    <div class="card-body">
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="index.php?tab=schedule&action=edit<?php echo $editMode ? '&program=' . urlencode($programName) . '&time=' . urlencode($timeSlot) : ''; ?>" method="post" enctype="multipart/form-data">
            <?php if ($editMode): ?>
                <input type="hidden" name="old_program_name" value="<?php echo htmlspecialchars($programName); ?>">
                <input type="hidden" name="old_time_slot" value="<?php echo htmlspecialchars($timeSlot); ?>">
            <?php endif; ?>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Program Name <span class="text-danger">*</span></label>
                    <input type="text" name="program_name" class="form-control" required
                           value="<?php echo htmlspecialchars($editMode ? $programName : ''); ?>">
                    <div class="form-text">Enter the title of the radio program</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Time Slot <span class="text-danger">*</span></label>
                    <input type="text" name="time_slot" class="form-control" required
                           placeholder="e.g. 6:00 AM - 9:00 AM" 
                           value="<?php echo htmlspecialchars($editMode ? $timeSlot : ''); ?>">
                    <div class="form-text">Enter time in format: 6:00 AM - 9:00 AM</div>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Days <span class="text-danger">*</span></label>
                <div class="d-flex flex-wrap gap-3">
                    <?php 
                    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                    foreach ($days as $day): 
                        $isChecked = in_array($day, $selectedDays);
                    ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="days[]" 
                                   value="<?php echo $day; ?>" id="day_<?php echo $day; ?>"
                                   <?php echo $isChecked ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="day_<?php echo $day; ?>">
                                <?php echo $day; ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="form-text">Select the days this program airs</div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($description); ?></textarea>
                <div class="form-text">Brief description of the program (optional)</div>
            </div>
            
            <div class="mb-4">
                <label class="form-label">Program Image</label>
                <input type="file" name="program_image" class="form-control" accept="image/*">
                <div class="form-text">Upload an image for the program (optional)</div>
                
                <?php if (!empty($imagePath) && file_exists('../' . $imagePath)): ?>
                    <div class="mt-2">
                        <p class="mb-1">Current Image:</p>
                        <img src="../<?php echo htmlspecialchars($imagePath); ?>" alt="Program Image" class="img-thumbnail" style="max-height: 150px;">
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i> <?php echo $editMode ? 'Update' : 'Save'; ?> Program
                </button>
                <a href="index.php?tab=schedule" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<!-- Tips Section -->
<div class="card mt-4">
    <div class="card-header py-3">
        <h5 class="card-title mb-0">
            <i class="bi bi-lightbulb text-warning"></i> Tips for Program Management
        </h5>
    </div>
    <div class="card-body">
        <ul class="mb-0">
            <li><strong>Consistent Naming:</strong> Use clear, consistent program names across the website.</li>
            <li><strong>Time Format:</strong> Use the format "6:00 AM - 9:00 AM" for time slots.</li>
            <li><strong>Multiple Days:</strong> If a program airs on multiple days with the same time, select all applicable days.</li>
            <li><strong>Images:</strong> For best results, use images that are 16:9 aspect ratio.</li>
        </ul>
    </div>
</div>
