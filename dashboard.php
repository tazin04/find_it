<?php
// dashboard.php - Student Dashboard
$page_title = "Student Dashboard - FindIt";
include("includes/db.php");
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Strict Access Control
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student' || !isset($_SESSION['user_id'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
        exit();
    }
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Real metrics calculations for student
$my_lost_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM items WHERE user_id='$user_id' AND report_type='Lost'"));
$my_found_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM items WHERE user_id='$user_id' AND report_type='Found'"));
$my_recovered_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM items WHERE user_id='$user_id' AND status='Recovered'"));
$unread_notif_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM notifications WHERE user_id='$user_id' AND is_read=0"));

// Fetch recent lost & found feed (latest 5)
$recent_items = mysqli_query($conn, "SELECT items.*, users.fullname FROM items JOIN users ON items.user_id=users.id ORDER BY created_at DESC LIMIT 5");

include("includes/header.php");
?>

<div class="container py-4">
    <!-- Welcome Header Banner -->
    <div class="nude-glass-card mb-4 p-4">
        <div class="row align-items-center gy-3">
            <div class="col-md-8">
                <span class="hero-badge mb-2">
                    <i class="fa-solid fa-user-graduate"></i> Student Account
                </span>
                <h2 class="fw-bold mb-1">
                    Welcome back, <?php echo htmlspecialchars($_SESSION['fullname']); ?>!
                </h2>
                <p class="text-secondary small mb-0">
                    Report missing items, submit found items, or track your verification claim status.
                </p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="report_lost.php" class="btn btn-nude me-2 mb-2 mb-sm-0">
                    <i class="fa-solid fa-plus-circle me-1"></i> Report Lost
                </a>
                <a href="report_found.php" class="btn btn-nude-gold mb-2 mb-sm-0">
                    <i class="fa-solid fa-hand-holding-heart me-1"></i> Report Found
                </a>
            </div>
        </div>
    </div>

    <!-- Visual Color-Coded Status Line Progress Bar -->
    <?php include("includes/status_bar.php"); ?>

    <!-- Metrics Cards Grid -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon" style="background-color: rgba(192, 86, 75, 0.12); color: var(--status-lost);">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                <div>
                    <div class="stat-number"><?php echo $my_lost_count; ?></div>
                    <div class="stat-label">My Lost Reports</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon" style="background-color: rgba(74, 124, 89, 0.12); color: var(--status-found);">
                    <i class="fa-solid fa-box-open"></i>
                </div>
                <div>
                    <div class="stat-number"><?php echo $my_found_count; ?></div>
                    <div class="stat-label">My Found Items</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon" style="background-color: rgba(140, 109, 88, 0.12); color: var(--status-recovered);">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                    <div class="stat-number"><?php echo $my_recovered_count; ?></div>
                    <div class="stat-label">Items Recovered</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon" style="background-color: rgba(212, 140, 70, 0.12); color: var(--status-pending);">
                    <i class="fa-solid fa-bell"></i>
                </div>
                <div>
                    <div class="stat-number"><?php echo $unread_notif_count; ?></div>
                    <div class="stat-label">Unread Alerts</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dashboard Quick Actions & Recent Notice Board -->
    <div class="row g-4">
        <!-- Quick Action Navigation Column -->
        <div class="col-lg-4">
            <div class="nude-card p-4 h-100">
                <h5 class="fw-bold mb-3"><i class="fa-solid fa-compass me-2 text-warning"></i> Dashboard Menu</h5>
                <div class="list-group list-group-flush gap-2">
                    <a href="report_lost.php" class="list-group-item list-group-item-action border-0 rounded-3 p-3 bg-body-tertiary d-flex align-items-center">
                        <i class="fa-solid fa-bullhorn text-danger fs-5 me-3"></i>
                        <div>
                            <div class="fw-semibold">Report Lost Item</div>
                            <div class="small text-muted">Post missing belongings</div>
                        </div>
                    </a>

                    <a href="report_found.php" class="list-group-item list-group-item-action border-0 rounded-3 p-3 bg-body-tertiary d-flex align-items-center">
                        <i class="fa-solid fa-hand-holding-heart text-success fs-5 me-3"></i>
                        <div>
                            <div class="fw-semibold">Report Found Item</div>
                            <div class="small text-muted">Turn in items found on campus</div>
                        </div>
                    </a>

                    <a href="search.php" class="list-group-item list-group-item-action border-0 rounded-3 p-3 bg-body-tertiary d-flex align-items-center">
                        <i class="fa-solid fa-magnifying-glass text-primary fs-5 me-3"></i>
                        <div>
                            <div class="fw-semibold">Search Notice Board</div>
                            <div class="small text-muted">Separated Lost vs Found galleries</div>
                        </div>
                    </a>

                    <a href="chat.php" class="list-group-item list-group-item-action border-0 rounded-3 p-3 bg-body-tertiary d-flex align-items-center">
                        <i class="fa-solid fa-comments text-warning fs-5 me-3"></i>
                        <div>
                            <div class="fw-semibold">Admin Inquiry Chat</div>
                            <div class="small text-muted">Direct messaging with Moderators</div>
                        </div>
                    </a>

                    <a href="my_reports.php" class="list-group-item list-group-item-action border-0 rounded-3 p-3 bg-body-tertiary d-flex align-items-center">
                        <i class="fa-solid fa-folder-open text-info fs-5 me-3"></i>
                        <div>
                            <div class="fw-semibold">My Submissions</div>
                            <div class="small text-muted">Track your submitted notices</div>
                        </div>
                    </a>

                    <a href="profile.php" class="list-group-item list-group-item-action border-0 rounded-3 p-3 bg-body-tertiary d-flex align-items-center">
                        <i class="fa-solid fa-user-gear text-secondary fs-5 me-3"></i>
                        <div>
                            <div class="fw-semibold">Edit Profile</div>
                            <div class="small text-muted">Update details & password</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Campus Notice Board Column -->
        <div class="col-lg-8">
            <div class="nude-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="fw-bold mb-0"><i class="fa-solid fa-clock-rotate-left me-2 text-warning"></i> Recent Campus Listings</h5>
                    <a href="search.php" class="small text-decoration-none fw-semibold" style="color: var(--accent-nude);">View All Listings &rarr;</a>
                </div>

                <?php if ($recent_items && mysqli_num_rows($recent_items) > 0): ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Category</th>
                                    <th>Type</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($item = mysqli_fetch_assoc($recent_items)): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <?php if (!empty($item['image'])): ?>
                                                    <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" width="42" height="42" class="rounded-2 object-fit-cover">
                                                <?php else: ?>
                                                    <div class="rounded-2 bg-body-tertiary d-flex align-items-center justify-content-center text-muted" style="width: 42px; height: 42px;">
                                                        <i class="fa-solid fa-image"></i>
                                                    </div>
                                                <?php endif; ?>
                                                <div class="fw-semibold small"><?php echo htmlspecialchars($item['item_name']); ?></div>
                                            </div>
                                        </td>
                                        <td class="small text-secondary"><?php echo htmlspecialchars($item['category']); ?></td>
                                        <td>
                                            <?php if ($item['report_type'] === 'Lost'): ?>
                                                <span class="badge badge-lost">Lost</span>
                                            <?php else: ?>
                                                <span class="badge badge-found">Found</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="small text-secondary"><?php echo htmlspecialchars($item['location']); ?></td>
                                        <td>
                                            <?php
                                            if ($item['status'] === 'Lost') echo '<span class="badge badge-lost">Lost</span>';
                                            elseif ($item['status'] === 'Found') echo '<span class="badge badge-found">Found</span>';
                                            elseif ($item['status'] === 'Recovered') echo '<span class="badge badge-recovered">Recovered</span>';
                                            else echo '<span class="badge badge-pending">Pending</span>';
                                            ?>
                                        </td>
                                        <td>
                                            <a href="item_details.php?id=<?php echo $item['id']; ?>" class="btn btn-nude-outline btn-sm py-1 px-2" style="font-size: 0.8rem;">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 text-muted">
                        <i class="fa-solid fa-box-open fs-1 mb-2 opacity-50"></i>
                        <p class="mb-0">No active lost or found reports yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>