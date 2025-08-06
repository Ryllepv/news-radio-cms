<?php
// Prevent direct access
if (!defined('ADMIN_PAGE')) {
    header('Location: ../index.php');
    exit();
}

$advertisement = null;
$isEdit = ($action === 'edit');

// For edit: Get advertisement ID and fetch data
if ($isEdit) {
    $adId = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($adId <= 0) {
        header('Location: index.php?tab=advertisements&error=Invalid advertisement ID');
        exit();
    }
    
    // Fetch advertisement data
    $stmt = $pdo->prepare("SELECT * FROM advertisements WHERE id = ?");
    $stmt->execute([$adId]);
    $advertisement = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$advertisement) {
        header('Location: index.php?tab=advertisements&error=Advertisement not found');
        exit();
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $clickUrl = trim($_POST['click_url'] ?? '');
    $position = $_POST['position'] ?? 'article_sidebar';
    $status = $_POST['status'] ?? 'active';
    $startDate = !empty($_POST['start_date']) ? $_POST['start_date'] : null;
    $endDate = !empty($_POST['end_date']) ? $_POST['end_date'] : null;
    $imagePath = $isEdit ? $advertisement['image_path'] : ''; // Keep existing image for edit

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/advertisements/';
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
            $fileName = 'ad_' . uniqid() . '_' . time() . '.' . strtolower($fileExtension);
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                // Delete old image if it exists and is not placeholder
                if ($isEdit && !empty($advertisement['image_path']) && 
                    $advertisement['image_path'] !== 'assets/placeholder.png' && 
                    file_exists('../' . $advertisement['image_path'])) {
                    unlink('../' . $advertisement['image_path']);
                }
                
                // Store relative path for database (without ../)
                $imagePath = 'uploads/advertisements/' . $fileName;
            } else {
                $error = "Error uploading image. Please try again.";
            }
        }
    }

    // Validate inputs
    if (empty($title)) {
        $error = "Title is required.";
    } elseif ((!$isEdit && empty($imagePath)) || ($isEdit && empty($imagePath) && !isset($_FILES['image']))) {
        $error = "Advertisement image is required.";
    } elseif (!empty($startDate) && !empty($endDate) && strtotime($startDate) > strtotime($endDate)) {
        $error = "Start date cannot be later than end date.";
    } else {
        try {
            if ($isEdit) {
                // Update existing advertisement
                $stmt = $pdo->prepare("
                    UPDATE advertisements 
                    SET title = ?, description = ?, image_path = ?, click_url = ?, position = ?, 
                        status = ?, start_date = ?, end_date = ?, updated_at = CURRENT_TIMESTAMP 
                    WHERE id = ?
                ");
                $stmt->execute([$title, $description, $imagePath, $clickUrl, $position, $status, $startDate, $endDate, $adId]);
                
                $message = "Advertisement updated successfully!";
                header('Location: index.php?tab=advertisements&message=' . urlencode($message));
                exit();
            } else {
                // Insert new advertisement
                $stmt = $pdo->prepare("
                    INSERT INTO advertisements (title, description, image_path, click_url, position, status, start_date, end_date) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$title, $description, $imagePath, $clickUrl, $position, $status, $startDate, $endDate]);
                
                $message = "Advertisement created successfully!";
                header('Location: index.php?tab=advertisements&message=' . urlencode($message));
                exit();
            }
        } catch (Exception $e) {
            $error = "Error saving advertisement: " . $e->getMessage();
        }
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>
        <i class="bi bi-badge-ad text-primary me-2"></i>
        <?php echo $isEdit ? 'Edit Advertisement' : 'Add New Advertisement'; ?>
    </h2>
    <a href="index.php?tab=advertisements" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to Advertisements
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <?php echo $isEdit ? 'Edit Advertisement Details' : 'Advertisement Details'; ?>
                </h5>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="title" class="form-label">Advertisement Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" 
                               value="<?php echo htmlspecialchars($advertisement['title'] ?? ''); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" 
                                  placeholder="Optional description for internal reference"><?php echo htmlspecialchars($advertisement['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">
                            Advertisement Image <span class="text-danger">*</span>
                        </label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*" 
                               <?php echo $isEdit ? '' : 'required'; ?>>
                        <div class="form-text">
                            Supported formats: JPG, PNG, GIF, WebP. Maximum size: 5MB.<br>
                            Recommended dimensions: 300x250px for sidebar ads, 728x90px for banner ads.
                        </div>
                        
                        <?php if ($isEdit && !empty($advertisement['image_path'])): ?>
                            <div class="mt-2">
                                <label class="form-label">Current Image:</label><br>
                                <img src="../<?php echo htmlspecialchars($advertisement['image_path']); ?>" 
                                     alt="Current ad image" class="img-thumbnail" style="max-width: 200px;">
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="click_url" class="form-label">Click URL</label>
                        <input type="url" class="form-control" id="click_url" name="click_url" 
                               value="<?php echo htmlspecialchars($advertisement['click_url'] ?? ''); ?>" 
                               placeholder="https://example.com">
                        <div class="form-text">URL to redirect when the advertisement is clicked (optional).</div>
                    </div>

                    <div class="mb-3">
                        <label for="position" class="form-label">Advertisement Position</label>
                        <select class="form-select" id="position" name="position" required>
                            <option value="article_sidebar" <?php echo ($advertisement['position'] ?? '') === 'article_sidebar' ? 'selected' : ''; ?>>
                                Article Sidebar
                            </option>
                            <option value="banner_top" <?php echo ($advertisement['position'] ?? '') === 'banner_top' ? 'selected' : ''; ?>>
                                Top Banner
                            </option>
                            <option value="banner_bottom" <?php echo ($advertisement['position'] ?? '') === 'banner_bottom' ? 'selected' : ''; ?>>
                                Bottom Banner
                            </option>
                            <option value="content_inline" <?php echo ($advertisement['position'] ?? '') === 'content_inline' ? 'selected' : ''; ?>>
                                Content Inline
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="active" <?php echo ($advertisement['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>
                                Active
                            </option>
                            <option value="inactive" <?php echo ($advertisement['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_date" class="form-label">Start Date (Optional)</label>
                                <input type="date" class="form-control" id="start_date" name="start_date" 
                                       value="<?php echo $advertisement['start_date'] ?? ''; ?>">
                                <div class="form-text">Leave empty to start immediately.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="end_date" class="form-label">End Date (Optional)</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" 
                                       value="<?php echo $advertisement['end_date'] ?? ''; ?>">
                                <div class="form-text">Leave empty for no expiration.</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>
                            <?php echo $isEdit ? 'Update Advertisement' : 'Create Advertisement'; ?>
                        </button>
                        <a href="index.php?tab=advertisements" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Advertisement Guidelines</h6>
            </div>
            <div class="card-body">
                <h6>Image Requirements:</h6>
                <ul class="list-unstyled small">
                    <li><i class="bi bi-check text-success me-1"></i> JPG, PNG, GIF, WebP formats</li>
                    <li><i class="bi bi-check text-success me-1"></i> Maximum 5MB file size</li>
                    <li><i class="bi bi-check text-success me-1"></i> High quality images recommended</li>
                </ul>

                <h6 class="mt-3">Recommended Dimensions:</h6>
                <ul class="list-unstyled small">
                    <li><strong>Article Sidebar:</strong> 300x250px</li>
                    <li><strong>Top/Bottom Banner:</strong> 728x90px</li>
                    <li><strong>Content Inline:</strong> 468x60px</li>
                </ul>

                <h6 class="mt-3">Position Descriptions:</h6>
                <ul class="list-unstyled small">
                    <li><strong>Article Sidebar:</strong> Shows in article page sidebar</li>
                    <li><strong>Top Banner:</strong> Shows at the top of pages</li>
                    <li><strong>Bottom Banner:</strong> Shows at the bottom of pages</li>
                    <li><strong>Content Inline:</strong> Shows within article content</li>
                </ul>

                <div class="alert alert-info mt-3">
                    <i class="bi bi-info-circle me-1"></i>
                    <small>Advertisements will automatically track clicks and views for analytics.</small>
                </div>
            </div>
        </div>
    </div>
</div>
