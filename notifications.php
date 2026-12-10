<?php
// notifications.php - Student Notifications & System Alerts
$page_title = "My Notifications - FindIt";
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

// Mark all as read when opening page
mysqli_query($conn, "UPDATE notifications SET is_read=1 WHERE user_id='$user_id'");

// Fetch notifications
$query = "SELECT * FROM notifications WHERE user_id='$user_id' ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

include("includes/header.php");
?>

<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fw-bold mb-1"><i class="fa-solid fa-bell text-warning me-2"></i> My Notifications</h2>
            <p class="text-secondary small mb-0">System updates, claim verification status, and admin alerts</p>
        </div>
        <a href="dashboard.php" class="btn btn-nude-outline btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Dashboard
        </a>
    </div>

    <div class="nude-card p-4">
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <div class="list-group list-group-flush gap-2">
                <?php while ($notif = mysqli_fetch_assoc($result)): ?>
                    <div class="list-group-item border-0 rounded-3 p-3 bg-body-tertiary d-flex align-items-start gap-3">
                        <div class="stat-icon" style="width: 40px; height: 40px; background-color: var(--accent-gold-light); color: var(--accent-gold); flex-shrink: 0;">
                            <i class="fa-solid fa-circle-info"></i>
                        </div>
                        <div class="flex-grow-1">
                            <p class="mb-1 text-primary fw-medium small"><?php echo htmlspecialchars($notif['message']); ?></p>
                            <span class="small text-muted" style="font-size: 0.75rem;">
                                <i class="fa-solid fa-clock me-1"></i><?php echo date('M d, Y h:i A', strtotime($notif['created_at'])); ?>
                            </span>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5 text-muted">
                <i class="fa-solid fa-bell-slash fs-1 mb-2 opacity-50"></i>
                <p class="mb-0">No notifications available at this time.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include("includes/footer.php"); ?>