<?php
/**
 * ADMIN MESSAGES
 * View and manage contact form submissions
 */
$adminPageTitle = 'Messages';
require_once __DIR__ . '/includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle Mark as Read
if ($action === 'read' && $id > 0) {
    $stmt = $conn->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    redirect(BASE_URL . '/admin/messages.php?action=view&id=' . $id);
}

// Handle Delete
if ($action === 'delete' && $id > 0) {
    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        setFlash('success', 'Message deleted successfully.');
    } else {
        setFlash('error', 'Failed to delete message.');
    }
    $stmt->close();
    redirect(BASE_URL . '/admin/messages.php');
}

// View single message
if ($action === 'view' && $id > 0) {
    $stmt = $conn->prepare("SELECT * FROM contact_messages WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $message = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    if (!$message) redirect(BASE_URL . '/admin/messages.php');
    
    // Mark as read
    if (!$message['is_read']) {
        $updateStmt = $conn->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?");
        $updateStmt->bind_param("i", $id);
        $updateStmt->execute();
        $updateStmt->close();
    }
}

$messages = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
$unreadCount = $conn->query("SELECT COUNT(*) as total FROM contact_messages WHERE is_read = 0")->fetch_assoc()['total'];
?>

<?php if ($action === 'view' && isset($message)): ?>
<!-- View Single Message -->
<div class="admin-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Message Details</h5>
        <a href="<?php echo BASE_URL; ?>/admin/messages.php" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Messages
        </a>
    </div>
    
    <div class="row g-4">
        <div class="col-md-8">
            <div class="p-4 bg-light rounded mb-3">
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>From:</strong></div>
                    <div class="col-sm-9"><?php echo htmlspecialchars($message['name']); ?></div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Email:</strong></div>
                    <div class="col-sm-9"><a href="mailto:<?php echo htmlspecialchars($message['email']); ?>"><?php echo htmlspecialchars($message['email']); ?></a></div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Phone:</strong></div>
                    <div class="col-sm-9"><?php echo htmlspecialchars($message['phone'] ?: 'Not provided'); ?></div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Subject:</strong></div>
                    <div class="col-sm-9"><?php echo htmlspecialchars($message['subject']); ?></div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Date:</strong></div>
                    <div class="col-sm-9"><?php echo date('M d, Y h:i A', strtotime($message['created_at'])); ?></div>
                </div>
            </div>
            
            <div class="p-4 border rounded">
                <h6 class="fw-bold mb-3">Message</h6>
                <p class="mb-0"><?php echo nl2br(htmlspecialchars($message['message'])); ?></p>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="p-3 bg-light rounded mb-3">
                <h6 class="fw-bold mb-3">Quick Actions</h6>
                <a href="mailto:<?php echo htmlspecialchars($message['email']); ?>?subject=Re: <?php echo urlencode($message['subject']); ?>" class="btn btn-primary w-100 mb-2">
                    <i class="bi bi-reply me-2"></i> Reply via Email
                </a>
                <?php if ($message['phone']): ?>
                    <a href="tel:<?php echo htmlspecialchars($message['phone']); ?>" class="btn btn-success w-100 mb-2">
                        <i class="bi bi-telephone me-2"></i> Call Customer
                    </a>
                <?php endif; ?>
                <a href="<?php echo BASE_URL; ?>/admin/messages.php?action=delete&id=<?php echo $message['id']; ?>" class="btn btn-outline-danger w-100 btn-delete">
                    <i class="bi bi-trash me-2"></i> Delete Message
                </a>
            </div>
        </div>
    </div>
</div>

<?php else: ?>
<!-- Messages List -->
<div class="admin-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Contact Messages (<?php echo $messages->num_rows; ?>)
            <?php if ($unreadCount > 0): ?>
                <span class="badge bg-danger ms-2"><?php echo $unreadCount; ?> unread</span>
            <?php endif; ?>
        </h5>
    </div>
    
    <?php if ($messages->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover admin-table">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($msg = $messages->fetch_assoc()): ?>
                    <tr class="<?php echo !$msg['is_read'] ? 'table-warning' : ''; ?>">
                        <td>
                            <?php if ($msg['is_read']): ?>
                                <i class="bi bi-envelope-open text-success"></i>
                            <?php else: ?>
                                <i class="bi bi-envelope-fill text-danger"></i>
                            <?php endif; ?>
                        </td>
                        <td><strong><?php echo htmlspecialchars($msg['name']); ?></strong></td>
                        <td><small><?php echo htmlspecialchars($msg['email']); ?></small></td>
                        <td><?php echo htmlspecialchars(truncate($msg['subject'], 40)); ?></td>
                        <td><small><?php echo date('M d, Y', strtotime($msg['created_at'])); ?></small></td>
                        <td>
                            <a href="<?php echo BASE_URL; ?>/admin/messages.php?action=view&id=<?php echo $msg['id']; ?>" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-eye"></i>
                            </a>
                            <?php if (!$msg['is_read']): ?>
                                <a href="<?php echo BASE_URL; ?>/admin/messages.php?action=read&id=<?php echo $msg['id']; ?>" class="btn btn-sm btn-outline-success me-1">
                                    <i class="bi bi-check"></i>
                                </a>
                            <?php endif; ?>
                            <a href="<?php echo BASE_URL; ?>/admin/messages.php?action=delete&id=<?php echo $msg['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-envelope"></i>
            <h5>No Messages Yet</h5>
            <p>When customers submit the contact form, messages will appear here.</p>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
