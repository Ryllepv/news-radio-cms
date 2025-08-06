<?php
// Prevent direct access
if (!defined('ADMIN_PAGE')) {
    header('Location: ../index.php');
    exit();
}

// Handle featured media add/update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $url = trim($_POST['url'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $embed_code = trim($_POST['embed_code'] ?? '');

    // If embed code is provided, use it as the URL - this allows direct embed code from Facebook
    if (!empty($embed_code)) {
        $url = $embed_code;
    }

    if ($url) {
        try {
            // First delete all previous entries - we only want to keep the latest live stream
            $stmt = $pdo->prepare("DELETE FROM featured_media");
            $stmt->execute();
            
            // Now insert the new live stream
            $stmt = $pdo->prepare("INSERT INTO featured_media (url, title, description) VALUES (?, ?, ?)");
            $stmt->execute([$url, $title, $description]);
            $message = "Live stream updated! Previous entries have been removed.";
        } catch (Exception $e) {
            $error = "Error updating live stream: " . $e->getMessage();
        }
    } else {
        $error = "URL or embed code is required.";
    }
}

// Fetch current live stream (if any)
$stmt = $pdo->query("SELECT * FROM featured_media LIMIT 1");
$liveStream = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle deletion
if (isset($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM featured_media");
        $stmt->execute();
        $message = "Live stream removed successfully.";
        $liveStream = null; // Clear from memory
    } catch (Exception $e) {
        $error = "Error removing live stream: " . $e->getMessage();
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center">
        <div class="me-3">
            <i class="bi bi-camera-video fs-1 text-muted"></i>
        </div>
        <div>
            <h1 class="h3 mb-1">Live Stream Management</h1>
            <p class="text-muted mb-0">Configure your live broadcasts and streams</p>
        </div>
    </div>
</div>

<div class="row">
    <!-- Live Stream Form -->
    <div class="col-lg-6 col-md-12 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-camera-video me-2"></i>
                <?= $liveStream ? 'Update Live Stream' : 'Add Live Stream' ?>
            </div>
            <div class="card-body">
                <form action="index.php?tab=live" method="post">
                    <div class="mb-3">
                        <label for="title" class="form-label">Stream Title</label>
                        <input type="text" class="form-control" id="title" name="title" 
                              value="<?= htmlspecialchars($liveStream['title'] ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="url" class="form-label">Stream URL</label>
                        <input type="text" class="form-control" id="url" name="url"
                              value="<?= htmlspecialchars($liveStream['url'] ?? '') ?>">
                        <small class="form-text text-muted">Enter a YouTube or Facebook video URL</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($liveStream['description'] ?? '') ?></textarea>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-3">
                        <label for="embed_code" class="form-label">OR Paste Embed Code</label>
                        <textarea class="form-control" id="embed_code" name="embed_code" rows="4"></textarea>
                        <small class="form-text text-muted">You can paste the entire embed code from Facebook or other platforms instead of just the URL</small>
                    </div>
                    
                    <div class="d-flex justify-content-end mt-4">
                        <?php if ($liveStream): ?>
                        <a href="index.php?tab=live&delete=1" class="btn btn-danger me-2" 
                           onclick="return confirm('Are you sure you want to remove the current live stream?')">
                            <i class="bi bi-trash"></i> Remove Stream
                        </a>
                        <?php endif; ?>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> <?= $liveStream ? 'Update' : 'Add' ?> Stream
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Live Stream Preview -->
    <div class="col-lg-6 col-md-12 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-display me-2"></i>Live Stream Preview
            </div>
            <div class="card-body">
                <?php if ($liveStream): ?>
                    <div class="mb-3">
                        <h5><?= htmlspecialchars($liveStream['title']) ?></h5>
                        <p><?= htmlspecialchars($liveStream['description'] ?? '') ?></p>
                    </div>
                    
                    <div class="ratio ratio-16x9">
                        <?php
                        $url = $liveStream['url'];
                        
                        // Check if it's already a full embed code
                        if (strpos($url, '<iframe') !== false || strpos($url, '<div') !== false) {
                            echo $url;
                        } 
                        // Handle YouTube URLs
                        elseif (strpos($url, 'youtube.com') !== false || strpos($url, 'youtu.be') !== false) {
                            // Extract video ID
                            preg_match('/(youtu\.be\/|youtube\.com\/(watch\?(.*&)?v=|(embed|v)\/))([^\?&"\'>]+)/', $url, $matches);
                            $youtubeId = $matches[5] ?? '';
                            
                            if ($youtubeId) {
                                echo '<iframe src="https://www.youtube.com/embed/' . htmlspecialchars($youtubeId) . '" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
                            } else {
                                echo '<div class="alert alert-warning">Invalid YouTube URL format</div>';
                            }
                        }
                        // Handle Facebook URLs
                        elseif (strpos($url, 'facebook.com') !== false || strpos($url, 'fb.watch') !== false) {
                            echo '<div class="alert alert-info">Facebook video will appear here on the frontend. Preview not available in admin panel.</div>';
                        }
                        // Other URLs
                        else {
                            echo '<div class="alert alert-info">Stream URL provided. Preview not available.</div>';
                        }
                        ?>
                    </div>
                    
                    <div class="mt-3">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> This preview may not be exact. Check the frontend to see how it looks for visitors.
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-secondary text-center p-5">
                        <i class="bi bi-camera-video-off" style="font-size: 3rem;"></i>
                        <p class="mt-3">No live stream is currently set up.<br>Use the form on the left to add one.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="card mt-2">
    <div class="card-header">
        <i class="bi bi-info-circle me-2"></i>Help & Guidelines
    </div>
    <div class="card-body">
        <h5>Adding a Facebook Live Stream</h5>
        <p>To embed a Facebook Live stream or video:</p>
        <ol>
            <li>Go to the Facebook post containing the video</li>
            <li>Click on the three dots (⋯) in the top-right corner of the post</li>
            <li>Select "Embed"</li>
            <li>Copy the entire embed code</li>
            <li>Paste it in the "Paste Embed Code" field above</li>
        </ol>
        
        <h5 class="mt-4">Adding a YouTube Live Stream</h5>
        <p>For YouTube videos, you can either:</p>
        <ol>
            <li>Simply paste the YouTube video URL in the Stream URL field, or</li>
            <li>Use the embed code from YouTube for more customization options</li>
        </ol>
        
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle"></i> Note: Adding a new live stream will replace any existing one, as the system is designed to show only one featured live stream at a time.
        </div>
    </div>
</div>
