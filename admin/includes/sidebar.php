<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="admin-sidebar d-flex flex-column py-4 px-3 sticky-top">
    <div class="mb-5 px-3">
        <a href="index.php" class="text-white text-decoration-none d-flex align-items-center">
            <div class="bg-primary text-white rounded p-2 d-flex align-items-center justify-content-center me-2 shadow-sm" style="width: 35px; height: 35px;">
                <i class="fas fa-shield-alt fs-5"></i>
            </div>
            <span class="fs-4 fw-bold tracking-tight">Admin<span class="text-primary">Panel</span></span>
        </a>
    </div>

    <ul class="nav flex-column mb-auto">
        <li class="nav-item mb-1">
            <a href="index.php" class="nav-link <?php echo $current_page == 'index.php' ? 'active-link' : ''; ?>">
                <i class="fas fa-chart-pie"></i> Dashboard
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="users.php" class="nav-link <?php echo in_array($current_page, ['users.php', 'edit-user.php']) ? 'active-link' : ''; ?>">
                <i class="fas fa-users"></i> Users Setup
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="user-activity.php" class="nav-link <?php echo $current_page == 'user-activity.php' ? 'active-link' : ''; ?>">
                <i class="fas fa-history"></i> User Activity
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="social-accounts.php" class="nav-link <?php echo $current_page == 'social-accounts.php' ? 'active-link' : ''; ?>">
                <i class="fas fa-hashtag"></i> Connected Accounts
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="moderation.php" class="nav-link <?php echo $current_page == 'moderation.php' ? 'active-link' : ''; ?>">
                <i class="fas fa-eye"></i> Content Moderation
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="reports.php" class="nav-link <?php echo $current_page == 'reports.php' ? 'active-link' : ''; ?>">
                <i class="fas fa-flag"></i> User Reports
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="system-reports.php" class="nav-link <?php echo $current_page == 'system-reports.php' ? 'active-link' : ''; ?>">
                <i class="fas fa-chart-line"></i> System Reports
            </a>
        </li>
        
        <li class="my-3"><hr class="border-secondary opacity-50 mx-3"></li>
        
        <li class="nav-item mb-1">
            <a href="announcements.php" class="nav-link <?php echo $current_page == 'announcements.php' ? 'active-link' : ''; ?>">
                <i class="fas fa-bullhorn"></i> Announcements
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="settings.php" class="nav-link <?php echo $current_page == 'settings.php' ? 'active-link' : ''; ?>">
                <i class="fas fa-cogs"></i> System Settings
            </a>
        </li>
    </ul>

    <div class="mt-4 px-3">
        <div class="d-flex align-items-center mb-3">
            <img src="../assets/img/profiles/<?php echo $_SESSION['profile_pic'] ?? 'default.png'; ?>" alt="Admin" class="rounded-circle me-3" width="40" height="40">
            <div class="text-white">
                <div class="fw-bold small"><?php echo $_SESSION['username'] ?? 'Admin User'; ?></div>
                <div class="text-muted" style="font-size: 0.75rem;">Super Admin</div>
            </div>
        </div>
        <a href="../logout.php" class="btn btn-outline-light btn-sm w-100"><i class="fas fa-sign-out-alt me-2"></i>Sign Out</a>
    </div>
</aside>
