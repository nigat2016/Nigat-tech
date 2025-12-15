<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$pageTitle = "Contact Us";

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $messageData = [
        'name' => sanitize($_POST['name']),
        'email' => sanitize($_POST['email']),
        'subject' => sanitize($_POST['subject']),
        'message' => sanitize($_POST['message'])
    ];
    
    $success = sendContactMessage($messageData);
}
?>
<?php include '../includes/header.php'; ?>

<section class="page-content">
    <div class="container">
        <h1 class="page-title">Contact Us</h1>
        
        <?php if(isset($success) && $success): ?>
            <div style="background: #d1fae5; color: #065f46; padding: 15px; border-radius: 5px; margin-bottom: 30px;">
                <i class="fas fa-check-circle"></i> 
                Thank you! Your message has been sent. We'll get back to you soon.
            </div>
        <?php elseif(isset($success) && !$success): ?>
            <div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 5px; margin-bottom: 30px;">
                <i class="fas fa-exclamation-circle"></i> 
                There was an error sending your message. Please try again.
            </div>
        <?php endif; ?>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
            <!-- Contact Form -->
            <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h3 style="margin-bottom: 20px; color: #2563eb;">Send us a Message</h3>
                <form method="POST" action="">
                    <div style="margin-bottom: 15px;">
                        <label>Your Name:</label>
                        <input type="text" name="name" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label>Email Address:</label>
                        <input type="email" name="email" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label>Subject:</label>
                        <input type="text" name="subject" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label>Message:</label>
                        <textarea name="message" rows="5" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"></textarea>
                    </div>
                    
                    <button type="submit" style="background: #2563eb; color: white; padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer;">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
            
            <!-- Contact Info -->
            <div>
                <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px;">
                    <h3 style="margin-bottom: 20px; color: #2563eb;">Contact Information</h3>
                    <div style="margin-bottom: 15px;">
                        <i class="fas fa-map-marker-alt" style="color: #2563eb; margin-right: 10px;"></i>
                        <strong>Address:</strong> 123 Tech Street, Hossana, Ethiopia
                    </div>
                    <div style="margin-bottom: 15px;">
                        <i class="fas fa-phone" style="color: #2563eb; margin-right: 10px;"></i>
                        <strong>Phone:</strong> +251943779538
                    </div>
                    <div style="margin-bottom: 15px;">
                        <i class="fas fa-envelope" style="color: #2563eb; margin-right: 10px;"></i>
                        <strong>Email:</strong> ndesta2016@gmail.com
                    </div>
                    <div style="margin-bottom: 15px;">
                        <i class="fas fa-clock" style="color: #2563eb; margin-right: 10px;"></i>
                        <strong>Hours:</strong> Mon-Fri: 9:00 AM - 6:00 PM
                    </div>
                </div>
                
                <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <h3 style="margin-bottom: 20px; color: #2563eb;">Get In Touch</h3>
                    <p>Have questions about our services? Need a quote? Want to discuss a project?</p>
                    <p>Fill out the contact form or use the information above to reach us. We typically respond within 24 hours during business days.</p>
                    
                    <div style="margin-top: 20px;">
                        <h4>Follow Us</h4>
                        <div style="display: flex; gap: 15px; margin-top: 10px;">
                            <a href="#" style="color: #2563eb; font-size: 1.5rem;"><i class="fab fa-facebook"></i></a>
                            <a href="#" style="color: #2563eb; font-size: 1.5rem;"><i class="fab fa-twitter"></i></a>
                            <a href="#" style="color: #2563eb; font-size: 1.5rem;"><i class="fab fa-linkedin"></i></a>
                            <a href="#" style="color: #2563eb; font-size: 1.5rem;"><i class="https://www.instagram.com/nigatu_desta1?igsh=OW9reHNxdHF1bTl2"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>