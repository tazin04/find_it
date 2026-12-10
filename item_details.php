<?php
// item_details.php - Detailed View & Claim Submission System
$page_title = "Item Details - FindIt";
include("includes/db.php");
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: search.php");
    exit();
}

$item_id = intval($_GET['id']);
$item_query = "SELECT items.*, users.fullname FROM items JOIN users ON items.user_id=users.id WHERE items.id='$item_id'";
$item_res = mysqli_query($conn, $item_query);

if (!$item_res || mysqli_num_rows($item_res) === 0) {
    echo "<div class='container py-5 text-center'><h3>Item not found.</h3><a href='search.php' class='btn btn-primary mt-3'>Back to Search</a></div>";
    exit();
}

$item = mysqli_fetch_assoc($item_res);

$error_msg = "";
$success_msg = "";

// Handle Ownership Claim Submission
if (isset($_POST['submit_claim'])) {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
        $error_msg = "You must be logged in as a student to submit a claim.";
    } else {
        $claimant_id = $_SESSION['user_id'];
        $proof_details = trim($_POST['proof_details']);

        if (empty($proof_details)) {
            $error_msg = "Please provide specific verification proof details.";
        } else {
            // Check if claim already submitted by this student
            $check_claim = mysqli_query($conn, "SELECT id FROM claims WHERE item_id='$item_id' AND claimant_id='$claimant_id'");
            if ($check_claim && mysqli_num_rows($check_claim) > 0) {
                $error_msg = "You have already submitted a verification claim for this item.";
            } else {
                $proof_safe = mysqli_real_escape_string($conn, $proof_details);
                $insert_claim = "INSERT INTO claims (item_id, claimant_id, proof_details, status) VALUES ('$item_id', '$claimant_id', '$proof_safe', 'Pending')";
                
                if (mysqli_query($conn, $insert_claim)) {
                    $success_msg = "Your ownership claim has been submitted to the Admin for verification!";
                    
                    // Create notification for student
                    $notif_msg = "Claim submitted for item: '" . mysqli_real_escape_string($conn, $item['item_name']) . "'. Admin will verify your proof details.";
                    mysqli_query($conn, "INSERT INTO notifications (user_id, message) VALUES ('$claimant_id', '$notif_msg')");
                } else {
                    $error_msg = "Error submitting claim: " . mysqli_error($conn);
                }
            }
        }
    }
}

// Check existing claim for logged-in user
$existing_claim = null;
if (isset($_SESSION['user_id'])) {
    $c_uid = $_SESSION['user_id'];
    $cq = mysqli_query($conn, "SELECT * FROM claims WHERE item_id='$item_id' AND claimant_id='$c_uid'");
    if ($cq && mysqli_num_rows($cq) > 0) {
        $existing_claim = mysqli_fetch_assoc($cq);
    }
}

include("includes/header.php");
?>

<div class="container py-4">
    <div class="mb-3">
        <a href="search.php" class="btn btn-nude-outline btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Listings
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

    <div class="nude-glass-card p-4 p-md-5">
        <div class="row gy-4">
            <!-- Image Column -->
            <div class="col-lg-5 text-center">
                <div class="p-3 bg-body-tertiary rounded-3 border d-flex align-items-center justify-content-center" style="min-height: 280px;">
                    <?php if (!empty($item['image'])): ?>
                        <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" class="img-fluid rounded-3 object-fit-contain" style="max-height: 350px; width: 100%;">
                    <?php else: ?>
                        <div class="text-muted py-5">
                            <i class="fa-solid fa-image fs-1 opacity-25 mb-2"></i>
                            <div>No Image Available</div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mt-3 text-start p-3 rounded-3" style="background-color: var(--bg-accent-soft); border: 1px solid var(--border-color);">
                    <div class="d-flex align-items-center mb-1 text-warning fw-bold small">
                        <i class="fa-solid fa-user-shield me-2"></i> Student Privacy Protected
                    </div>
                    <p class="small text-muted mb-0">
                        The reporter's contact details are kept private. Ownership verification is handled securely by Campus Administrators.
                    </p>
                </div>
            </div>

            <!-- Item Information Column -->
            <div class="col-lg-7">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <?php if ($item['report_type'] === 'Lost'): ?>
                        <span class="badge badge-lost">Lost Notice</span>
                    <?php else: ?>
                        <span class="badge badge-found">Found Notice</span>
                    <?php endif; ?>

                    <span class="badge bg-body-secondary text-secondary font-monospace">
                        <?php echo htmlspecialchars($item['category']); ?>
                    </span>
                </div>

                <h2 class="fw-bold mb-3"><?php echo htmlspecialchars($item['item_name']); ?></h2>

                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <div class="p-2 rounded bg-body-tertiary border">
                            <div class="text-muted small" style="font-size: 0.75rem;">LOCATION</div>
                            <div class="fw-semibold small"><i class="fa-solid fa-location-dot me-1 text-danger"></i><?php echo htmlspecialchars($item['location']); ?></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 rounded bg-body-tertiary border">
                            <div class="text-muted small" style="font-size: 0.75rem;">DATE REPORTED</div>
                            <div class="fw-semibold small"><i class="fa-solid fa-calendar me-1 opacity-75"></i><?php echo date('M d, Y', strtotime($item['report_date'])); ?></div>
                        </div>
                    </div>
                </div>

                <h6 class="fw-bold mb-2">Item Description:</h6>
                <p class="text-secondary mb-4" style="line-height: 1.7;">
                    <?php echo nl2br(htmlspecialchars($item['description'])); ?>
                </p>

                <hr class="my-4 opacity-25">

                <!-- Claim Action Block -->
                <?php if ($existing_claim): ?>
                    <div class="p-3 rounded-3 bg-body-tertiary border">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-circle-info text-primary fs-5"></i>
                            <div>
                                <div class="fw-bold small">Verification Claim Submitted</div>
                                <div class="small text-muted">
                                    Current Claim Status: 
                                    <?php
                                    if ($existing_claim['status'] === 'Approved') echo '<span class="badge badge-found">Approved</span>';
                                    elseif ($existing_claim['status'] === 'Rejected') echo '<span class="badge badge-lost">Rejected</span>';
                                    else echo '<span class="badge badge-pending">Pending Review</span>';
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php elseif (isset($_SESSION['user_id']) && $_SESSION['role'] === 'student'): ?>
                    <?php if ($item['user_id'] == $_SESSION['user_id']): ?>
                        <div class="alert alert-info py-2 small mb-0">
                            <i class="fa-solid fa-user me-1"></i> You are the creator of this report.
                        </div>
                    <?php else: ?>
                        <button type="button" class="btn btn-nude-gold btn-lg px-4" data-bs-toggle="modal" data-bs-target="#claimModal">
                            <i class="fa-solid fa-hand-pointer me-2"></i> This Might Be Mine (Claim Item)
                        </button>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="login.php" class="btn btn-nude btn-lg px-4">
                        <i class="fa-solid fa-right-to-bracket me-2"></i> Login to Claim Ownership
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Claim Ownership Modal -->
<div class="modal fade" id="claimModal" tabindex="-1" aria-labelledby="claimModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: var(--radius-md); background: var(--bg-card); color: var(--text-primary);">
            <div class="modal-header border-bottom border-color">
                <h5 class="modal-title fw-bold" id="claimModalLabel">
                    <i class="fa-solid fa-shield-check text-warning me-2"></i> Claim Ownership Verification
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <p class="small text-secondary mb-3">
                        To claim <strong><?php echo htmlspecialchars($item['item_name']); ?></strong>, please provide specific identifying proof that is not mentioned in the public description (e.g., unique marks, serial number, lock code, unique contents).
                    </p>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Proof of Ownership / Specific Details *</label>
                        <textarea name="proof_details" class="form-control" rows="4" placeholder="Enter your verification details..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top border-color">
                    <button type="button" class="btn btn-nude-outline btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="submit_claim" class="btn btn-nude-gold btn-sm">Submit Claim to Admin</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>