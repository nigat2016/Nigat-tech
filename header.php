<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Nigat Tech</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <!-- Logo -->
                <div class="logo">
                    <a href="<?php echo SITE_URL; ?>">
                        <div class="logo-placeholder">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                        <h1 class="logo-text">Nigat Tech</h1>
                    </a>
                </div>

                <!-- Navigation Menu -->
                <nav class="main-nav">
                    <ul class="nav-list">
                        <li><a href="<?php echo SITE_URL; ?>" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Home</a></li>
                        <li><a href="<?php echo SITE_URL; ?>pages/about.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>">About Us</a></li>
                        <li><a href="<?php echo SITE_URL; ?>pages/services.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : ''; ?>">Services</a></li>
                        <li><a href="<?php echo SITE_URL; ?>pages/blog.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'blog.php' ? 'active' : ''; ?>">Tech Blog</a></li>
                        <li><a href="<?php echo SITE_URL; ?>pages/promotions.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'promotions.php' ? 'active' : ''; ?>">Promotions</a></li>
                        <li><a href="<?php echo SITE_URL; ?>pages/contact.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>">Contact</a></li>
                        <?php if(isLoggedIn()): ?>
                            <li><a href="<?php echo ADMIN_URL; ?>dashboard.php" class="admin-link"><i class="fas fa-cog"></i> Admin</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>

                <!-- In the navigation menu section, add this line: -->
<li><a href="<?php echo SITE_URL; ?>pages/portfolio.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'portfolio.php' ? 'active' : ''; ?>">
    <i class="fas fa-briefcase"></i> My Work
</a></li>

<!-- Floating Portfolio Button -->
<div class="floating-portfolio-btn">
    <a href="<?php echo SITE_URL; ?>pages/portfolio.php" class="portfolio-float-btn">
        <i class="fas fa-briefcase"></i>
        <span>My Work</span>
    </a>
</div>

<style>
.floating-portfolio-btn {
    position: fixed;
    bottom: 30px;
    right: 30px;
    z-index: 1000;
}

.portfolio-float-btn {
    display: flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(135deg, #2563eb, #7c3aed);
    color: white;
    padding: 15px 25px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    box-shadow: 0 10px 25px rgba(37, 99, 235, 0.3);
    transition: all 0.3s ease;
    animation: float 3s ease-in-out infinite;
}

.portfolio-float-btn:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(37, 99, 235, 0.4);
    color: white;
}

.portfolio-float-btn i {
    font-size: 1.2rem;
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

@media (max-width: 768px) {
    .floating-portfolio-btn {
        bottom: 20px;
        right: 20px;
    }
    
    .portfolio-float-btn span {
        display: none;
    }
    
    .portfolio-float-btn {
        padding: 15px;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        display: flex;
        justify-content: center;
        align-items: center;
    }
}
</style>
                <!-- Mobile Menu Toggle -->
                <button class="mobile-menu-toggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation -->
    <nav class="mobile-nav">
        <ul class="mobile-nav-list">
            <li><a href="<?php echo SITE_URL; ?>">Home</a></li>
            <li><a href="<?php echo SITE_URL; ?>pages/about.php">About Us</a></li>
            <li><a href="<?php echo SITE_URL; ?>pages/services.php">Services</a></li>
            <li><a href="<?php echo SITE_URL; ?>pages/blog.php">Tech Blog</a></li>
            <li><a href="<?php echo SITE_URL; ?>pages/promotions.php">Promotions</a></li>
            <li><a href="<?php echo SITE_URL; ?>pages/contact.php">Contact</a></li>
            <?php if(isLoggedIn()): ?>
                <li><a href="<?php echo ADMIN_URL; ?>dashboard.php"><i class="fas fa-cog"></i> Admin Panel</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <!-- Add these lines to your header -->
<link rel="stylesheet" href="<?php echo SITE_URL; ?>assets/css/animations.css">
<script src="<?php echo SITE_URL; ?>assets/js/text-animations.js" defer></script>