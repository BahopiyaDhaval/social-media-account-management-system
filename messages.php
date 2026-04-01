<?php
include 'includes/db.php';
include 'includes/functions.php';

redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];

// Fetch all messages from all connected accounts
$stmt = $pdo->prepare("SELECT m.*, s.platform, s.platform_username FROM messages m JOIN social_accounts s ON m.account_id = s.id WHERE s.user_id = ? ORDER BY m.received_at DESC");
$stmt->execute([$user_id]);
$messages = $stmt->fetchAll();

$selected_msg_id = $_GET['id'] ?? ($messages[0]['id'] ?? 0);
$selected_msg = null;
if ($selected_msg_id) {
    foreach ($messages as &$msg) {
        if ($msg['id'] == $selected_msg_id) {
            $selected_msg = $msg;
            if (!$msg['is_read']) {
                $stmt_update = $pdo->prepare("UPDATE messages SET is_read = TRUE WHERE id = ?");
                $stmt_update->execute([$msg['id']]);
                $msg['is_read'] = true;
            }
            break;
        }
    }
}

// Handle message deletion
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $del_id = (int)$_GET['id'];
    $stmt_del = $pdo->prepare("DELETE m FROM messages m JOIN social_accounts s ON m.account_id = s.id WHERE m.id = ? AND s.user_id = ?");
    if ($stmt_del->execute([$del_id, $user_id])) {
        header("Location: messages.php");
        exit;
    }
}
?>

<?php include 'includes/header.php'; ?>
<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1 p-0">
        <div class="d-flex h-100">
            <!-- Message List -->
            <div class="border-end bg-white" style="width: 350px;">
                <div class="p-4 border-bottom">
                    <h4 class="fw-bold mb-3">Unified Inbox</h4>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control bg-light border-0" placeholder="Search messages...">
                    </div>
                </div>
                <div class="inbox-list overflow-auto" style="height: calc(100vh - 120px);">
                    <div class="list-group list-group-flush">
                        <?php if (empty($messages)): ?>
                            <div class="p-5 text-center text-muted">No messages found.</div>
                        <?php else: ?>
                            <?php foreach ($messages as $msg): ?>
                                <a href="?id=<?php echo $msg['id']; ?>" class="list-group-item <?php echo $selected_msg_id == $msg['id'] ? 'bg-light' : ''; ?> <?php echo !$msg['is_read'] ? 'unread' : ''; ?>">
                                    <div class="d-flex align-items-center">
                                        <div class="position-relative me-3">
                                            <img src="<?php echo $msg['sender_avatar'] ?: 'https://via.placeholder.com/50'; ?>" class="rounded-circle" width="50" height="50">
                                            <span class="position-absolute bottom-0 end-0 bg-white rounded-circle p-1">
                                                <i class="<?php echo getPlatformIcon($msg['platform']); ?> text-primary small"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <h6 class="mb-0 fw-bold text-truncate"><?php echo $msg['sender_name']; ?></h6>
                                                <span class="small text-muted"><?php echo date('H:i', strtotime($msg['received_at'])); ?></span>
                                            </div>
                                            <p class="small text-muted mb-0 text-truncate"><?php echo $msg['message_text']; ?></p>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Chat Area -->
            <div class="flex-grow-1 d-flex flex-column bg-light">
                <?php if ($selected_msg): ?>
                    <div class="p-3 bg-white border-bottom d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <img src="<?php echo $selected_msg['sender_avatar'] ?: 'https://via.placeholder.com/50'; ?>" class="rounded-circle me-3" width="45" height="45">
                            <div>
                                <h6 class="mb-0 fw-bold"><?php echo $selected_msg['sender_name']; ?></h6>
                                <span class="small text-muted"><i class="<?php echo getPlatformIcon($selected_msg['platform']); ?> me-1"></i> <?php echo ucfirst($selected_msg['platform']); ?></span>
                            </div>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-light border-0" data-bs-toggle="dropdown"><i class="fas fa-ellipsis-v"></i></button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Archive</a></li>
                                <li><a class="dropdown-item text-danger" href="?action=delete&id=<?php echo $selected_msg['id']; ?>" onclick="return confirm('Delete this conversation?')">Delete</a></li>
                                <li><a class="dropdown-item" href="#">Mark Unread</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="flex-grow-1 p-4 overflow-auto">
                        <!-- Message bubble - Received -->
                        <div class="d-flex mb-4">
                            <div class="bg-white p-3 rounded-3 shadow-sm" style="max-width: 70%;">
                                <p class="mb-1"><?php echo $selected_msg['message_text']; ?></p>
                                <span class="small text-muted"><?php echo date('M d, Y H:i', strtotime($selected_msg['received_at'])); ?></span>
                            </div>
                        </div>

                        <!-- Message bubble - Sent (Simulated) -->
                        <div class="d-flex mb-4 justify-content-end">
                            <div class="bg-primary text-white p-3 rounded-3 shadow-sm" style="max-width: 70%;">
                                <p class="mb-1">Hello! Thanks for reaching out. How can I help you today?</p>
                                <span class="small text-white-50">Just now</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 bg-white border-top">
                        <div class="input-group">
                            <button class="btn btn-light"><i class="fas fa-paperclip"></i></button>
                            <input type="text" class="form-control" placeholder="Type a message...">
                            <button class="btn btn-primary px-4">Send</button>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="m-auto text-center text-muted">
                        <i class="fas fa-comments fa-5x mb-3 text-light"></i>
                        <h5>Select a conversation</h5>
                        <p>Choose a message from the list to start chatting.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<?php include 'includes/footer.php'; ?>
