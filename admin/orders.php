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
    <title>Orders - Admin Dashboard</title>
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
            <a href="dashboard.php" class="menu-item">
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
            <a href="orders.php" class="menu-item active">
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
                <h1>Orders Management</h1>
                <p>View and manage all orders</p>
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

        <!-- Orders Table -->
        <div class="data-table">
            <div class="table-header">
                <h2 class="section-title">
                    <i class="fas fa-shopping-cart"></i>
                    All Orders
                </h2>
                <div class="table-actions">
                    <button class="btn btn-outline" onclick="exportOrders()">
                        <i class="fas fa-download"></i> Export
                    </button>
                    <button class="btn btn-outline" onclick="filterOrders()">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                </div>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Products</th>
                        <th>Total Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($conn, "SELECT orders.*, users.name as customer_name 
                                                 FROM orders 
                                                 JOIN users ON orders.user_id = users.id 
                                                 ORDER BY placed_on DESC");
                    
                    if (!$result) {
                        echo "<tr><td colspan='7' style='text-align: center;'>Error fetching orders: " . mysqli_error($conn) . "</td></tr>";
                    } else if (mysqli_num_rows($result) == 0) {
                        echo "<tr><td colspan='7' style='text-align: center;'>No orders found</td></tr>";
                    } else {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $status_class = strtolower($row['payment_status']) == 'completed' ? 'active' : 'pending';
                            $orderId = (int)$row['id'];
                            $currentStatus = htmlspecialchars($row['payment_status']);
                            echo "<tr>";
                            echo "<td>#{$orderId}</td>";
                            echo "<td>{$row['customer_name']}</td>";
                            echo "<td>{$row['total_products']}</td>";
                            echo "<td>\${$row['total_price']}</td>";
                            echo "<td>" . date('M d, Y', strtotime($row['placed_on'])) . "</td>";
                            echo "<td><span class='status {$status_class}'>" . $currentStatus . "</span></td>";

                            // Inline status form
                            echo "<td class='action-cell'>
                                    <div class='action-icon' onclick='viewOrder({$orderId})'>
                                        <i class='fas fa-eye'></i>
                                    </div>
                                    <form method='post' action='update_order_status.php' style='display:inline-block; margin:0 8px;'>
                                        <input type='hidden' name='id' value='" . $orderId . "'>
                                        <select name='status' onchange='this.form.submit()' style='padding:6px; border-radius:6px;'>
                                            " . ("<option value='pending' " . ($currentStatus=='pending'?'selected':'') . ">Pending</option>") . "
                                            " . ("<option value='processing' " . ($currentStatus=='processing'?'selected':'') . ">Processing</option>") . "
                                            " . ("<option value='shipped' " . ($currentStatus=='shipped'?'selected':'') . ">Shipped</option>") . "
                                            " . ("<option value='delivered' " . ($currentStatus=='delivered'?'selected':'') . ">Delivered</option>") . "
                                            " . ("<option value='cancelled' " . ($currentStatus=='cancelled'?'selected':'') . ">Cancelled</option>") . "
                                            " . ("<option value='completed' " . ($currentStatus=='completed'?'selected':'') . ">Completed</option>") . "
                                        </select>
                                    </form>
                                    <div class='action-icon' onclick='deleteOrder({$orderId})'>
                                        <i class='fas fa-trash'></i>
                                    </div>
                                </td>";
                            echo "</tr>";
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

    <script>
    function viewOrder(id) {
        window.location.href = 'view_order.php?id=' + id;
    }
    
    function updateStatus(id) {
        // Implement status update functionality
        const newStatus = prompt('Enter new status (completed/pending):');
        if (newStatus && ['completed', 'pending'].includes(newStatus.toLowerCase())) {
            window.location.href = 'update_order_status.php?id=' + id + '&status=' + newStatus.toLowerCase();
        }
    }
    
    function deleteOrder(id) {
        if(confirm('Are you sure you want to delete this order? This action cannot be undone.')) {
            window.location.href = 'delete_order.php?id=' + id;
        }
    }

    function exportOrders() {
        // Implement export functionality
        alert('Export functionality will be implemented here');
    }

    function filterOrders() {
        // Implement filter functionality
        alert('Filter functionality will be implemented here');
    }
    </script>
</body>
</html>