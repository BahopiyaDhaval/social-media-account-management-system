<?php
include 'includes/db.php';
include 'includes/functions.php';

redirectIfLoggedIn();

$error = '';
$success = '';

if (!isset($_GET['token'])) {
    header("Location: login.php");
    exit;
}

$token = $_GET['token'];

$stmt = $pdo->prepare("SELECT email FROM password_resets WHERE token = ? ORDER BY created_at DESC LIMIT 1");
$stmt->execute([$token]);
$reset_req = $stmt->fetch();

if (!$reset_req) {
    $error = "Invalid or expired reset token.";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $reset_req) {
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($password) || empty($confirm_password)) {
        $error = "Please enter your new password.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->execute([$hashed_password, $reset_req['email']]);

        // Delete the token
        $stmt = $pdo->prepare("DELETE FROM password_resets WHERE email = ?");
        $stmt->execute([$reset_req['email']]);

        $success = "Your password has been successfully reset! <a href='login.php'>Login here</a>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set New Password - SocialManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .auth-card { width: 100%; max-width: 400px; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .auth-card .card-body { padding: 40px; background: #fff; }
        .auth-card .card-header { background: #0d6efd; color: #fff; text-align: center; border: none; padding: 25px; }
    </style>
</head>
<body>
    <div class="auth-card card">
        <div class="card-header">
            <h3 class="mb-0 fw-bold">SocialManager</h3>
            <p class="mb-0 small opacity-75">Set New Password</p>
        </div>
        <div class="card-body">
            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show"><?php echo $success; ?></div>
            <?php else: ?>
                <?php if ($reset_req): ?>
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="Enter new password" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Confirm New Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-shield-alt"></i></span>
                            <input type="password" name="confirm_password" class="form-control" placeholder="Repeat new password" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Reset Password</button>
                </form>
                <?php endif; ?>
            <?php endif; ?>
            
            <?php if($error && !$reset_req): ?>
                <div class="text-center mt-3">
                    <a href="forgot-password.php" class="btn btn-outline-primary rounded-pill px-4">Request New Link</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
