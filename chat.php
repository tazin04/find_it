<?php
// chat.php - Student Chat & Messages Console with Admin
$page_title = "Admin Chat & Inquiries - FindIt";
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
$error_msg = "";
$success_msg = "";

$item_id = isset($_GET['item_id']) ? intval($_GET['item_id']) : 0;

// Fetch all item threads involving this student
$threads_query = "SELECT DISTINCT items.id, items.item_name, items.category, items.report_type 
                  FROM items 
                  JOIN inquiries ON items.id = inquiries.item_id 
                  WHERE items.user_id = '$user_id' OR inquiries.receiver_id = '$user_id' OR inquiries.sender_id = '$user_id'
                  ORDER BY items.created_at DESC";
$threads_res = mysqli_query($conn, $threads_query);

if ($item_id === 0 && $threads_res && mysqli_num_rows($threads_res) > 0) {
    $first_thread = mysqli_fetch_assoc($threads_res);
    $item_id = $first_thread['id'];
    // Reset result pointer
    mysqli_data_seek($threads_res, 0);
}

// Handle Student Reply to Admin
if (isset($_POST['send_reply']) && $item_id > 0) {
    $reply_text = trim($_POST['message']);
    if (empty($reply_text)) {
        $error_msg = "Please type a message before sending.";
    } else {
        $reply_safe = mysqli_real_escape_string($conn, $reply_text);
        $insert_reply = "INSERT INTO inquiries (item_id, sender_id, sender_role, receiver_id, message) 
                        VALUES ('$item_id', '$user_id', 'student', 1, '$reply_safe')";
        
        if (mysqli_query($conn, $insert_reply)) {
            $success_msg = "Message sent to Admin!";
            
            // Alert Admin
            $admin_alert = mysqli_real_escape_string($conn, "Message from student " . $_SESSION['fullname'] . " on item #$item_id");
            mysqli_query($conn, "INSERT INTO admin_notifications (message, item_id) VALUES ('$admin_alert', '$item_id')");
        } else {
            $error_msg = "Error sending message: " . mysqli_error($conn);
        }
    }
}

// Fetch active thread messages
$active_item = null;
$messages = null;
if ($item_id > 0) {
    $item_res = mysqli_query($conn, "SELECT * FROM items WHERE id='$item_id'");
    $active_item = mysqli_fetch_assoc($item_res);
    $messages = mysqli_query($conn, "SELECT * FROM inquiries WHERE item_id='$item_id' ORDER BY created_at ASC");
}

include("includes/header.php");
?>

<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fw-bold mb-1"><i class="fa-solid fa-comments text-warning me-2"></i> Admin Chat & Inquiries</h2>
            <p class="text-secondary small mb-0">Communicate directly with campus moderators regarding your items</p>
        </div>
        <a href="dashboard.php" class="btn btn-nude-outline btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Dashboard
        </a>
    </div>

    <?php if (!empty($error_msg)): ?>
        <div class="alert alert-danger py-2 small mb-3">
            <i class="fa-solid fa-circle-exclamation me-2"></i><?php echo htmlspecialchars($error_msg); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success_msg)): ?>
        <div class="alert alert-success py-2 small mb-3">
            <i class="fa-solid fa-circle-check me-2"></i><?php echo htmlspecialchars($success_msg); ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Thread Conversations List Column -->
        <div class="col-lg-4">
            <div class="nude-card p-3 h-100">
                <h6 class="fw-bold mb-3 px-2"><i class="fa-solid fa-list me-2 text-warning"></i> Your Item Conversations</h6>
                
                <?php if ($threads_res && mysqli_num_rows($threads_res) > 0): ?>
                    <div class="list-group list-group-flush gap-2">
                        <?php while ($t = mysqli_fetch_assoc($threads_res)): ?>
                            <a href="chat.php?item_id=<?php echo $t['id']; ?>" class="list-group-item list-group-item-action border-0 rounded-3 p-3 <?php echo ($t['id'] == $item_id) ? 'bg-accent-soft fw-bold' : 'bg-body-tertiary'; ?>">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="small fw-bold text-primary"><?php echo htmlspecialchars($t['item_name']); ?></div>
                                    <span class="badge <?php echo ($t['report_type'] === 'Lost') ? 'badge-lost' : 'badge-found'; ?>" style="font-size: 0.7rem;">
                                        <?php echo $t['report_type']; ?>
                                    </span>
                                </div>
                                <div class="small text-muted" style="font-size: 0.75rem;">Category: <?php echo htmlspecialchars($t['category']); ?></div>
                            </a>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4 text-muted small">
                        <i class="fa-solid fa-comments-slash fs-2 mb-2 opacity-50"></i>
                        <p>No chat inquiries opened yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Chat Conversation Area -->
        <div class="col-lg-8">
            <div class="nude-glass-card p-4 h-100 d-flex flex-column">
                <?php if ($active_item): ?>
                    <div class="pb-3 border-bottom mb-3 d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="fw-bold mb-0"><?php echo htmlspecialchars($active_item['item_name']); ?></h5>
                            <span class="small text-muted"><i class="fa-solid fa-location-dot me-1"></i><?php echo htmlspecialchars($active_item['location']); ?></span>
                        </div>
                        <a href="item_details.php?id=<?php echo $active_item['id']; ?>" class="btn btn-nude-outline btn-sm">View Item</a>
                    </div>

                    <div class="flex-grow-1 overflow-auto mb-3 p-3 rounded-3 bg-body-tertiary border" style="max-height: 380px; min-height: 240px;">
                        <?php if ($messages && mysqli_num_rows($messages) > 0): ?>
                            <?php while ($m = mysqli_fetch_assoc($messages)): ?>
                                <div class="mb-3 d-flex flex-column <?php echo ($m['sender_role'] === 'student') ? 'align-items-end' : 'align-items-start'; ?>">
                                    <div class="p-3 rounded-3 shadow-sm" style="max-width: 80%; background-color: <?php echo ($m['sender_role'] === 'student') ? 'var(--accent-nude-light)' : 'var(--bg-card)'; ?>; border: 1px solid var(--border-color);">
                                        <div class="fw-bold small mb-1" style="color: <?php echo ($m['sender_role'] === 'student') ? 'var(--accent-nude)' : 'var(--accent-gold)'; ?>;">
                                            <?php echo ($m['sender_role'] === 'student') ? 'You (Student)' : 'Campus Admin Moderator'; ?>
                                        </div>
                                        <div class="small text-primary mb-1"><?php echo nl2br(htmlspecialchars($m['message'])); ?></div>
                                        <div class="text-end text-muted" style="font-size: 0.7rem;"><?php echo date('M d, h:i A', strtotime($m['created_at'])); ?></div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="text-center py-5 text-muted">
                                <i class="fa-solid fa-comments fs-1 opacity-50 mb-2"></i>
                                <p class="mb-0">No messages in this chat yet. Type a message below to reach out to the Admin.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <form method="POST">
                        <div class="input-group">
                            <textarea name="message" class="form-control" rows="2" placeholder="Type your message to Admin..." required></textarea>
                            <button type="submit" name="send_reply" class="btn btn-nude px-4">
                                <i class="fa-solid fa-paper-plane me-1"></i> Send Reply
                            </button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="text-center py-5 my-auto text-muted">
                        <i class="fa-solid fa-comments fs-1 opacity-50 mb-2"></i>
                        <h5>Select an Item Conversation</h5>
                        <p class="small">Choose an item from the left menu to view and send messages.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>
