<?php
// search.php - Search and Separated Lost & Found Notice Boards
$page_title = "Search Lost & Found - FindIt";
include("includes/db.php");
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$category = isset($_GET['cat']) ? trim($_GET['cat']) : '';
$tab = isset($_GET['tab']) ? trim($_GET['tab']) : 'lost'; // default tab: lost

// Build query depending on tab (Lost vs Found vs Recovered)
$where_clauses = [];

if ($tab === 'found') {
    $where_clauses[] = "report_type = 'Found' AND status != 'Recovered'";
} elseif ($tab === 'recovered') {
    $where_clauses[] = "status = 'Recovered'";
} else {
    // Default tab: Lost
    $tab = 'lost';
    $where_clauses[] = "report_type = 'Lost' AND status != 'Recovered'";
}

if (!empty($search)) {
    $search_safe = mysqli_real_escape_string($conn, $search);
    $where_clauses[] = "(item_name LIKE '%$search_safe%' OR description LIKE '%$search_safe%' OR location LIKE '%$search_safe%')";
}

if (!empty($category) && $category !== 'All') {
    $cat_safe = mysqli_real_escape_string($conn, $category);
    $where_clauses[] = "category = '$cat_safe'";
}

$where_sql = !empty($where_clauses) ? "WHERE " . implode(" AND ", $where_clauses) : "";

$query = "SELECT items.*, users.fullname FROM items JOIN users ON items.user_id=users.id $where_sql ORDER BY report_date DESC";
$result = mysqli_query($conn, $query);

include("includes/header.php");
?>

<div class="container py-4">
    <!-- Header Section -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1"><i class="fa-solid fa-magnifying-glass text-warning me-2"></i> Campus Notice Board</h2>
            <p class="text-secondary small mb-0">Separated Lost and Found Notice Board galleries</p>
        </div>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'student'): ?>
            <div class="d-flex gap-2">
                <a href="report_lost.php" class="btn btn-nude btn-sm"><i class="fa-solid fa-plus me-1"></i> Report Lost</a>
                <a href="report_found.php" class="btn btn-nude-gold btn-sm"><i class="fa-solid fa-hand-holding-heart me-1"></i> Report Found</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Include Visual Color-Coded Line Metrics Progress Bar -->
    <?php include("includes/status_bar.php"); ?>

    <!-- Separated Section Tabs (Lost vs Found vs Recovered) -->
    <div class="d-flex gap-2 mb-4 border-bottom pb-3 flex-wrap">
        <a href="search.php?tab=lost&q=<?php echo urlencode($search); ?>&cat=<?php echo urlencode($category); ?>" class="btn <?php echo ($tab === 'lost') ? 'btn-nude fw-bold' : 'btn-nude-outline'; ?> px-4">
            <i class="fa-solid fa-circle-exclamation text-danger me-1"></i> 🔴 Lost Items Board
        </a>
        <a href="search.php?tab=found&q=<?php echo urlencode($search); ?>&cat=<?php echo urlencode($category); ?>" class="btn <?php echo ($tab === 'found') ? 'btn-nude-gold fw-bold' : 'btn-nude-outline'; ?> px-4">
            <i class="fa-solid fa-hand-holding-heart text-success me-1"></i> 🟢 Found Items Board
        </a>
        <a href="search.php?tab=recovered&q=<?php echo urlencode($search); ?>&cat=<?php echo urlencode($category); ?>" class="btn <?php echo ($tab === 'recovered') ? 'btn-nude-outline border-warning fw-bold' : 'btn-nude-outline'; ?> px-4">
            <i class="fa-solid fa-circle-check text-warning me-1"></i> 🟡 Recovered Items Archive
        </a>
    </div>

    <!-- Search & Filter Controls -->
    <div class="nude-card p-3 mb-4">
        <form method="GET" action="search.php" class="row g-3">
            <input type="hidden" name="tab" value="<?php echo htmlspecialchars($tab); ?>">
            <div class="col-md-7">
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="fa-solid fa-search"></i></span>
                    <input type="text" name="q" class="form-control border-start-0 ps-0" placeholder="Search item name, location, brand..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
            </div>

            <div class="col-md-3">
                <select name="cat" class="form-select">
                    <option value="All">All Categories</option>
                    <option value="ID Card" <?php if ($category === 'ID Card') echo 'selected'; ?>>ID Card</option>
                    <option value="Wallet" <?php if ($category === 'Wallet') echo 'selected'; ?>>Wallet / Purse</option>
                    <option value="Phone" <?php if ($category === 'Phone') echo 'selected'; ?>>Mobile Phone</option>
                    <option value="Keys" <?php if ($category === 'Keys') echo 'selected'; ?>>Keys</option>
                    <option value="Laptop" <?php if ($category === 'Laptop') echo 'selected'; ?>>Laptop / Tablet</option>
                    <option value="Bag" <?php if ($category === 'Bag') echo 'selected'; ?>>Bag / Backpack</option>
                    <option value="Books" <?php if ($category === 'Books') echo 'selected'; ?>>Books / Notes</option>
                    <option value="Jewellery" <?php if ($category === 'Jewellery') echo 'selected'; ?>>Jewellery / Watch</option>
                    <option value="Clothing" <?php if ($category === 'Clothing') echo 'selected'; ?>>Clothing / Jacket</option>
                    <option value="Other" <?php if ($category === 'Other') echo 'selected'; ?>>Other</option>
                </select>
            </div>

            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-nude">
                    <i class="fa-solid fa-filter me-1"></i> Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Results Cards Grid -->
    <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <div class="row g-4">
            <?php while ($item = mysqli_fetch_assoc($result)): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="nude-card h-100 d-flex flex-column">
                        <div class="position-relative bg-body-tertiary text-center p-3" style="min-height: 180px; display: flex; align-items: center; justify-content: center;">
                            <?php if (!empty($item['image'])): ?>
                                <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" class="img-fluid rounded-3 object-fit-cover" style="max-height: 170px; width: 100%;">
                            <?php else: ?>
                                <div class="text-muted text-center py-4">
                                    <i class="fa-solid fa-image fs-1 opacity-25 mb-2"></i>
                                    <div class="small">No Photo Uploaded</div>
                                </div>
                            <?php endif; ?>

                            <div class="position-absolute top-0 end-0 m-3">
                                <?php if ($item['report_type'] === 'Lost'): ?>
                                    <span class="badge badge-lost shadow-sm">Lost</span>
                                <?php else: ?>
                                    <span class="badge badge-found shadow-sm">Found</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="badge bg-body-secondary text-secondary font-monospace" style="font-size: 0.75rem;">
                                    <?php echo htmlspecialchars($item['category']); ?>
                                </span>
                                <span class="small text-muted">
                                    <i class="fa-solid fa-calendar me-1 opacity-50"></i><?php echo date('M d, Y', strtotime($item['report_date'])); ?>
                                </span>
                            </div>

                            <h5 class="fw-bold mb-2"><?php echo htmlspecialchars($item['item_name']); ?></h5>
                            
                            <p class="text-secondary small mb-3 text-truncate-2" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                <?php echo htmlspecialchars($item['description']); ?>
                            </p>

                            <div class="mt-auto pt-3 border-top d-flex align-items-center justify-content-between">
                                <div class="small text-muted text-truncate me-2">
                                    <i class="fa-solid fa-location-dot me-1 text-danger"></i><?php echo htmlspecialchars($item['location']); ?>
                                </div>
                                <a href="item_details.php?id=<?php echo $item['id']; ?>" class="btn btn-nude-outline btn-sm py-1 px-3">
                                    Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="nude-card text-center py-5">
            <i class="fa-solid fa-folder-open fs-1 text-muted opacity-50 mb-3"></i>
            <h5 class="fw-bold">No Items Found in this Section</h5>
            <p class="text-secondary small mb-3">There are currently no items listed under <strong><?php echo ucfirst($tab); ?> Items</strong> matching your search filter.</p>
            <a href="search.php?tab=<?php echo $tab; ?>" class="btn btn-nude-outline btn-sm">Reset Search Filters</a>
        </div>
    <?php endif; ?>
</div>

<?php include("includes/footer.php"); ?>