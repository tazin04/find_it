<?php
// my_reports.php - Student's Personal Reports & Claims Management
$page_title = "My Reports - FindIt";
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
$msg = "";

// Handle Delete Request
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $del_id = intval($_GET['id']);
    $del_sql = "DELETE FROM items WHERE id='$del_id' AND user_id='$user_id'";
    if (mysqli_query($conn, $del_sql)) {
        $msg = "Report deleted successfully.";
    }
}

// Fetch user's reports
$query = "SELECT * FROM items WHERE user_id='$user_id' ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

include("includes/header.php");
?>

<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fw-bold mb-1"><i class="fa-solid fa-folder-open text-warning me-2"></i> My Submissions & Reports</h2>
            <p class="text-secondary small mb-0">Track your submitted notices and communicate with Admin (Status updates are verified & managed by Admin)</p>
        </div>
        <a href="dashboard.php" class="btn btn-nude-outline btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Dashboard
        </a>
    </div>

    <?php if (!empty($msg)): ?>
        <div class="alert alert-info py-2 small mb-3">
            <i class="fa-solid fa-circle-info me-2"></i><?php echo htmlspecialchars($msg); ?>
        </div>
    <?php endif; ?>

    <div class="nude-table-card">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Item Name</th>
                        <th>Category</th>
                        <th>Type</th>
                        <th>Official Status (Admin Managed)</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($row['image'])): ?>
                                        <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" width="48" height="48" class="rounded-3 object-fit-cover">
                                    <?php else: ?>
                                        <div class="rounded-3 bg-body-tertiary d-flex align-items-center justify-content-center text-muted" style="width: 48px; height: 48px;">
                                            <i class="fa-solid fa-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo htmlspecialchars($row['item_name']); ?></div>
                                    <div class="small text-muted"><i class="fa-solid fa-location-dot me-1"></i><?php echo htmlspecialchars($row['location']); ?></div>
                                </td>
                                <td class="small text-secondary"><?php echo htmlspecialchars($row['category']); ?></td>
                                <td>
                                    <?php if ($row['report_type'] === 'Lost'): ?>
                                        <span class="badge badge-lost">Lost</span>
                                    <?php else: ?>
                                        <span class="badge badge-found">Found</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    if ($row['status'] === 'Lost') echo '<span class="badge badge-lost">Lost</span>';
                                    elseif ($row['status'] === 'Found') echo '<span class="badge badge-found">Found</span>';
                                    elseif ($row['status'] === 'Recovered') echo '<span class="badge badge-recovered">Recovered (Returned)</span>';
                                    else echo '<span class="badge badge-pending">Pending Verification</span>';
                                    ?>
                                </td>
                                <td class="small text-muted"><?php echo date('M d, Y', strtotime($row['report_date'])); ?></td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="item_details.php?id=<?php echo $row['id']; ?>" class="btn btn-nude-outline" title="View Details">
                                            <i class="fa-solid fa-eye"></i> View
                                        </a>
                                        <a href="chat.php?item_id=<?php echo $row['id']; ?>" class="btn btn-nude-gold" title="Chat with Admin">
                                            <i class="fa-solid fa-comments me-1"></i> Chat Admin
                                        </a>
                                        <a href="my_reports.php?action=delete&id=<?php echo $row['id']; ?>" class="btn btn-outline-danger" onclick="return confirm('Are you sure you want to delete this report?')" title="Delete Report">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-folder-open fs-1 mb-2 opacity-50"></i>
                                <p class="mb-0">You have not submitted any lost or found reports yet.</p>
                                <div class="mt-3">
                                    <a href="report_lost.php" class="btn btn-nude btn-sm me-2">Report Lost Item</a>
                                    <a href="report_found.php" class="btn btn-nude-gold btn-sm">Report Found Item</a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>