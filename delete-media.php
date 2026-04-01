<?php
include 'includes/db.php';
include 'includes/functions.php';

redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $media_id = $_GET['id'];
    
    // Verify ownership and get file path
    $stmt = $pdo->prepare("SELECT file_path FROM content_library WHERE id = ? AND user_id = ?");
    $stmt->execute([$media_id, $user_id]);
    $media = $stmt->fetch();

    if ($media) {
        $file_path = $media['file_path'];
        
        $stmt_del = $pdo->prepare("DELETE FROM content_library WHERE id = ? AND user_id = ?");
        if ($stmt_del->execute([$media_id, $user_id])) {
            if (file_exists($file_path)) {
                @unlink($file_path);
            }
            $_SESSION['success_msg'] = "Media file successfully deleted.";
        } else {
            $_SESSION['error_msg'] = "Database error. Could not delete the media file.";
        }
    } else {
        $_SESSION['error_msg'] = "File not found or access denied.";
    }
}

header("Location: content-library.php");
exit;
?>
