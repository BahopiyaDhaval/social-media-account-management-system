<?php
include 'includes/db.php';
include 'includes/functions.php';

redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];

// Get counts
$stmt = $pdo->prepare("SELECT COUNT(*) FROM social_accounts WHERE user_id = ?");
$stmt->execute([$user_id]);
$account_count = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM scheduled_posts WHERE user_id = ? AND status = 'pending'");
$stmt->execute([$user_id]);
$pending_posts = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM messages m JOIN social_accounts s ON m.account_id = s.id WHERE s.user_id = ? AND m.is_read = 0");
$stmt->execute([$user_id]);
$unread_messages = $stmt->fetchColumn();

// Get recent posts
$stmt = $pdo->prepare("SELECT p.*, s.platform, s.platform_username FROM scheduled_posts p JOIN social_accounts s ON p.account_id = s.id WHERE p.user_id = ? ORDER BY p.scheduled_at DESC LIMIT 5");
$stmt->execute([$user_id]);
$recent_posts = $stmt->fetchAll();

// Get connected accounts
$stmt = $pdo->prepare("SELECT * FROM social_accounts WHERE user_id = ?");
$stmt->execute([$user_id]);
$accounts = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>
<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Dashboard Overview</h2>
            <div>
                <button class="btn btn-outline-primary me-2"><i class="fas fa-download me-2"></i>Download Report</button>
                <a href="post-scheduler.php" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Create New Post</a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card p-3">
                    <div class="d-flex align-items-center">
                        <div class="analytics-card me-3">
                            <div class="icon-box bg-primary-subtle text-primary">
                                <i class="fas fa-link"></i>
                            </div>
                        </div>
                        <div>
                            <div class="text-muted small">Connected Accounts</div>
                            <h3 class="mb-0 fw-bold"><?php echo $account_count; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3">
                    <div class="d-flex align-items-center">
                        <div class="analytics-card me-3">
                            <div class="icon-box bg-warning-subtle text-warning">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                        <div>
                            <div class="text-muted small">Pending Posts</div>
                            <h3 class="mb-0 fw-bold"><?php echo $pending_posts; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3">
                    <div class="d-flex align-items-center">
                        <div class="analytics-card me-3">
                            <div class="icon-box bg-success-subtle text-success">
                                <i class="fas fa-envelope"></i>
                            </div>
                        </div>
                        <div>
                            <div class="text-muted small">Unread Messages</div>
                            <h3 class="mb-0 fw-bold"><?php echo $unread_messages; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Recent Activity -->
            <div class="col-lg-8">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">Recent Scheduled Posts</h5>
                        <a href="calendar.php" class="text-primary text-decoration-none small">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Platform</th>
                                        <th>Content</th>
                                        <th>Schedule Date</th>
                                        <th>Status</th>
                                        <th class="pe-4 text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($recent_posts)): ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted">No recent posts found. <a href="post-scheduler.php">Schedule your first post!</a></td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($recent_posts as $post): ?>
                                            <tr>
                                                <td class="ps-4">
                                                    <div class="d-flex align-items-center">
                                                        <i class="<?php echo getPlatformIcon($post['platform']); ?> text-primary me-2"></i>
                                                        <span class="small"><?php echo $post['platform_username']; ?></span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="text-truncate" style="max-width: 200px;"><?php echo $post['content']; ?></div>
                                                </td>
                                                <td><?php echo date('M d, Y H:i', strtotime($post['scheduled_at'])); ?></td>
                                                <td>
                                                    <span class="status-badge status-<?php echo $post['status']; ?>">
                                                        <?php echo ucfirst($post['status']); ?>
                                                    </span>
                                                </td>
                                                <td class="pe-4 text-end">
                                                    <?php if ($post['status'] == 'pending'): ?>
                                                        <a href="edit-post.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-light border me-1" title="Edit"><i class="fas fa-edit"></i></a>
                                                    <?php endif; ?>
                                                    <a href="delete-post.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-light border text-danger" title="Delete" onclick="return confirm('Delete this post?')"><i class="fas fa-trash"></i></a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Connected Accounts -->
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">Social Accounts</h5>
                        <a href="add-account.php" class="text-primary text-decoration-none small">Manage</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($accounts)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-plug fa-3x text-light mb-3"></i>
                                <p class="text-muted">No accounts connected yet.</p>
                                <a href="add-account.php" class="btn btn-sm btn-outline-primary">Connect Now</a>
                            </div>
                        <?php else: ?>
                            <?php foreach ($accounts as $account): ?>
                                <div class="d-flex align-items-center mb-3 p-2 border rounded">
                                    <div class="platform-icon me-3 bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="<?php echo getPlatformIcon($account['platform']); ?> text-primary"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-bold small"><?php echo $account['platform_username']; ?></div>
                                        <div class="text-muted small"><?php echo ucfirst($account['platform']); ?></div>
                                    </div>
                                    <span class="badge bg-success rounded-pill">Active</span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
<?php include 'includes/footer.php'; ?>
