<?php
require_once 'config/db.php';

// Set JSON response header
header('Content-Type: application/json');

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit();
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!isset($input['ad_id']) || !is_numeric($input['ad_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid advertisement ID']);
    exit();
}

$adId = intval($input['ad_id']);

try {
    // Update click count for the advertisement
    $stmt = $pdo->prepare("UPDATE advertisements SET click_count = click_count + 1 WHERE id = ? AND status = 'active'");
    $stmt->execute([$adId]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Click tracked successfully']);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Advertisement not found or inactive']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
