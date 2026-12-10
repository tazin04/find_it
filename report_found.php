<?php
// report_found.php - Report Found Item Page with Admin Alert Notification
$page_title = "Report Found Item - FindIt";
include("includes/db.php");
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// Access Control
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student' || !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$finder_name = $_SESSION['fullname'] ?? 'Student';
$error_msg = "";
$success_msg = "";

if (isset($_POST['submit'])) {
    $item_name = trim($_POST['item_name']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $location = trim($_POST['location']);
    $report_date = trim($_POST['report_date']);

    if (empty($item_name) || empty($category) || empty($description) || empty($location) || empty($report_date)) {
        $error_msg = "Please fill in all mandatory fields.";
    } else {
        $image_filename = "";
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['image']['tmp_name'];
            $file_name = $_FILES['image']['name'];
            $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];

            if (in_array($ext, $allowed_ext)) {
                $new_filename = "found_" . time() . "_" . rand(1000, 9999) . "." . $ext;
                $target_path = __DIR__ . "/uploads/" . $new_filename;
                if (move_uploaded_file($file_tmp, $target_path)) {
                    $image_filename = $new_filename;
                }
            } else {
                $error_msg = "Invalid image format. Only JPG, PNG, and WEBP allowed.";
            }
        }

        if (empty($error_msg)) {
            $item_name_safe = mysqli_real_escape_string($conn, $item_name);
            $category_safe = mysqli_real_escape_string($conn, $category);
            $desc_safe = mysqli_real_escape_string($conn, $description);
            $location_safe = mysqli_real_escape_string($conn, $location);
            $date_safe = mysqli_real_escape_string($conn, $report_date);
            $img_safe = mysqli_real_escape_string($conn, $image_filename);

            $query = "INSERT INTO items (user_id, item_name, category, description, location, report_type, status, image, report_date)
                      VALUES ('$user_id', '$item_name_safe', '$category_safe', '$desc_safe', '$location_safe', 'Found', 'Found', '$img_safe', '$date_safe')";

            if (mysqli_query($conn, $query)) {
                $new_item_id = mysqli_insert_id($conn);
                $success_msg = "Found item reported successfully! Admin has been notified.";

                // 1. Notify Admin Portal
                $admin_msg = mysqli_real_escape_string($conn, "ALERT: New Found Item reported by $finder_name - '$item_name' at $location.");
                mysqli_query($conn, "INSERT INTO admin_notifications (message, item_id) VALUES ('$admin_msg', '$new_item_id')");

                // 2. Notify Finder Student
                $student_msg = mysqli_real_escape_string($conn, "Thank you for reporting found item '$item_name'. Admin has been notified for inquiry and owner matching.");
                mysqli_query($conn, "INSERT INTO notifications (user_id, message) VALUES ('$user_id', '$student_msg')");

            } else {
                $error_msg = "Error submitting report: " . mysqli_error($conn);
            }
        }
    }
}

include("includes/header.php");
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="nude-glass-card shadow-lg">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <span class="badge badge-found mb-2"><i class="fa-solid fa-hand-holding-heart me-1"></i> Found Item Notice</span>
                        <h3 class="fw-bold mb-0">Report Found Item</h3>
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

                <form method="POST" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label"><i class="fa-solid fa-tag me-1 opacity-75"></i> Item Name *</label>
                            <input type="text" name="item_name" class="form-control" placeholder="e.g. Blue Hydro Flask / Car Keys / Scientific Calculator" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label"><i class="fa-solid fa-layer-group me-1 opacity-75"></i> Category *</label>
                            <select name="category" class="form-select" required>
                                <option value="ID Card">ID Card</option>
                                <option value="Wallet">Wallet / Purse</option>
                                <option value="Phone">Mobile Phone</option>
                                <option value="Keys">Keys</option>
                                <option value="Laptop">Laptop / Tablet</option>
                                <option value="Bag">Bag / Backpack</option>
                                <option value="Books">Books / Notes</option>
                                <option value="Jewellery">Jewellery / Watch</option>
                                <option value="Clothing">Clothing / Jacket</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label"><i class="fa-solid fa-align-left me-1 opacity-75"></i> Item Description *</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Describe general appearance. Tip: Keep 1 or 2 specific details secret for claim verification proof..." required></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label"><i class="fa-solid fa-location-dot me-1 opacity-75"></i> Found Location *</label>
                            <input type="text" name="location" class="form-control" placeholder="e.g. Student Canteen / Block B Auditorium" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label"><i class="fa-solid fa-calendar me-1 opacity-75"></i> Date Found *</label>
                            <input type="date" name="report_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label"><i class="fa-solid fa-camera me-1 opacity-75"></i> Upload Photo (Recommended)</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <div class="form-text small">Accepted formats: JPG, PNG, WEBP. Maximum file size: 5MB.</div>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" name="submit" class="btn btn-nude-gold px-4 py-2">
                                <i class="fa-solid fa-paper-plane me-1"></i> Submit & Notify Admin
                            </button>
                            <a href="dashboard.php" class="btn btn-nude-outline px-4 py-2 ms-2">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>