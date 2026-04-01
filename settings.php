<?php
include 'includes/db.php';
include 'includes/functions.php';

redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Handle Preferences Update (Simulated)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_prefs'])) {
    $success = "Application preferences updated successfully!";
}

// Handle Team Member Add (Simulated)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_member'])) {
    $email = sanitize($_POST['member_email']);
    $role = $_POST['member_role'];
    
    // In a real app, you would check if the user exists and send an invite
    $success = "Invitation sent to $email as " . ucfirst($role) . "!";
}

// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Fetch team members
$stmt = $pdo->prepare("SELECT u.username, u.email, t.role FROM team_members t JOIN users u ON t.user_id = u.id WHERE t.admin_id = ?");
$stmt->execute([$user_id]);
$team_members = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>
<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1">
        <h2 class="fw-bold mb-4">Settings & Team</h2>
        
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- General Preferences -->
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">General Preferences</h5>
                        <a href="profile.php" class="small text-decoration-none">Go to Profile</a>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <h6 class="fw-bold mb-3">Display Settings</h6>
                            <div class="mb-3">
                                <label class="form-label fw-semibold mb-1">Timezone</label>
                                <select class="form-select">
                                    <option>UTC (Coordinated Universal Time)</option>
                                    <option selected>America/New_York (EST)</option>
                                    <option>Europe/London (GMT)</option>
                                </select>
                                <div class="form-text">Used for scheduling your posts.</div>
                            </div>
                            
                            <hr class="my-4">
                            
                            <h6 class="fw-bold mb-3">Email Notifications</h6>
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" id="notif1" checked>
                                <label class="form-check-label" for="notif1">Weekly Analytics Report</label>
                            </div>
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" id="notif2" checked>
                                <label class="form-check-label" for="notif2">Failed Post Alerts</label>
                            </div>
                            <div class="form-check form-switch mb-4">
                                <input class="form-check-input" type="checkbox" id="notif3">
                                <label class="form-check-label" for="notif3">New Messages</label>
                            </div>
                            
                            <button type="submit" name="update_prefs" class="btn btn-primary w-100 fw-bold">Save Preferences</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Team Management -->
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">Team Collaboration</h5>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addMemberModal">
                            <i class="fas fa-plus me-1"></i>Invite
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Member</th>
                                        <th>Role</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="fw-bold"><?php echo $user['username']; ?> (You)</div>
                                            <div class="small text-muted"><?php echo $user['email']; ?></div>
                                        </td>
                                        <td><span class="badge bg-primary rounded-pill"><?php echo ucfirst($user['role']); ?></span></td>
                                        <td class="text-end">-</td>
                                    </tr>
                                    <?php foreach ($team_members as $member): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-bold"><?php echo $member['username']; ?></div>
                                                <div class="small text-muted"><?php echo $member['email']; ?></div>
                                            </td>
                                            <td><span class="badge bg-secondary rounded-pill"><?php echo ucfirst($member['role']); ?></span></td>
                                            <td class="text-end">
                                                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Add Member Modal -->
<div class="modal fade" id="addMemberModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Invite Team Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="member_email" class="form-control" placeholder="Enter member's email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="member_role" class="form-select" required>
                            <option value="editor">Editor (Can post and edit)</option>
                            <option value="viewer">Viewer (Read-only access)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_member" class="btn btn-primary">Send Invite</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
