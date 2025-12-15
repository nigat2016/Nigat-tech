<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$conn = getDB();
$sql = "SELECT * FROM blog_posts WHERE status = 'published' ORDER BY created_at DESC";
$result = $conn->query($sql);

$posts = [];
while($row = $result->fetch_assoc()) {
    $posts[] = $row;
}

$conn->close();

$pageTitle = "Tech Blog & News";
?>
<?php include '../includes/header.php'; ?>

<section class="page-content">
    <div class="container">
        <h1 class="page-title">Daily Technology News & Blog</h1>
        <p class="text-center" style="margin-bottom: 40px;">Stay updated with the latest in technology, trends, and innovations.</p>
        
        <?php if(!empty($posts)): ?>
            <div style="max-width: 800px; margin: 0 auto;">
                <?php foreach($posts as $post): ?>
                    <article style="background: white; padding: 30px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                        <h2 style="color: #2563eb; margin-bottom: 15px;"><?php echo htmlspecialchars($post['title']); ?></h2>
                        
                        <div style="display: flex; gap: 20px; margin-bottom: 20px; color: #666; font-size: 0.9rem;">
                            <span><i class="far fa-calendar"></i> <?php echo date('F j, Y', strtotime($post['created_at'])); ?></span>
                            <?php if($post['category']): ?>
                                <span style="background: #f0f0f0; padding: 3px 10px; border-radius: 20px;"><?php echo htmlspecialchars($post['category']); ?></span>
                            <?php endif; ?>
                            <span><i class="far fa-user"></i> <?php echo htmlspecialchars($post['author'] ?? 'Admin'); ?></span>
                        </div>
                        
                        <div style="line-height: 1.8;">
                            <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 60px 20px;">
                <i class="fas fa-newspaper" style="font-size: 4rem; color: #2563eb; margin-bottom: 20px;"></i>
                <h3>No blog posts yet</h3>
                <p>Check back soon for the latest technology news and updates!</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include '../includes/footer.php'; ?>