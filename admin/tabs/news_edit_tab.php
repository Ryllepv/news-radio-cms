<?php
// Prevent direct access
if (!defined('ADMIN_PAGE')) {
    header('Location: ../index.php');
    exit();
}

$article = null;
$articleTags = [];
$isEdit = ($action === 'edit');

// For edit: Get article ID and fetch data
if ($isEdit) {
    $articleId = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($articleId <= 0) {
        header('Location: index.php?tab=news&error=Invalid article ID');
        exit();
    }
    
    // Fetch article data
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$articleId]);
    $article = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$article) {
        header('Location: index.php?tab=news&error=Article not found');
        exit();
    }
    
    // Fetch article tags
    $stmt = $pdo->prepare("SELECT tag_id FROM article_tags WHERE article_id = ?");
    $stmt->execute([$articleId]);
    $articleTags = $stmt->fetchAll(PDO::FETCH_COLUMN);
}

// Fetch all available tags
$stmt = $pdo->query("SELECT * FROM tags ORDER BY name ASC");
$allTags = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $selectedTags = $_POST['tags'] ?? [];
    $imagePath = $isEdit ? $article['image_path'] : ''; // Keep existing image for edit

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/news/';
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
                // Store relative path for database (without ../)
                $imagePath = 'uploads/news/' . $fileName;
            } else {
                $error = "Error uploading image. Please try again.";
            }
        }
    }

    // Validate inputs
    if (empty($title)) {
        $error = "Title is required.";
    } elseif (empty($content)) {
        $error = "Content is required.";
    } else {
        try {
            $pdo->beginTransaction();

            if ($isEdit) {
                // Update existing article
                $stmt = $pdo->prepare("UPDATE articles SET title = ?, content = ?, image_path = ?, updated_at = NOW() WHERE id = ?");
                $stmt->execute([$title, $content, $imagePath, $articleId]);
                
                // Delete existing article tags
                $stmt = $pdo->prepare("DELETE FROM article_tags WHERE article_id = ?");
                $stmt->execute([$articleId]);
                
                // Insert new article tags
                foreach ($selectedTags as $tagId) {
                    $stmt = $pdo->prepare("INSERT INTO article_tags (article_id, tag_id) VALUES (?, ?)");
                    $stmt->execute([$articleId, $tagId]);
                }
                
                $message = "Article updated successfully!";
            } else {
                // Insert new article
                $stmt = $pdo->prepare("INSERT INTO articles (title, content, image_path, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())");
                $stmt->execute([$title, $content, $imagePath]);
                $articleId = $pdo->lastInsertId();
                
                // Insert article tags
                foreach ($selectedTags as $tagId) {
                    $stmt = $pdo->prepare("INSERT INTO article_tags (article_id, tag_id) VALUES (?, ?)");
                    $stmt->execute([$articleId, $tagId]);
                }
                
                $message = "Article added successfully!";
            }

            $pdo->commit();
            header("Location: index.php?tab=news&message=" . urlencode($message));
            exit();
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center">
        <div class="me-3">
            <i class="bi bi-file-earmark-text fs-1 text-muted"></i>
        </div>
        <div>
            <h1 class="h3 mb-1"><?= $isEdit ? 'Edit' : 'Add New' ?> Article</h1>
            <p class="text-muted mb-0">Create and edit news content</p>
        </div>
    </div>
    <div>
        <a href="index.php?tab=news" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Articles
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="bi bi-newspaper me-2"></i><?= $isEdit ? 'Edit' : 'Create' ?> Article
        </div>
    </div>
    <div class="card-body">
        <form action="index.php?tab=news&action=<?= $isEdit ? 'edit&id=' . $article['id'] : 'add' ?>" method="post" enctype="multipart/form-data">
            <div class="row mb-3">
                <div class="col-md-8">
                    <label for="title" class="form-label">Article Title</label>
                    <input type="text" class="form-control" id="title" name="title" required 
                           value="<?= htmlspecialchars($isEdit ? $article['title'] : '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tags</label>
                    <div class="border rounded p-3 bg-light" style="max-height: 200px; overflow-y: auto;">
                        <?php if (empty($allTags)): ?>
                            <p class="text-muted mb-0 small">No tags available. <a href="index.php?tab=tags" class="text-decoration-none">Create tags</a> first.</p>
                        <?php else: ?>
                            <?php foreach ($allTags as $tag): ?>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="tags[]" 
                                           value="<?= $tag['id'] ?>" id="tag_<?= $tag['id'] ?>"
                                           <?= $isEdit && in_array($tag['id'], $articleTags) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="tag_<?= $tag['id'] ?>">
                                        <?= htmlspecialchars($tag['name']) ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <small class="form-text text-muted">Select multiple tags by checking the boxes</small>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-12">
                    <label for="content" class="form-label">Article Content</label>
                    <div class="border rounded" style="height: 180px; overflow-y: auto; background-color: #fff; padding: 12px;">
                        <textarea class="form-control border-0 p-0" id="content" name="content" 
                                  style="height: 100%; resize: none; outline: none; box-shadow: none; line-height: 1.5; font-size: 13px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;" 
                                  placeholder="OLONGAPO CITY — Start your press release here. Keep it professional and concise..."
                                  required><?= htmlspecialchars($isEdit ? $article['content'] : '') ?></textarea>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-1">
                        <small class="form-text text-muted">Professional news format • Use location prefix • Keep paragraphs short</small>
                        <small class="text-muted" id="char-count">0 chars</small>
                    </div>
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="image" class="form-label">Featured Image</label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    <small class="form-text text-muted">Supported formats: JPG, PNG, GIF, WebP (max 5MB)</small>
                </div>
                <?php if ($isEdit && !empty($article['image_path'])): ?>
                <div class="col-md-6">
                    <label class="form-label">Current Image</label>
                    <div>
                        <img src="../<?= htmlspecialchars($article['image_path']) ?>" alt="Article Image" class="img-thumbnail" style="max-height: 100px;">
                        <p class="mt-2 small text-muted">Upload a new image to replace this one</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="row">
                <div class="col-12 d-flex justify-content-end">
                    <a href="index.php?tab=news" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> <?= $isEdit ? 'Update' : 'Publish' ?> Article
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const contentTextarea = document.getElementById('content');
    const charCount = document.getElementById('char-count');
    
    if (contentTextarea && charCount) {
        // Update character count - more compact
        function updateCharCount() {
            const count = contentTextarea.value.length;
            charCount.textContent = `${count} chars`;
            
            // Professional color coding
            if (count > 300) {
                charCount.className = 'text-success fw-bold';
            } else if (count > 150) {
                charCount.className = 'text-primary fw-bold';
            } else {
                charCount.className = 'text-muted';
            }
        }
        
        // Smart auto-scroll for compact area
        contentTextarea.addEventListener('input', function() {
            updateCharCount();
            
            // Keep cursor visible in compact space
            const container = this.parentElement;
            const lineHeight = 19;
            const lines = this.value.substr(0, this.selectionStart).split('\n').length;
            const scrollPosition = (lines - 1) * lineHeight;
            
            if (scrollPosition > container.scrollTop + container.clientHeight - lineHeight * 2) {
                container.scrollTop = scrollPosition - container.clientHeight + lineHeight * 2;
            }
        });
        
        // Professional focus effects
        contentTextarea.addEventListener('focus', function() {
            this.parentElement.style.borderColor = '#0066cc';
            this.parentElement.style.boxShadow = '0 0 0 0.15rem rgba(0, 102, 204, 0.1)';
            this.parentElement.style.backgroundColor = '#fbfbfb';
        });
        
        contentTextarea.addEventListener('blur', function() {
            this.parentElement.style.borderColor = '#dee2e6';
            this.parentElement.style.boxShadow = 'none';
            this.parentElement.style.backgroundColor = '#fff';
        });
        
        // Press release formatting shortcuts
        contentTextarea.addEventListener('keydown', function(e) {
            // Quick paragraph break
            if (e.key === 'Enter' && e.ctrlKey) {
                e.preventDefault();
                const pos = this.selectionStart;
                const before = this.value.substring(0, pos);
                const after = this.value.substring(pos);
                this.value = before + '\n\n' + after;
                this.selectionStart = this.selectionEnd = pos + 2;
                updateCharCount();
            }
            
            // Quick location prefix (Ctrl+L)
            if (e.key === 'l' && e.ctrlKey) {
                e.preventDefault();
                const prefix = 'OLONGAPO CITY — ';
                if (!this.value.startsWith(prefix)) {
                    this.value = prefix + this.value;
                    this.selectionStart = this.selectionEnd = prefix.length;
                    updateCharCount();
                }
            }
        });
        
        // Initial count
        updateCharCount();
        
        // Compact writing tips
        const tipsDiv = document.createElement('div');
        tipsDiv.className = 'mt-2 p-2 bg-light rounded border-start border-info border-3';
        tipsDiv.innerHTML = `
            <small class="text-muted">
                <strong>Quick Tips:</strong> 
                <span class="badge bg-secondary">Ctrl+L</span> Location prefix •
                <span class="badge bg-secondary">Ctrl+Enter</span> Paragraph break •
                Keep it concise and professional
            </small>
        `;
        contentTextarea.parentElement.parentElement.appendChild(tipsDiv);
    }
});
</script>
