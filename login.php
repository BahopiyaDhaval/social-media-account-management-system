<?php
include 'includes/db.php';
include 'includes/functions.php';

redirectIfLoggedIn();

$error = '';
$login_type = isset($_POST['login_type']) ? $_POST['login_type'] : 'user';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email_username = sanitize($_POST['email_username']);
    $password = $_POST['password'];
    $login_type = sanitize($_POST['login_type']); // 'admin' or 'user'

    if (empty($email_username) || empty($password)) {
        $error = "Please enter both your email/username and password.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email_username, $email_username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $role = $user['role'];

            if ($login_type === 'admin') {
                // Only allow admin or superadmin roles
                if (!in_array($role, ['admin', 'superadmin'])) {
                    $error = "Access denied. This portal is for administrators only.";
                } else {
                    $_SESSION['user_id']     = $user['id'];
                    $_SESSION['username']    = $user['username'];
                    $_SESSION['email']       = $user['email'];
                    $_SESSION['role']        = $user['role'];
                    $_SESSION['profile_pic'] = $user['profile_pic'];
                    header("Location: admin/index.php");
                    exit;
                }
            } else {
                // User Login tab: redirect based on role
                $_SESSION['user_id']     = $user['id'];
                $_SESSION['username']    = $user['username'];
                $_SESSION['email']       = $user['email'];
                $_SESSION['role']        = $user['role'];
                $_SESSION['profile_pic'] = $user['profile_pic'];
                if (in_array($role, ['admin', 'superadmin'])) {
                    header("Location: admin/index.php");
                } else {
                    header("Location: dashboard.php");
                }
                exit;
            }
        } else {
            $error = "Invalid email/username or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SocialManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            position: relative;
            overflow: hidden;
        }

        /* Animated background blobs */
        body::before {
            content: '';
            position: fixed;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(99,102,241,0.25) 0%, transparent 70%);
            top: -100px; left: -100px;
            animation: blob1 8s ease-in-out infinite alternate;
            pointer-events: none;
        }
        body::after {
            content: '';
            position: fixed;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(168,85,247,0.2) 0%, transparent 70%);
            bottom: -80px; right: -80px;
            animation: blob2 10s ease-in-out infinite alternate;
            pointer-events: none;
        }
        @keyframes blob1 { 0%{transform:translate(0,0) scale(1);} 100%{transform:translate(60px,40px) scale(1.15);} }
        @keyframes blob2 { 0%{transform:translate(0,0) scale(1);} 100%{transform:translate(-40px,-60px) scale(1.2);} }

        .login-wrapper {
            width: 100%;
            max-width: 440px;
            padding: 16px;
            position: relative;
            z-index: 10;
        }

        .login-card {
            background: rgba(255,255,255,0.07);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0,0,0,0.4), inset 0 1px 0 rgba(255,255,255,0.15);
        }

        /* Brand header */
        .login-header {
            text-align: center;
            padding: 36px 32px 24px;
        }
        .brand-logo {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, #6366f1, #a855f7);
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            box-shadow: 0 8px 24px rgba(99,102,241,0.4);
        }
        .brand-logo i { font-size: 24px; color: #fff; }
        .brand-name {
            font-size: 1.6rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.5px;
        }
        .brand-sub {
            font-size: 0.85rem;
            color: rgba(255,255,255,0.5);
            margin-top: 4px;
        }

        /* Role Tab Switcher */
        .role-switcher {
            display: flex;
            margin: 0 28px 24px;
            background: rgba(0,0,0,0.25);
            border-radius: 14px;
            padding: 5px;
            gap: 4px;
        }
        .role-tab {
            flex: 1;
            padding: 11px 10px;
            border: none;
            background: transparent;
            border-radius: 10px;
            color: rgba(255,255,255,0.5);
            font-size: 0.88rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            letter-spacing: 0.2px;
        }
        .role-tab.active.user-tab {
            background: linear-gradient(135deg, #6366f1, #818cf8);
            color: #fff;
            box-shadow: 0 4px 16px rgba(99,102,241,0.5);
        }
        .role-tab.active.admin-tab {
            background: linear-gradient(135deg, #a855f7, #ec4899);
            color: #fff;
            box-shadow: 0 4px 16px rgba(168,85,247,0.5);
        }
        .role-tab:not(.active):hover {
            background: rgba(255,255,255,0.08);
            color: rgba(255,255,255,0.8);
        }

        /* Form area */
        .login-form-area {
            padding: 0 28px 32px;
        }

        .tab-panel { display: none; }
        .tab-panel.active { display: block; }

        .form-label {
            color: rgba(255,255,255,0.7);
            font-size: 0.82rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 6px;
        }

        .input-group {
            position: relative;
            margin-bottom: 18px;
        }
        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,0.35);
            font-size: 0.9rem;
            z-index: 2;
            pointer-events: none;
        }
        .form-input {
            width: 100%;
            padding: 13px 14px 13px 40px;
            background: rgba(255,255,255,0.08);
            border: 1.5px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            color: #fff;
            font-size: 0.92rem;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            outline: none;
        }
        .form-input::placeholder { color: rgba(255,255,255,0.28); }
        .form-input:focus {
            background: rgba(255,255,255,0.12);
            border-color: rgba(99,102,241,0.7);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.18);
        }
        .admin-panel .form-input:focus {
            border-color: rgba(168,85,247,0.7);
            box-shadow: 0 0 0 3px rgba(168,85,247,0.18);
        }

        .forgot-link {
            font-size: 0.8rem;
            color: rgba(255,255,255,0.45);
            text-decoration: none;
            transition: color 0.2s;
            float: right;
            margin-top: -2px;
        }
        .forgot-link:hover { color: #818cf8; text-decoration: underline; }

        .btn-signin {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            font-size: 0.95rem;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            letter-spacing: 0.3px;
            margin-top: 22px;
        }
        .btn-user-signin {
            background: linear-gradient(135deg, #6366f1, #818cf8);
            color: #fff;
            box-shadow: 0 6px 20px rgba(99,102,241,0.45);
        }
        .btn-user-signin:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(99,102,241,0.55);
        }
        .btn-admin-signin {
            background: linear-gradient(135deg, #a855f7, #ec4899);
            color: #fff;
            box-shadow: 0 6px 20px rgba(168,85,247,0.45);
        }
        .btn-admin-signin:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(168,85,247,0.55);
        }
        .btn-signin:active { transform: translateY(0); }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 22px 0 16px;
        }
        .divider-line { flex: 1; height: 1px; background: rgba(255,255,255,0.1); }
        .divider-text { font-size: 0.75rem; color: rgba(255,255,255,0.3); white-space: nowrap; }

        .signup-link {
            text-align: center;
            font-size: 0.84rem;
            color: rgba(255,255,255,0.4);
        }
        .signup-link a {
            color: #818cf8;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }
        .signup-link a:hover { color: #a5b4fc; text-decoration: underline; }

        /* Admin badge notice */
        .admin-notice {
            background: rgba(168,85,247,0.12);
            border: 1px solid rgba(168,85,247,0.25);
            border-radius: 10px;
            padding: 10px 14px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.8rem;
            color: rgba(255,255,255,0.6);
        }
        .admin-notice i { color: #c084fc; font-size: 0.95rem; flex-shrink: 0; }

        /* Alert */
        .alert-error {
            background: rgba(239,68,68,0.15);
            border: 1px solid rgba(239,68,68,0.3);
            border-radius: 10px;
            color: #fca5a5;
            padding: 11px 14px;
            font-size: 0.84rem;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 9px;
        }
        .alert-error i { flex-shrink: 0; }

        /* Eye toggle */
        .pw-wrapper { position: relative; }
        .pw-toggle {
            position: absolute;
            right: 13px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none;
            color: rgba(255,255,255,0.3);
            cursor: pointer;
            padding: 0;
            transition: color 0.2s;
            z-index: 3;
        }
        .pw-toggle:hover { color: rgba(255,255,255,0.7); }
        .pw-input { padding-right: 42px !important; }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-card">

        <!-- Brand Header -->
        <div class="login-header">
            <div class="brand-logo">
                <i class="fas fa-share-nodes"></i>
            </div>
            <div class="brand-name">SocialManager</div>
            <div class="brand-sub">Sign in to continue</div>
        </div>

        <!-- Role Tab Switcher -->
        <div class="role-switcher">
            <button class="role-tab user-tab <?php echo ($login_type !== 'admin') ? 'active' : ''; ?>"
                    onclick="switchTab('user')" type="button" id="tab-user">
                <i class="fas fa-user"></i> User Login
            </button>
            <button class="role-tab admin-tab <?php echo ($login_type === 'admin') ? 'active' : ''; ?>"
                    onclick="switchTab('admin')" type="button" id="tab-admin">
                <i class="fas fa-shield-halved"></i> Admin Login
            </button>
        </div>

        <!-- Form Area -->
        <div class="login-form-area">

            <?php if ($error): ?>
                <div class="alert-error">
                    <i class="fas fa-circle-exclamation"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- USER LOGIN PANEL -->
            <div class="tab-panel <?php echo ($login_type !== 'admin') ? 'active' : ''; ?>" id="panel-user">
                <form method="POST" action="">
                    <input type="hidden" name="login_type" value="user">

                    <div>
                        <label class="form-label">Email or Username</label>
                        <div class="input-group">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text" name="email_username" class="form-input"
                                   placeholder="Enter your email or username" required
                                   value="<?php echo ($login_type !== 'admin' && isset($_POST['email_username'])) ? htmlspecialchars($_POST['email_username']) : ''; ?>">
                        </div>
                    </div>

                    <div>
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                            <label class="form-label" style="margin-bottom:0;">Password</label>
                            <a href="forgot-password.php" class="forgot-link">Forgot Password?</a>
                        </div>
                        <div class="pw-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" name="password" id="user-pw" class="form-input pw-input"
                                   placeholder="Enter your password" required>
                            <button class="pw-toggle" type="button" onclick="togglePw('user-pw', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-signin btn-user-signin">
                        <i class="fas fa-arrow-right-to-bracket me-2"></i> Sign In as User
                    </button>

                    <div class="divider">
                        <div class="divider-line"></div>
                        <span class="divider-text">Don't have an account?</span>
                        <div class="divider-line"></div>
                    </div>
                    <div class="signup-link">
                        <a href="signup.php"><i class="fas fa-user-plus me-1"></i> Create Account</a>
                    </div>
                </form>
            </div>

            <!-- ADMIN LOGIN PANEL -->
            <div class="tab-panel <?php echo ($login_type === 'admin') ? 'active' : ''; ?>" id="panel-admin">
                <div class="admin-notice">
                    <i class="fas fa-lock"></i>
                    This portal is restricted to authorized administrators only.
                </div>
                <form method="POST" action="" class="admin-panel">
                    <input type="hidden" name="login_type" value="admin">

                    <div>
                        <label class="form-label">Admin Email or Username</label>
                        <div class="input-group">
                            <i class="fas fa-user-shield input-icon"></i>
                            <input type="text" name="email_username" class="form-input"
                                   placeholder="Enter admin email or username" required
                                   value="<?php echo ($login_type === 'admin' && isset($_POST['email_username'])) ? htmlspecialchars($_POST['email_username']) : ''; ?>">
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Password</label>
                        <div class="pw-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" name="password" id="admin-pw" class="form-input pw-input"
                                   placeholder="Enter admin password" required>
                            <button class="pw-toggle" type="button" onclick="togglePw('admin-pw', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-signin btn-admin-signin">
                        <i class="fas fa-shield-halved me-2"></i> Sign In as Admin
                    </button>
                </form>
            </div>

        </div><!-- /form-area -->
    </div><!-- /login-card -->
</div>

<script>
function switchTab(type) {
    // Update hidden input values in both forms
    document.querySelectorAll('input[name="login_type"]').forEach(i => i.value = type);

    // Toggle panels
    document.getElementById('panel-user').classList.toggle('active', type === 'user');
    document.getElementById('panel-admin').classList.toggle('active', type === 'admin');

    // Toggle tab buttons
    document.getElementById('tab-user').classList.toggle('active', type === 'user');
    document.getElementById('tab-admin').classList.toggle('active', type === 'admin');
}

function togglePw(id, btn) {
    const input = document.getElementById(id);
    const icon  = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>

</body>
</html>
