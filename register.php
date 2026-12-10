<?php
// register.php - Student Registration Page
$page_title = "Student Registration - FindIt";
include("includes/db.php");
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// Redirect if already logged in
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'student') {
        header("Location: dashboard.php");
        exit();
    } elseif ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
        exit();
    }
}

$error_msg = "";
$success_msg = "";

if (isset($_POST['register'])) {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($fullname) || empty($email) || empty($phone) || empty($password)) {
        $error_msg = "Please fill in all required fields.";
    } elseif ($password !== $confirm_password) {
        $error_msg = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error_msg = "Password must be at least 6 characters long.";
    } else {
        // Sanitize & check existing email
        $email_safe = mysqli_real_escape_string($conn, $email);
        $check_query = "SELECT id FROM users WHERE email='$email_safe'";
        $check_res = mysqli_query($conn, $check_query);

        if ($check_res && mysqli_num_rows($check_res) > 0) {
            $error_msg = "A student account with this email already exists.";
        } else {
            $password_hashed = password_hash($password, PASSWORD_DEFAULT);
            $fullname_safe = mysqli_real_escape_string($conn, $fullname);
            $phone_safe = mysqli_real_escape_string($conn, $phone);

            $insert_sql = "INSERT INTO users (fullname, email, phone, password) 
                          VALUES ('$fullname_safe', '$email_safe', '$phone_safe', '$password_hashed')";

            if (mysqli_query($conn, $insert_sql)) {
                $success_msg = "Registration successful! You can now log in.";
            } else {
                $error_msg = "Database Error: " . mysqli_error($conn);
            }
        }
    }
}

include("includes/header.php");
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="nude-glass-card shadow-lg">
                <div class="text-center mb-4">
                    <div class="feature-icon-box mx-auto mb-3">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>
                    <h3 class="fw-bold">Student Registration</h3>
                    <p class="text-secondary small">Create an account to report and track lost/found items.</p>
                </div>

                <?php if (!empty($error_msg)): ?>
                    <div class="alert alert-danger d-flex align-items-center small py-2" role="alert">
                        <i class="fa-solid fa-circle-exclamation me-2 fs-5"></i>
                        <div><?php echo htmlspecialchars($error_msg); ?></div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success_msg)): ?>
                    <div class="alert alert-success d-flex align-items-center small py-2" role="alert">
                        <i class="fa-solid fa-circle-check me-2 fs-5"></i>
                        <div><?php echo htmlspecialchars($success_msg); ?></div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="register.php">
                    <div class="mb-3">
                        <label class="form-label"><i class="fa-solid fa-id-card me-1 opacity-75"></i> Full Name</label>
                        <input type="text" name="fullname" class="form-control" placeholder="e.g. Rahul Sharma" required value="<?php echo htmlspecialchars($_POST['fullname'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><i class="fa-solid fa-envelope me-1 opacity-75"></i> College Email</label>
                        <input type="email" name="email" class="form-control" placeholder="student@university.edu" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><i class="fa-solid fa-phone me-1 opacity-75"></i> Phone Number</label>
                        <input type="text" name="phone" class="form-control" placeholder="10-digit mobile number" required value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><i class="fa-solid fa-lock me-1 opacity-75"></i> Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimum 6 characters" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label"><i class="fa-solid fa-shield-check me-1 opacity-75"></i> Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="Re-enter password" required>
                    </div>

                    <button type="submit" name="register" class="btn btn-nude w-100 py-2 mb-3">
                        <i class="fa-solid fa-user-plus me-1"></i> Register Student Account
                    </button>

                    <div class="text-center small text-muted">
                        Already have an account? <a href="login.php" class="fw-bold text-decoration-none" style="color: var(--accent-nude);">Login Here</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>