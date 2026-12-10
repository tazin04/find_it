<?php
// index.php - Homepage / Landing Page with Two Separate Login Portals
$page_title = "FindIt – Campus Lost & Found System";
include("includes/db.php");
include("includes/header.php");

// Fetch real metrics for hero stats
$lost_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM items WHERE report_type='Lost'"));
$found_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM items WHERE report_type='Found'"));
$recovered_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM items WHERE status='Recovered'"));
?>

<!-- Hero Section -->
<section class="hero-section text-center text-lg-start">
    <div class="container py-4">
        <div class="row align-items-center gy-5">
            <div class="col-lg-7">
                <div class="hero-badge">
                    <i class="fa-solid fa-graduation-cap"></i> Official Campus Notice Board
                </div>
                <h1 class="hero-title">
                    Lost something on campus? <br>
                    <span>FindIt</span> brings it back.
                </h1>
                <p class="hero-desc">
                    A centralized, secure portal for university students to report, search, and recover lost belongings with admin-verified claim protection.
                </p>

                <!-- Two Distinct Portal Action Buttons -->
                <div class="d-flex flex-wrap gap-3 mt-4 justify-content-center justify-content-lg-start">
                    <a href="login.php" class="btn btn-nude btn-lg px-4 py-3 shadow-sm">
                        <i class="fa-solid fa-user-graduate fs-5 me-2"></i>
                        <div>
                            <div class="text-start fs-6 fw-bold">Student Portal</div>
                            <div class="text-start opacity-75 small" style="font-size: 0.75rem;">Login / Register as Student</div>
                        </div>
                    </a>

                    <a href="admin/login.php" class="btn btn-nude-gold btn-lg px-4 py-3 shadow-sm">
                        <i class="fa-solid fa-user-shield fs-5 me-2"></i>
                        <div>
                            <div class="text-start fs-6 fw-bold">Admin Portal</div>
                            <div class="text-start opacity-75 small" style="font-size: 0.75rem;">Staff & Moderator Access</div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="nude-glass-card text-center p-4">
                    <div class="d-flex justify-content-around align-items-center mb-4">
                        <div>
                            <div class="fs-2 fw-bold text-primary"><?php echo $lost_count; ?></div>
                            <div class="small text-muted fw-semibold">Lost Items</div>
                        </div>
                        <div class="vr opacity-25"></div>
                        <div>
                            <div class="fs-2 fw-bold text-success"><?php echo $found_count; ?></div>
                            <div class="small text-muted fw-semibold">Found Items</div>
                        </div>
                        <div class="vr opacity-25"></div>
                        <div>
                            <div class="fs-2 fw-bold text-warning"><?php echo $recovered_count; ?></div>
                            <div class="small text-muted fw-semibold">Recovered</div>
                        </div>
                    </div>

                    <div class="p-3 rounded-3" style="background: var(--bg-accent-soft); border: 1px solid var(--border-color);">
                        <i class="fa-solid fa-shield-halved fs-3 text-warning mb-2"></i>
                        <h6 class="fw-bold mb-1">Privacy Protection Enabled</h6>
                        <p class="small text-muted mb-0">Personal phone numbers & student IDs are hidden to prevent spam and fraud.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Grid Section -->
<section class="py-5">
    <div class="container py-3">
        <div class="text-center max-w-xl mx-auto mb-5">
            <span class="text-uppercase tracking-wider text-warning fw-bold small">Why Choose FindIt</span>
            <h2 class="fw-bold mt-1">Smart Campus Lost & Found</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="nude-card p-4 h-100">
                    <div class="feature-icon-box">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Report Lost Items</h5>
                    <p class="text-secondary small mb-0">
                        Quickly post detailed lost item notices with images, category tags, last seen locations, and dates.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="nude-card p-4 h-100">
                    <div class="feature-icon-box" style="background-color: var(--accent-gold-light); color: var(--accent-gold);">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Report Found Items</h5>
                    <p class="text-secondary small mb-0">
                        Help fellow students by reporting items you found anywhere across campus libraries, labs, or cafeterias.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="nude-card p-4 h-100">
                    <div class="feature-icon-box" style="background-color: rgba(74, 124, 89, 0.12); color: var(--status-found);">
                        <i class="fa-solid fa-shield-check"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Admin Claim Verification</h5>
                    <p class="text-secondary small mb-0">
                        Claims are verified by campus administrators before contact details or items are transferred.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="py-5" style="background: var(--bg-accent-soft); border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color);">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="text-uppercase tracking-wider text-warning fw-bold small">Simple Workflow</span>
            <h2 class="fw-bold mt-1">How FindIt Operates</h2>
        </div>

        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="p-3">
                    <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3 fw-bold text-white shadow-sm" style="width: 50px; height: 50px; background-color: var(--accent-nude);">1</div>
                    <h6 class="fw-bold">Report Item</h6>
                    <p class="text-secondary small">Post lost or found item details with photo proof.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3">
                    <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3 fw-bold text-white shadow-sm" style="width: 50px; height: 50px; background-color: var(--accent-gold);">2</div>
                    <h6 class="fw-bold">Search & Match</h6>
                    <p class="text-secondary small">Owners browse listings or search by category.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3">
                    <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3 fw-bold text-white shadow-sm" style="width: 50px; height: 50px; background-color: var(--status-pending);">3</div>
                    <h6 class="fw-bold">Lodge Claim</h6>
                    <p class="text-secondary small">Submit proof of ownership securely to the admin.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3">
                    <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3 fw-bold text-white shadow-sm" style="width: 50px; height: 50px; background-color: var(--status-found);">4</div>
                    <h6 class="fw-bold">Collect Item</h6>
                    <p class="text-secondary small">Receive verified contact details & collect item.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include("includes/footer.php"); ?>