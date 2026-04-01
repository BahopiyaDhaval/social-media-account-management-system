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

// Handle Actions (activate/deactivate/delete)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $target_id = (int)$_GET['id'];
    $action = $_GET['action'];

    // Prevent modifying own status
    $stmt_check = $pdo->prepare("SELECT role FROM users WHERE id = ?");
    $stmt_check->execute([$target_id]);
    $target_user = $stmt_check->fetch();

    if (!$target_user) {
        $error = "User not found.";
    } elseif ($target_id == $user_id) {
        $error = "You cannot modify your own account.";
    } elseif ($target_user['role'] == 'superadmin' && $current_user['role'] != 'superadmin') {
        $error = "Only Superadmins can modify other Superadmins.";
    } else {
        if ($action == 'deactivate') {
            $pdo->prepare("UPDATE users SET status = 'inactive' WHERE id = ?")->execute([$target_id]);
            logActivity($pdo, $user_id, "Deactivated user ID: $target_id");
            $success = "User account deactivated successfully.";
        } elseif ($action == 'activate') {
            $pdo->prepare("UPDATE users SET status = 'active' WHERE id = ?")->execute([$target_id]);
            logActivity($pdo, $user_id, "Activated user ID: $target_id");
            $success = "User account activated successfully.";
        } elseif ($action == 'delete') {
            // Check permissions for deletion
            $can_delete = false;
            if ($current_user['role'] == 'superadmin') {
                // Superadmin can delete anyone except themselves and other superadmins
                if ($target_user['role'] != 'superadmin') {
                    $can_delete = true;
                } else {
                    $error = "Cannot delete a Superadmin account.";
                }
            } elseif ($current_user['role'] == 'admin') {
                // Admin can only delete regular users
                if ($target_user['role'] == 'user') {
                    $can_delete = true;
                } else {
                    $error = "Admins can only delete regular users.";
                }
            }

            if ($can_delete) {
                $username_deleted = '';
                $stmt_un = $pdo->prepare("SELECT username FROM users WHERE id = ?");
                $stmt_un->execute([$target_id]);
                $row_un = $stmt_un->fetch();
                $username_deleted = $row_un ? $row_un['username'] : "ID:$target_id";

                $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$target_id]);
                logActivity($pdo, $user_id, "Permanently deleted user: $username_deleted");
                $success = "User '$username_deleted' has been permanently removed.";
            }
        }
    }
}

// Search / filter
$search = trim($_GET['search'] ?? '');
$filter_role = $_GET['role'] ?? '';
$filter_status = $_GET['status'] ?? '';

$where = [];
$params = [];

if ($search !== '') {
    $where[] = "(username LIKE ? OR email LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($filter_role !== '') {
    $where[] = "role = ?";
    $params[] = $filter_role;
}
if ($filter_status !== '') {
    $where[] = "status = ?";
    $params[] = $filter_status;
}

$sql = "SELECT * FROM users";
if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();

// Counts for summary
$total_users    = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$total_active   = $pdo->query("SELECT COUNT(*) FROM users WHERE status = 'active'")->fetchColumn();
$total_inactive = $pdo->query("SELECT COUNT(*) FROM users WHERE status = 'inactive'")->fetchColumn();
?>

<?php include 'includes/header.php'; ?>
<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">User Management</h2>
                <div class="text-muted small">View, moderate, manage and remove system users.</div>
            </div>
            <a href="user-activity.php" class="btn btn-primary shadow-sm">
                <i class="fas fa-history me-2"></i>View All Activity
            </a>
        </div>

        <!-- Summary Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 rounded-3 p-3 text-primary"><i class="fas fa-users fa-lg"></i></div>
                    <div>
                        <div class="fw-bold fs-4"><?php echo number_format($total_users); ?></div>
                        <div class="text-muted small">Regular Users</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 rounded-3 p-3 text-success"><i class="fas fa-user-check fa-lg"></i></div>
                    <div>
                        <div class="fw-bold fs-4"><?php echo number_format($total_active); ?></div>
                        <div class="text-muted small">Active Accounts</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center gap-3">
                    <div class="bg-danger bg-opacity-10 rounded-3 p-3 text-danger"><i class="fas fa-user-slash fa-lg"></i></div>
                    <div>
                        <div class="fw-bold fs-4"><?php echo number_format($total_inactive); ?></div>
                        <div class="text-muted small">Inactive Accounts</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alerts -->
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3">
                <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-3">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Filters -->
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body py-3">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold text-muted mb-1">Search</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" name="search" class="form-control border-start-0" placeholder="Username or email..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted mb-1">Role</label>
                        <select name="role" class="form-select">
                            <option value="">All Roles</option>
                            <option value="superadmin" <?php if ($filter_role == 'superadmin') echo 'selected'; ?>>Superadmin</option>
                            <option value="admin" <?php if ($filter_role == 'admin') echo 'selected'; ?>>Admin</option>
                            <option value="editor" <?php if ($filter_role == 'editor') echo 'selected'; ?>>Editor</option>
                            <option value="viewer" <?php if ($filter_role == 'viewer') echo 'selected'; ?>>Viewer</option>
                            <option value="user" <?php if ($filter_role == 'user') echo 'selected'; ?>>User</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold text-muted mb-1">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="active" <?php if ($filter_status == 'active') echo 'selected'; ?>>Active</option>
                            <option value="inactive" <?php if ($filter_status == 'inactive') echo 'selected'; ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
                        <a href="users.php" class="btn btn-outline-secondary"><i class="fas fa-times"></i></a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Users Table -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3">User Details</th>
                                <th class="py-3">Role</th>
                                <th class="py-3">Joined</th>
                                <th class="py-3">Status</th>
                                <th class="text-end pe-4 py-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($users)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="fas fa-users fa-2x mb-3 d-block opacity-25"></i>
                                        No users found matching your criteria.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($users as $u): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <img src="../assets/img/profiles/<?php echo htmlspecialchars($u['profile_pic'] ?: 'default.png'); ?>"
                                                     class="rounded-circle me-3 border" width="42" height="42"
                                                     onerror="this.src='../assets/img/profiles/default.png'">
                                                <div>
                                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($u['username']); ?></div>
                                                    <div class="small text-muted"><?php echo htmlspecialchars($u['email']); ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <?php
                                            $role_colors = [
                                                'superadmin' => 'danger',
                                                'admin'      => 'primary',
                                                'editor'     => 'info',
                                                'viewer'     => 'secondary',
                                                'user'       => 'dark',
                                            ];
                                            $rc = $role_colors[$u['role']] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?php echo $rc; ?>-subtle text-<?php echo $rc; ?> rounded-pill px-3 text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                                                <?php echo htmlspecialchars($u['role']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="text-dark small"><?php echo date('M d, Y', strtotime($u['created_at'])); ?></div>
                                            <div class="text-muted" style="font-size:0.72rem;"><?php echo date('h:i A', strtotime($u['created_at'])); ?></div>
                                        </td>
                                        <td>
                                            <?php if ($u['status'] == 'active'): ?>
                                                <span class="badge bg-success-subtle text-success rounded-pill px-3"><i class="fas fa-circle me-1" style="font-size:0.5rem;vertical-align:middle;"></i>Active</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger-subtle text-danger rounded-pill px-3"><i class="fas fa-circle me-1" style="font-size:0.5rem;vertical-align:middle;"></i>Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="dropdown">
                                                <button class="btn btn-light btn-sm border dropdown-toggle px-3" type="button" data-bs-toggle="dropdown">
                                                    Manage
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width:180px;">
                                                    <li>
                                                        <a class="dropdown-item" href="user-activity.php?user_id=<?php echo $u['id']; ?>">
                                                            <i class="fas fa-history fa-fw text-info me-2"></i>View Activity
                                                        </a>
                                                    </li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <?php if ($u['status'] == 'active'): ?>
                                                        <li>
                                                            <a class="dropdown-item text-warning" href="?action=deactivate&id=<?php echo $u['id']; ?>" onclick="return confirm('Suspend the account of <?php echo addslashes($u['username']); ?>?')">
                                                                <i class="fas fa-ban fa-fw me-2"></i>Deactivate
                                                            </a>
                                                        </li>
                                                    <?php else: ?>
                                                        <li>
                                                            <a class="dropdown-item text-success" href="?action=activate&id=<?php echo $u['id']; ?>">
                                                                <i class="fas fa-check-circle fa-fw me-2"></i>Activate
                                                            </a>
                                                        </li>
                                                    <?php endif; ?>

                                                    <?php 
                                                    $can_see_delete = false;
                                                    if ($u['id'] != $user_id) {
                                                        if ($current_user['role'] == 'superadmin' && $u['role'] != 'superadmin') {
                                                            $can_see_delete = true;
                                                        } elseif ($current_user['role'] == 'admin' && $u['role'] == 'user') {
                                                            $can_see_delete = true;
                                                        }
                                                    }
                                                    ?>

                                                    <?php if ($can_see_delete): ?>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <a class="dropdown-item text-danger"
                                                               href="?action=delete&id=<?php echo $u['id']; ?>"
                                                               onclick="return confirm('⚠️ PERMANENTLY DELETE the account of \'<?php echo addslashes($u['username']); ?>\'?\n\nThis action CANNOT be undone. All their data will be removed.')">
                                                                <i class="fas fa-trash-alt fa-fw me-2"></i>Delete User
                                                            </a>
                                                        </li>
                                                    <?php endif; ?>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white py-3 d-flex justify-content-between align-items-center">
                <span class="text-muted small">Showing <strong><?php echo count($users); ?></strong> user(s)</span>
                <a href="user-activity.php" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-history me-1"></i>View Activity Log
                </a>
            </div>
        </div>
    </main>
</div>

<?php include 'includes/footer.php'; ?>
