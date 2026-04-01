<?php
include 'includes/db.php';
include 'includes/functions.php';

redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Fetch current user details first so $user is available for all blocks
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $profile_pic = $user['profile_pic'] ?? 'default.png'; // Default to current
    
    // Handle Profile Avatar Upload
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['avatar']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = 'profile_' . $user_id . '_' . time() . '.' . $ext;
            $upload_path = 'assets/img/profiles/' . $new_filename;
            
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $upload_path)) {
                // Delete old profile pic if it exists and is not the default
                if ($profile_pic != 'default.png' && !empty($profile_pic) && file_exists('assets/img/profiles/' . $profile_pic) && !is_dir('assets/img/profiles/' . $profile_pic)) {
                    unlink('assets/img/profiles/' . $profile_pic);
                }
                $profile_pic = $new_filename;
            } else {
                $error = "Failed to upload avatar.";
            }
        } else {
            $error = "Invalid file type. Only JPG, PNG, and GIF are allowed.";
        }
    }

    if (empty($username) || empty($email)) {
        $error = "Username and Email are required.";
    } elseif (!$error) { // Only update if no file upload errors
        $stmt = $pdo->prepare("SELECT id FROM users WHERE (email = ? OR username = ?) AND id != ?");
        $stmt->execute([$email, $username, $user_id]);
        if ($stmt->fetch()) {
            $error = "Email or Username already taken by another account.";
        } else {
            $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, profile_pic = ? WHERE id = ?");
            if ($stmt->execute([$username, $email, $profile_pic, $user_id])) {
                $_SESSION['username'] = $username;
                $_SESSION['email'] = $email;
                $_SESSION['profile_pic'] = $profile_pic;
                $success = "Profile updated successfully.";
                // Refresh user data
                $user['profile_pic'] = $profile_pic;
            } else {
                $error = "An error occurred while updating your profile.";
            }
        }
    }
}

// Handle Avatar Removal
if (isset($_GET['remove_avatar'])) {
    if ($user && $user['profile_pic'] != 'default.png') {
        if (!empty($user['profile_pic']) && file_exists('assets/img/profiles/' . $user['profile_pic']) && !is_dir('assets/img/profiles/' . $user['profile_pic'])) {
            unlink('assets/img/profiles/' . $user['profile_pic']);
        }
        $stmt = $pdo->prepare("UPDATE users SET profile_pic = 'default.png' WHERE id = ?");
        $stmt->execute([$user_id]);
        $_SESSION['profile_pic'] = 'default.png';
        $_SESSION['success_msg'] = "Avatar removed successfully.";
    }
    header("Location: profile.php");
    exit;
}
?>
<?php include 'includes/header.php'; ?>
<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">My Profile</h2>
        </div>
        
        <div class="row">
            <div class="col-lg-8">
                <div class="card p-4 shadow-sm border-0">
                    <h5 class="fw-bold mb-4">Edit Profile Information</h5>
                    <?php if (isset($_SESSION['success_msg'])): ?>
                        <div class="alert alert-success alert-dismissible fade show"><?php echo $_SESSION['success_msg']; unset($_SESSION['success_msg']); ?></div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show"><?php echo $success; ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="row mb-4">
                            <div class="col-md-3 text-center">
                                <div class="position-relative d-inline-block">
<?php 
                                    $avatar_url = 'https://ui-avatars.com/api/?name=' . urlencode($user['username']) . '&background=random&color=fff';
                                    if (!empty($user['profile_pic']) && $user['profile_pic'] != 'default.png' && file_exists('assets/img/profiles/' . $user['profile_pic'])) {
                                        $avatar_url = 'assets/img/profiles/' . $user['profile_pic'];
                                    }
                                    ?>
                                    <img src="<?php echo $avatar_url; ?>" 
                                         class="rounded-circle border shadow-sm" width="120" height="120" alt="Profile avatar" id="avatarPreview">
                                </div>
                            </div>
                            <div class="col-md-9 d-flex flex-column justify-content-center">
                                <div class="mb-2">
                                    <button type="button" class="btn btn-primary btn-sm px-3 me-2" onclick="document.getElementById('avatarInput').click()">
                                        <i class="fas fa-camera me-1"></i> Change Avatar
                                    </button>
                                    <?php if ($user['profile_pic'] != 'default.png'): ?>
                                        <a href="?remove_avatar=1" class="btn btn-outline-danger btn-sm px-3" onclick="return confirm('Remove your profile picture?')">
                                            <i class="fas fa-trash-alt me-1"></i> Remove
                                        </a>
                                    <?php endif; ?>
                                </div>
                                <input type="file" name="avatar" id="avatarInput" class="d-none" accept="image/*" onchange="previewImage(this)">
                                <p class="text-muted small mb-0 mt-2">Allowed JPG, GIF or PNG. Max size of 2MB</p>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Username</label>
                            <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Role</label>
                            <input type="text" class="form-control bg-light" value="<?php echo ucfirst($user['role']); ?>" readonly>
                            <div class="form-text">Role cannot be changed.</div>
                        </div>

                        <button type="submit" class="btn btn-primary fw-bold px-4 pt-2 pb-2">Save Changes</button>
                    </form>
                </div>
            </div>
            
            <div class="col-lg-4 mt-4 mt-lg-0">
                <div class="card p-4">
                    <h5 class="fw-bold mb-4">Change Password</h5>
                    <form>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Current Password</label>
                            <input type="password" class="form-control" placeholder="••••••••">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">New Password</label>
                            <input type="password" class="form-control" placeholder="••••••••">
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Confirm Password</label>
                            <input type="password" class="form-control" placeholder="••••••••">
                        </div>
                        <button type="button" class="btn btn-outline-primary w-100 fw-bold">Update Password</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatarPreview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
<?php include 'includes/footer.php'; ?>
