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

$stmt = $pdo->prepare("SELECT * FROM social_accounts WHERE user_id = ?");
$stmt->execute([$user_id]);
$accounts = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>
<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Manage Accounts</h2>
            <a href="add-account.php" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add New Account</a>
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
                                <th>Account Name</th>
                                <th>Connected On</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($accounts)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">No accounts connected yet. <a href="add-account.php">Connect your first account!</a></td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($accounts as $account): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <div class="platform-icon me-3 bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                    <i class="<?php echo getPlatformIcon($account['platform']); ?> text-primary fs-5"></i>
                                                </div>
                                                <span class="fw-bold"><?php echo ucfirst($account['platform']); ?></span>
                                            </div>
                                        </td>
                                         <td>
                                            <?php if ($account['account_link']): ?>
                                                <a href="<?php echo htmlspecialchars($account['account_link']); ?>" target="_blank" class="text-decoration-none fw-bold text-dark">
                                                    <?php echo htmlspecialchars($account['platform_username']); ?> <i class="fas fa-external-link-alt small ms-1" style="font-size:0.7rem;"></i>
                                                </a>
                                            <?php else: ?>
                                                <?php echo htmlspecialchars($account['platform_username']); ?>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($account['connected_at'])); ?></td>
                                        <td><span class="badge bg-success rounded-pill">Active</span></td>
                                        <td class="text-end pe-4">
                                            <a href="account-activity.php?id=<?php echo $account['id']; ?>" class="btn btn-sm btn-outline-info me-2"><i class="fas fa-chart-line"></i> View Activity</a>
                                            <a href="edit-account.php?id=<?php echo $account['id']; ?>" class="btn btn-sm btn-outline-primary me-2"><i class="fas fa-edit"></i> Edit</a>
                                            <a href="delete-account.php?id=<?php echo $account['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Disconnect this account?')"><i class="fas fa-trash"></i> Disconnect</a>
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
