<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$pageTitle = "Order Processing";

// Handle order processing
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderData = [
        'service_type' => sanitize($_POST['service_type']),
        'passport_type' => sanitize($_POST['passport_type'] ?? 'regular'),
        'customer_name' => sanitize($_POST['customer_name']),
        'email' => sanitize($_POST['email']),
        'phone' => sanitize($_POST['phone']),
        'address' => sanitize($_POST['address']),
        'additional_notes' => sanitize($_POST['additional_notes'] ?? ''),
        'order_date' => date('Y-m-d')
    ];
    
    $orderId = createServiceOrder($orderData);
    $success = $orderId !== false;
    
    if($success) {
        // Send confirmation email (in a real system)
        $to = $orderData['email'];
        $subject = "Order Confirmation - Nigat Tech";
        $message = "Dear " . $orderData['customer_name'] . ",\n\n";
        $message .= "Thank you for your order! Your order has been received.\n";
        $message .= "Order ID: #" . $orderId . "\n";
        $message .= "Service: " . ucfirst(str_replace('_', ' ', $orderData['service_type'])) . "\n";
        if($orderData['service_type'] == 'passport') {
            $message .= "Passport Type: " . ucfirst(str_replace('_', ' ', $orderData['passport_type'])) . "\n";
        }
        $message .= "\nWe will contact you within 24 hours to proceed with your order.\n\n";
        $message .= "Best regards,\nNigat Tech Team";
        $headers = "From: orders@nigattech.com";
        
        // Uncomment to actually send email
        // mail($to, $subject, $message, $headers);
    }
}
?>
<?php include '../includes/header.php'; ?>

<section class="order-process">
    <div class="container">
        <?php if(isset($success) && $success): ?>
            <div class="success-message">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h1>Order Confirmed!</h1>
                <p class="order-id">Order ID: <strong>#<?php echo $orderId; ?></strong></p>
                
                <div class="order-summary">
                    <h3>Order Summary</h3>
                    <div class="summary-details">
                        <p><strong>Customer Name:</strong> <?php echo htmlspecialchars($orderData['customer_name']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($orderData['email']); ?></p>
                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($orderData['phone']); ?></p>
                        <p><strong>Service:</strong> <?php echo ucfirst(str_replace('_', ' ', $orderData['service_type'])); ?></p>
                        <?php if($orderData['service_type'] == 'passport'): ?>
                            <p><strong>Passport Type:</strong> <?php echo ucfirst(str_replace('_', ' ', $orderData['passport_type'])); ?></p>
                        <?php endif; ?>
                        <p><strong>Order Date:</strong> <?php echo date('F j, Y'); ?></p>
                    </div>
                </div>
                
                <div class="next-steps">
                    <h3>What Happens Next?</h3>
                    <ol>
                        <li>You will receive a confirmation email shortly</li>
                        <li>Our team will contact you within 24 hours</li>
                        <li>We'll discuss project requirements and timeline</li>
                        <li>Work will begin as per agreed schedule</li>
                    </ol>
                </div>
                
                <div class="action-buttons">
                    <a href="<?php echo SITE_URL; ?>" class="btn btn-primary">
                        <i class="fas fa-home"></i> Back to Home
                    </a>
                    <a href="services.php" class="btn btn-secondary">
                        <i class="fas fa-shopping-cart"></i> Order Another Service
                    </a>
                    <a href="contact.php" class="btn btn-outline">
                        <i class="fas fa-headset"></i> Contact Support
                    </a>
                </div>
            </div>
        <?php elseif(isset($success) && !$success): ?>
            <div class="error-message">
                <div class="error-icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <h1>Order Failed</h1>
                <p>There was an error processing your order. Please try again.</p>
                
                <div class="error-details">
                    <p>Possible reasons:</p>
                    <ul>
                        <li>Database connection issue</li>
                        <li>Invalid form data</li>
                        <li>Server error</li>
                    </ul>
                </div>
                
                <div class="action-buttons">
                    <a href="javascript:history.back()" class="btn btn-primary">
                        <i class="fas fa-arrow-left"></i> Go Back
                    </a>
                    <a href="contact.php" class="btn btn-secondary">
                        <i class="fas fa-headset"></i> Contact Support
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="order-form-container">
                <h1>Place Your Order</h1>
                <p>Please fill out the form below to place your order.</p>
                
                <form method="POST" action="order-process.php" class="order-form">
                    <input type="hidden" name="service_type" value="<?php echo isset($_GET['service']) ? sanitize($_GET['service']) : 'passport'; ?>">
                    
                    <?php if(isset($_GET['service']) && $_GET['service'] == 'passport'): ?>
                        <div class="form-group">
                            <label for="passport_type">Passport Service Type *</label>
                            <select name="passport_type" id="passport_type" required>
                                <option value="regular">Regular Passport</option>
                                <option value="5_day">5-Day Urgent Passport</option>
                                <option value="2_day">2-Day Urgent Passport</option>
                            </select>
                        </div>
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="customer_name">Full Name *</label>
                            <input type="text" name="customer_name" id="customer_name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" name="email" id="email" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" name="phone" id="phone" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="address">City/Country *</label>
                            <input type="text" name="address" id="address" required placeholder="City, Country">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="additional_notes">Additional Notes</label>
                        <textarea name="additional_notes" id="additional_notes" rows="4" placeholder="Any specific requirements or details..."></textarea>
                    </div>
                    
                    <div class="form-footer">
                        <button type="submit" class="btn btn-primary btn-large">
                            <i class="fas fa-paper-plane"></i> Submit Order
                        </button>
                        <a href="services.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
.order-process {
    padding: 80px 0;
    min-height: 70vh;
}

.container {
    max-width: 800px;
    margin: 0 auto;
    padding: 0 20px;
}

.success-message, .error-message {
    text-align: center;
    background: white;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.success-icon, .error-icon {
    font-size: 5rem;
    margin-bottom: 20px;
}

.success-icon {
    color: #10b981;
}

.error-icon {
    color: #ef4444;
}

h1 {
    color: #2563eb;
    margin-bottom: 20px;
}

.order-id {
    font-size: 1.2rem;
    margin-bottom: 30px;
}

.order-summary, .next-steps, .error-details {
    background: #f8fafc;
    padding: 25px;
    border-radius: 10px;
    margin: 30px 0;
    text-align: left;
}

.order-summary h3, .next-steps h3 {
    color: #2563eb;
    margin-bottom: 15px;
}

.summary-details p {
    margin: 10px 0;
    display: flex;
    justify-content: space-between;
    border-bottom: 1px dashed #ddd;
    padding-bottom: 10px;
}

.next-steps ol {
    margin-left: 20px;
}

.next-steps li {
    margin-bottom: 10px;
    line-height: 1.6;
}

.action-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 30px;
    flex-wrap: wrap;
}

.error-details ul {
    margin-left: 20px;
    margin-top: 10px;
}

.order-form-container {
    background: white;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.order-form {
    margin-top: 30px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #333;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
    transition: border-color 0.3s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.form-footer {
    display: flex;
    gap: 15px;
    margin-top: 30px;
}

.btn {
    display: inline-block;
    padding: 12px 24px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 500;
    border: none;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-primary {
    background: #2563eb;
    color: white;
}

.btn-primary:hover {
    background: #1d4ed8;
}

.btn-secondary {
    background: #7c3aed;
    color: white;
}

.btn-outline {
    background: transparent;
    border: 2px solid #2563eb;
    color: #2563eb;
}

.btn-outline:hover {
    background: #2563eb;
    color: white;
}

.btn-large {
    padding: 15px 30px;
    font-size: 1.1rem;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        text-align: center;
    }
}
</style>

<?php include '../includes/footer.php'; ?>