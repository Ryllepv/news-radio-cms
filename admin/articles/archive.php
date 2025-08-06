<?php
// Archive Article Script
session_start();
require_once '../../config/db.php';
require_once '../../includes/auth.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$article_id = $_GET['id'] ?? null;
if ($article_id) {
    // Fetch article
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = :id");
    $stmt->execute(['id' => $article_id]);
    $article = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($article) {
        // Insert into archived_articles
        $archiveStmt = $pdo->prepare("INSERT INTO archived_articles (id, title, content, created_at, image_path, archived_at) VALUES (:id, :title, :content, :created_at, :image_path, NOW())");
        $archiveStmt->execute([
            'id' => $article['id'],
            'title' => $article['title'],
            'content' => $article['content'],
            'created_at' => $article['created_at'],
            'image_path' => $article['image_path']
        ]);
        // Delete from articles
        $delStmt = $pdo->prepare("DELETE FROM articles WHERE id = :id");
        $delStmt->execute(['id' => $article_id]);
    }
}
header('Location: ../index.php?tab=articles&archived=1');
exit;
