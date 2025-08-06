<?php
// Prevent direct access
if (!defined('ADMIN_PAGE')) {
    header('Location: ../index.php');
    exit();
}

$isEdit = ($action === 'edit');
$holiday = null;

// For edit: Get holiday ID and fetch data
if ($isEdit) {
    $holidayId = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($holidayId <= 0) {
        header('Location: index.php?tab=holidays&error=Invalid holiday ID');
        exit();
    }
    
    // Fetch holiday data
    $stmt = $pdo->prepare("SELECT * FROM philippine_holidays WHERE id = ?");
    $stmt->execute([$holidayId]);
    $holiday = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$holiday) {
        header('Location: index.php?tab=holidays&error=Holiday not found');
        exit();
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $date = $_POST['date'] ?? '';
    $type = $_POST['type'] ?? 'national';
    $description = trim($_POST['description'] ?? '');
    $api_id = trim($_POST['api_id'] ?? '');
    
    // Validate inputs
    if (empty($name)) {
        $error = "Name is required.";
    } elseif (empty($date)) {
        $error = "Date is required.";
    } else {
        try {
            if ($isEdit) {
                // Update existing holiday
                $stmt = $pdo->prepare("UPDATE philippine_holidays SET name = ?, date = ?, type = ?, description = ?, api_id = ? WHERE id = ?");
                $stmt->execute([$name, $date, $type, $description, $api_id, $holidayId]);
                $message = "Holiday updated successfully!";
            } else {
                // Check for duplicate holiday on same date
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM philippine_holidays WHERE date = ? AND name = ?");
                $stmt->execute([$date, $name]);
                if ($stmt->fetchColumn() > 0) {
                    $error = "A holiday with this name already exists on this date.";
                } else {
                    // Insert new holiday
                    $stmt = $pdo->prepare("INSERT INTO philippine_holidays (name, date, type, description, api_id) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$name, $date, $type, $description, $api_id]);
                    $message = "Holiday added successfully!";
                }
            }

            if (!isset($error)) {
                // Redirect to holidays list
                header("Location: index.php?tab=holidays&message=" . urlencode($message));
                exit();
            }
            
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
            <h1 class="h3 mb-1"><?= $isEdit ? 'Edit' : 'Add New' ?> Holiday</h1>
            <p class="text-muted mb-0">Manage holiday details and information</p>
        </div>
    </div>
    <div>
        <a href="index.php?tab=holidays" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Holidays
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="bi bi-calendar-plus me-2"></i><?= $isEdit ? 'Edit' : 'Create' ?> Holiday
        </div>
    </div>
    <div class="card-body">
        <form action="index.php?tab=holidays&action=<?= $isEdit ? 'edit&id=' . $holiday['id'] : 'add' ?>" method="post">
            <div class="row mb-3">
                <div class="col-md-8">
                    <label for="name" class="form-label">Holiday Name</label>
                    <input type="text" class="form-control" id="name" name="name" required 
                           value="<?= htmlspecialchars($isEdit ? $holiday['name'] : '') ?>">
                </div>
                <div class="col-md-4">
                    <label for="type" class="form-label">Holiday Type</label>
                    <select class="form-select" id="type" name="type">
                        <option value="national" <?= $isEdit && $holiday['type'] === 'national' ? 'selected' : '' ?>>National</option>
                        <option value="local" <?= $isEdit && $holiday['type'] === 'local' ? 'selected' : '' ?>>Local</option>
                        <option value="religious" <?= $isEdit && $holiday['type'] === 'religious' ? 'selected' : '' ?>>Religious</option>
                        <option value="special_non_working" <?= $isEdit && $holiday['type'] === 'special_non_working' ? 'selected' : '' ?>>Special Non-Working</option>
                        <option value="other" <?= $isEdit && $holiday['type'] === 'other' ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="date" class="form-label">Holiday Date</label>
                    <input type="date" class="form-control" id="date" name="date" required 
                           value="<?= $isEdit ? htmlspecialchars($holiday['date']) : '' ?>">
                </div>
                <div class="col-md-6">
                    <label for="api_id" class="form-label">API ID (Optional)</label>
                    <input type="text" class="form-control" id="api_id" name="api_id" 
                           value="<?= htmlspecialchars($isEdit ? ($holiday['api_id'] ?? '') : '') ?>"
                           placeholder="For system use with Holiday API">
                    <small class="form-text text-muted">Leave blank for manually created holidays</small>
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-12">
                    <label for="description" class="form-label">Description (Optional)</label>
                    <textarea class="form-control" id="description" name="description" rows="4"><?= htmlspecialchars($isEdit ? ($holiday['description'] ?? '') : '') ?></textarea>
                </div>
            </div>
            
            <div class="row">
                <div class="col-12 d-flex justify-content-end">
                    <a href="index.php?tab=holidays" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> <?= $isEdit ? 'Update' : 'Save' ?> Holiday
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
