<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();

$conn = getDB();

// Mark as read
if(isset($_GET['mark_read']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $conn->query("UPDATE contact_messages SET is_read = TRUE WHERE id = $id");
    echo "<script>alert('Message marked as read!');</script>";
}

// Delete message
if(isset($_GET['delete']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $conn->query("DELETE FROM contact_messages WHERE id = $id");
    echo "<script>alert('Message deleted!');</script>";
}

// Get all messages
$result = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
$messages = [];
while($row = $result->fetch_assoc()) {
    $messages[] = $row;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Messages - Nigat Tech</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f7fb; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { background: white; padding: 20px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header h1 { color: #2563eb; margin-bottom: 10px; }
        .messages-table { width: 100%; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .messages-table th, .messages-table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        .messages-table th { background: #f8fafc; font-weight: 600; }
        .unread { background: #eff6ff; font-weight: 600; }
        .read { background: white; }
        .btn { padding: 8px 15px; background: #2563eb; color: white; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-sm { padding: 5px 10px; font-size: 0.85rem; }
        .btn-success { background: #10b981; }
        .btn-danger { background: #ef4444; }
        .btn-secondary { background: #7c3aed; }
        .message-details { display: none; background: #f8fafc; padding: 20px; margin: 10px 0; border-radius: 5px; }
        .back-link { display: inline-block; margin-top: 20px; color: #666; text-decoration: none; }
        .status-badge { padding: 3px 10px; border-radius: 20px; font-size: 0.85rem; }
        .unread-badge { background: #dbeafe; color: #1e40af; }
        .read-badge { background: #d1fae5; color: #065f46; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-envelope"></i> Manage Contact Messages</h1>
            <p>Welcome, <?php echo $_SESSION['admin_name']; ?>! | <a href="dashboard.php">Dashboard</a> | <a href="logout.php">Logout</a></p>
        </div>
        
        <div style="margin-bottom: 20px;">
            <a href="dashboard.php" class="btn">Back to Dashboard</a>
            <span style="margin-left: 20px; color: #666;">
                <i class="fas fa-info-circle"></i> Total Messages: <?php echo count($messages); ?>
            </span>
        </div>
        
        <?php if(!empty($messages)): ?>
            <table class="messages-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($messages as $message): ?>
                        <tr class="<?php echo $message['is_read'] ? 'read' : 'unread'; ?>">
                            <td>#<?php echo $message['id']; ?></td>
                            <td><?php echo htmlspecialchars($message['name']); ?></td>
                            <td><?php echo htmlspecialchars($message['email']); ?></td>
                            <td><?php echo htmlspecialchars(substr($message['subject'], 0, 30)) . '...'; ?></td>
                            <td><?php echo date('M d, Y', strtotime($message['created_at'])); ?></td>
                            <td>
                                <span class="status-badge <?php echo $message['is_read'] ? 'read-badge' : 'unread-badge'; ?>">
                                    <?php echo $message['is_read'] ? 'Read' : 'Unread'; ?>
                                </span>
                            </td>
                            <td>
                                <a href="javascript:void(0)" onclick="showMessage(<?php echo $message['id']; ?>)" class="btn btn-sm">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <?php if(!$message['is_read']): ?>
                                    <a href="?mark_read=1&id=<?php echo $message['id']; ?>" class="btn btn-success btn-sm">
                                        <i class="fas fa-check"></i> Mark Read
                                    </a>
                                <?php endif; ?>
                                <a href="?delete=1&id=<?php echo $message['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this message?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <!-- Message Details (Hidden by default) -->
                        <tr id="message-<?php echo $message['id']; ?>" style="display: none;">
                            <td colspan="7">
                                <div style="background: #f8fafc; padding: 20px; border-radius: 5px;">
                                    <h4>Message Details - <?php echo htmlspecialchars($message['subject']); ?></h4>
                                    <p><strong>From:</strong> <?php echo htmlspecialchars($message['name']); ?> (<?php echo htmlspecialchars($message['email']); ?>)</p>
                                    <p><strong>Date:</strong> <?php echo date('F j, Y g:i A', strtotime($message['created_at'])); ?></p>
                                    <p><strong>Message:</strong></p>
                                    <div style="background: white; padding: 15px; border-radius: 5px; margin-top: 10px;">
                                        <?php echo nl2br(htmlspecialchars($message['message'])); ?>
                                    </div>
                                    <div style="margin-top: 15px;">
                                        <a href="mailto:<?php echo htmlspecialchars($message['email']); ?>" class="btn btn-sm">
                                            <i class="fas fa-reply"></i> Reply
                                        </a>
                                        <button onclick="hideMessage(<?php echo $message['id']; ?>)" class="btn btn-secondary btn-sm">
                                            <i class="fas fa-times"></i> Close
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="text-align: center; padding: 40px; background: white; border-radius: 10px; margin-top: 20px;">
                <i class="fas fa-envelope" style="font-size: 3rem; color: #666; margin-bottom: 20px;"></i>
                <h3>No messages yet</h3>
                <p>Customer messages from the contact form will appear here.</p>
            </div>
        <?php endif; ?>
        
        <a href="<?php echo SITE_URL; ?>pages/contact.php" target="_blank" class="back-link">
            <i class="fas fa-external-link-alt"></i> View Contact Page
        </a>
    </div>
    
    <script>
    function showMessage(id) {
        // Hide all other message details
        document.querySelectorAll('[id^="message-"]').forEach(el => {
            el.style.display = 'none';
        });
        // Show selected message
        document.getElementById('message-' + id).style.display = 'table-row';
    }
    
    function hideMessage(id) {
        document.getElementById('message-' + id).style.display = 'none';
    }
    
    // Auto-refresh every 30 seconds to check for new messages
    setTimeout(function() {
        window.location.reload();
    }, 30000);
    </script>
</body>
</html>