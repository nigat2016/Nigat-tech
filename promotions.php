<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$promotions = getActivePromotions();
$pageTitle = "Promotions & Advertisements";
?>
<?php include '../includes/header.php'; ?>

<section class="page-content">
    <div class="container">
        <h1 class="page-title">Featured Promotions</h1>
        <p class="text-center" style="margin-bottom: 40px;">Discover great deals and services from our partner companies.</p>
        
        <?php if(!empty($promotions)): ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <?php foreach($promotions as $promo): ?>
                    <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                        <h3 style="color: #2563eb; margin-bottom: 15px;"><?php echo htmlspecialchars($promo['company_name']); ?></h3>
                        <p style="margin-bottom: 15px; line-height: 1.6;"><?php echo htmlspecialchars($promo['description']); ?></p>
                        
                        <div style="border-top: 1px solid #f0f0f0; padding-top: 15px; margin-top: 15px;">
                            <?php if($promo['contact_email']): ?>
                                <p style="margin-bottom: 8px;"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($promo['contact_email']); ?></p>
                            <?php endif; ?>
                            
                            <?php if($promo['contact_phone']): ?>
                                <p style="margin-bottom: 8px;"><i class="fas fa-phone"></i> <?php echo htmlspecialchars($promo['contact_phone']); ?></p>
                            <?php endif; ?>
                            
                            <?php if($promo['website_url']): ?>
                                <a href="<?php echo htmlspecialchars($promo['website_url']); ?>" target="_blank" style="color: #2563eb; text-decoration: none; display: inline-block; margin-top: 10px;">
                                    <i class="fas fa-external-link-alt"></i> Visit Website
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 60px 20px;">
                <i class="fas fa-bullhorn" style="font-size: 4rem; color: #2563eb; margin-bottom: 20px;"></i>
                <h3>No active promotions</h3>
                <p>Check back soon for special offers and promotions from our partners!</p>
            </div>
        <?php endif; ?>
        
        <div style="text-align: center; margin-top: 50px; padding: 30px; background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3 style="color: #2563eb; margin-bottom: 15px;">Want to Promote Your Business?</h3>
            <p>Contact us to feature your company or service on our promotions page.</p>
            <a href="contact.php" style="display: inline-block; margin-top: 15px; background: #2563eb; color: white; padding: 12px 30px; border-radius: 5px; text-decoration: none;">
                <i class="fas fa-envelope"></i> Contact for Promotion
            </a>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>