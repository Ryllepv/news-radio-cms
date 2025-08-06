<?php
// Prevent direct access
if (!defined('ADMIN_PAGE')) {
    header('Location: ../index.php');
    exit();
}

// Handle article deletion if requested
if (isset($_GET['delete'])) {
    $articleId = intval($_GET['delete']);
    
    try {
        // Start transaction
        $pdo->beginTransaction();
        
        // Delete article tags
        $stmt = $pdo->prepare("DELETE FROM article_tags WHERE article_id = ?");
        $stmt->execute([$articleId]);
        
        // Delete article
        $stmt = $pdo->prepare("DELETE FROM articles WHERE id = ?");
        $stmt->execute([$articleId]);
        
        // Commit transaction
        $pdo->commit();
        
        $message = "Article deleted successfully!";
    } catch (Exception $e) {
        // Rollback transaction on error
        $pdo->rollBack();
        $error = "Error deleting article: " . $e->getMessage();
    }
}

// Fetch all articles with tags
$stmt = $pdo->query("
    SELECT 
        a.*, 
        GROUP_CONCAT(t.name SEPARATOR ', ') as tags_list,
        (SELECT COUNT(*) FROM article_tags WHERE article_id = a.id) as tag_count
    FROM 
        articles a
    LEFT JOIN 
        article_tags at ON a.id = at.article_id
    LEFT JOIN 
        tags t ON at.tag_id = t.id
    GROUP BY 
        a.id
    ORDER BY 
        a.created_at DESC
");
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center">
        <div class="me-3">
            <i class="bi bi-newspaper fs-1 text-muted"></i>
        </div>
        <div>
            <h1 class="h3 mb-1">News Articles Management</h1>
            <p class="text-muted mb-0">Publish and manage your news content</p>
        </div>
    </div>
    <div>
        <a href="index.php?tab=news&action=add" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Add New Article
        </a>
    </div>
</div>

<?php if (empty($articles)): ?>
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> No articles found. Click the "Add New Article" button to create your first article.
    </div>
<?php else: ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="bi bi-newspaper me-2"></i>Articles List
        </div>
        <span class="badge bg-primary"><?= count($articles) ?> Articles</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="5%">#</th>
                        <th width="15%">Image</th>
                        <th width="30%">Title</th>
                        <th width="20%">Tags</th>
                        <th width="15%">Date</th>
                        <th width="15%">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($articles as $article): ?>
                    <tr>
                        <td><?= htmlspecialchars($article['id']) ?></td>
                        <td>
                            <?php if (!empty($article['image_path'])): ?>
                                <img src="../<?= htmlspecialchars($article['image_path']) ?>" alt="Article Image" class="img-thumbnail" style="max-height: 60px;">
                            <?php else: ?>
                                <span class="text-muted"><i class="bi bi-image"></i> No Image</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($article['title']) ?></strong>
                            <div class="small text-muted"><?= substr(strip_tags($article['content']), 0, 100) ?>...</div>
                        </td>
                        <td>
                            <?php if ($article['tag_count'] > 0): ?>
                                <?= htmlspecialchars($article['tags_list']) ?>
                            <?php else: ?>
                                <span class="text-muted"><i class="bi bi-tag"></i> No Tags</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('M j, Y', strtotime($article['created_at'])) ?></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="index.php?tab=news&action=edit&id=<?= $article['id'] ?>" class="btn btn-outline-primary" title="Edit Article">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="index.php?tab=news&delete=<?= $article['id'] ?>" class="btn btn-outline-danger" 
                                   onclick="return confirm('Are you sure you want to delete this article?')" title="Delete Article">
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
<?php endif; ?>
