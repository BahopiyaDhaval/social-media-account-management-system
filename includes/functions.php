<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function redirectIfLoggedIn() {
    if (isLoggedIn()) {
        if (in_array($_SESSION['role'] ?? '', ['admin', 'superadmin'])) {
            header("Location: admin/index.php");
        } else {
            header("Location: dashboard.php");
        }
        exit;
    }
}

function redirectIfNotLoggedIn() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

function sanitize($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

function getPlatformIcon($platform) {
    $icons = [
        'instagram' => 'fab fa-instagram',
        'facebook' => 'fab fa-facebook-f',
        'twitter' => 'fab fa-twitter',
        'linkedin' => 'fab fa-linkedin-in'
    ];
    return $icons[strtolower($platform)] ?? 'fas fa-share-alt';
}

function format_number($number) {
    if ($number >= 1000000) {
        return round($number / 1000000, 1) . 'M';
    } elseif ($number >= 1000) {
        return round($number / 1000, 1) . 'K';
    }
    return $number;
}

/**
 * Log user activity into the activity_logs table
 * @param PDO $pdo The PDO connection
 * @param int $user_id The user ID performing the action
 * @param string $action Description of the activity
 */
function logActivity($pdo, $user_id, $action) {
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    try {
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, ip_address) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $action, $ip_address]);
    } catch (PDOException $e) {
        // Silently fail or log to file - don't break main flow for logging
        error_log("Failed to log activity: " . $e->getMessage());
    }
}
/**
 * Process scheduled posts that are due to be posted
 * @param PDO $pdo The PDO connection
 */
function processScheduledPosts($pdo) {
    try {
        // Find all pending posts that should have been posted by now
        $stmt = $pdo->prepare("SELECT id, user_id, content FROM scheduled_posts WHERE status = 'pending' AND scheduled_at <= NOW()");
        $stmt->execute();
        $due_posts = $stmt->fetchAll();

        if ($due_posts) {
            $update_stmt = $pdo->prepare("UPDATE scheduled_posts SET status = 'posted' WHERE id = ?");
            foreach ($due_posts as $post) {
                if ($update_stmt->execute([$post['id']])) {
                    logActivity($pdo, $post['user_id'], "Post automatically posted: " . substr($post['content'], 0, 50) . "...");
                }
            }
        }
    } catch (PDOException $e) {
        error_log("Failed to process scheduled posts: " . $e->getMessage());
    }
}

// Auto-trigger for scheduled posts on every page load
if (isset($pdo)) {
    processScheduledPosts($pdo);
}
?>
