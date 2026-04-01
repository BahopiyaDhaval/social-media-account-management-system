<?php
include 'includes/db.php';
include 'includes/functions.php';

redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

if (isset($_SESSION['success_msg'])) {
    $success = $_SESSION['success_msg'];
    unset($_SESSION['success_msg']);
}
if (isset($_SESSION['error_msg'])) {
    $error = $_SESSION['error_msg'];
    unset($_SESSION['error_msg']);
}

// Get all posts for user regardless of status
$stmt = $pdo->prepare("SELECT p.*, s.platform, s.platform_username FROM scheduled_posts p JOIN social_accounts s ON p.account_id = s.id WHERE p.user_id = ? ORDER BY p.scheduled_at DESC");
$stmt->execute([$user_id]);
$posts = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>
<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Scheduled Posts</h2>
            <a href="post-scheduler.php" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Schedule Post</a>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Platform</th>
                                <th>Content</th>
                                <th>Schedule Date</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($posts)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">No posts scheduled yet. <a href="post-scheduler.php">Schedule your first post!</a></td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($posts as $post): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <i class="<?php echo getPlatformIcon($post['platform']); ?> text-primary fs-5 me-2"></i>
                                                <span class="fw-bold"><?php echo htmlspecialchars($post['platform_username']); ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-truncate text-muted" style="max-width: 300px;"><?php echo htmlspecialchars($post['content']); ?></div>
                                            <?php if($post['media_url']): ?>
                                                <span class="badge bg-secondary-subtle text-secondary border border-secondary mt-1"><i class="fas fa-image me-1"></i>Media</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date('M d, Y H:i', strtotime($post['scheduled_at'])); ?></td>
                                        <td>
                                            <?php 
                                            $badge_class = 'bg-secondary';
                                            if ($post['status'] == 'pending') $badge_class = 'bg-warning text-dark';
                                            if ($post['status'] == 'posted') $badge_class = 'bg-success';
                                            if ($post['status'] == 'failed') $badge_class = 'bg-danger';
                                            ?>
                                            <span class="badge <?php echo $badge_class; ?> rounded-pill px-3 py-2">
                                                <?php echo ucfirst($post['status']); ?>
                                            </span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <?php if ($post['status'] == 'pending'): ?>
                                                <a href="edit-post.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-outline-primary shadow-sm me-2"><i class="fas fa-edit"></i> Edit</a>
                                            <?php endif; ?>
                                            <a href="delete-post.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-outline-danger shadow-sm" onclick="return confirm('Are you sure you want to delete this scheduled post?')"><i class="fas fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>
<?php include 'includes/footer.php'; ?>
