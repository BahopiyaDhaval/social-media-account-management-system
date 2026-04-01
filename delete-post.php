<?php
include 'includes/db.php';
include 'includes/functions.php';

redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $post_id = $_GET['id'];
    
    // Verify ownership and delete
    $stmt = $pdo->prepare("DELETE FROM scheduled_posts WHERE id = ? AND user_id = ? AND status = 'pending'");
    if ($stmt->execute([$post_id, $user_id])) {
        if ($stmt->rowCount() > 0) {
            $_SESSION['success_msg'] = "Scheduled post successfully deleted.";
        } else {
            $_SESSION['error_msg'] = "Could not delete post. It may have already been posted or you don't have permission.";
        }
    } else {
        $_SESSION['error_msg'] = "An error occurred while deleting the post.";
    }
}

if (isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'], 'dashboard.php') !== false) {
    header("Location: dashboard.php");
} else {
    header("Location: scheduled-posts.php");
}
exit;
?>
