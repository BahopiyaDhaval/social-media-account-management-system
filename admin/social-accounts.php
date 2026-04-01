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

// Handle force disconnection
if (isset($_GET['action']) && $_GET['action'] == 'disconnect' && isset($_GET['id'])) {
    $account_id = $_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM social_accounts WHERE id = ?");
    if ($stmt->execute([$account_id])) {
        logActivity($pdo, $user_id, "Force disconnected social account ID: $account_id");
        $success = "Social account forcefully disconnected.";
    } else {
        $error = "Failed to disconnect account.";
    }
}

// Fetch all connected accounts in the system with user details
$stmt = $pdo->query("SELECT s.*, u.username, u.email FROM social_accounts s JOIN users u ON s.user_id = u.id ORDER BY s.connected_at DESC");
$accounts = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>
<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Connected Accounts</h2>
                <div class="text-muted small">Monitor all active social media connections across the platform.</div>
            </div>
            <div class="input-group w-auto">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                <input type="text" class="form-control border-start-0 ps-0" placeholder="Search accounts...">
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
                                <th class="ps-4 py-3">Platform Account</th>
                                <th class="py-3">Owner</th>
                                <th class="py-3">Connected On</th>
                                <th class="py-3">Status</th>
                                <th class="text-end pe-4 py-3">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($accounts)): ?>
                                <tr><td colspan="5" class="text-center py-4 text-muted">No social accounts connected in the system.</td></tr>
                            <?php else: ?>
                                <?php foreach ($accounts as $acc): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <i class="<?php echo getPlatformIcon($acc['platform']); ?> text-primary fs-4 me-3"></i>
                                                <div>
                                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($acc['platform_username']); ?></div>
                                                    <div class="small text-muted text-uppercase" style="font-size: 0.7rem;"><?php echo htmlspecialchars($acc['platform']); ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-bold small"><?php echo htmlspecialchars($acc['username']); ?></div>
                                            <div class="text-muted" style="font-size: 0.8rem;"><?php echo htmlspecialchars($acc['email']); ?></div>
                                        </td>
                                        <td>
                                            <div class="text-dark small"><?php echo date('M d, Y H:i', strtotime($acc['connected_at'])); ?></div>
                                        </td>
                                        <td>
                                            <span class="badge bg-success-subtle text-success rounded-pill px-3">Active</span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="?action=disconnect&id=<?php echo $acc['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to completely sever this connection for the user?')">
                                                <i class="fas fa-unlink fa-fw me-1"></i>Disconnect
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php if (!empty($accounts)): ?>
            <div class="card-footer bg-white py-3">
                <div class="small text-muted text-center border-top pt-3">
                    Showing all <?php echo count($accounts); ?> connection(s).
                </div>
            </div>
            <?php endif; ?>
        </div>
    </main>
</div>
<?php include 'includes/footer.php'; ?>
