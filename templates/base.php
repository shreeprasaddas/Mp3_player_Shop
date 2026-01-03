<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' . SITE_NAME : SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/main.css">
    <?php if(isset($extraCSS)) echo $extraCSS; ?>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-content">
                <a href="<?php echo SITE_URL; ?>" class="logo">
                    <i class="fas fa-play-circle"></i>
                    <span>MP3 Player Shop</span>
                </a>
                
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search for products...">
                </div>
                
                <div class="header-actions">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="<?php echo SITE_URL; ?>/wishlist" class="action-btn">
                            <i class="fas fa-heart"></i>
                            <?php if(isset($wishlistCount) && $wishlistCount > 0): ?>
                                <span class="badge"><?php echo $wishlistCount; ?></span>
                            <?php endif; ?>
                        </a>
                        <a href="<?php echo SITE_URL; ?>/cart" class="action-btn">
                            <i class="fas fa-shopping-cart"></i>
                            <?php if(isset($cartCount) && $cartCount > 0): ?>
                                <span class="badge"><?php echo $cartCount; ?></span>
                            <?php endif; ?>
                        </a>
                        <a href="<?php echo SITE_URL; ?>/dashboard" class="action-btn">
                            <i class="fas fa-user"></i>
                        </a>
                    <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>/login" class="action-btn">
                            <i class="fas fa-sign-in-alt"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            
            <nav>
                <ul class="nav-links">
                    <li><a href="<?php echo SITE_URL; ?>" <?php echo $currentPage == 'home' ? 'class="active"' : ''; ?>>Home</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/products" <?php echo $currentPage == 'products' ? 'class="active"' : ''; ?>>Shop</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/categories" <?php echo $currentPage == 'categories' ? 'class="active"' : ''; ?>>Categories</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/deals" <?php echo $currentPage == 'deals' ? 'class="active"' : ''; ?>>Special Deals</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/contact" <?php echo $currentPage == 'contact' ? 'class="active"' : ''; ?>>Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <?php if(isset($showBreadcrumb) && $showBreadcrumb): ?>
    <div class="container">
        <div class="breadcrumb">
            <a href="<?php echo SITE_URL; ?>"><i class="fas fa-home"></i> Home</a>
            <?php if(isset($breadcrumb)): ?>
                <?php foreach($breadcrumb as $item): ?>
                    <span>/</span>
                    <?php if(isset($item['link'])): ?>
                        <a href="<?php echo $item['link']; ?>"><?php echo $item['text']; ?></a>
                    <?php else: ?>
                        <span class="active"><?php echo $item['text']; ?></span>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Content placeholder -->
    <?php echo $content; ?>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo SITE_URL; ?>/about">About Us</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/products">Shop</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/contact">Contact</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/faq">FAQ</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Customer Service</h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo SITE_URL; ?>/shipping">Shipping Information</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/returns">Returns Policy</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/privacy">Privacy Policy</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/terms">Terms & Conditions</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>My Account</h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo SITE_URL; ?>/dashboard">My Dashboard</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/orders">Order History</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/wishlist">Wishlist</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/newsletter">Newsletter</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Contact Us</h3>
                    <div class="footer-contact">
                        <p><i class="fas fa-phone"></i> +1 234 567 890</p>
                        <p><i class="fas fa-envelope"></i> support@mp3shop.com</p>
                        <p><i class="fas fa-map-marker-alt"></i> 123 Shop Street, City, Country</p>
                    </div>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <?php if(isset($extraJS)) echo $extraJS; ?>
</body>
</html>