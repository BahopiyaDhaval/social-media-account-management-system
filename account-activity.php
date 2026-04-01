<?php
include 'includes/db.php';
include 'includes/functions.php';

redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$account_id = $_GET['id'] ?? 0;

// Fetch account details
$stmt = $pdo->prepare("SELECT * FROM social_accounts WHERE id = ? AND user_id = ?");
$stmt->execute([$account_id, $user_id]);
$account = $stmt->fetch();

if (!$account) {
    header("Location: manage-accounts.php");
    exit;
}

// Fetch post history
$stmt = $pdo->prepare("SELECT * FROM scheduled_posts WHERE account_id = ? ORDER BY scheduled_at DESC LIMIT 5");
$stmt->execute([$account_id]);
$recent_posts = $stmt->fetchAll();

// Fetch analytics (simulated if empty)
$stmt = $pdo->prepare("SELECT * FROM analytics WHERE account_id = ? ORDER BY date DESC LIMIT 1");
$stmt->execute([$account_id]);
$latest_stats = $stmt->fetch() ?: [
    'followers' => rand(1000, 50000),
    'following' => rand(500, 2000),
    'likes' => rand(200, 5000),
    'comments' => rand(50, 1000)
];

// If 'following' wasn't in DB, we'll add it to the simulation
if (!isset($latest_stats['following'])) {
    $latest_stats['following'] = rand(500, 2000);
}

include 'includes/header.php';
?>

<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item"><a href="manage-accounts.php" class="text-decoration-none text-muted">Accounts</a></li>
                        <li class="breadcrumb-item active"><?php echo ucfirst($account['platform']); ?></li>
                    </ol>
                </nav>
                <h2 class="fw-bold mb-0">
                    <i class="<?php echo getPlatformIcon($account['platform']); ?> text-primary me-2"></i>
                    <?php echo htmlspecialchars($account['platform_username']); ?> 
                    <span class="small text-muted fw-normal">Activity</span>
                </h2>
            </div>
            <a href="post-scheduler.php" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>New Post
            </a>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card p-3 shadow-sm border-0 text-center">
                    <div class="text-muted small fw-bold text-uppercase mb-1">Followers</div>
                    <div class="h4 fw-bold mb-0 text-primary"><?php echo format_number($latest_stats['followers']); ?></div>
                    <div class="text-success small"><i class="fas fa-caret-up me-1"></i>12%</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-3 shadow-sm border-0 text-center">
                    <div class="text-muted small fw-bold text-uppercase mb-1">Following</div>
                    <div class="h4 fw-bold mb-0 text-dark"><?php echo format_number($latest_stats['following']); ?></div>
                    <div class="text-muted small">Target achieved</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-3 shadow-sm border-0 text-center">
                    <div class="text-muted small fw-bold text-uppercase mb-1">Total Likes</div>
                    <div class="h4 fw-bold mb-0 text-danger"><?php echo format_number($latest_stats['likes']); ?></div>
                    <div class="text-success small"><i class="fas fa-caret-up me-1"></i>5.4%</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-3 shadow-sm border-0 text-center">
                    <div class="text-muted small fw-bold text-uppercase mb-1">Comments</div>
                    <div class="h4 fw-bold mb-0 text-info"><?php echo format_number($latest_stats['comments']); ?></div>
                    <div class="text-success small"><i class="fas fa-caret-up me-1"></i>2.1%</div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Growth Chart -->
            <div class="col-lg-8">
                <div class="card p-4 h-100 shadow-sm border-0">
                    <h5 class="fw-bold mb-4">Growth Overview</h5>
                    <div style="position: relative; height: 350px;">
                        <canvas id="growthChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Recent Posts -->
            <div class="col-lg-4">
                <div class="card p-4 h-100 shadow-sm border-0">
                    <h5 class="fw-bold mb-4">Recent Posts</h5>
                    <div class="post-list">
                        <?php if (empty($recent_posts)): ?>
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-paper-plane fa-3x mb-3 opacity-25"></i>
                                <p>No recent posts found.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($recent_posts as $post): ?>
                                <div class="d-flex mb-3 align-items-center">
                                    <div class="flex-shrink-0 me-3">
                                        <?php if ($post['media_url']): ?>
                                            <img src="<?php echo htmlspecialchars($post['media_url']); ?>" class="rounded" width="50" height="50" style="object-fit: cover;">
                                        <?php else: ?>
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                <i class="fas fa-align-left text-muted opacity-50"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-grow-1 overflow-hidden">
                                        <div class="small fw-bold text-truncate"><?php echo htmlspecialchars($post['content']); ?></div>
                                        <div class="text-muted" style="font-size: 0.75rem;">
                                            <?php echo date('M d, H:i', strtotime($post['scheduled_at'])); ?> 
                                            <span class="badge bg-<?php echo $post['status'] == 'posted' ? 'success' : 'warning'; ?> p-1 ms-1" style="font-size: 0.6rem;"><?php echo $post['status']; ?></span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            <a href="calendar.php" class="btn btn-light w-100 btn-sm mt-2">View Full Calendar</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('growthChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Day 1', 'Day 2', 'Day 3', 'Day 4', 'Day 5', 'Day 6', 'Day 7'],
            datasets: [{
                label: 'Followers Change',
                data: [0, 45, 120, 380, 520, 850, 1100],
                borderColor: '#4361ee',
                backgroundColor: 'rgba(67, 97, 238, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { display: false } },
                x: { grid: { display: false } }
            }
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>
