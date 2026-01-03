<?php
// Load dynamic footer settings from DB when available
require_once __DIR__ . '/../config/db.php';
$settings = [];
if (isset($conn)) {
    $r = mysqli_query($conn, "SELECT setting_key, setting_value FROM settings");
    if ($r) {
        while ($s = mysqli_fetch_assoc($r)) {
            $settings[$s['setting_key']] = $s['setting_value'];
        }
    }
}

// Helper to fetch a setting with default
function s($key, $default = '') {
    global $settings;
    return isset($settings[$key]) && $settings[$key] !== '' ? $settings[$key] : $default;
}

// Prepare some common settings
$company_name = s('company_name', 'MP3 Player Shop');
$about_text = s('footer_about', 'Your destination for high quality MP3 players and accessories.');
$store_phone = s('store_phone', '+1 (234) 567-890');
$store_email = s('store_email', 'support@mp3shop.com');
$store_address = s('store_address', '123 Audio Street, Music City');
$facebook = s('facebook_url', '#');
$instagram = s('instagram_url', '#');
$twitter = s('twitter_url', '#');
$youtube = s('youtube_url', '#');

?>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-column">
                <h3>About Us</h3>
                <p class="footer-about"><?php echo htmlspecialchars($about_text); ?></p>
                <ul class="footer-links">
                    <li><a href="about.php">Our Story</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                    <li><a href="blog.php">Blog</a></li>
                    <li><a href="careers.php">Careers</a></li>
                </ul>
            </div>
            
            <div class="footer-column">
                <h3>Customer Service</h3>
                <ul class="footer-links">
                    <li><a href="shipping.php">Shipping Information</a></li>
                    <li><a href="returns.php">Returns Policy</a></li>
                    <li><a href="warranty.php">Warranty</a></li>
                    <li><a href="faq.php">FAQs</a></li>
                </ul>
            </div>
            
            <div class="footer-column">
                <h3>MP3 Players</h3>
                <ul class="footer-links">
                    <li><a href="products.php?category=mp3">All MP3 Players</a></li>
                    <li><a href="products.php?category=hi-res">Hi-Res Players</a></li>
                    <li><a href="products.php?category=bluetooth">Bluetooth MP3</a></li>
                    <li><a href="products.php?category=accessories">Accessories</a></li>
                </ul>
            </div>
            
            <div class="footer-column">
                <h3>Connect With Us</h3>
                <ul class="footer-links">
                    <li><a href="tel:<?php echo htmlspecialchars($store_phone); ?>"><i class="fas fa-phone"></i> <?php echo htmlspecialchars($store_phone); ?></a></li>
                    <li><a href="mailto:<?php echo htmlspecialchars($store_email); ?>"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($store_email); ?></a></li>
                    <li><a href="#"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($store_address); ?></a></li>
                </ul>
                <div class="social-links">
                    <a href="<?php echo htmlspecialchars($facebook); ?>" class="social-link" target="_blank" rel="noopener"><i class="fab fa-facebook"></i></a>
                    <a href="<?php echo htmlspecialchars($instagram); ?>" class="social-link" target="_blank" rel="noopener"><i class="fab fa-instagram"></i></a>
                    <a href="<?php echo htmlspecialchars($twitter); ?>" class="social-link" target="_blank" rel="noopener"><i class="fab fa-twitter"></i></a>
                    <a href="<?php echo htmlspecialchars($youtube); ?>" class="social-link" target="_blank" rel="noopener"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($company_name); ?>. All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- Search Overlay -->
<div id="searchOverlay" class="search-overlay">
    <div class="container">
        <div class="search-header">
            <h2>Search Products</h2>
            <button class="close-search">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="search-form">
            <input type="text" id="searchInput" placeholder="Search for MP3 players, accessories...">
            <button type="submit">
                <i class="fas fa-search"></i>
            </button>
        </div>
        <div id="searchResults" class="search-results"></div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchInput = document.querySelector('.search-bar input');
    const searchBtn = document.querySelector('.search-bar button');
    
    searchBtn.addEventListener('click', function() {
        const query = searchInput.value.trim();
        if (query) {
            window.location.href = `products.php?search=${encodeURIComponent(query)}`;
        }
    });

    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            searchBtn.click();
        }
    });

    // Mobile menu toggle (if needed)
    const menuBtn = document.querySelector('.menu-btn');
    const navLinks = document.querySelector('.nav-links');
    
    if (menuBtn) {
        menuBtn.addEventListener('click', function() {
            navLinks.classList.toggle('active');
        });
    }
});
</script>
</body>
</html>