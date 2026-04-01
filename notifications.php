<?php
include 'includes/db.php';
include 'includes/functions.php';

redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

if (isset($_GET['mark_read']) && !empty($_GET['mark_read'])) {
    $notif_id = $_GET['mark_read'];
    
    if ($notif_id === 'all') {
        $stmt_update = $pdo->prepare("UPDATE notifications SET is_read = TRUE WHERE user_id = ? AND is_read = FALSE");
        $stmt_update->execute([$user_id]);
        $success = "All central notifications marked as read.";
    } else {
        $stmt_update = $pdo->prepare("UPDATE notifications SET is_read = TRUE WHERE id = ? AND user_id = ?");
        $stmt_update->execute([$notif_id, $user_id]);
    }
    header("Location: notifications.php");
    exit;
}

// Fetch all notifications for the user
$stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$notifications = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>
<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Notifications</h2>
            <a href="?mark_read=all" class="btn btn-outline-primary"><i class="fas fa-check-double me-2"></i>Mark All Read</a>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="card p-0">
            <div class="list-group list-group-flush">
                <?php if (empty($notifications)): ?>
                    <div class="p-5 text-center text-muted">
                        <i class="fas fa-bell-slash fa-4x mb-3 text-light"></i>
                        <p>No notifications yet built up.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($notifications as $notification): ?>
                        <div class="list-group-item p-4 <?php echo !$notification['is_read'] ? 'bg-light' : ''; ?>">
                            <div class="d-flex align-items-start">
                                <?php
                                $icon = 'fa-bell text-secondary';
                                if ($notification['type'] == 'message') $icon = 'fa-envelope text-info';
                                if ($notification['type'] == 'post') $icon = 'fa-paper-plane text-success';
                                if ($notification['type'] == 'system') $icon = 'fa-exclamation-circle text-danger';
                                ?>
                                <div class="icon-circle bg-white shadow-sm rounded-circle d-flex align-items-center justify-content-center me-3 mt-1" style="width: 40px; height: 40px;">
                                    <i class="fas <?php echo $icon; ?> fs-5"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="mb-0 fw-bold <?php echo !$notification['is_read'] ? 'text-dark' : 'text-muted'; ?>">
                                            <?php echo htmlspecialchars($notification['title']); ?>
                                        </h6>
                                        <span class="small text-muted"><?php echo date('M d, Y H:i', strtotime($notification['created_at'])); ?></span>
                                    </div>
                                    <p class="mb-2 text-dark opacity-75"><?php echo htmlspecialchars($notification['message']); ?></p>
                                    
                                    <?php if (!$notification['is_read']): ?>
                                        <a href="?mark_read=<?php echo $notification['id']; ?>" class="badge bg-primary text-decoration-none">Mark Read</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>
<?php include 'includes/footer.php'; ?>
