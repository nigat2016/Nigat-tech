<?php
require_once '../includes/config.php';
$pageTitle = "Page Not Found";
http_response_code(404);
?>
<?php include '../includes/header.php'; ?>

<section class="error-page">
    <div class="container">
        <div class="error-content">
            <div class="error-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h1>404 - Page Not Found</h1>
            <p>The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.</p>
            
            <div class="error-actions">
                <a href="<?php echo SITE_URL; ?>" class="btn btn-primary">
                    <i class="fas fa-home"></i> Go to Homepage
                </a>
                <a href="javascript:history.back()" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Go Back
                </a>
                <a href="contact.php" class="btn btn-outline">
                    <i class="fas fa-headset"></i> Contact Support
                </a>
            </div>
            
            <div class="quick-links">
                <h3>Quick Links</h3>
                <div class="links-grid">
                    <a href="services.php"><i class="fas fa-passport"></i> Passport Services</a>
                    <a href="blog.php"><i class="fas fa-newspaper"></i> Tech Blog</a>
                    <a href="promotions.php"><i class="fas fa-bullhorn"></i> Promotions</a>
                    <a href="contact.php"><i class="fas fa-envelope"></i> Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.error-page {
    padding: 100px 0;
    min-height: 70vh;
    display: flex;
    align-items: center;
}

.error-content {
    text-align: center;
    max-width: 600px;
    margin: 0 auto;
}

.error-icon {
    font-size: 6rem;
    color: #f59e0b;
    margin-bottom: 30px;
}

h1 {
    color: #2563eb;
    margin-bottom: 20px;
}

.error-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin: 40px 0;
    flex-wrap: wrap;
}

.quick-links {
    margin-top: 50px;
    padding-top: 30px;
    border-top: 1px solid #eee;
}

.links-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-top: 20px;
}

.links-grid a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 15px;
    background: #f8fafc;
    border-radius: 5px;
    text-decoration: none;
    color: #333;
    transition: all 0.3s;
}

.links-grid a:hover {
    background: #2563eb;
    color: white;
}

.links-grid i {
    font-size: 1.2rem;
}
</style>

<?php include '../includes/footer.php'; ?>