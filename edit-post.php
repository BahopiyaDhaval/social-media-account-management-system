<?php
include 'includes/db.php';
include 'includes/functions.php';

redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: scheduled-posts.php");
    exit;
}

$post_id = $_GET['id'];

// Verify ownership & status
$stmt = $pdo->prepare("SELECT p.*, s.platform, s.platform_username FROM scheduled_posts p JOIN social_accounts s ON p.account_id = s.id WHERE p.id = ? AND p.user_id = ?");
$stmt->execute([$post_id, $user_id]);
$post = $stmt->fetch();

if (!$post || $post['status'] != 'pending') {
    $_SESSION['error_msg'] = "Post not found or cannot be edited (already posted/failed).";
    header("Location: scheduled-posts.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_post'])) {
    $content = sanitize($_POST['content']);
    $scheduled_at = $_POST['scheduled_at'];
    $media_url = $_POST['media_url'] ?? '';

    if (empty($content) && empty($media_url)) {
        $error = "Please provide post content or select media.";
    } elseif (empty($scheduled_at)) {
        $error = "Please select a date and time to schedule your post.";
    } elseif (strtotime($scheduled_at) <= time()) {
        $error = "Please select a future date and time.";
    } else {
        $stmt = $pdo->prepare("UPDATE scheduled_posts SET content = ?, media_url = ?, scheduled_at = ? WHERE id = ? AND user_id = ?");
        if ($stmt->execute([$content, $media_url, $scheduled_at, $post_id, $user_id])) {
            $success = "Post successfully updated!";
            $post['content'] = $content;
            $post['media_url'] = $media_url;
            $post['scheduled_at'] = $scheduled_at;
        } else {
            $error = "Failed to update post. Please try again.";
        }
    }
}
?>

<?php include 'includes/header.php'; ?>
<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Edit Scheduled Post</h2>
            <a href="scheduled-posts.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i>Back to Posts</a>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-8">
                <div class="card p-4">
                    <form method="POST">
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Target Account</label>
                            <div class="p-3 border rounded bg-light text-muted d-flex align-items-center">
                                <i class="<?php echo getPlatformIcon($post['platform']); ?> me-2 text-primary fs-5"></i>
                                <?php echo htmlspecialchars($post['platform_username']); ?> 
                                <span class="ms-1 small">(<?php echo ucfirst($post['platform']); ?>)</span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Post Content</label>
                            <textarea name="content" class="form-control" rows="5"><?php echo htmlspecialchars($post['content']); ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Current Media</label>
                            <?php if ($post['media_url']): ?>
                                <div class="mb-3" id="current_media_preview">
                                    <img src="<?php echo htmlspecialchars($post['media_url']); ?>" class="img-thumbnail" width="150" alt="Post Media">
                                    <button type="button" class="btn btn-sm btn-outline-danger d-block mt-2" onclick="clearMedia()">Clear Media</button>
                                </div>
                            <?php else: ?>
                                <p class="text-muted small">No media attached.</p>
                            <?php endif; ?>
                            <input type="hidden" name="media_url" id="media_url_input" value="<?php echo htmlspecialchars($post['media_url']); ?>">
                            
                            <label class="form-label fw-semibold mt-3">Attach New Media (replaces current)</label>
                            <input type="url" name="new_media_url_raw" class="form-control" placeholder="Optional: Upload new URL from content library or paste direct link" onchange="document.getElementById('media_url_input').value=this.value;">
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Schedule Date & Time</label>
                                <?php
                                $datetime = date('Y-m-d\TH:i', strtotime($post['scheduled_at']));
                                ?>
                                <input type="datetime-local" name="scheduled_at" class="form-control" value="<?php echo $datetime; ?>" required>
                            </div>
                        </div>

                        <button type="submit" name="update_post" class="btn btn-primary px-5 py-2 fw-bold">Update Post</button>
                    </form>
                </div>
            </div>
            
            <div class="col-lg-4 mt-4 mt-lg-0">
                 <div class="card p-4 border-danger border-opacity-25">
                    <h5 class="fw-bold text-danger mb-3">Cancel Post</h5>
                    <p class="text-muted small mb-4">Deleting this post will stop it from being published. Since this post is scheduled in the future, it has not yet reached the destination platform (like Instagram or Facebook).</p>
                    <a href="delete-post.php?id=<?php echo $post['id']; ?>" class="btn btn-outline-danger w-100 fw-bold" onclick="return confirm('Are you sure you want to cancel and delete this post?')">Delete Post</a>
                 </div>
            </div>
        </div>
    </main>
</div>
<script>
function clearMedia() {
    document.getElementById('media_url_input').value = '';
    const preview = document.getElementById('current_media_preview');
    if(preview) preview.style.display = 'none';
}
</script>
<?php include 'includes/footer.php'; ?>
