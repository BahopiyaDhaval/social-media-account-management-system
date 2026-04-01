<?php
include 'includes/db.php';
include 'includes/functions.php';

redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Get connected accounts
$stmt = $pdo->prepare("SELECT * FROM social_accounts WHERE user_id = ?");
$stmt->execute([$user_id]);
$accounts = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['schedule_post'])) {
    $account_ids = $_POST['account_ids'] ?? [];
    $content = sanitize($_POST['content']);
    $scheduled_at = $_POST['scheduled_at'];
    $media_url = $_POST['media_url'] ?? '';

    if (empty($account_ids)) {
        $error = "Please select at least one social media account.";
    } elseif (empty($content) && empty($media_url)) {
        $error = "Please provide post content or select an image.";
    } elseif (empty($scheduled_at)) {
        $error = "Please select a date and time to schedule your post.";
    } elseif (strtotime($scheduled_at) <= time()) {
        $error = "Please select a future date and time.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO scheduled_posts (user_id, account_id, content, media_url, scheduled_at) VALUES (?, ?, ?, ?, ?)");
        foreach ($account_ids as $acc_id) {
            $stmt->execute([$user_id, $acc_id, $content, $media_url, $scheduled_at]);
        }
        $success = "Post(s) scheduled successfully!";
    }
}

// Handle media URL passed from library
if (isset($_GET['media_url'])) {
    $media_url = $_GET['media_url'];
} else {
    $media_url = '';
}

// Get pending posts
$stmt = $pdo->prepare("SELECT p.*, s.platform, s.platform_username FROM scheduled_posts p JOIN social_accounts s ON p.account_id = s.id WHERE p.user_id = ? AND p.status = 'pending' ORDER BY p.scheduled_at ASC");
$stmt->execute([$user_id]);
$pending_posts = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>
<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1">
        <h2 class="fw-bold mb-4">Post Scheduler</h2>
        
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Composer -->
            <div class="col-lg-7">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-0 fw-bold">Create New Post</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Select Platforms</label>
                                <div class="d-flex flex-wrap gap-2">
                                    <?php if (empty($accounts)): ?>
                                        <p class="text-muted small mb-0">No accounts connected. <a href="add-account.php">Connect now</a></p>
                                    <?php else: ?>
                                        <?php foreach ($accounts as $account): ?>
                                            <input type="checkbox" class="btn-check" name="account_ids[]" id="acc_<?php echo $account['id']; ?>" value="<?php echo $account['id']; ?>" autocomplete="off">
                                            <label class="btn btn-outline-primary btn-sm rounded-pill" for="acc_<?php echo $account['id']; ?>">
                                                <i class="<?php echo getPlatformIcon($account['platform']); ?> me-2"></i><?php echo $account['platform_username']; ?>
                                            </label>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">Post Content</label>
                                <textarea name="content" class="form-control" rows="5" placeholder="What's on your mind?"></textarea>
                            </div>

                                    <div class="mb-4">
                                        <label class="form-label fw-semibold">Add Media (Optional)</label>
                                        <div class="border rounded p-3 bg-light text-center cursor-pointer" onclick="document.getElementById('contentLibraryModal').style.display='block'">
                                            <i class="fas fa-image fa-2x text-muted mb-2"></i>
                                            <p class="small text-muted mb-0">Select from Content Library</p>
                                            <input type="hidden" name="media_url" id="selected_media_url" value="<?php echo htmlspecialchars($media_url); ?>">
                                        </div>
                                        <div id="media_preview" class="mt-2" style="display:<?php echo $media_url ? 'block' : 'none'; ?>;">
                                            <img src="<?php echo htmlspecialchars($media_url); ?>" class="img-thumbnail" width="100">
                                            <button type="button" class="btn btn-sm btn-danger mt-1" onclick="removeMedia()">Remove</button>
                                        </div>
                                    </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Schedule Date & Time</label>
                                    <input type="datetime-local" name="scheduled_at" class="form-control" required>
                                </div>
                            </div>

                            <button type="submit" name="schedule_post" class="btn btn-primary px-5 py-2 fw-bold">
                                <i class="fas fa-paper-plane me-2"></i>Schedule Post
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Upcoming Posts -->
            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">Upcoming Posts</h5>
                        <a href="calendar.php" class="text-primary text-decoration-none small">View Calendar</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <?php if (empty($pending_posts)): ?>
                                <div class="p-5 text-center text-muted">
                                    No upcoming posts.
                                </div>
                            <?php else: ?>
                                <?php foreach ($pending_posts as $post): ?>
                                    <div class="list-group-item p-3">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="d-flex align-items-center">
                                                <i class="<?php echo getPlatformIcon($post['platform']); ?> text-primary me-2"></i>
                                                <span class="small fw-bold"><?php echo $post['platform_username']; ?></span>
                                            </div>
                                            <span class="badge bg-primary-subtle text-primary small"><?php echo date('M d, H:i', strtotime($post['scheduled_at'])); ?></span>
                                        </div>
                                        <p class="small text-muted mb-0 text-truncate"><?php echo $post['content']; ?></p>
                                        <div class="text-end mt-2">
                                            <a href="edit-post.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-link text-decoration-none py-0">Edit</a>
                                            <a href="delete-post.php?id=<?php echo $post['id']; ?>" onclick="return confirm('Cancel this post?')" class="btn btn-sm btn-link text-danger text-decoration-none py-0">Cancel</a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Modal for Content Library (Simplified) -->
<div id="contentLibraryModal" class="modal" style="display:none; background: rgba(0,0,0,0.5); position: fixed; top:0; left:0; width:100%; height:100%; z-index:2000;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Select Media</h5>
                <button type="button" class="btn-close" onclick="document.getElementById('contentLibraryModal').style.display='none'"></button>
            </div>
            <div class="modal-body">
                <p>Select an image from your library:</p>
                <div class="row g-2">
                    <?php
                    $stmt_media = $pdo->prepare("SELECT * FROM content_library WHERE user_id = ? ORDER BY uploaded_at DESC");
                    $stmt_media->execute([$user_id]);
                    $all_media = $stmt_media->fetchAll();
                    if (empty($all_media)): ?>
                        <div class="col-12 text-center p-4">No media found. <a href="content-library.php">Upload now</a></div>
                    <?php else:
                        foreach ($all_media as $m): ?>
                            <div class="col-3">
                                <img src="<?php echo $m['file_path']; ?>" class="img-fluid rounded cursor-pointer border" style="height:100px; width:100%; object-fit:cover;" onclick="selectMedia('<?php echo $m['file_path']; ?>')">
                            </div>
                        <?php endforeach;
                    endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function selectMedia(url) {
    document.getElementById('selected_media_url').value = url;
    const preview = document.getElementById('media_preview');
    preview.style.display = 'block';
    preview.querySelector('img').src = url;
    document.getElementById('contentLibraryModal').style.display = 'none';
}
function removeMedia() {
    document.getElementById('selected_media_url').value = '';
    document.getElementById('media_preview').style.display = 'none';
}
</script>
<?php include 'includes/footer.php'; ?>
