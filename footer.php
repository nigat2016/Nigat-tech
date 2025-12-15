<!-- Footer -->
<footer class="main-footer">
    <div class="container">
        <div class="footer-content">
            <!-- Company Info -->
            <div class="footer-section">
                <h3>Nigat Tech</h3>
                <p>Your trusted technology partner for innovative solutions and services.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="<?php echo SITE_URL; ?>">Home</a></li>
                    <li><a href="<?php echo SITE_URL; ?>pages/about.php">About Us</a></li>
                    <li><a href="<?php echo SITE_URL; ?>pages/services.php">Services</a></li>
                    <li><a href="<?php echo SITE_URL; ?>pages/blog.php">Tech Blog</a></li>
                    <!-- REMOVE THIS LINE: <li><a href="<?php echo SITE_URL; ?>admin/">Admin Login</a></li> -->
                    <!-- ADD CONDITIONAL ADMIN LINK -->
                    <?php if(isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id'])): ?>
                        <li><a href="<?php echo ADMIN_URL; ?>dashboard.php"><i class="fas fa-lock"></i> Admin Panel</a></li>
                    <?php else: ?>
                        <!-- Optional: Show login link only if you want admins to access it easily -->
                        <!-- <li><a href="<?php echo ADMIN_URL; ?>" style="color: #666; font-size: 0.9rem;"><i class="fas fa-sign-in-alt"></i> Staff Login</a></li> -->
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Services -->
            <div class="footer-section">
                <h3>Our Services</h3>
                <ul>
                    <li><a href="<?php echo SITE_URL; ?>pages/services.php#passport">Passport Services</a></li>
                    <li><a href="<?php echo SITE_URL; ?>pages/services.php#video-editing">Video Editing</a></li>
                    <li><a href="<?php echo SITE_URL; ?>pages/services.php#web-dev">Web Development</a></li>
                    <li><a href="<?php echo SITE_URL; ?>pages/services.php#logo-design">Logo Design</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="footer-section">
                <h3>Contact Us</h3>
                <ul class="contact-info">
                    <li><i class="fas fa-map-marker-alt"></i> 123 Tech Street, City, Country</li>
                    <li><i class="fas fa-phone"></i> +1 234 567 8900</li>
                    <li><i class="fas fa-envelope"></i> info@nigattech.com</li>
                    <li><i class="fas fa-clock"></i> Mon-Fri: 9:00 AM - 6:00 PM</li>
                </ul>
            </div>
        </div>

        <!-- Copyright -->
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Nigat Tech. All rights reserved.</p>
            <p>Designed & Developed by Nigat Tech Team</p>
            
            <!-- Add secure admin access note only for logged-in admins -->
            <?php if(isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id'])): ?>
                <p style="font-size: 0.8rem; color: #666; margin-top: 10px;">
                    <i class="fas fa-shield-alt"></i> Admin Session Active | 
                    <a href="<?php echo ADMIN_URL; ?>logout.php" style="color: #ef4444; text-decoration: none;">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </p>
            <?php endif; ?>
        </div>
    </div>
</footer>