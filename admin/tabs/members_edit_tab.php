<?php
// Prevent direct access
if (!defined('ADMIN_PAGE')) {
    header('Location: ../index.php');
    exit();
}

$member = null;
$isEdit = ($action === 'edit');

// For edit: Get member ID and fetch data
if ($isEdit) {
    $memberId = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($memberId <= 0) {
        header('Location: index.php?tab=members&error=Invalid member ID');
        exit();
    }
    
    // Fetch member data
    $stmt = $pdo->prepare("SELECT * FROM station_members WHERE id = ?");
    $stmt->execute([$memberId]);
    $member = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$member) {
        header('Location: index.php?tab=members&error=Member not found');
        exit();
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $program = trim($_POST['program'] ?? '');
    $image_url = $isEdit ? ($member['image_url'] ?? '') : '';

    // Handle photo upload
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/members/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Validate file
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize = 5 * 1024 * 1024; // 5MB

        if (!in_array($_FILES['photo']['type'], $allowedTypes)) {
            $error = "Invalid file type. Please upload JPG, PNG, GIF, or WebP images only.";
        } elseif ($_FILES['photo']['size'] > $maxSize) {
            $error = "File too large. Maximum size is 5MB.";
        } else {
            // Generate safe filename
            $fileExtension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $fileName = uniqid() . '_' . time() . '.' . strtolower($fileExtension);
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetPath)) {
                // Store relative path for database (without ../)
                $image_url = 'uploads/members/' . $fileName;
            } else {
                $error = "Error uploading image. Please try again.";
            }
        }
    }

    // Validate inputs
    if (empty($name)) {
        $error = "Name is required.";
    } elseif (empty($position)) {
        $error = "Position is required.";
    } else {
        try {
            if ($isEdit) {
                // Update existing member
                $stmt = $pdo->prepare("UPDATE station_members SET name = ?, position = ?, program = ?, image_url = ? WHERE id = ?");
                $stmt->execute([$name, $position, $program, $image_url, $memberId]);
                $message = "Member updated successfully!";
            } else {
                // Insert new member
                $stmt = $pdo->prepare("INSERT INTO station_members (name, position, program, image_url) VALUES (?, ?, ?, ?)");
                $stmt->execute([$name, $position, $program, $image_url]);
                $message = "Member added successfully!";
            }

            // Redirect to members list
            header("Location: index.php?tab=members&message=" . urlencode($message));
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
            <i class="bi bi-person-badge fs-1 text-muted"></i>
        </div>
        <div>
            <h1 class="h3 mb-1"><?= $isEdit ? 'Edit' : 'Add New' ?> Station Member</h1>
            <p class="text-muted mb-0">Manage staff information and details</p>
        </div>
    </div>
    <div>
        <a href="index.php?tab=members" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Members
        </a>
    </div>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="bi bi-person-fill me-2"></i><?= $isEdit ? 'Edit' : 'Add' ?> Station Member
        </div>
    </div>
    <div class="card-body">
        <form action="index.php?tab=members&action=<?= $isEdit ? 'edit&id=' . $member['id'] : 'add' ?>" method="post" enctype="multipart/form-data">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" required 
                           value="<?= htmlspecialchars($isEdit ? $member['name'] : '') ?>">
                </div>
                <div class="col-md-6">
                    <label for="position" class="form-label">Position <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="position" name="position" required 
                           value="<?= htmlspecialchars($isEdit ? $member['position'] : '') ?>"
                           placeholder="e.g., DJ, Host, News Anchor">
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="program" class="form-label">Program/Show</label>
                    <input type="text" class="form-control" id="program" name="program" 
                           value="<?= htmlspecialchars($isEdit ? ($member['program'] ?? '') : '') ?>"
                           placeholder="e.g., Morning Show, Evening News">
                    <small class="form-text text-muted">Optional - specific program or show they host</small>
                </div>
                <div class="col-md-6">
                    <label for="photo" class="form-label">Profile Photo</label>
                    <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                    <small class="form-text text-muted">Supported formats: JPG, PNG, GIF, WebP (max 5MB)</small>
                </div>
            </div>
            
            <?php if ($isEdit && !empty($member['image_url'])): ?>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Current Photo</label>
                    <div class="d-flex align-items-center">
                        <img src="../<?= htmlspecialchars($member['image_url']) ?>" 
                             alt="<?= htmlspecialchars($member['name']) ?>" 
                             class="rounded-circle me-3" 
                             style="width: 60px; height: 60px; object-fit: cover;">
                        <div>
                            <p class="mb-0 fw-semibold"><?= htmlspecialchars($member['name']) ?></p>
                            <p class="mb-0 small text-muted">Upload a new photo to replace this one</p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <hr>
            
            <div class="row">
                <div class="col-12 d-flex justify-content-end">
                    <a href="index.php?tab=members" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> <?= $isEdit ? 'Update' : 'Add' ?> Member
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Preview uploaded image
    const photoInput = document.getElementById('photo');
    if (photoInput) {
        photoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Create preview element if it doesn't exist
                    let preview = document.getElementById('photo-preview');
                    if (!preview) {
                        preview = document.createElement('div');
                        preview.id = 'photo-preview';
                        preview.className = 'mt-2';
                        photoInput.parentNode.appendChild(preview);
                    }
                    
                    preview.innerHTML = `
                        <div class="d-flex align-items-center">
                            <img src="${e.target.result}" alt="Preview" 
                                 class="rounded-circle me-3" 
                                 style="width: 60px; height: 60px; object-fit: cover;">
                            <div>
                                <p class="mb-0 small text-success">New photo selected</p>
                                <p class="mb-0 small text-muted">${file.name}</p>
                            </div>
                        </div>
                    `;
                };
                reader.readAsDataURL(file);
            }
        });
    }
});
</script>
