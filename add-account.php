<?php
include 'includes/db.php';
include 'includes/functions.php';

redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['connect_platform'])) {
    $platform = $_POST['connect_platform'];
    $platform_username = $_POST['platform_username'] ?? '';
    $platform_password = $_POST['platform_password'] ?? '';
    $account_link = $_POST['account_link'] ?? '';
    
    if (empty($platform_username) || empty($platform_password)) {
        $error = "Please enter both username and password.";
    } else {
        $platform_user_id = rand(100000, 999999);
        $access_token = 'demo_token_' . bin2hex(random_bytes(10));

        // Check if account already exists for this user with same username on same platform
        $stmt = $pdo->prepare("SELECT id FROM social_accounts WHERE user_id = ? AND platform = ? AND platform_username = ?");
        $stmt->execute([$user_id, $platform, $platform_username]);
        
        if (!$stmt->fetch()) {
            $stmt = $pdo->prepare("INSERT INTO social_accounts (user_id, platform, platform_user_id, platform_username, platform_password, access_token, account_link) VALUES (?, ?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$user_id, $platform, $platform_user_id, $platform_username, $platform_password, $access_token, $account_link])) {
                $_SESSION['success_msg'] = "Successfully connected your " . ucfirst($platform) . " account!";
                header("Location: manage-accounts.php");
                exit;
            } else {
                $error = "Failed to connect account. Please try again.";
            }
        } else {
            $error = "This " . ucfirst($platform) . " account (@$platform_username) is already connected.";
        }
    }
}
?>

<?php include 'includes/header.php'; ?>
<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1 p-4">
        <h2 class="fw-bold mb-4">Manage Social Accounts</h2>
        
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="row g-4 justify-content-center">
            <!-- Available Platforms -->
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <h5 class="mb-0 fw-bold">Select a Platform</h5>
                        <a href="manage-accounts.php" class="btn btn-sm btn-outline-secondary">Cancel</a>
                    </div>
                    <div class="card-body p-4">
                        <p class="text-muted mb-4 text-center">Click on a platform below to connect your account by entering your credentials.</p>
                        <div class="row g-4">
                            <!-- Instagram -->
                            <div class="col-md-6">
                                <div class="platform-card p-4 border rounded-3 text-center h-100 hover-shadow transition" onclick="openConnectModal('instagram')" style="cursor: pointer;">
                                    <i class="fab fa-instagram fa-3x text-danger mb-3"></i>
                                    <h5 class="fw-bold">Instagram</h5>
                                    <p class="text-muted small">Connect your business or creator account</p>
                                    <button class="btn btn-outline-danger w-100 mt-2">Connect Now</button>
                                </div>
                            </div>
                            <!-- Facebook -->
                            <div class="col-md-6">
                                <div class="platform-card p-4 border rounded-3 text-center h-100 hover-shadow transition" onclick="openConnectModal('facebook')" style="cursor: pointer;">
                                    <i class="fab fa-facebook fa-3x text-primary mb-3"></i>
                                    <h5 class="fw-bold">Facebook</h5>
                                    <p class="text-muted small">Connect your pages or groups</p>
                                    <button class="btn btn-outline-primary w-100 mt-2">Connect Now</button>
                                </div>
                            </div>
                            <!-- Twitter -->
                            <div class="col-md-6">
                                <div class="platform-card p-4 border rounded-3 text-center h-100 hover-shadow transition" onclick="openConnectModal('twitter')" style="cursor: pointer;">
                                    <i class="fab fa-twitter fa-3x text-info mb-3"></i>
                                    <h5 class="fw-bold">Twitter (X)</h5>
                                    <p class="text-muted small">Connect your professional profile</p>
                                    <button class="btn btn-outline-info w-100 mt-2">Connect Now</button>
                                </div>
                            </div>
                            <!-- LinkedIn -->
                            <div class="col-md-6">
                                <div class="platform-card p-4 border rounded-3 text-center h-100 hover-shadow transition" onclick="openConnectModal('linkedin')" style="cursor: pointer;">
                                    <i class="fab fa-linkedin fa-3x text-primary mb-3"></i>
                                    <h5 class="fw-bold">LinkedIn</h5>
                                    <p class="text-muted small">Connect your profile or company page</p>
                                    <button class="btn btn-outline-primary w-100 mt-2">Connect Now</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Connect Account Modal -->
<div class="modal fade" id="connectModal" tabindex="-1" aria-labelledby="connectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="connectModalLabel">Connect <span id="modalPlatformName"></span> Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="add-account.php" method="POST">
                <input type="hidden" name="connect_platform" id="inputPlatform">
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <i id="modalPlatformIcon" class="fab fa-3x mb-2"></i>
                        <p class="text-muted small">Enter your account details to connect</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Username / ID</label>
                        <input type="text" name="platform_username" class="form-control" placeholder="Enter your platform username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Password</label>
                        <input type="password" name="platform_password" class="form-control" placeholder="Enter your platform password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Profile Link (Optional)</label>
                        <input type="url" name="account_link" class="form-control" placeholder="https://instagram.com/yourprofile">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="modalSubmitBtn">Connect Account</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.hover-shadow:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    border-color: transparent !important;
}
.transition {
    transition: all 0.3s ease;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function openConnectModal(platform) {
    const modal = new bootstrap.Modal(document.getElementById('connectModal'));
    const platformName = platform.charAt(0).toUpperCase() + platform.slice(1);
    
    document.getElementById('modalPlatformName').innerText = platformName;
    document.getElementById('inputPlatform').value = platform;
    
    const icon = document.getElementById('modalPlatformIcon');
    const submitBtn = document.getElementById('modalSubmitBtn');
    
    // Reset classes
    icon.className = 'fab fa-3x mb-2';
    submitBtn.className = 'btn w-100';
    
    if (platform === 'instagram') {
        icon.classList.add('fa-instagram', 'text-danger');
        submitBtn.classList.add('btn-danger');
    } else if (platform === 'facebook') {
        icon.classList.add('fa-facebook', 'text-primary');
        submitBtn.classList.add('btn-primary');
    } else if (platform === 'twitter') {
        icon.classList.add('fa-twitter', 'text-info');
        submitBtn.classList.add('btn-info', 'text-white');
    } else if (platform === 'linkedin') {
        icon.classList.add('fa-linkedin', 'text-primary');
        submitBtn.classList.add('btn-primary');
    }
    
    modal.show();
}
</script>
<?php include 'includes/footer.php'; ?>
