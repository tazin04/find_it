<?php
// login.php - Student Authentication Portal
ob_start();
session_start();
include("includes/db.php");

// Redirect if already logged in
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'student') {
        header("Location: dashboard.php");
        echo "<script>window.location.href='dashboard.php';</script>";
        exit();
    } elseif ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
        echo "<script>window.location.href='admin/dashboard.php';</script>";
        exit();
    }
}

$error_msg = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error_msg = "Please enter both email and password.";
    } else {
        $email_safe = mysqli_real_escape_string($conn, $email);
        $query = "SELECT * FROM users WHERE email='$email_safe'";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            $valid = false;

            if (password_verify($password, $user['password'])) {
                $valid = true;
            } elseif ($password === $user['password']) {
                // Legacy plain text password match - auto upgrade hash
                $valid = true;
                $new_hash = password_hash($password, PASSWORD_DEFAULT);
                $uid = $user['id'];
                mysqli_query($conn, "UPDATE users SET password='$new_hash' WHERE id='$uid'");
            }

            if ($valid) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['fullname'] = $user['fullname'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = 'student';

                header("Location: dashboard.php");
                echo "<script>window.location.href='dashboard.php';</script>";
                exit();
            } else {
                $error_msg = "Incorrect password. Please try again.";
            }
        } else {
            $error_msg = "No student account found with this email.";
        }
    }
}

include("includes/header.php");
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="nude-glass-card shadow-lg">
                <div class="text-center mb-4">
                    <div class="feature-icon-box mx-auto mb-3">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                    <h3 class="fw-bold">Student Portal</h3>
                    <p class="text-secondary small">Access lost & found reports and claims</p>
                </div>

                <?php if (!empty($error_msg)): ?>
                    <div class="alert alert-danger d-flex align-items-center small py-2 mb-3" role="alert">
                        <i class="fa-solid fa-circle-exclamation me-2 fs-5"></i>
                        <div><?php echo htmlspecialchars($error_msg); ?></div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="login.php">
                    <div class="mb-3">
                        <label class="form-label"><i class="fa-solid fa-envelope me-1 opacity-75"></i> Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="student@university.edu" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>

                    <div class="mb-4">
                        <label class="form-label"><i class="fa-solid fa-key me-1 opacity-75"></i> Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                    </div>

                    <button type="submit" name="login" class="btn btn-nude w-100 py-2 mb-3">
                        <i class="fa-solid fa-right-to-bracket me-1"></i> Login as Student
                    </button>

                    <div class="text-center small text-muted mb-2">
                        Don't have an account? <a href="register.php" class="fw-bold text-decoration-none" style="color: var(--accent-nude);">Register Here</a>
                    </div>

                    <hr class="my-3 opacity-25">

                    <div class="text-center">
                        <a href="admin/login.php" class="small text-decoration-none text-muted">
                            <i class="fa-solid fa-user-shield me-1"></i> Switch to Admin Login
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>