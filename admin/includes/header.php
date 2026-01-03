<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../public/login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MP3 Player Shop - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin-dashboard.css">
    <?php
    // Add page specific CSS
    $current_page = basename($_SERVER['PHP_SELF'], '.php');
    if (file_exists("assets/css/admin-{$current_page}.css")) {
        echo "<link rel='stylesheet' href='assets/css/admin-{$current_page}.css'>";
    }
    ?>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="logo-area">
            <div class="logo">
                <i class="fas fa-music"></i>
                <span class="logo-text">MP3<span>PLAYER SHOP</span></span>
            </div>
        </div>

        <div class="sidebar-menu">
            <div class="menu-title">Main Menu</div>
            <a href="dashboard.php" class="menu-item <?php echo $current_page == 'dashboard' ? 'active' : ''; ?>">
                <i class="fas fa-chart-line"></i>
                <span class="menu-text">Dashboard</span>
            </a>
            <a href="products.php" class="menu-item <?php echo $current_page == 'products' ? 'active' : ''; ?>">
                <i class="fas fa-headphones-alt"></i>
                <span class="menu-text">MP3 Players</span>
            </a>
            <a href="attribute_groups.php" class="menu-item <?php echo $current_page == 'attribute_groups' ? 'active' : ''; ?>">
                <i class="fas fa-layer-group"></i>
                <span class="menu-text">Attribute Groups</span>
            </a>
            <a href="attributes.php" class="menu-item <?php echo $current_page == 'attributes' ? 'active' : ''; ?>">
                <i class="fas fa-tags"></i>
                <span class="menu-text">Attributes</span>
            </a>
            <a href="categories.php" class="menu-item <?php echo $current_page == 'categories' ? 'active' : ''; ?>">
                <i class="fas fa-folder"></i>
                <span class="menu-text">Categories</span>
            </a>
            <a href="home_banner.php" class="menu-item <?php echo $current_page == 'home_banner' ? 'active' : ''; ?>">
                <i class="fas fa-image"></i>
                <span class="menu-text">Home Banner</span>
            </a>
            <a href="blogs.php" class="menu-item <?php echo $current_page == 'blogs' ? 'active' : ''; ?>">
                <i class="fas fa-blog"></i>
                <span class="menu-text">Blogs</span>
            </a>
            <a href="add_blog.php" class="menu-item <?php echo $current_page == 'add_blog' ? 'active' : ''; ?>">
                <i class="fas fa-plus-circle"></i>
                <span class="menu-text">Add Blog</span>
            </a>
            <a href="orders.php" class="menu-item <?php echo $current_page == 'orders' ? 'active' : ''; ?>">
                <i class="fas fa-shopping-cart"></i>
                <span class="menu-text">Orders</span>
            </a>
            <a href="affiliates.php" class="menu-item <?php echo $current_page == 'affiliates' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i>
                <span class="menu-text">Affiliate Users</span>
            </a>

            <div class="menu-title">System</div>
            <a href="settings.php" class="menu-item <?php echo $current_page == 'settings' ? 'active' : ''; ?>">
                <i class="fas fa-cog"></i>
                <span class="menu-text">Settings</span>
            </a>
            <a href="logout.php" class="menu-item">
                <i class="fas fa-sign-out-alt"></i>
                <span class="menu-text">Logout</span>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">