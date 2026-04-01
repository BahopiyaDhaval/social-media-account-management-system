<?php
include 'includes/db.php';
include 'includes/functions.php';

redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $account_id = $_GET['id'];
    
    // Verify ownership and delete
    $stmt = $pdo->prepare("DELETE FROM social_accounts WHERE id = ? AND user_id = ?");
    if ($stmt->execute([$account_id, $user_id])) {
        $_SESSION['success_msg'] = "Account successfully disconnected and removed.";
    } else {
        $_SESSION['error_msg'] = "Failed to disconnect account. It might not exist or you lack permission.";
    }
}

header("Location: manage-accounts.php");
exit;
?>
