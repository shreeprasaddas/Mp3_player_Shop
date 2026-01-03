<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MP3 Player Shop | Your Ultimate Audio Destination</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/mp3/public/assets/css/main.css">
    <link rel="stylesheet" href="/mp3/public/assets/css/components/search.css">
    <script src="/mp3/public/assets/js/search.js?v=1" defer></script>
    <script src="/mp3/public/assets/js/wishlist.js?v=1" defer></script>
    <?php 
    $current_page = basename($_SERVER['PHP_SELF']);
    $css_base_path = '../public/assets/css/';
    
    // Define CSS files for each page
    $page_css = [
        'index.php' => ['index.css'],
        'products.php' => ['products.css'],
    'wishlist.php' => ['wishlist.css'],
        'blogs.php' => ['blogs.css'],
        'service.php' => ['service.css'],
        'affiliate.php' => ['affiliate.css'],
        'cart.php' => ['cart.css'],
        'checkout.php' => ['checkout.css'],
        'customer_dashboard.php' => ['customer-dashboard.css'],
        'edit_profile.php' => ['customer-dashboard.css'],
        'orders.php' => ['customer-dashboard.css'],
        'manage_addresses.php' => ['customer-dashboard.css', 'address-style.css'],
        'order_details.php' => ['customer-dashboard.css', 'order-details.css'],
        'login.php' => ['login.css'],
        'register.php' => ['login.css'],
    'contact.php' => ['home.css'],
        'thankyou.php' => ['thankyou.css']
    ];
    
    // Load page-specific CSS files
    if (isset($page_css[$current_page])) {
        foreach ($page_css[$current_page] as $css_file) {
            $css_path = $css_base_path . $css_file;
            if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/mp3/public/assets/css/' . $css_file)) {
                echo "<link rel=\"stylesheet\" href=\"{$css_path}\">\n";
            }
        }
    }
    ?>
</head>
<?php $page_class = basename($_SERVER['PHP_SELF'], '.php') . '-page'; ?>
<body class="<?php echo htmlspecialchars($page_class); ?>">
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once dirname(__DIR__) . '/config/db.php';
$userName = isset($_SESSION['name']) ? $_SESSION['name'] : '';
$userType = isset($_SESSION['user_type']) ? $_SESSION['user_type'] : '';
$userEmail = isset($_SESSION['email']) ? $_SESSION['email'] : '';

// Get cart count
$cart_count = 0;
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $cart_query = "SELECT COUNT(*) as count FROM cart WHERE user_id = ?";
    $stmt = $conn->prepare($cart_query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $cart_count = $result->fetch_assoc()['count'];
}

// Wishlist count
$wishlist_count = 0;
if (isset($_SESSION['user_id'])) {
    $wq = $conn->prepare('SELECT COUNT(*) as cnt FROM wishlist WHERE user_id = ?');
    if ($wq) {
        $wq->bind_param('i', $_SESSION['user_id']);
        $wq->execute();
        $wr = $wq->get_result();
        if ($wr && $r = $wr->fetch_assoc()) $wishlist_count = (int)$r['cnt'];
    }
}

if (isset($_SESSION['user_id']) && !$userType) {
    $uid = $_SESSION['user_id'];
    $res = mysqli_query($conn, "SELECT user_type FROM users WHERE id=$uid");
    if ($res && $row = mysqli_fetch_assoc($res)) {
        $userType = $row['user_type'];
        $_SESSION['user_type'] = $userType;
    }
}
?>

<!-- Main Header -->
<header class="main-header">
    <div class="header-top">
        <div class="container">
            <div class="header-content">
                <!-- Logo -->
                <a href="/mp3/public/index.php" class="logo">
                    <i class="fas fa-music"></i>
                    <span class="text-primary">MP3</span>PLAYER SHOP
                </a>

                <!-- Search Bar -->
                <div class="search-container">
                    <input type="text" placeholder="Search for product..." class="search-input" id="searchInput">
                    <div class="search-results" id="searchResults">
                        <!-- Live search results will appear here -->
                    </div>
                </div>

                <!-- Header Actions -->
                <div class="header-actions">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="/mp3/public/customer_dashboard.php" class="action-link">
                            <i class="fas fa-user"></i>
                            <span>Account</span>
                        </a>
                    <?php else: ?>
                        <a href="/mp3/public/login.php" class="action-link">
                            <i class="fas fa-user"></i>
                            <span>Account</span>
                        </a>
                    <?php endif; ?>
                    <a href="/mp3/public/wishlist.php" class="action-link">
                        <i class="far fa-heart"></i>
                        <span>Wishlist</span>
                        <?php if (!empty($wishlist_count)): ?>
                            <span class="wishlist-count"><?php echo $wishlist_count; ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="/mp3/public/cart.php" class="action-link">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Cart</span>
                        <?php if ($cart_count > 0): ?>
                            <span class="cart-count"><?php echo $cart_count; ?></span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <div class="nav-wrapper">
        <div class="container">
            <nav class="main-nav">
                <ul class="nav-links">
                    <li><a href="/mp3/public/index.php" <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'class="active"' : ''; ?>>Home</a></li>
                    <li><a href="/mp3/public/products.php" <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'class="active"' : ''; ?>>Shop</a></li>
                    <li><a href="/mp3/public/service.php" <?php echo basename($_SERVER['PHP_SELF']) == 'service.php' ? 'class="active"' : ''; ?>>Service</a></li>
                    <li><a href="/mp3/public/blogs.php" <?php echo basename($_SERVER['PHP_SELF']) == 'blogs.php' ? 'class="active"' : ''; ?>>Blogs</a></li>
                    <li><a href="/mp3/public/affiliate.php" <?php echo basename($_SERVER['PHP_SELF']) == 'affiliate.php' ? 'class="active"' : ''; ?>>Affiliate</a></li>
                    <li><a href="/mp3/public/online-programs.php" <?php echo basename($_SERVER['PHP_SELF']) == 'online-programs.php' ? 'class="active"' : ''; ?>>Online Programs</a></li>
                    <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin'): ?>
                        <li><a href="/mp3/admin/dashboard.php">Admin Dashboard</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </div>
    </header>
<div class="container">