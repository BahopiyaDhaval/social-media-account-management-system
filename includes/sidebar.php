<div class="sidebar bg-white border-end h-100 position-fixed d-flex flex-column" style="width: 250px;">
    <div class="p-4">
        <h4 class="fw-bold text-primary mb-0"><i class="fas fa-share-nodes me-2"></i>SocialManager</h4>
    </div>
    
    <nav class="flex-grow-1">
        <ul class="nav flex-column mt-3">
            <li class="nav-item">
                <a href="dashboard.php" class="nav-link px-4 py-3 text-dark <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active-link' : ''; ?>">
                    <i class="fas fa-home me-3 opacity-75"></i>Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="post-scheduler.php" class="nav-link px-4 py-3 text-dark <?php echo basename($_SERVER['PHP_SELF']) == 'post-scheduler.php' ? 'active-link' : ''; ?>">
                    <i class="fas fa-paper-plane me-3 opacity-75"></i>Post Scheduler
                </a>
            </li>
            <li class="nav-item">
                <a href="calendar.php" class="nav-link px-4 py-3 text-dark <?php echo basename($_SERVER['PHP_SELF']) == 'calendar.php' ? 'active-link' : ''; ?>">
                    <i class="fas fa-calendar-alt me-3 opacity-75"></i>Calendar
                </a>
            </li>
            <li class="nav-item">
                <a href="analytics.php" class="nav-link px-4 py-3 text-dark <?php echo basename($_SERVER['PHP_SELF']) == 'analytics.php' ? 'active-link' : ''; ?>">
                    <i class="fas fa-chart-line me-3 opacity-75"></i>Analytics
                </a>
            </li>
            <li class="nav-item">
                <a href="messages.php" class="nav-link px-4 py-3 text-dark <?php echo basename($_SERVER['PHP_SELF']) == 'messages.php' ? 'active-link' : ''; ?>">
                    <i class="fas fa-envelope me-3 opacity-75"></i>Messages
                </a>
            </li>
            <li class="nav-item">
                <a href="content-library.php" class="nav-link px-4 py-3 text-dark <?php echo basename($_SERVER['PHP_SELF']) == 'content-library.php' ? 'active-link' : ''; ?>">
                    <i class="fas fa-photo-video me-3 opacity-75"></i>Content Library
                </a>
            </li>
            <li class="nav-item">
                <a href="manage-accounts.php" class="nav-link px-4 py-3 text-dark <?php echo in_array(basename($_SERVER['PHP_SELF']), ['manage-accounts.php', 'add-account.php', 'edit-account.php']) ? 'active-link' : ''; ?>">
                    <i class="fas fa-plus-circle me-3 opacity-75"></i>Manage Accounts
                </a>
            </li>
            <li class="nav-item">
                <a href="reports.php" class="nav-link px-4 py-3 text-dark <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active-link' : ''; ?>">
                    <i class="fas fa-file-pdf me-3 opacity-75"></i>Reports
                </a>
            </li>
            <li class="nav-item mt-4">
                <div class="px-4 text-muted small text-uppercase fw-bold">Settings</div>
            </li>
            <li class="nav-item">
                <a href="profile.php" class="nav-link px-4 py-3 text-dark <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active-link' : ''; ?>">
                    <i class="fas fa-user-circle me-3 opacity-75"></i>Profile
                </a>
            </li>
            <li class="nav-item">
                <a href="settings.php" class="nav-link px-4 py-3 text-dark <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active-link' : ''; ?>">
                    <i class="fas fa-cog me-3 opacity-75"></i>Settings
                </a>
            </li>
        </ul>
    </nav>
    
    <div class="p-4 border-top">
        <div class="d-flex align-items-center">
<?php 
            $sidebar_avatar_url = 'https://ui-avatars.com/api/?name=' . urlencode($_SESSION['username'] ?? 'User') . '&background=random&color=fff';
            if (isset($_SESSION['profile_pic']) && $_SESSION['profile_pic'] != 'default.png' && file_exists('assets/img/profiles/' . $_SESSION['profile_pic'])) {
                $sidebar_avatar_url = 'assets/img/profiles/' . $_SESSION['profile_pic'];
            }
            ?>
            <img src="<?php echo $sidebar_avatar_url; ?>" class="rounded-circle me-3 border" width="40" height="40" alt="Profile">
            <div class="overflow-hidden">
                <div class="fw-bold text-truncate"><?php echo $_SESSION['username'] ?? 'User'; ?></div>
                <a href="logout.php" class="text-danger small text-decoration-none">Sign Out</a>
            </div>
        </div>
    </div>
</div>

<style>
.active-link {
    background: #f0f7ff;
    color: #0d6efd !important;
    border-right: 4px solid #0d6efd;
    font-weight: 600;
}
.nav-link:hover {
    background: #f8f9fa;
}
</style>
