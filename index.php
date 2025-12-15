<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$pageTitle = "Home - Technology Solutions";

// Create sample data if no posts exist
$conn = getDB();
$result = $conn->query("SELECT COUNT(*) as count FROM blog_posts");
$row = $result->fetch_assoc();
if($row['count'] == 0) {
    // Insert sample blog post
    $conn->query("INSERT INTO blog_posts (title, content, excerpt, author, category) VALUES 
    ('Welcome to Our Tech Blog', 'This is our first technology news post. We will be posting daily updates about technology trends, software development, and digital services.', 'First post in our technology blog', 'Admin', 'News')");
}
$conn->close();

$recentPosts = getRecentPosts(3);
$promotions = getActivePromotions();
?>
<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="hero-content">
            <h1>Welcome to <span class="highlight">Nigat Tech</span></h1>
            <p class="lead">Your trusted partner for innovative technology solutions, passport services, and digital creativity.</p>
            <div class="hero-buttons">
                <a href="pages/services.php" class="btn btn-primary">Explore Services</a>
                <a href="pages/contact.php" class="btn btn-secondary">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<!-- Services Overview -->
<section class="services-overview">
    <div class="container">
        <h2 class="section-title">Our Services</h2>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-passport"></i>
                </div>
                <h3>Passport Services</h3>
                <p>Fast and reliable passport processing with multiple urgency options.</p>
                <a href="pages/services.php#passport" class="service-link">Learn More →</a>
            </div>
            
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-video"></i>
                </div>
                <h3>Video Editing</h3>
                <p>Professional video editing services for businesses and individuals.</p>
                <a href="pages/services.php#video-editing" class="service-link">Learn More →</a>
            </div>
            
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-code"></i>
                </div>
                <h3>Web Development</h3>
                <p>Custom websites and web applications tailored to your needs.</p>
                <a href="pages/services.php#web-dev" class="service-link">Learn More →</a>
            </div>
            
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-paint-brush"></i>
                </div>
                <h3>Logo Design</h3>
                <p>Creative logo designs that represent your brand identity.</p>
                <a href="pages/services.php#logo-design" class="service-link">Learn More →</a>
            </div>
        </div>
    </div>
</section>

<!-- Recent Tech News -->
<section class="blog-preview">
    <div class="container">
        <h2 class="section-title">Latest Tech News</h2>
        <div class="blog-grid">
            <?php if(!empty($recentPosts)): ?>
                <?php foreach($recentPosts as $post): ?>
                    <article class="blog-card">
                        <div class="blog-content">
                            <h3><?php echo htmlspecialchars($post['title']); ?></h3>
                            <p class="blog-excerpt"><?php echo htmlspecialchars(substr($post['excerpt'] ?? $post['content'], 0, 150)) . '...'; ?></p>
                            <div class="blog-meta">
                                <span><i class="far fa-calendar"></i> <?php echo date('M d, Y', strtotime($post['created_at'])); ?></span>
                                <span><i class="far fa-eye"></i> <?php echo $post['views']; ?> views</span>
                            </div>
                            <a href="pages/blog.php" class="read-more">Read More</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-content">
                    <i class="fas fa-newspaper"></i>
                    <p>No blog posts available. Check back soon!</p>
                </div>
            <?php endif; ?>
        </div>
        <div class="text-center">
            <a href="pages/blog.php" class="btn btn-outline">View All Posts</a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Ready to Get Started?</h2>
            <p>Contact us today for a free consultation on our services.</p>
            <a href="pages/contact.php" class="btn btn-primary btn-large">Get In Touch</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>