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

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_settings'])) {
    // Simulated settings update
    logActivity($pdo, $user_id, "Updated global system configurations");
    $success = "System configuration updated successfully!";
}
?>

<?php include 'includes/header.php'; ?>
<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">System Settings</h2>
                <div class="text-muted small">Configure global platform behavior and limits.</div>
            </div>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h6 class="mb-0 fw-bold">Platform Configuration</h6>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <h6 class="fw-bold mb-3 mt-2 text-primary border-bottom pb-2">User Registration & Access</h6>
                            <div class="mb-4 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold text-dark">Allow Public Registration</div>
                                    <div class="small text-muted">Users can sign up from the homepage without an invite.</div>
                                </div>
                                <div class="form-check form-switch fs-4">
                                    <input class="form-check-input" type="checkbox" checked>
                                </div>
                            </div>
                            
                            <div class="mb-4 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold text-dark">Require Email Verification</div>
                                    <div class="small text-muted">Newly registered users must confirm their email before logging in.</div>
                                </div>
                                <div class="form-check form-switch fs-4">
                                    <input class="form-check-input" type="checkbox">
                                </div>
                            </div>

                            <h6 class="fw-bold mb-3 mt-5 text-primary border-bottom pb-2">Rate Limits & Quotas</h6>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small">Max Social Accounts per User</label>
                                    <select class="form-select">
                                        <option value="1">1</option>
                                        <option value="3">3</option>
                                        <option value="5" selected>5</option>
                                        <option value="unlimited">Unlimited</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small">Max Daily Posts per User</label>
                                    <input type="number" class="form-control" value="50">
                                </div>
                            </div>
                            
                            <h6 class="fw-bold mb-3 mt-5 text-primary border-bottom pb-2">Maintenance</h6>
                            <div class="mb-4 d-flex justify-content-between align-items-center p-3 bg-light rounded border border-danger-subtle">
                                <div>
                                    <div class="fw-bold text-danger"><i class="fas fa-tools me-2"></i>Maintenance Mode</div>
                                    <div class="small text-muted mt-1" style="max-width: 400px;">When active, only Super Admins can log in. All other users will see a maintenance page.</div>
                                </div>
                                <div class="form-check form-switch fs-4">
                                    <input class="form-check-input" type="checkbox">
                                </div>
                            </div>
                            
                            <hr class="my-4">
                            <button type="submit" name="update_settings" class="btn btn-primary fw-bold px-4">Save Configuration</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h6 class="mb-0 fw-bold">System Information</h6>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush mb-0 small">
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="text-muted">App Version</span>
                                <span class="fw-semibold text-dark">v1.0.0</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="text-muted">PHP Version</span>
                                <span class="fw-semibold text-dark"><?php echo phpversion(); ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="text-muted">Database Server</span>
                                <span class="fw-semibold text-dark">MySQL/MariaDB</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="text-muted">Timezone</span>
                                <span class="fw-semibold text-dark"><?php echo date_default_timezone_get(); ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
<?php include 'includes/footer.php'; ?>
