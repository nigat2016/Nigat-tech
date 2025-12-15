<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();

$conn = getDB();

// Update order status
if(isset($_POST['update_status'])) {
    $orderId = intval($_POST['order_id']);
    $status = sanitize($_POST['status']);
    $conn->query("UPDATE service_orders SET status = '$status' WHERE id = $orderId");
    echo "<script>alert('Order status updated!');</script>";
}

// Get all orders
$result = $conn->query("SELECT * FROM service_orders ORDER BY created_at DESC");
$orders = [];
while($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Nigat Tech</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f7fb; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { background: white; padding: 20px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header h1 { color: #2563eb; margin-bottom: 10px; }
        .orders-table { width: 100%; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .orders-table th, .orders-table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        .orders-table th { background: #f8fafc; font-weight: 600; }
        .status { padding: 5px 10px; border-radius: 20px; font-size: 0.85rem; font-weight: 500; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-processing { background: #dbeafe; color: #1e40af; }
        .status-completed { background: #d1fae5; color: #065f46; }
        .btn { padding: 8px 15px; background: #2563eb; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .btn-sm { padding: 5px 10px; font-size: 0.85rem; }
        .back-link { display: inline-block; margin-top: 20px; color: #666; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-shopping-cart"></i> Manage Service Orders</h1>
            <p>Welcome, <?php echo $_SESSION['admin_name']; ?>! | <a href="dashboard.php">Dashboard</a> | <a href="logout.php">Logout</a></p>
        </div>
        
        <div style="margin-bottom: 20px;">
            <a href="dashboard.php" class="btn">Back to Dashboard</a>
        </div>
        
        <table class="orders-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Service</th>
                    <th>Phone</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orders as $order): ?>
                    <tr>
                        <td>#<?php echo $order['id']; ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($order['customer_name']); ?></strong><br>
                            <small><?php echo htmlspecialchars($order['email']); ?></small>
                        </td>
                        <td>
                            <?php 
                            $serviceTypes = [
                                'passport' => 'Passport Service',
                                'video_editing' => 'Video Editing',
                                'web_development' => 'Web Development',
                                'logo_design' => 'Logo Design'
                            ];
                            echo $serviceTypes[$order['service_type']] ?? $order['service_type'];
                            if($order['service_type'] == 'passport') {
                                echo ' (' . ucfirst(str_replace('_', ' ', $order['passport_type'])) . ')';
                            }
                            ?>
                        </td>
                        <td><?php echo htmlspecialchars($order['phone']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                        <td>
                            <span class="status status-<?php echo $order['status']; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </td>
                        <td>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <select name="status" style="padding: 5px; margin-right: 10px;">
                                    <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                    <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-sm">Update</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <?php if(empty($orders)): ?>
            <div style="text-align: center; padding: 40px; background: white; border-radius: 10px; margin-top: 20px;">
                <i class="fas fa-shopping-cart" style="font-size: 3rem; color: #666; margin-bottom: 20px;"></i>
                <h3>No orders yet</h3>
                <p>Customer orders will appear here when they place orders through the website.</p>
            </div>
        <?php endif; ?>
        
        <a href="<?php echo SITE_URL; ?>pages/services.php" target="_blank" class="back-link">
            <i class="fas fa-external-link-alt"></i> View Services Page
        </a>
    </div>
</body>
</html>