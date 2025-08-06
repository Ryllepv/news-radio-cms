<?php
// Prevent direct access
if (!defined('ADMIN_PAGE')) {
    header('Location: ../index.php');
    exit();
}

$isEdit = ($action === 'edit');
$event = null;
$preselectedType = $_GET['type'] ?? 'event'; // Allow pre-selecting type from URL

// For edit: Get event ID and fetch data
if ($isEdit) {
    $eventId = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($eventId <= 0) {
        header('Location: index.php?tab=events&error=Invalid event ID');
        exit();
    }
    
    // Fetch event data
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->execute([$eventId]);
    $event = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$event) {
        header('Location: index.php?tab=events&error=Event not found');
        exit();
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $event_date = $_POST['event_date'] ?? '';
    $event_time = $_POST['event_time'] ?? '';
    $location = trim($_POST['location'] ?? '');
    $status = $_POST['status'] ?? 'upcoming';
    $event_type = $_POST['event_type'] ?? 'event';
    $imagePath = $isEdit ? ($event['image_path'] ?? '') : '';

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/events/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Validate file
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize = 5 * 1024 * 1024; // 5MB

        if (!in_array($_FILES['image']['type'], $allowedTypes)) {
            $error = "Invalid file type. Please upload JPG, PNG, GIF, or WebP images only.";
        } elseif ($_FILES['image']['size'] > $maxSize) {
            $error = "File too large. Maximum size is 5MB.";
        } else {
            // Generate safe filename
            $fileExtension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $fileName = uniqid() . '_' . time() . '.' . strtolower($fileExtension);
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                // Store relative path for database
                $imagePath = 'uploads/events/' . $fileName;
            } else {
                $error = "Error uploading image. Please try again.";
            }
        }
    }

    // Validate inputs
    if (empty($title)) {
        $error = "Title is required.";
    } elseif (empty($event_date)) {
        $error = "Event date is required.";
    } else {
        try {
            if ($isEdit) {
                // Update existing event
                $stmt = $pdo->prepare("UPDATE events SET title = ?, description = ?, event_date = ?, event_time = ?, location = ?, image_path = ?, status = ?, event_type = ? WHERE id = ?");
                $stmt->execute([$title, $description, $event_date, $event_time ?: null, $location, $imagePath, $status, $event_type, $eventId]);
                $message = "Event updated successfully!";
            } else {
                // Insert new event
                $stmt = $pdo->prepare("INSERT INTO events (title, description, event_date, event_time, location, image_path, status, event_type, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
                $stmt->execute([$title, $description, $event_date, $event_time ?: null, $location, $imagePath, $status, $event_type]);
                $message = "Event created successfully!";
            }

            // Redirect to events list
            header("Location: index.php?tab=events&message=" . urlencode($message));
            exit();
            
        } catch (Exception $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center">
        <div class="me-3">
            <i class="bi bi-calendar-plus fs-1 text-muted"></i>
        </div>
        <div>
            <h1 class="h3 mb-1"><span id="page_action"><?= $isEdit ? 'Edit' : 'Add New' ?></span> <span id="page_type">Event</span></h1>
            <p class="text-muted mb-0">Manage event details and information</p>
        </div>
    </div>
    <div>
        <a href="index.php?tab=events" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Events
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="bi bi-calendar-plus me-2"></i><span id="card_action"><?= $isEdit ? 'Edit' : 'Create' ?></span> <span id="card_type">Event</span>
        </div>
    </div>
    <div class="card-body">
        <form action="index.php?tab=events&action=<?= $isEdit ? 'edit&id=' . $event['id'] : 'add' ?>" method="post" enctype="multipart/form-data">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="title" class="form-label">Event Title</label>
                    <input type="text" class="form-control" id="title" name="title" required 
                           value="<?= htmlspecialchars($isEdit ? $event['title'] : '') ?>">
                </div>
                <div class="col-md-3">
                    <label for="event_type" class="form-label">Type</label>
                    <select class="form-select" id="event_type" name="event_type" onchange="updateFormLabels()">
                        <option value="event" <?= $isEdit && ($event['event_type'] ?? 'event') === 'event' ? 'selected' : (!$isEdit && $preselectedType === 'event' ? 'selected' : '') ?>>Event</option>
                        <option value="holiday" <?= $isEdit && ($event['event_type'] ?? 'event') === 'holiday' ? 'selected' : (!$isEdit && $preselectedType === 'holiday' ? 'selected' : '') ?>>Holiday</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="upcoming" <?= $isEdit && $event['status'] === 'upcoming' ? 'selected' : '' ?>>Upcoming</option>
                        <option value="completed" <?= $isEdit && $event['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                        <option value="cancelled" <?= $isEdit && $event['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="event_date" class="form-label"><span id="date_label">Event</span> Date</label>
                    <input type="date" class="form-control" id="event_date" name="event_date" required 
                           value="<?= $isEdit ? htmlspecialchars($event['event_date']) : '' ?>">
                </div>
                <div class="col-md-4">
                    <label for="event_time" class="form-label"><span id="time_label">Event</span> Time (optional)</label>
                    <input type="time" class="form-control" id="event_time" name="event_time" 
                           value="<?= $isEdit && $event['event_time'] ? htmlspecialchars($event['event_time']) : '' ?>">
                </div>
                <div class="col-md-4">
                    <label for="location" class="form-label"><span id="location_label">Event</span> Location</label>
                    <input type="text" class="form-control" id="location" name="location" 
                           value="<?= htmlspecialchars($isEdit ? $event['location'] : '') ?>">
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-12">
                    <label for="description" class="form-label"><span id="description_label">Event</span> Description</label>
                    <textarea class="form-control" id="description" name="description" rows="5"><?= htmlspecialchars($isEdit ? $event['description'] : '') ?></textarea>
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="image" class="form-label"><span id="image_label">Event</span> Image (optional)</label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    <small class="form-text text-muted">Supported formats: JPG, PNG, GIF, WebP (max 5MB)</small>
                </div>
                <?php if ($isEdit && !empty($event['image_path'])): ?>
                <div class="col-md-6">
                    <label class="form-label">Current Image</label>
                    <div>
                        <img src="../<?= htmlspecialchars($event['image_path']) ?>" alt="Image" class="img-thumbnail" style="max-height: 100px;">
                        <p class="mt-2 small text-muted">Upload a new image to replace this one</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="row">
                <div class="col-12 d-flex justify-content-end">
                    <a href="index.php?tab=events" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> <span id="submit_label"><?= $isEdit ? 'Update' : 'Create' ?></span> <span id="submit_type">Event</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function updateFormLabels() {
    const eventType = document.getElementById('event_type').value;
    const isHoliday = eventType === 'holiday';
    
    // Update all dynamic labels
    const labels = {
        'date_label': isHoliday ? 'Holiday' : 'Event',
        'time_label': isHoliday ? 'Holiday' : 'Event', 
        'location_label': isHoliday ? 'Holiday' : 'Event',
        'description_label': isHoliday ? 'Holiday' : 'Event',
        'image_label': isHoliday ? 'Holiday' : 'Event',
        'page_type': isHoliday ? 'Holiday' : 'Event',
        'card_type': isHoliday ? 'Holiday' : 'Event',
        'submit_type': isHoliday ? 'Holiday' : 'Event'
    };
    
    Object.entries(labels).forEach(([id, text]) => {
        const element = document.getElementById(id);
        if (element) {
            element.textContent = text;
        }
    });
    
    // Update location field placeholder and requirements for holidays
    const locationField = document.getElementById('location');
    const timeField = document.getElementById('event_time');
    
    if (isHoliday) {
        locationField.placeholder = 'Leave empty for country-wide holidays';
        locationField.removeAttribute('required');
        timeField.placeholder = 'Usually not required for holidays';
    } else {
        locationField.placeholder = 'Enter event location';
        timeField.placeholder = '';
    }
}

// Initialize form labels on page load
document.addEventListener('DOMContentLoaded', function() {
    updateFormLabels();
    
    // If holiday type is preselected via URL, update labels immediately
    <?php if (!$isEdit && $preselectedType === 'holiday'): ?>
    setTimeout(() => {
        updateFormLabels();
    }, 100);
    <?php endif; ?>
});
</script>
