<?php
include 'includes/db.php';
include 'includes/functions.php';

redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage-accounts.php");
    exit;
}

$account_id = $_GET['id'];

// Verify ownership
$stmt = $pdo->prepare("SELECT * FROM social_accounts WHERE id = ? AND user_id = ?");
$stmt->execute([$account_id, $user_id]);
$account = $stmt->fetch();

if (!$account) {
    $_SESSION['error_msg'] = "Account not found or access denied.";
    header("Location: manage-accounts.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $platform_username = sanitize($_POST['platform_username']);
    $platform_password = $_POST['platform_password'] ?? $account['platform_password'];
    $account_link = $_POST['account_link'] ?? '';
    
    if (empty($platform_username)) {
        $error = "Account Name cannot be empty.";
    } else {
        $stmt = $pdo->prepare("UPDATE social_accounts SET platform_username = ?, platform_password = ?, account_link = ? WHERE id = ? AND user_id = ?");
        if ($stmt->execute([$platform_username, $platform_password, $account_link, $account_id, $user_id])) {
            $success = "Account settings updated successfully.";
            $account['platform_username'] = $platform_username;
            $account['platform_password'] = $platform_password;
            $account['account_link'] = $account_link;
        } else {
            $error = "Failed to update account.";
        }
    }
}
?>

<?php include 'includes/header.php'; ?>
<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Edit Account</h2>
            <a href="manage-accounts.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i>Back to Accounts</a>
        </div>
        
        <div class="row">
            <div class="col-lg-6">
                <div class="card p-4 shadow-sm border-0">
                    <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
                        <div class="platform-icon me-3 bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="<?php echo getPlatformIcon($account['platform']); ?> text-primary fs-3"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1"><?php echo ucfirst($account['platform']); ?> Connection</h5>
                            <span class="badge bg-success">Active</span>
                        </div>
                    </div>

                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show"><?php echo htmlspecialchars($success); ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Username / Display Name</label>
                            <input type="text" name="platform_username" class="form-control" value="<?php echo htmlspecialchars($account['platform_username']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Password</label>
                            <input type="password" name="platform_password" class="form-control" value="<?php echo htmlspecialchars($account['platform_password'] ?? ''); ?>" placeholder="Enter credentials if needed">
                            <div class="form-text small">Your platform password is stored for connection purposes.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Profile Link</label>
                            <input type="url" name="account_link" class="form-control" value="<?php echo htmlspecialchars($account['account_link'] ?? ''); ?>" placeholder="https://platform.com/profile">
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold small">Platform User ID</label>
                            <input type="text" class="form-control bg-light border-0" value="<?php echo htmlspecialchars($account['platform_user_id']); ?>" readonly>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Connected On</label>
                            <input type="text" class="form-control bg-light" value="<?php echo date('F j, Y, g:i a', strtotime($account['connected_at'])); ?>" readonly>
                        </div>

                        <button type="submit" class="btn btn-primary px-4 fw-bold">Save Changes</button>
                    </form>
                </div>
            </div>
            
            <div class="col-lg-6 mt-4 mt-lg-0">
                <div class="card p-4 border-danger border-opacity-25">
                    <h5 class="fw-bold text-danger mb-3">Danger Zone</h5>
                    <p class="text-muted small mb-4">Disconnecting this account will remove its API access from SocialManager immediately. Any active scheduled posts will fail to publish. This action cannot be undone.</p>
                    <div>
                        <a href="delete-account.php?id=<?php echo $account['id']; ?>" class="btn btn-outline-danger" onclick="return confirm('Are you sure you want to completely disconnect this account?')">Disconnect Account</a>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
<?php include 'includes/footer.php'; ?>
