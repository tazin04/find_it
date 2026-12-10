<?php
// profile.php - Student Profile Editing & Security Settings
$page_title = "Edit Profile - FindIt";
include("includes/db.php");
session_start();

// Access Control
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student' || !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error_msg = "";
$success_msg = "";

// Fetch current user details
$user_res = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($user_res);

if (isset($_POST['update_profile'])) {
    $fullname = trim($_POST['fullname']);
    $phone = trim($_POST['phone']);
    $new_password = $_POST['new_password'];

    if (empty($fullname) || empty($phone)) {
        $error_msg = "Full Name and Phone Number are required.";
    } else {
        $fullname_safe = mysqli_real_escape_string($conn, $fullname);
        $phone_safe = mysqli_real_escape_string($conn, $phone);

        if (!empty($new_password)) {
            if (strlen($new_password) < 6) {
                $error_msg = "New password must be at least 6 characters long.";
            } else {
                $pass_hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $update_sql = "UPDATE users SET fullname='$fullname_safe', phone='$phone_safe', password='$pass_hashed' WHERE id='$user_id'";
            }
        } else {
            $update_sql = "UPDATE users SET fullname='$fullname_safe', phone='$phone_safe' WHERE id='$user_id'";
        }

        if (empty($error_msg)) {
            if (mysqli_query($conn, $update_sql)) {
                $_SESSION['fullname'] = $fullname_safe;
                $success_msg = "Profile updated successfully!";
                // Refresh local user array
                $user['fullname'] = $fullname_safe;
                $user['phone'] = $phone_safe;
            } else {
                $error_msg = "Update failed: " . mysqli_error($conn);
            }
        }
    }
}

include("includes/header.php");
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="nude-glass-card shadow-lg">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h3 class="fw-bold mb-1"><i class="fa-solid fa-user-gear text-warning me-2"></i> Edit Student Profile</h3>
                        <p class="text-secondary small mb-0">Update your account information & credentials</p>
                    </div>
                    <a href="dashboard.php" class="btn btn-nude-outline btn-sm">
                        <i class="fa-solid fa-arrow-left me-1"></i> Dashboard
                    </a>
                </div>

                <?php if (!empty($error_msg)): ?>
                    <div class="alert alert-danger d-flex align-items-center small py-2 mb-3">
                        <i class="fa-solid fa-circle-exclamation me-2 fs-5"></i>
                        <div><?php echo htmlspecialchars($error_msg); ?></div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success_msg)): ?>
                    <div class="alert alert-success d-flex align-items-center small py-2 mb-3">
                        <i class="fa-solid fa-circle-check me-2 fs-5"></i>
                        <div><?php echo htmlspecialchars($success_msg); ?></div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="profile.php">
                    <div class="mb-3">
                        <label class="form-label"><i class="fa-solid fa-id-card me-1 opacity-75"></i> Full Name</label>
                        <input type="text" name="fullname" class="form-control" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><i class="fa-solid fa-envelope me-1 opacity-75"></i> College Email (Read-Only)</label>
                        <input type="email" class="form-control bg-body-tertiary" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><i class="fa-solid fa-phone me-1 opacity-75"></i> Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                    </div>

                    <hr class="my-4 opacity-25">

                    <div class="mb-4">
                        <label class="form-label"><i class="fa-solid fa-key me-1 opacity-75"></i> Change Password (Optional)</label>
                        <input type="password" name="new_password" class="form-control" placeholder="Leave blank to keep current password">
                        <div class="form-text small">Minimum 6 characters.</div>
                    </div>

                    <button type="submit" name="update_profile" class="btn btn-nude w-100 py-2">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Save Profile Changes
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>
