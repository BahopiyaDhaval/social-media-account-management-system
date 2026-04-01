<?php
include '../includes/db.php';
include '../includes/functions.php';

redirectIfNotLoggedIn();

// Verify admin role
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$current_user = $stmt->fetch();

if (!$current_user || !in_array($current_user['role'], ['admin', 'superadmin'])) {
    header("Location: ../dashboard.php");
    exit;
}

$success = '';
$error = '';

// Handle Moderation Action
if (isset($_GET['action']) && isset($_GET['id'])) {
    $post_id = $_GET['id'];
    $action = $_GET['action'];
    
    if ($action == 'delete') {
        $stmt = $pdo->prepare("DELETE FROM scheduled_posts WHERE id = ?");
        if ($stmt->execute([$post_id])) {
            logActivity($pdo, $user_id, "Admin deleted post ID: $post_id");
            $success = "Post forcefully removed from the system.";
        } else {
            $error = "Failed to remove post.";
        }
    } elseif ($action == 'cancel') {
        // Change from pending to failed/cancelled
        $stmt = $pdo->prepare("UPDATE scheduled_posts SET status = 'failed' WHERE id = ?");
        if ($stmt->execute([$post_id])) {
            logActivity($pdo, $user_id, "Admin aborted pending post ID: $post_id");
            $success = "Post publishing aborted successfully.";
        } else {
            $error = "Failed to abort post.";
        }
    } elseif ($action == 'publish') {
        // Force publish immediately
        $stmt = $pdo->prepare("UPDATE scheduled_posts SET status = 'posted', scheduled_at = NOW() WHERE id = ?");
        if ($stmt->execute([$post_id])) {
            logActivity($pdo, $user_id, "Admin force published post ID: $post_id");
            $success = "Post published successfully!";
        } else {
            $error = "Failed to publish post.";
        }
    }
}

// Fetch all posts (Recent first)
$filter = $_GET['filter'] ?? 'all';
$query = "SELECT p.*, s.platform_username, s.platform, u.username 
          FROM scheduled_posts p 
          JOIN social_accounts s ON p.account_id = s.id 
          JOIN users u ON p.user_id = u.id";

if ($filter == 'pending') $query .= " WHERE p.status = 'pending'";
if ($filter == 'posted') $query .= " WHERE p.status = 'posted'";

$query .= " ORDER BY p.created_at DESC LIMIT 100";
$posts = $pdo->query($query)->fetchAll();
?>

<?php include 'includes/header.php'; ?>
<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Content Moderation</h2>
                <div class="text-muted small">Monitor all content flowing through the platform.</div>
            </div>
            
            <div class="btn-group shadow-sm">
                <a href="?filter=all" class="btn btn-<?php echo $filter == 'all' ? 'primary' : 'outline-primary'; ?>">View All</a>
                <a href="?filter=pending" class="btn btn-<?php echo $filter == 'pending' ? 'primary' : 'outline-primary'; ?>">Pending Queue</a>
                <a href="?filter=posted" class="btn btn-<?php echo $filter == 'posted' ? 'primary' : 'outline-primary'; ?>">Published</a>
            </div>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3" style="width: 15%;">Author</th>
                                <th class="py-3" style="width: 45%;">Post Content</th>
                                <th class="py-3" style="width: 15%;">Status / Date</th>
                                <th class="text-end pe-4 py-3" style="width: 25%;">Moderator Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($posts)): ?>
                                <tr><td colspan="4" class="text-center py-5 text-muted">No posts found matching the filter.</td></tr>
                            <?php else: ?>
                                <?php foreach ($posts as $post): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold small"><?php echo htmlspecialchars($post['username']); ?></div>
                                            <div class="d-flex align-items-center text-muted" style="font-size: 0.75rem;">
                                                <i class="<?php echo getPlatformIcon($post['platform']); ?> me-1"></i>
                                                <?php echo htmlspecialchars($post['platform_username']); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <p class="mb-1 text-dark" style="font-size: 0.9rem; max-height: 3rem; overflow: hidden; text-overflow: ellipsis;">
                                                <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                                            </p>
                                            <?php if ($post['media_url']): ?>
                                                <?php 
                                                $media_url = $post['media_url'];
                                                if (strpos($media_url, 'assets/') === 0) {
                                                    $media_url = '../' . $media_url;
                                                }
                                                ?>
                                                <a href="<?php echo htmlspecialchars($media_url); ?>" target="_blank" class="badge bg-light text-dark border"><i class="fas fa-paperclip me-1"></i>View Attached Media</a>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php
                                            $badge = 'bg-secondary';
                                            if ($post['status'] == 'pending') $badge = 'bg-warning text-dark';
                                            if ($post['status'] == 'posted') $badge = 'bg-success';
                                            if ($post['status'] == 'failed') $badge = 'bg-danger';
                                            ?>
                                            <span class="badge <?php echo $badge; ?> rounded-pill text-uppercase mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">
                                                <?php echo htmlspecialchars($post['status']); ?>
                                            </span>
                                            <div class="text-muted" style="font-size: 0.75rem;">
                                                <i class="far fa-clock me-1"></i><?php echo date('M d, H:i', strtotime($post['scheduled_at'])); ?>
                                            </div>
                                        </td>
                                        <td class="text-end pe-4">
                                            <?php if ($post['status'] == 'pending'): ?>
                                                <a href="?action=publish&id=<?php echo $post['id']; ?>&filter=<?php echo $filter; ?>" class="btn btn-sm btn-outline-success" onclick="return confirm('Publish this post immediately?')">
                                                    <i class="fas fa-paper-plane fa-fw"></i> Publish
                                                </a>
                                                <a href="?action=cancel&id=<?php echo $post['id']; ?>&filter=<?php echo $filter; ?>" class="btn btn-sm btn-outline-warning ms-1" onclick="return confirm('Abort this post? It will not be published.')">
                                                    <i class="fas fa-ban fa-fw"></i> Abort
                                                </a>
                                            <?php endif; ?>
                                            <a href="?action=delete&id=<?php echo $post['id']; ?>&filter=<?php echo $filter; ?>" class="btn btn-sm btn-outline-danger ms-1" onclick="return confirm('Permanently delete this post from the system database?')">
                                                <i class="fas fa-trash fa-fw"></i> Remove
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <?php if (!empty($posts)): ?>
            <div class="card-footer bg-white border-top text-center py-3">
                <span class="small text-muted">Showing up to 100 most recent items.</span>
            </div>
            <?php endif; ?>
        </div>
    </main>
</div>
<?php include 'includes/footer.php'; ?>
