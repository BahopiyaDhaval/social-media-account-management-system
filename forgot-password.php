<?php
include 'includes/db.php';
include 'includes/functions.php';

redirectIfLoggedIn();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email']);
    
    if (empty($email)) {
        $error = "Please enter your email address.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $token = bin2hex(random_bytes(32));
            $stmt = $pdo->prepare("INSERT INTO password_resets (email, token) VALUES (?, ?)");
            $stmt->execute([$email, $token]);
            
            // In a real application, send an email here with the link:
            // reset-password.php?token=$token
            
            $success = "Password reset instructions have been sent to your email. (Simulated check <a href='reset-password.php?token=$token'>Reset Link</a>)";
        } else {
            // Do not reveal that email doesn't exist for security
            $success = "If the email is registered, you will receive reset instructions.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - SocialManager</title>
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
            <p class="mb-0 small opacity-75">Reset Password</p>
        </div>
        <div class="card-body">
            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show"><?php echo $success; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <p class="text-muted small mb-4">Enter your registered email address and we will send you instructions to reset your password.</p>
                <div class="mb-4">
                    <label class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Send Reset Link</button>
                <div class="text-center mt-4">
                    <p class="mb-0 text-muted"><a href="login.php" class="text-primary text-decoration-none fw-bold"><i class="fas fa-arrow-left me-1"></i> Back to Login</a></p>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
