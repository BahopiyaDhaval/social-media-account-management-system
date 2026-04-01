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

// Handle report resolution
if (isset($_GET['action']) && isset($_GET['id']) && $_GET['action'] == 'resolve') {
    $report_id = $_GET['id'];
    $stmt = $pdo->prepare("UPDATE reported_content SET status = 'resolved' WHERE id = ?");
    if ($stmt->execute([$report_id])) {
        logActivity($pdo, $user_id, "Admin resolved ticket ID: $report_id");
        $success = "Report marked as resolved successfully.";
    } else {
        $error = "Failed to update report status.";
    }
}

// Fetch Reports
$stmt = $pdo->query("SELECT r.*, u.username as reporter_name 
                     FROM reported_content r 
                     JOIN users u ON r.reporter_id = u.id 
                     ORDER BY FIELD(r.status, 'pending', 'reviewed', 'resolved'), r.reported_at DESC");
$reports = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>
<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">User Reports (Tickets)</h2>
                <div class="text-muted small">Manage content flagged by users or system heuristics.</div>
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
                                <th class="ps-4 py-3">Reported By</th>
                                <th class="py-3">Report Details/Reason</th>
                                <th class="py-3">Target Reference</th>
                                <th class="py-3">Status / Date</th>
                                <th class="text-end pe-4 py-3">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($reports)): ?>
                                <tr><td colspan="5" class="text-center py-5 text-muted">No reports found. The queue is clean!</td></tr>
                            <?php else: ?>
                                <?php foreach ($reports as $r): ?>
                                    <tr class="<?php echo $r['status'] == 'resolved' ? 'opacity-50' : ''; ?>">
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($r['reporter_name']); ?></div>
                                            <div class="small text-muted">User ID: <?php echo $r['reporter_id']; ?></div>
                                        </td>
                                        <td>
                                            <p class="mb-0 text-dark small" style="max-width: 300px;">
                                                <?php echo nl2br(htmlspecialchars($r['reason'])); ?>
                                            </p>
                                        </td>
                                        <td>
                                            <?php if ($r['post_id']): ?>
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-1"><i class="fas fa-file-alt me-1"></i>Post ID: <?php echo $r['post_id']; ?></span>
                                            <?php endif; ?>
                                            <?php if ($r['message_id']): ?>
                                                <span class="badge bg-info-subtle text-info border border-info-subtle mb-1"><i class="fas fa-envelope me-1"></i>Msg ID: <?php echo $r['message_id']; ?></span>
                                            <?php endif; ?>
                                            <?php if (!$r['post_id'] && !$r['message_id']): ?>
                                                <span class="small text-muted border px-2 py-1 rounded bg-light">General Issue</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php
                                            $badge = 'bg-secondary';
                                            if ($r['status'] == 'pending') $badge = 'bg-danger text-white';
                                            if ($r['status'] == 'reviewed') $badge = 'bg-warning text-dark';
                                            if ($r['status'] == 'resolved') $badge = 'bg-success text-white';
                                            ?>
                                            <span class="badge <?php echo $badge; ?> rounded-pill px-3 py-1 text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">
                                                <?php echo htmlspecialchars($r['status']); ?>
                                            </span>
                                            <div class="text-muted mt-1" style="font-size: 0.75rem;">
                                                <?php echo date('M d, Y', strtotime($r['reported_at'])); ?>
                                            </div>
                                        </td>
                                        <td class="text-end pe-4">
                                            <?php if ($r['status'] != 'resolved'): ?>
                                                <a href="?action=resolve&id=<?php echo $r['id']; ?>" class="btn btn-sm btn-outline-success" onclick="return confirm('Mark this ticket as resolved?')">
                                                    <i class="fas fa-check fa-fw me-1"></i>Resolve
                                                </a>
                                            <?php else: ?>
                                                <span class="text-success small fw-bold"><i class="fas fa-check-circle me-1"></i>Solved</span>
                                            <?php endif; ?>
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
