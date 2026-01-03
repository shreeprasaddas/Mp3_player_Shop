<?php
// Site configuration
define('SITE_NAME', 'MP3 Player Shop');
define('SITE_URL', 'http://localhost/mp3');
define('UPLOADS_DIR', __DIR__ . '/../uploads');
define('ADMIN_EMAIL', 'admin@mp3shop.com');

// Session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
session_start();

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Time zone
date_default_timezone_set('UTC');

// Constants for paths
define('ROOT_PATH', dirname(__DIR__));
define('INCLUDES_PATH', ROOT_PATH . '/includes');
define('TEMPLATES_PATH', ROOT_PATH . '/templates');
define('ASSETS_PATH', ROOT_PATH . '/assets');

// Constants for roles
define('ROLE_ADMIN', 'admin');
define('ROLE_CUSTOMER', 'customer');

// Shopping cart settings
define('CART_COOKIE_NAME', 'mp3shop_cart');
define('CART_COOKIE_EXPIRE', time() + (86400 * 30)); // 30 days

// Payment settings
define('PAYMENT_METHODS', [
    'cod' => 'Cash on Delivery',
    'card' => 'Credit/Debit Card',
    'bank' => 'Bank Transfer'
]);

// Order status
define('ORDER_STATUS', [
    'pending' => 'Pending',
    'processing' => 'Processing',
    'shipped' => 'Shipped',
    'delivered' => 'Delivered',
    'cancelled' => 'Cancelled'
]);
