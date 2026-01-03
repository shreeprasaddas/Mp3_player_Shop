<?php
session_start();
include '../includes/session.php';
require_once '../config/db.php';
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../public/index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mp3 Player Shop - Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin-dashboard.css">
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
            <a href="dashboard.php" class="menu-item active">
                <i class="fas fa-chart-line"></i>
                <span class="menu-text">Dashboard</span>
            </a>
            <a href="products.php" class="menu-item">
                <i class="fas fa-headphones-alt"></i>
                <span class="menu-text">MP3 Players</span>
            </a>
            <a href="attribute_groups.php" class="menu-item">
                <i class="fas fa-layer-group"></i>
                <span class="menu-text">Attribute Groups</span>
            </a>
            <a href="attributes.php" class="menu-item">
                <i class="fas fa-tags"></i>
                <span class="menu-text">Attributes</span>
            </a>
            <a href="categories.php" class="menu-item">
                <i class="fas fa-folder"></i>
                <span class="menu-text">Categories</span>
            </a>
            <a href="home_banner.php" class="menu-item">
                <i class="fas fa-image"></i>
                <span class="menu-text">Home Banner</span>
            </a>
            <a href="blogs.php" class="menu-item">
                <i class="fas fa-blog"></i>
                <span class="menu-text">Blogs</span>
            </a>
            <a href="add_blog.php" class="menu-item">
                <i class="fas fa-plus-circle"></i>
                <span class="menu-text">Add Blog</span>
            </a>
            <a href="orders.php" class="menu-item">
                <i class="fas fa-shopping-cart"></i>
                <span class="menu-text">Orders</span>
            </a>
            <a href="affiliates.php" class="menu-item">
                <i class="fas fa-users"></i>
                <span class="menu-text">Affiliate Users</span>
            </a>
            
            <div class="menu-title">System</div>
            <a href="settings.php" class="menu-item">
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
        <div class="header">
            <div class="page-title">
                <h1>Dashboard</h1>
                <p>Welcome back, <?php echo $_SESSION['name']; ?></p>
            </div>
            
            <div class="header-actions">
                <div class="action-btn">
                    <i class="fas fa-bell"></i>
                </div>
                <div class="action-btn">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="user-profile">
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['name'], 0, 1)); ?></div>
                    <div class="user-info">
                        <div class="user-name"><?php echo $_SESSION['name']; ?></div>
                        <div class="user-role">Admin</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <?php
            // Total Customers
            $total_customers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE user_type='customer'"));
            // Total Products
            $total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM products"));
            // Total Orders
            $total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders"));
            // Recent Orders (last 30 days)
            $recent_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE placed_on >= DATE_SUB(NOW(), INTERVAL 30 DAY)"));
            ?>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-value"><?php echo $total_customers['count']; ?></div>
                <div class="stat-title">Total Customers</div>
                <div class="trend up">
                    <i class="fas fa-arrow-up"></i> Active users this month
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-headphones-alt"></i>
                </div>
                <div class="stat-value"><?php echo $total_products['count']; ?></div>
                <div class="stat-title">MP3 Players</div>
                <div class="trend up">
                    <i class="fas fa-arrow-up"></i> Products in store
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stat-value"><?php echo $total_orders['count']; ?></div>
                <div class="stat-title">Total Orders</div>
                <div class="trend up">
                    <i class="fas fa-arrow-up"></i> Lifetime orders
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-value"><?php echo $recent_orders['count']; ?></div>
                <div class="stat-title">Recent Orders</div>
                <div class="trend up">
                    <i class="fas fa-arrow-up"></i> Last 30 days
                </div>
            </div>
        </div>

        <!-- Recent Products -->
        <div class="data-table">
            <div class="table-header">
                <h2 class="section-title">
                    <i class="fas fa-headphones-alt"></i>
                    Recent Products
                </h2>
                <div class="table-actions">
                    <a href="add_product.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add New
                    </a>
                </div>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Details</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $recentProducts = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 5");
                    while ($row = mysqli_fetch_assoc($recentProducts)) {
                        echo "<tr>";
                        echo "<td><img src='../assets/images/{$row['image']}' width='40' height='40' style='object-fit: cover; border-radius: 4px;'></td>";
                        echo "<td>{$row['name']}</td>";
                        echo "<td>\${$row['price']}</td>";
                        echo "<td>{$row['details']}</td>";
                        echo "<td class='action-cell'>
                                <div class='action-icon' onclick='editItem({$row['id']})'>
                                    <i class='fas fa-edit'></i>
                                </div>
                                <div class='action-icon' onclick='deleteItem({$row['id']})'>
                                    <i class='fas fa-trash'></i>
                                </div>
                            </td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Recent Orders -->
        <div class="data-table">
            <div class="table-header">
                <h2 class="section-title">
                    <i class="fas fa-shopping-cart"></i>
                    Recent Orders
                </h2>
                <div class="table-actions">
                    <a href="orders.php" class="btn btn-outline">
                        <i class="fas fa-eye"></i> View All
                    </a>
                </div>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $recentOrders = mysqli_query($conn, "SELECT orders.*, users.name as customer_name 
                                                        FROM orders 
                                                        JOIN users ON orders.user_id = users.id 
                                                        ORDER BY orders.placed_on DESC LIMIT 5");
                    
                    if (mysqli_num_rows($recentOrders) > 0) {
                        while ($row = mysqli_fetch_assoc($recentOrders)) {
                            $status_class = strtolower($row['payment_status']) == 'completed' ? 'active' : 'pending';
                            echo "<tr>";
                            echo "<td>#{$row['id']}</td>";
                            echo "<td>{$row['customer_name']}</td>";
                            echo "<td>" . date('M d, Y', strtotime($row['placed_on'])) . "</td>";
                            echo "<td>\${$row['total_price']}</td>";
                            echo "<td><span class='status {$status_class}'>{$row['payment_status']}</span></td>";
                            echo "<td class='action-cell'>
                                    <div class='action-icon' onclick='viewOrder({$row['id']})'>
                                        <i class='fas fa-eye'></i>
                                    </div>
                                </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align: center;'>No orders found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

    <script>
    function editItem(id) {
        window.location.href = 'edit_product.php?id=' + id;
    }
    
    function deleteItem(id) {
        if(confirm('Are you sure you want to delete this item?')) {
            window.location.href = 'delete_product.php?id=' + id;
        }
    }
    
    function viewOrder(id) {
        window.location.href = 'view_order.php?id=' + id;
    }
    </script>
</body>
</html>
?>
