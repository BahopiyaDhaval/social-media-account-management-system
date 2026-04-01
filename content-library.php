<?php
include 'includes/db.php';
include 'includes/functions.php';

redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

if (isset($_SESSION['success_msg'])) {
    $success = $_SESSION['success_msg'];
    unset($_SESSION['success_msg']);
}
if (isset($_SESSION['error_msg'])) {
    $error = $_SESSION['error_msg'];
    unset($_SESSION['error_msg']);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['media'])) {
    $upload_dir = 'assets/uploads/content/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $file_name = $_FILES['media']['name'];
    $file_tmp = $_FILES['media']['tmp_name'];
    $file_type = $_FILES['media']['type'];
    $file_size = $_FILES['media']['size'];
    $target_file = $upload_dir . time() . '_' . $file_name;

    // Validation
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'video/mp4', 'video/quicktime'];
    $max_size = 5 * 1024 * 1024; // 5MB

    if (!in_array($file_type, $allowed_types)) {
        $error = "Only JPG, PNG, GIF, and MP4 files are allowed.";
    } elseif ($file_size > $max_size) {
        $error = "File size exceeds the 5MB limit.";
    } elseif (move_uploaded_file($file_tmp, $target_file)) {
        $stmt = $pdo->prepare("INSERT INTO content_library (user_id, file_name, file_path, file_type) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$user_id, $file_name, $target_file, $file_type])) {
            $success = "File uploaded successfully!";
        } else {
            $error = "Failed to save file info to database.";
        }
    } else {
        $error = "Failed to upload file.";
    }
}

$stmt = $pdo->prepare("SELECT * FROM content_library WHERE user_id = ? ORDER BY uploaded_at DESC");
$stmt->execute([$user_id]);
$media_items = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>
<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Content Library</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
                <i class="fas fa-upload me-2"></i>Upload Media
            </button>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card p-4">
            <?php if (empty($media_items)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-images fa-4x mb-3 text-light"></i>
                    <p>No media files found in your library.</p>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($media_items as $item): ?>
                        <div class="col-md-4 col-lg-3">
                            <div class="card h-100 overflow-hidden shadow-sm">
                                <?php if (strpos($item['file_type'], 'image') !== false): ?>
                                    <img src="<?php echo htmlspecialchars($item['file_path']); ?>" alt="<?php echo htmlspecialchars($item['file_name']); ?>" class="card-img-top" style="height: 180px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-light d-flex align-items-center justify-content-center border-bottom" style="height: 180px;">
                                        <i class="fas fa-file-video fa-3x text-muted"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="card-body p-3 d-flex flex-column">
                                    <div class="small text-truncate fw-semibold mb-3 flex-grow-1" title="<?php echo htmlspecialchars($item['file_name']); ?>"><?php echo htmlspecialchars($item['file_name']); ?></div>
                                    <div class="d-flex justify-content-between mt-auto">
                                        <a href="post-scheduler.php?media_url=<?php echo urlencode($item['file_path']); ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-paper-plane"></i> Use</a>
                                        <a href="delete-media.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this file? This action is permanent.')"><i class="fas fa-trash"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Upload Media</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Select File (Image or Video)</label>
                        <input type="file" name="media" class="form-control" required>
                        <div class="form-text">Max file size: 5MB</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
