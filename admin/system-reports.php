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

// Fetch Activity Logs
$query = "SELECT a.*, u.username, u.email, u.role 
          FROM activity_logs a 
          LEFT JOIN users u ON a.user_id = u.id 
          ORDER BY a.created_at DESC LIMIT 500";
$logs = $pdo->query($query)->fetchAll();

// Get log counts for summary
$total_logs = $pdo->query("SELECT COUNT(*) FROM activity_logs")->fetchColumn();
$today_logs = $pdo->query("SELECT COUNT(*) FROM activity_logs WHERE DATE(created_at) = CURDATE()")->fetchColumn();
?>

<?php include 'includes/header.php'; ?>
<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">System Audit Logs</h2>
                <div class="text-muted small">Comprehensive system activity monitoring.</div>
            </div>
            
            <button class="btn btn-outline-primary shadow-sm"><i class="fas fa-file-export me-2"></i>Export Logs (CSV)</button>
        </div>
        
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card p-3 border-start border-primary border-4 shadow-sm h-100">
                    <div class="text-muted small fw-bold text-uppercase">Total Logged Events</div>
                    <div class="d-flex align-items-end">
                        <h3 class="mb-0 fw-bold me-2"><?php echo number_format($total_logs); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card p-3 border-start border-success border-4 shadow-sm h-100">
                    <div class="text-muted small fw-bold text-uppercase">Events Today</div>
                    <div class="d-flex align-items-end">
                        <h3 class="mb-0 fw-bold me-2"><?php echo number_format($today_logs); ?></h3>
                        <span class="text-success small fw-bold"><i class="fas fa-arrow-up me-1"></i>Active</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                <h6 class="mb-0 fw-bold">Recent System Activity</h6>
                <div class="input-group w-auto">
                    <span class="input-group-text bg-light border-0"><i class="fas fa-filter text-muted"></i></span>
                    <select class="form-select bg-light border-0" style="width: 150px;">
                        <option value="all">All Events</option>
                        <option value="admin">Admin Actions</option>
                        <option value="user">User Actions</option>
                    </select>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                        <thead class="bg-light sticky-top">
                            <tr>
                                <th class="ps-4 py-3" style="width: 25%;">User / Actor</th>
                                <th class="py-3" style="width: 50%;">Action details</th>
                                <th class="py-3" style="width: 25%;">Timestamp</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($logs)): ?>
                                <tr><td colspan="3" class="text-center py-5 text-muted">No activity logs recorded yet.</td></tr>
                            <?php else: ?>
                                <?php foreach ($logs as $log): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <?php if ($log['username']): ?>
                                                <div class="fw-bold text-dark d-flex align-items-center">
                                                    <?php echo htmlspecialchars($log['username']); ?>
                                                    <?php if (in_array($log['role'], ['admin', 'superadmin'])): ?>
                                                        <i class="fas fa-shield-alt text-primary ms-2 small" title="Admin"></i>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="text-muted" style="font-size: 0.75rem;">ID: <?php echo $log['user_id']; ?> | <?php echo htmlspecialchars($log['email']); ?></div>
                                            <?php else: ?>
                                                <div class="fw-bold text-danger">System / Deleted User</div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="text-dark"><?php echo htmlspecialchars($log['action']); ?></div>
                                            <?php if ($log['ip_address']): ?>
                                                <div class="text-muted mt-1" style="font-size: 0.75rem;"><i class="fas fa-network-wired me-1"></i><?php echo htmlspecialchars($log['ip_address']); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="text-dark"><?php echo date('M d, Y', strtotime($log['created_at'])); ?></div>
                                            <div class="text-muted small"><?php echo date('H:i:s T', strtotime($log['created_at'])); ?></div>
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
