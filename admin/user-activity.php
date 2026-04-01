<?php
include '../includes/db.php';
include '../includes/functions.php';

redirectIfNotLoggedIn();

// Verify admin role
$admin_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
$stmt->execute([$admin_id]);
$current_admin = $stmt->fetch();

if (!$current_admin || !in_array($current_admin['role'], ['admin', 'superadmin'])) {
    header("Location: ../dashboard.php");
    exit;
}

// Filters
$filter_user   = (int)($_GET['user_id'] ?? 0);
$filter_date   = trim($_GET['date'] ?? '');
$search_action = trim($_GET['q'] ?? '');
$per_page      = 20;
$page          = max(1, (int)($_GET['page'] ?? 1));
$offset        = ($page - 1) * $per_page;

// Build WHERE
$where  = [];
$params = [];

if ($filter_user > 0) {
    $where[]  = "a.user_id = ?";
    $params[] = $filter_user;
}
if ($filter_date !== '') {
    $where[]  = "DATE(a.created_at) = ?";
    $params[] = $filter_date;
}
if ($search_action !== '') {
    $where[]  = "a.action LIKE ?";
    $params[] = "%$search_action%";
}

$where_sql = $where ? "WHERE " . implode(" AND ", $where) : "";

// Total count
$count_sql  = "SELECT COUNT(*) FROM activity_logs a $where_sql";
$stmt_count = $pdo->prepare($count_sql);
$stmt_count->execute($params);
$total_logs = (int)$stmt_count->fetchColumn();
$total_pages = max(1, ceil($total_logs / $per_page));

// Logs
$log_sql  = "SELECT a.*, u.username, u.email, u.profile_pic, u.role AS user_role
             FROM activity_logs a
             JOIN users u ON a.user_id = u.id
             $where_sql
             ORDER BY a.created_at DESC
             LIMIT $per_page OFFSET $offset";
$stmt_log = $pdo->prepare($log_sql);
$stmt_log->execute($params);
$logs = $stmt_log->fetchAll();

// All users for dropdown filter
$all_users = $pdo->query("SELECT id, username, email FROM users ORDER BY username ASC")->fetchAll();

// Stats
$today_count = $pdo->query("SELECT COUNT(*) FROM activity_logs WHERE DATE(created_at) = CURDATE()")->fetchColumn();
$week_count  = $pdo->query("SELECT COUNT(*) FROM activity_logs WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetchColumn();
$all_count   = $pdo->query("SELECT COUNT(*) FROM activity_logs")->fetchColumn();

// Active user count (users who logged activity in last 7 days)
$active_users_count = $pdo->query("SELECT COUNT(DISTINCT user_id) FROM activity_logs WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetchColumn();

// Currently viewed user (if filtered)
$viewed_user = null;
if ($filter_user > 0) {
    $su = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $su->execute([$filter_user]);
    $viewed_user = $su->fetch();
}
?>

<?php include 'includes/header.php'; ?>
<style>
.activity-badge {
    display: inline-block;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #22c55e;
    margin-right: 6px;
    flex-shrink: 0;
    margin-top: 6px;
}
.log-row:hover {
    background-color: #f0f9ff;
}
.pagination .page-link {
    border-radius: 6px !important;
    margin: 0 2px;
    font-size: 0.85rem;
}
.user-badge img {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    object-fit: cover;
}
</style>
<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <a href="users.php" class="btn btn-sm btn-light border"><i class="fas fa-arrow-left"></i></a>
                    <h2 class="fw-bold mb-0">
                        <?php if ($viewed_user): ?>
                            Activity: <span class="text-primary"><?php echo htmlspecialchars($viewed_user['username']); ?></span>
                        <?php else: ?>
                            All User Activity
                        <?php endif; ?>
                    </h2>
                </div>
                <div class="text-muted small ms-5">
                    <?php if ($viewed_user): ?>
                        Showing activity log for <strong><?php echo htmlspecialchars($viewed_user['email']); ?></strong>
                    <?php else: ?>
                        Complete audit trail of all user actions across the platform.
                    <?php endif; ?>
                </div>
            </div>
            <div class="d-flex gap-2">
                <?php if ($viewed_user): ?>
                    <a href="user-activity.php" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-users me-1"></i>All Users
                    </a>
                <?php endif; ?>
                <a href="users.php" class="btn btn-primary btn-sm shadow-sm">
                    <i class="fas fa-users-cog me-2"></i>Manage Users
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 rounded-3 p-3 text-primary"><i class="fas fa-list-alt fa-lg"></i></div>
                    <div>
                        <div class="fw-bold fs-5"><?php echo number_format($all_count); ?></div>
                        <div class="text-muted small">Total Logs</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 rounded-3 p-3 text-success"><i class="fas fa-calendar-day fa-lg"></i></div>
                    <div>
                        <div class="fw-bold fs-5"><?php echo number_format($today_count); ?></div>
                        <div class="text-muted small">Today's Activity</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center gap-3">
                    <div class="bg-info bg-opacity-10 rounded-3 p-3 text-info"><i class="fas fa-calendar-week fa-lg"></i></div>
                    <div>
                        <div class="fw-bold fs-5"><?php echo number_format($week_count); ?></div>
                        <div class="text-muted small">This Week</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center gap-3">
                    <div class="bg-warning bg-opacity-10 rounded-3 p-3 text-warning"><i class="fas fa-user-clock fa-lg"></i></div>
                    <div>
                        <div class="fw-bold fs-5"><?php echo number_format($active_users_count); ?></div>
                        <div class="text-muted small">Active This Week</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body py-3">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted mb-1">Filter by User</label>
                        <select name="user_id" class="form-select">
                            <option value="">All Users</option>
                            <?php foreach ($all_users as $u): ?>
                                <option value="<?php echo $u['id']; ?>" <?php if ($filter_user == $u['id']) echo 'selected'; ?>>
                                    <?php echo htmlspecialchars($u['username']); ?> (<?php echo htmlspecialchars($u['email']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted mb-1">Search Action</label>
                        <input type="text" name="q" class="form-control" placeholder="e.g. login, deleted..." value="<?php echo htmlspecialchars($search_action); ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted mb-1">Date</label>
                        <input type="date" name="date" class="form-control" value="<?php echo htmlspecialchars($filter_date); ?>">
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
                        <a href="user-activity.php" class="btn btn-outline-secondary"><i class="fas fa-times"></i></a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Activity Table -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <div class="fw-semibold">Activity Logs <span class="badge bg-primary ms-2"><?php echo number_format($total_logs); ?></span></div>
                <?php if ($total_logs > 0): ?>
                    <span class="text-muted small">Page <?php echo $page; ?> of <?php echo $total_pages; ?></span>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3" style="width:220px;">User</th>
                                <th class="py-3">Action / Activity</th>
                                <th class="py-3" style="width:140px;">IP Address</th>
                                <th class="py-3 text-end pe-4" style="width:180px;">Date & Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($logs)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="fas fa-history fa-3x d-block mb-3 opacity-25"></i>
                                        No activity logs found.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($logs as $log): ?>
                                    <tr class="log-row">
                                        <td class="ps-4">
                                            <a href="user-activity.php?user_id=<?php echo $log['user_id']; ?>" class="text-decoration-none">
                                                <div class="user-badge d-flex align-items-center gap-2">
                                                    <img src="../assets/img/profiles/<?php echo htmlspecialchars($log['profile_pic'] ?: 'default.png'); ?>"
                                                         onerror="this.src='../assets/img/profiles/default.png'">
                                                    <div>
                                                        <div class="fw-semibold text-dark small"><?php echo htmlspecialchars($log['username']); ?></div>
                                                        <?php
                                                        $role_color = [
                                                            'superadmin' => 'danger',
                                                            'admin'      => 'primary',
                                                            'editor'     => 'info',
                                                            'viewer'     => 'secondary',
                                                            'user'       => 'dark',
                                                        ][$log['user_role']] ?? 'secondary';
                                                        ?>
                                                        <span class="badge bg-<?php echo $role_color; ?>-subtle text-<?php echo $role_color; ?> rounded-pill" style="font-size:0.65rem;">
                                                            <?php echo htmlspecialchars($log['user_role']); ?>
                                                        </span>
                                                    </div>
                                                </div>
                                            </a>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-start">
                                                <span class="activity-badge mt-1"></span>
                                                <span class="small text-dark"><?php echo htmlspecialchars($log['action']); ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if (!empty($log['ip_address'])): ?>
                                                <code class="small text-muted"><?php echo htmlspecialchars($log['ip_address']); ?></code>
                                            <?php else: ?>
                                                <span class="text-muted small">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="small text-dark"><?php echo date('M d, Y', strtotime($log['created_at'])); ?></div>
                                            <div class="text-muted" style="font-size:0.72rem;"><?php echo date('h:i:s A', strtotime($log['created_at'])); ?></div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="card-footer bg-white py-3">
                    <nav>
                        <ul class="pagination pagination-sm mb-0 justify-content-center">
                            <!-- Build URL params -->
                            <?php
                            $qp = [];
                            if ($filter_user)    $qp[] = "user_id=$filter_user";
                            if ($filter_date)    $qp[] = "date=" . urlencode($filter_date);
                            if ($search_action)  $qp[] = "q=" . urlencode($search_action);
                            $base_url = 'user-activity.php?' . implode('&', $qp);
                            $base_url .= $qp ? '&' : '';
                            ?>
                            <li class="page-item <?php if ($page <= 1) echo 'disabled'; ?>">
                                <a class="page-link" href="<?php echo $base_url; ?>page=<?php echo $page - 1; ?>">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            </li>
                            <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                                <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                                    <a class="page-link" href="<?php echo $base_url; ?>page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>
                            <li class="page-item <?php if ($page >= $total_pages) echo 'disabled'; ?>">
                                <a class="page-link" href="<?php echo $base_url; ?>page=<?php echo $page + 1; ?>">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            <?php else: ?>
                <div class="card-footer bg-white py-2">
                    <div class="text-center text-muted small">
                        Showing <?php echo count($logs); ?> of <?php echo number_format($total_logs); ?> records
                    </div>
                </div>
            <?php endif; ?>
        </div>

    </main>
</div>

<?php include 'includes/footer.php'; ?>
