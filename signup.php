<?php
include 'includes/db.php';
include 'includes/functions.php';

// Do NOT redirect if already logged in — allow creating a new user account freely.
// (Removed redirectIfLoggedIn() call here intentionally)

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username         = sanitize($_POST['username']);
    $email            = sanitize($_POST['email']);
    $password         = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "All fields are required.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username]);
        if ($stmt->fetch()) {
            $error = "Email or Username already exists.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            // role defaults to 'user' — new signups NEVER become admins
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')");
            if ($stmt->execute([$username, $email, $hashed_password])) {
                $success = true;
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - SocialManager</title>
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

        .signup-wrapper {
            width: 100%;
            max-width: 440px;
            padding: 16px;
            position: relative;
            z-index: 10;
        }
        .signup-card {
            background: rgba(255,255,255,0.07);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0,0,0,0.4), inset 0 1px 0 rgba(255,255,255,0.15);
        }
        .signup-header {
            text-align: center;
            padding: 36px 32px 20px;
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
        .brand-name { font-size: 1.6rem; font-weight: 800; color: #fff; letter-spacing: -0.5px; }
        .brand-sub { font-size: 0.85rem; color: rgba(255,255,255,0.5); margin-top: 4px; }

        .signup-form-area { padding: 8px 28px 32px; }

        .form-label {
            color: rgba(255,255,255,0.7);
            font-size: 0.82rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 6px;
            display: block;
        }
        .input-group {
            position: relative;
            margin-bottom: 16px;
        }
        .input-icon {
            position: absolute;
            left: 14px; top: 50%;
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

        .pw-wrapper { position: relative; }
        .pw-toggle {
            position: absolute;
            right: 13px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none;
            color: rgba(255,255,255,0.3);
            cursor: pointer; padding: 0;
            transition: color 0.2s; z-index: 3;
        }
        .pw-toggle:hover { color: rgba(255,255,255,0.7); }
        .pw-input { padding-right: 42px !important; }

        .btn-signup {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            font-size: 0.95rem;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #6366f1, #a855f7);
            color: #fff;
            box-shadow: 0 6px 20px rgba(99,102,241,0.45);
            margin-top: 8px;
        }
        .btn-signup:hover { transform: translateY(-2px); box-shadow: 0 10px 28px rgba(99,102,241,0.55); }
        .btn-signup:active { transform: translateY(0); }

        .alert-error {
            background: rgba(239,68,68,0.15);
            border: 1px solid rgba(239,68,68,0.3);
            border-radius: 10px;
            color: #fca5a5;
            padding: 11px 14px;
            font-size: 0.84rem;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 9px;
        }
        .alert-success-box {
            background: rgba(34,197,94,0.12);
            border: 1px solid rgba(34,197,94,0.3);
            border-radius: 14px;
            color: #86efac;
            padding: 28px 24px;
            text-align: center;
            margin-bottom: 8px;
        }
        .alert-success-box i { font-size: 2.2rem; margin-bottom: 12px; display: block; color: #4ade80; }
        .alert-success-box h5 { font-weight: 700; color: #fff; margin-bottom: 6px; }
        .alert-success-box p { font-size: 0.87rem; color: rgba(255,255,255,0.55); margin: 0; }

        .login-link {
            text-align: center;
            font-size: 0.84rem;
            color: rgba(255,255,255,0.4);
            margin-top: 20px;
        }
        .login-link a {
            color: #818cf8;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }
        .login-link a:hover { color: #a5b4fc; text-decoration: underline; }

        .user-badge {
            background: rgba(99,102,241,0.1);
            border: 1px solid rgba(99,102,241,0.2);
            border-radius: 10px;
            padding: 9px 14px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 0.8rem;
            color: rgba(255,255,255,0.55);
        }
        .user-badge i { color: #818cf8; flex-shrink: 0; }
    </style>
</head>
<body>

<div class="signup-wrapper">
    <div class="signup-card">

        <div class="signup-header">
            <div class="brand-logo"><i class="fas fa-share-nodes"></i></div>
            <div class="brand-name">SocialManager</div>
            <div class="brand-sub">Create your account</div>
        </div>

        <div class="signup-form-area">

            <?php if ($success): ?>
                <!-- Success state -->
                <div class="alert-success-box">
                    <i class="fas fa-circle-check"></i>
                    <h5>Account Created!</h5>
                    <p>Your user account has been created successfully.</p>
                </div>
                <div class="login-link">
                    <a href="login.php"><i class="fas fa-arrow-right-to-bracket me-1"></i> Go to Login</a>
                </div>

            <?php else: ?>

                <?php if ($error): ?>
                    <div class="alert-error">
                        <i class="fas fa-circle-exclamation"></i>
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <div class="user-badge">
                    <i class="fas fa-info-circle"></i>
                    New accounts are created as regular users only.
                </div>

                <form method="POST" action="">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" name="username" class="form-input"
                               placeholder="Choose a username" required
                               value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                    </div>

                    <label class="form-label">Email Address</label>
                    <div class="input-group">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" name="email" class="form-input"
                               placeholder="Enter your email" required
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>

                    <label class="form-label">Password</label>
                    <div class="input-group pw-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" name="password" id="pw1" class="form-input pw-input"
                               placeholder="Create a password (min. 6 chars)" required>
                        <button class="pw-toggle" type="button" onclick="togglePw('pw1', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>

                    <label class="form-label">Confirm Password</label>
                    <div class="input-group pw-wrapper">
                        <i class="fas fa-shield-alt input-icon"></i>
                        <input type="password" name="confirm_password" id="pw2" class="form-input pw-input"
                               placeholder="Repeat your password" required>
                        <button class="pw-toggle" type="button" onclick="togglePw('pw2', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>

                    <button type="submit" class="btn-signup">
                        <i class="fas fa-user-plus me-2"></i> Create Account
                    </button>
                </form>

                <div class="login-link">
                    Already have an account? <a href="login.php">Sign In</a>
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>

<script>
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
