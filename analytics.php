<?php
include 'includes/db.php';
include 'includes/functions.php';

redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];

// Get all connected accounts
$stmt = $pdo->prepare("SELECT * FROM social_accounts WHERE user_id = ?");
$stmt->execute([$user_id]);
$accounts = $stmt->fetchAll();

// Select an account for analytics (default to first one)
$selected_account_id = $_GET['account_id'] ?? ($accounts[0]['id'] ?? 0);

// Get summary metrics (simulated)
$metrics = [
    'total_likes' => 12450,
    'total_comments' => 380,
    'total_shares' => 120,
    'total_followers' => 4500,
    'growth' => '+5.2%',
    'engagement' => '3.8%'
];

// Dummy data for charts
$labels = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul"];
$followers_data = [3500, 3700, 3900, 4100, 4200, 4400, 4500];
$engagement_data = [2.5, 3.1, 2.8, 3.5, 3.9, 3.6, 3.8];
?>

<?php include 'includes/header.php'; ?>
<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Analytics Dashboard</h2>
            <div class="d-flex gap-2">
                <select class="form-select w-auto" onchange="window.location.href='?account_id=' + this.value">
                    <?php foreach ($accounts as $acc): ?>
                        <option value="<?php echo $acc['id']; ?>" <?php echo $acc['id'] == $selected_account_id ? 'selected' : ''; ?>>
                            <?php echo ucfirst($acc['platform']); ?> - <?php echo $acc['platform_username']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-outline-primary"><i class="fas fa-download me-2"></i>Download Report</button>
            </div>
        </div>

        <?php if (empty($accounts)): ?>
            <div class="card p-5 text-center">
                <i class="fas fa-chart-bar fa-4x mb-3 text-light"></i>
                <p class="text-muted">No accounts connected. Please connect an account to see analytics.</p>
                <a href="add-account.php" class="btn btn-primary w-auto mx-auto">Connect Account</a>
            </div>
        <?php else: ?>
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <h2 class="fw-bold mb-0" style="color: #333;">Social Media Performance</h2>
                <h4 class="fw-bold mb-0 text-dark">SocialManager<span class="text-danger">.</span></h4>
            </div>

            <!-- Dashboard Grid -->
            <div class="row g-3">
                
                <!-- Left Column -->
                <div class="col-lg-4 d-flex flex-column gap-3">
                    
                    <!-- Social Media Followers -->
                    <div class="card border shadow-sm" style="border-radius: 4px;">
                        <div class="card-body p-3">
                            <h6 class="text-muted fw-semibold mb-3 small">Social Media Followers</h6>
                            <div class="d-flex justify-content-between text-center px-2">
                                <div>
                                    <i class="fab fa-facebook-square" style="color: #3b5998; font-size: 2rem;"></i>
                                    <h4 class="fw-bold mt-2 mb-0 text-dark">26,472</h4>
                                    <div class="text-muted" style="font-size: 0.7rem;">Likes</div>
                                </div>
                                <div>
                                    <i class="fab fa-twitter" style="color: #1da1f2; font-size: 2rem;"></i>
                                    <h4 class="fw-bold mt-2 mb-0 text-dark">45,322</h4>
                                    <div class="text-muted" style="font-size: 0.7rem;">Followers</div>
                                </div>
                                <div>
                                    <i class="fab fa-instagram" style="color: #e1306c; font-size: 2rem;"></i>
                                    <h4 class="fw-bold mt-2 mb-0 text-dark">6,524</h4>
                                    <div class="text-muted" style="font-size: 0.7rem;">Followers</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- YouTube Subscribers -->
                    <div class="card border shadow-sm" style="border-radius: 4px; flex-grow: 1;">
                        <div class="card-body p-3 d-flex flex-column">
                            <h6 class="text-muted fw-semibold mb-1 small">YouTube Subscribers (Last 30 Days)</h6>
                            <div class="d-flex justify-content-end mb-2 gap-3" style="font-size: 0.7rem;">
                                <span><i class="fas fa-circle text-primary me-1"></i> Gained</span>
                                <span><i class="fas fa-circle text-danger me-1"></i> Lost</span>
                            </div>
                            <div style="height: 150px; width: 100%;">
                                <canvas id="youtubeChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- LinkedIn Metrics -->
                    <div class="card border shadow-sm" style="border-radius: 4px;">
                        <div class="card-body p-3">
                            <h6 class="text-muted fw-semibold mb-3 small">LinkedIn Key Metrics (Last 30 Days)</h6>
                            <table class="table table-borderless table-sm m-0" style="font-size: 0.75rem;">
                                <thead>
                                    <tr class="text-muted border-bottom">
                                        <th class="fw-normal pb-2">Metric</th>
                                        <th class="fw-normal pb-2 text-end">Last 30 Days</th>
                                        <th class="fw-normal pb-2 text-center" style="width: 100px;">Prev 30 Days</th>
                                        <th class="fw-normal pb-2 text-end">30 Day Trend</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="fw-bold text-dark py-2">Clicks</td>
                                        <td class="text-end py-2">1,197</td>
                                        <td class="align-middle py-2">
                                            <div class="progress" style="height: 8px; border-radius: 0;">
                                                <div class="progress-bar bg-danger" style="width: 90%;"></div>
                                            </div>
                                        </td>
                                        <td class="text-end py-2"><canvas id="spark1" width="60" height="20"></canvas></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-dark py-2">Likes</td>
                                        <td class="text-end py-2">602</td>
                                        <td class="align-middle py-2">
                                            <div class="progress" style="height: 8px; border-radius: 0;">
                                                <div class="progress-bar bg-primary" style="width: 60%;"></div>
                                            </div>
                                        </td>
                                        <td class="text-end py-2"><canvas id="spark2" width="60" height="20"></canvas></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-dark py-2">Shares</td>
                                        <td class="text-end py-2">77</td>
                                        <td class="align-middle py-2">
                                            <div class="progress" style="height: 8px; border-radius: 0;">
                                                <div class="progress-bar bg-danger" style="width: 40%;"></div>
                                            </div>
                                        </td>
                                        <td class="text-end py-2"><canvas id="spark3" width="60" height="20"></canvas></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-dark py-2">Followers</td>
                                        <td class="text-end py-2">11,802</td>
                                        <td class="align-middle py-2">
                                            <div class="progress" style="height: 8px; border-radius: 0;">
                                                <div class="progress-bar bg-primary" style="width: 100%;"></div>
                                            </div>
                                        </td>
                                        <td class="text-end py-2"><canvas id="spark4" width="60" height="20"></canvas></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

                <!-- Middle Column -->
                <div class="col-lg-5 d-flex flex-column gap-3">
                    
                    <!-- FB Impressions -->
                    <div class="card border shadow-sm" style="border-radius: 4px; flex-grow: 1;">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between mb-4">
                                <div>
                                    <h6 class="text-muted fw-semibold mb-1 small">Facebook Engaged Users and Page Impressions (Final)</h6>
                                    <div style="font-size: 0.65rem;" class="text-muted">Aug 21, 2016 to Aug 27, 2016<br>Aug 14, 2016 to Aug 20, 2016 (prev.)</div>
                                </div>
                                <select class="form-select form-select-sm w-auto shadow-none" style="font-size: 0.75rem;">
                                    <option>7 Days</option>
                                </select>
                            </div>
                            
                            <div class="text-center text-muted small mb-3">Facebook Page: Itsy Bitsy</div>

                            <div class="row flex-grow-1">
                                <div class="col-6 border-end text-center d-flex flex-column">
                                    <h5 class="text-dark mb-2">Engaged Users</h5>
                                    <h1 class="fw-bold text-dark mb-1" style="font-size: 3rem;">19,878</h1>
                                    <div class="text-success fw-bold small"><i class="fas fa-caret-up"></i> 19%</div>
                                    <div class="text-muted small mb-3" style="font-size: 0.7rem;">vs. 16,641 (prev.)</div>
                                    <div class="mt-auto" style="height: 60px;">
                                        <canvas id="fbEngagedChart"></canvas>
                                    </div>
                                </div>
                                <div class="col-6 text-center d-flex flex-column">
                                    <h5 class="text-dark mb-2">Page Impressions</h5>
                                    <h1 class="fw-bold text-dark mb-1" style="font-size: 3rem;">8,391,834</h1>
                                    <div class="text-success fw-bold small"><i class="fas fa-caret-up"></i> 9%</div>
                                    <div class="text-muted small mb-3" style="font-size: 0.7rem;">vs. 7,688,733 (prev.)</div>
                                    <div class="mt-auto" style="height: 60px;">
                                        <canvas id="fbImpressionsChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- FB Likes -->
                    <div class="card border shadow-sm" style="border-radius: 4px; flex-grow: 1;">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between mb-4">
                                <div>
                                    <h6 class="text-muted fw-semibold mb-1 small">Facebook Page Likes</h6>
                                    <div style="font-size: 0.65rem;" class="text-muted">Aug 21, 2016 to Aug 27, 2016<br>Aug 14, 2016 to Aug 20, 2016 (prev.)</div>
                                </div>
                                <select class="form-select form-select-sm w-auto shadow-none" style="font-size: 0.75rem;">
                                    <option>7 Days</option>
                                </select>
                            </div>
                            
                            <div class="text-center text-muted small mb-3">Facebook Page: Itsy Bitsy</div>

                            <div class="row flex-grow-1">
                                <div class="col-6 border-end text-center d-flex flex-column">
                                    <h5 class="text-dark mb-2">Total Page Likes</h5>
                                    <h1 class="fw-bold text-dark mb-1" style="font-size: 3rem;">8,132</h1>
                                    <div class="text-danger fw-bold small"><i class="fas fa-caret-down"></i> -31%</div>
                                    <div class="text-muted small mb-3" style="font-size: 0.7rem;">vs. 11,793 (prev.)</div>
                                    <div class="mt-auto" style="height: 60px;">
                                        <canvas id="fbLikesChart"></canvas>
                                    </div>
                                </div>
                                <div class="col-6 text-center d-flex flex-column">
                                    <h5 class="text-dark mb-2">New Page Likes</h5>
                                    <h1 class="fw-bold text-dark mb-1" style="font-size: 3rem;">432</h1>
                                    <div class="text-success fw-bold small"><i class="fas fa-caret-up"></i> 35%</div>
                                    <div class="text-muted small mb-3" style="font-size: 0.7rem;">vs. 321 (prev.)</div>
                                    <div class="mt-auto" style="height: 60px;">
                                        <canvas id="fbNewLikesChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Right Column -->
                <div class="col-lg-3 d-flex flex-column gap-3">
                    
                    <!-- Twitter Favorites -->
                    <div class="card border shadow-sm" style="border-radius: 4px;">
                        <div class="card-body p-3">
                            <h6 class="text-muted fw-semibold mb-3 small">Twitter Favorites of Last 10 Tweets (@)</h6>
                            <div class="d-flex justify-content-center align-items-center gap-4">
                                <div class="text-center">
                                    <h1 class="fw-bold text-dark mb-0" style="font-size: 3.5rem;">26</h1>
                                    <div class="text-muted small">Favorites</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-success fw-bold fs-4"><i class="fas fa-caret-up"></i> 7</div>
                                    <div class="text-muted small" style="font-size: 0.7rem;">vs 19 (prev.)</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Twitter Retweets -->
                    <div class="card border shadow-sm" style="border-radius: 4px;">
                        <div class="card-body p-3">
                            <h6 class="text-muted fw-semibold mb-3 small">Twitter Retweets of Last 10 Tweets (@)</h6>
                            <div class="d-flex justify-content-center align-items-center gap-4">
                                <div class="text-center">
                                    <h1 class="fw-bold text-dark mb-0" style="font-size: 3.5rem;">418</h1>
                                    <div class="text-muted small">Retweets</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-success fw-bold fs-4"><i class="fas fa-caret-up"></i> 141</div>
                                    <div class="text-muted small" style="font-size: 0.7rem;">vs 277 (prev.)</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Instagram Overview -->
                    <div class="card border shadow-sm" style="border-radius: 4px; flex-grow: 1;">
                        <div class="card-body p-4 d-flex flex-column justify-content-around">
                            <h6 class="text-muted fw-semibold mb-4 small">Instagram Overview</h6>
                            
                            <div>
                                <h1 class="fw-bold text-dark mb-0 lh-1" style="font-size: 2.5rem;">192</h1>
                                <div class="text-muted small mb-4">Posts</div>
                            </div>
                            
                            <div>
                                <h1 class="fw-bold text-dark mb-0 lh-1" style="font-size: 2.5rem;">289</h1>
                                <div class="text-muted small mb-4">Followers</div>
                            </div>

                            <div>
                                <h1 class="fw-bold text-dark mb-0 lh-1" style="font-size: 2.5rem;">109</h1>
                                <div class="text-muted small">Following</div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        <?php endif; ?>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // YOUTUBE DUAL BAR CHART
    const ytCtx = document.getElementById('youtubeChart');
    if(ytCtx) {
        new Chart(ytCtx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['Aug 22', 'Aug 24', 'Aug 26', 'Aug 28', 'Aug 30', 'Sep 1', 'Sep 3', 'Sep 5', 'Sep 7', 'Sep 9', 'Sep 11', 'Sep 13', 'Sep 15', 'Sep 17', 'Sep 19'],
                datasets: [
                    {
                        label: 'Gained',
                        data: [15, 5, 10, 20, 25, 10, 30, 45, 45, 10, 15, 20, 40, 25, 35],
                        backgroundColor: '#3b82f6'
                    },
                    {
                        label: 'Lost',
                        data: [-5, -2, -8, -6, -10, -15, -4, -12, -10, -2, -4, -6, -20, -10, -5],
                        backgroundColor: '#ef4444'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { stacked: true, ticks: { font: { size: 9 }, maxRotation: 45, minRotation: 45 }, grid: { display: false } },
                    y: { stacked: true, ticks: { font: { size: 9 }, stepSize: 25 }, min: -25, max: 50, grid: { color: '#f3f4f6' } }
                }
            }
        });
    }

    // HELPER FUNCTION FOR MINI AREA CHARTS
    function createMiniAreaChart(canvasId, dataPoints) {
        const el = document.getElementById(canvasId);
        if(!el) return;
        const ctx = el.getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['1', '2', '3', '4', '5', '6', '7'],
                datasets: [{
                    data: dataPoints,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.2)',
                    borderWidth: 2,
                    fill: true,
                    pointRadius: 2,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#3b82f6',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { enabled: false } },
                scales: {
                    x: { display: false },
                    y: { display:false, min: Math.min(...dataPoints) * 0.9, max: Math.max(...dataPoints) * 1.1 }
                },
                layout: { padding: 5 }
            }
        });
    }

    createMiniAreaChart('fbEngagedChart', [12, 15, 14, 18, 16, 20, 25]);
    createMiniAreaChart('fbImpressionsChart', [50, 48, 55, 60, 58, 65, 70]);
    createMiniAreaChart('fbLikesChart', [30, 28, 25, 22, 24, 20, 18]);
    createMiniAreaChart('fbNewLikesChart', [5, 8, 12, 10, 15, 18, 22]);

    // HELPER FUNCTION FOR SPARK LINES
    function createSpark(canvasId, dataPoints) {
        const el = document.getElementById(canvasId);
        if(!el) return;
        const ctx = el.getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['1', '2', '3', '4', '5'],
                datasets: [{
                    data: dataPoints,
                    borderColor: '#3b82f6',
                    borderWidth: 1.5,
                    pointRadius: 0,
                    tension: 0.3
                }]
            },
            options: {
                responsive: false,
                plugins: { legend: { display: false }, tooltip: { enabled: false } },
                scales: { x: { display: false }, y: { display: false } },
                layout: { padding: 0 }
            }
        });
    }

    createSpark('spark1', [5, 6, 8, 7, 9]);
    createSpark('spark2', [3, 4, 3, 5, 6]);
    createSpark('spark3', [8, 5, 4, 6, 3]);
    createSpark('spark4', [2, 3, 4, 6, 8]);
});
</script>
<?php include 'includes/footer.php'; ?>
