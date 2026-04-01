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

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_announcement'])) {
    $title = sanitize($_POST['title']);
    $content = sanitize($_POST['content']);
    $type = $_POST['type'] ?? 'system'; 
    $target_audience = sanitize($_POST['target_audience']);
    
    if (empty($title) || empty($content)) {
        $error = "Announcement title and content are required.";
    } else {
        $pdo->beginTransaction();
        try {
            // Log the announcement globally
            $stmt = $pdo->prepare("INSERT INTO announcements (admin_id, title, content) VALUES (?, ?, ?)");
            $stmt->execute([$user_id, $title, $content]);
            
            // Build the user list
            $base_user_query = "SELECT id FROM users WHERE status = 'active'";
            if ($target_audience == 'users_only') {
                $base_user_query .= " AND role = 'user'";
            }
            $target_users = $pdo->query($base_user_query)->fetchAll(PDO::FETCH_COLUMN);
            
            if (!empty($target_users)) {
                // Bulk insert into notifications table
                $insert_notif_query = "INSERT INTO notifications (user_id, title, message, type) VALUES ";
                $values = [];
                $params = [];
                
                foreach ($target_users as $uid) {
                    $values[] = "(?, ?, ?, ?)";
                    array_push($params, $uid, $title, $content, $type);
                }
                
                $insert_notif_query .= implode(', ', $values);
                $stmt_bulk = $pdo->prepare($insert_notif_query);
                $stmt_bulk->execute($params);
            }
            
            $pdo->commit();
            logActivity($pdo, $user_id, "Broadcasted announcement: $title");
            $success = "Announcement broadcasted successfully to " . count($target_users) . " users.";
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Failed to broadcast announcement. System error.";
        }
    }
}

// Fetch past announcements
$stmt = $pdo->query("SELECT a.*, u.username FROM announcements a JOIN users u ON a.admin_id = u.id ORDER BY a.created_at DESC LIMIT 20");
$announcements = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>
<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Broadcast Announcements</h2>
                <div class="text-muted small">Send direct platform notifications to users.</div>
            </div>
            <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#composeModal">
                <i class="fas fa-bullhorn me-2"></i>New Broadcast
            </button>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="mb-0 fw-bold">Recent Broadcasts</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3" style="width: 25%;">Broadcast Details</th>
                                <th class="py-3" style="width: 50%;">Message Preview</th>
                                <th class="text-end pe-4 py-3" style="width: 25%;">Sent Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($announcements)): ?>
                                <tr><td colspan="3" class="text-center py-5 text-muted">No announcements have been broadcasted yet.</td></tr>
                            <?php else: ?>
                                <?php foreach ($announcements as $anc): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($anc['title']); ?></div>
                                            <div class="small text-muted">By: <?php echo htmlspecialchars($anc['username']); ?></div>
                                        </td>
                                        <td>
                                            <p class="mb-0 small text-muted text-truncate" style="max-width: 400px;"><?php echo htmlspecialchars($anc['content']); ?></p>
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="text-dark"><?php echo date('M d, Y', strtotime($anc['created_at'])); ?></div>
                                            <div class="text-muted small"><?php echo date('H:i', strtotime($anc['created_at'])); ?></div>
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

<!-- Compose Modal -->
<div class="modal fade" id="composeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="fas fa-paper-plane text-primary me-2"></i>Compose Broadcast</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Target Audience</label>
                            <select name="target_audience" class="form-select">
                                <option value="all">All Active Accounts (Including Admins)</option>
                                <option value="users_only">Standard Users Only</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Notification Type Indicator</label>
                            <select name="type" class="form-select">
                                <option value="system">System Alert (Red Icon)</option>
                                <option value="message">General Notice (Blue Icon)</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Announcement Title</label>
                        <input type="text" name="title" class="form-control form-control-lg" placeholder="e.g. Scheduled Maintenance Notice" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Message Content</label>
                        <textarea name="content" class="form-control" rows="6" placeholder="Write your broadcast message here..." required></textarea>
                        <div class="form-text mt-2 text-muted">This message will appear directly in the users' Notifications panel.</div>
                    </div>
                    
                    <div class="alert alert-warning border-warning-subtle py-2 small mb-0 d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle fa-2x text-warning me-3"></i>
                        <div>
                            <strong>Warning:</strong> Broadcasting an announcement will immediately dispatch notifications to all selected users. This action cannot be undone or recalled.
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="send_announcement" class="btn btn-primary px-4 fw-bold">Broadcast Now</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
