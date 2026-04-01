<?php
include '../includes/db.php';
include '../includes/functions.php';

redirectIfNotLoggedIn();

// Verify admin role
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user || !in_array($user['role'], ['admin', 'superadmin'])) {
    header("Location: ../dashboard.php");
    exit;
}

// Fetch overall stats
$stats = [
    'users' => $pdo->query("SELECT count(*) FROM users WHERE role = 'user'")->fetchColumn(),
    'accounts' => $pdo->query("SELECT count(*) FROM social_accounts")->fetchColumn(),
    'posts_scheduled' => $pdo->query("SELECT count(*) FROM scheduled_posts WHERE status = 'pending'")->fetchColumn(),
    'posts_published' => $pdo->query("SELECT count(*) FROM scheduled_posts WHERE status = 'posted'")->fetchColumn(),
    'reports' => $pdo->query("SELECT count(*) FROM reported_content WHERE status = 'pending'")->fetchColumn()
];

// Fetch recent activity
$stmt = $pdo->prepare("SELECT a.*, u.username FROM activity_logs a JOIN users u ON a.user_id = u.id ORDER BY a.created_at DESC LIMIT 5");
$stmt->execute();
$activities = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>
<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">System Dashboard</h2>
            <div class="text-muted small">Welcome back, Super Admin!</div>
        </div>
        
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card p-4 border-0 shadow-sm text-center h-100">
                    <div class="text-primary mb-2"><i class="fas fa-users fa-2x"></i></div>
                    <h3 class="fw-bold mb-0"><?php echo number_format($stats['users']); ?></h3>
                    <div class="text-muted small fw-semibold text-uppercase mt-1">Total Users</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-4 border-0 shadow-sm text-center h-100">
                    <div class="text-success mb-2"><i class="fas fa-hashtag fa-2x"></i></div>
                    <h3 class="fw-bold mb-0"><?php echo number_format($stats['accounts']); ?></h3>
                    <div class="text-muted small fw-semibold text-uppercase mt-1">Social Accounts</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-4 border-0 shadow-sm text-center h-100">
                    <div class="text-info mb-2"><i class="fas fa-paper-plane fa-2x"></i></div>
                    <div class="d-flex justify-content-center gap-3">
                        <div>
                            <h3 class="fw-bold mb-0 text-dark"><?php echo number_format($stats['posts_published']); ?></h3>
                            <div class="text-muted small fw-semibold mt-1">Published</div>
                        </div>
                        <div class="border-start"></div>
                        <div>
                            <h3 class="fw-bold mb-0 text-dark"><?php echo number_format($stats['posts_scheduled']); ?></h3>
                            <div class="text-muted small fw-semibold mt-1">Pending</div>
                        </div>
                    </div>
                    <div class="text-muted small fw-semibold text-uppercase mt-2">Posts Overview</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-4 border-0 shadow-sm text-center h-100">
                    <div class="text-danger mb-2"><i class="fas fa-flag fa-2x"></i></div>
                    <h3 class="fw-bold mb-0"><?php echo number_format($stats['reports']); ?></h3>
                    <div class="text-muted small fw-semibold text-uppercase mt-1">Pending Reports</div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <h5 class="fw-bold mb-4">Platform Growth</h5>
                    <div style="height: 300px;">
                        <canvas id="growthChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">Recent System Activity</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <?php if (empty($activities)): ?>
                                <div class="p-4 text-center text-muted border-bottom">No recent activity.</div>
                            <?php else: ?>
                                <?php foreach ($activities as $log): ?>
                                    <div class="list-group-item p-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="fw-bold small"><?php echo htmlspecialchars($log['username']); ?></span>
                                            <span class="text-muted small" style="font-size: 0.75rem;"><?php echo date('H:i, M d', strtotime($log['created_at'])); ?></span>
                                        </div>
                                        <p class="mb-0 small text-muted"><?php echo htmlspecialchars($log['action']); ?></p>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <a href="system-reports.php" class="list-group-item list-group-item-action text-center text-primary fw-bold small py-3">View All Logs</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Simulated growth chart
    const ctx = document.getElementById('growthChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            datasets: [{
                label: 'New Users',
                data: [12, 19, 15, 25],
                backgroundColor: 'rgba(13, 110, 253, 0.8)'
            }, {
                label: 'New Accounts Connected',
                data: [20, 35, 25, 45],
                backgroundColor: 'rgba(25, 135, 84, 0.8)'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true } }
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>
