<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$pageTitle = "Our Services";

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_order'])) {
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
}
?>
<?php include '../includes/header.php'; ?>

<section class="page-content">
    <div class="container">
        <h1 class="page-title">Our Services</h1>
        
        <?php if(isset($success) && $success): ?>
            <div style="background: #d1fae5; color: #065f46; padding: 15px; border-radius: 5px; margin-bottom: 30px;">
                <i class="fas fa-check-circle"></i> 
                Thank you! Your order has been submitted. Order ID: #<?php echo $orderId; ?>
            </div>
        <?php elseif(isset($success) && !$success): ?>
            <div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 5px; margin-bottom: 30px;">
                <i class="fas fa-exclamation-circle"></i> 
                There was an error processing your order. Please try again.
            </div>
        <?php endif; ?>
        
        <!-- Passport Services -->
        <div id="passport" style="background: white; padding: 30px; border-radius: 10px; margin-bottom: 40px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h2 style="color: #2563eb; margin-bottom: 20px;"><i class="fas fa-passport"></i> Passport Services</h2>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
                <div>
                    <p>We provide fast and reliable passport processing services:</p>
                    <div style="margin: 20px 0;">
                        <div style="background: #f8fafc; padding: 15px; margin-bottom: 10px; border-radius: 5px;">
                            <h4>Regular Passport</h4>
                            <p>Standard processing time</p>
                        </div>
                        <div style="background: #f8fafc; padding: 15px; margin-bottom: 10px; border-radius: 5px;">
                            <h4>5-Day Urgent</h4>
                            <p>Processing within 5 business days</p>
                        </div>
                        <div style="background: #f8fafc; padding: 15px; margin-bottom: 10px; border-radius: 5px;">
                            <h4>2-Day Urgent</h4>
                            <p>Processing within 2 business days</p>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h3>Order Form</h3>
                    <form method="POST" action="">
                        <input type="hidden" name="service_type" value="passport">
                        
                        <div style="margin-bottom: 15px;">
                            <label>Service Type:</label>
                            <select name="passport_type" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                                <option value="regular">Regular Passport</option>
                                <option value="5_day">5-Day Urgent</option>
                                <option value="2_day">2-Day Urgent</option>
                            </select>
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <label>Full Name:</label>
                            <input type="text" name="customer_name" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <label>Email:</label>
                            <input type="email" name="email" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <label>Phone:</label>
                            <input type="tel" name="phone" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <label>Address:</label>
                            <textarea name="address" rows="3" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"></textarea>
                        </div>
                        



  <!-- In the passport services section, update the form -->
<div class="document-upload-section">
    <h4><i class="fas fa-file-upload"></i> Required Documents</h4>
    <p>Please upload clear photos/scans of the following documents:</p>
    
    <div class="upload-grid">
        <div class="upload-item">
            <label for="national_id">
                <i class="fas fa-id-card"></i>
                <span>National ID Card</span>
                <small>(JPEG, PNG, PDF - Max 5MB)</small>
            </label>
            <input type="file" 
                   name="documents[national_id]" 
                   id="national_id" 
                   accept=".jpg,.jpeg,.png,.pdf"
                   required
                   data-max-size="5">
            <div class="file-preview" id="national_id_preview"></div>
        </div>
        
        <div class="upload-item">
            <label for="birth_certificate">
                <i class="fas fa-certificate"></i>
                <span>Birth Certificate</span>
                <small>(JPEG, PNG, PDF - Max 5MB)</small>
            </label>
            <input type="file" 
                   name="documents[birth_certificate]" 
                   id="birth_certificate" 
                   accept=".jpg,.jpeg,.png,.pdf"
                   required
                   data-max-size="5">
            <div class="file-preview" id="birth_certificate_preview"></div>
        </div>
        
        <div class="upload-item">
            <label for="other_document">
                <i class="fas fa-folder-plus"></i>
                <span>Other Documents (Optional)</span>
                <small>Additional supporting documents</small>
            </label>
            <input type="file" 
                   name="documents[other_document]" 
                   id="other_document" 
                   accept=".jpg,.jpeg,.png,.pdf"
                   multiple
                   data-max-size="5">
            <div class="file-preview" id="other_document_preview"></div>
        </div>
    </div>
    
    <div class="upload-instructions">
        <h5><i class="fas fa-info-circle"></i> Upload Guidelines:</h5>
        <ul>
            <li>Ensure documents are clear and readable</li>
            <li>File size should not exceed 5MB per document</li>
            <li>Accepted formats: JPG, PNG, PDF</li>
            <li>All documents are encrypted and stored securely</li>
        </ul>
    </div>
</div>

<!-- Add this JavaScript for file upload preview -->
<script src="assets/js/file-upload.js"></script><br><br>





                        <button type="submit" name="submit_order" style="background: #2563eb; color: white; padding: 12px 24px; border: none; border-radius: 5px; cursor: pointer;">
                            <i class="fas fa-shopping-cart"></i> Place Order
                        </button>
                    </form>
                </div>
            </div>
        </div>

      
        
        <!-- Other Services -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            <div id="video-editing" style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h3 style="color: #2563eb;"><i class="fas fa-video"></i> Video Editing</h3>
                <p>Professional video editing services for businesses, content creators, and individuals.</p>
                <button onclick="orderService('video_editing')" style="background: #7c3aed; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-top: 15px;">
                    Request Service
                </button>
            </div>
            
            <div id="web-dev" style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h3 style="color: #2563eb;"><i class="fas fa-code"></i> Web Development</h3>
                <p>Custom website development and web applications tailored to your business needs.</p>
                <button onclick="orderService('web_development')" style="background: #10b981; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-top: 15px;">
                    Request Quote
                </button>
            </div>
            
            <div id="logo-design" style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h3 style="color: #2563eb;"><i class="fas fa-paint-brush"></i> Logo Design</h3>
                <p>Creative and professional logo designs that effectively represent your brand identity.</p>
                <button onclick="orderService('logo_design')" style="background: #f59e0b; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-top: 15px;">
                    Start Design
                </button>
            </div>
        </div>
    </div>
</section>

<script>
function orderService(serviceType) {
    // Scroll to passport form and change service type
    document.querySelector('input[name="service_type"]').value = serviceType;
    document.getElementById('passport').scrollIntoView({behavior: 'smooth'});
    
    // Change form title based on service
    const titles = {
        'video_editing': 'Video Editing Service Request',
        'web_development': 'Web Development Quote Request',
        'logo_design': 'Logo Design Request'
    };
    
    const formTitle = document.querySelector('#passport h3');
    if(formTitle && titles[serviceType]) {
        formTitle.innerHTML = '<i class="fas fa-edit"></i> ' + titles[serviceType];
    }
    
    alert('Please fill the form below to request ' + serviceType.replace('_', ' ') + ' service.');
}
</script>

<?php include '../includes/footer.php'; ?>

