<?php
require_once '../includes/session.php';
require_once '../config/db.php';

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

// Get user information
$email = $_SESSION['email'];
$query = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    header("Location: login.php");
    exit();
}

// Get orders
$user_id = $user['id'];
$orders_query = "SELECT * FROM orders WHERE user_id = ? ORDER BY placed_on DESC";
$orders_stmt = $conn->prepare($orders_query);
$orders_stmt->bind_param("i", $user_id);
$orders_stmt->execute();
$orders = $orders_stmt->get_result();

include '../includes/header.php';
?>

<link rel="stylesheet" href="../assets/css/dashboard-style.css">

<!-- Breadcrumb -->
<div class="container">
    <div class="breadcrumb">
        <a href="index.php"><i class="fas fa-home"></i> Home</a>
        <span>/</span>
        <a href="customer_dashboard.php">My Account</a>
        <span>/</span>
        <a href="orders.php" style="color: var(--primary);">My Orders</a>
    </div>
</div>

<!-- Main Content -->
<div class="container">
    <div class="dashboard-content">
        <!-- Sidebar -->
        <div class="dashboard-sidebar">
            <div class="user-profile">
                <div class="user-avatar"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
                <h2 class="user-name"><?= htmlspecialchars($user['name']) ?></h2>
                <p class="user-email"><?= htmlspecialchars($user['email']) ?></p>
                <p class="user-type"><?= ucfirst(htmlspecialchars($user['user_type'])) ?></p>
            </div>
            
            <div class="sidebar-menu">
                <a href="customer_dashboard.php" class="sidebar-link">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                <a href="orders.php" class="sidebar-link active">
                    <i class="fas fa-shopping-bag"></i>
                    <span>Orders</span>
                </a>
                <a href="manage_addresses.php" class="sidebar-link">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Addresses</span>
                </a>
                <a href="edit_profile.php" class="sidebar-link">
                    <i class="fas fa-user"></i>
                    <span>Account Details</span>
                </a>
                <a href="cart.php" class="sidebar-link">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Cart</span>
                </a>
                <a href="logout.php" class="sidebar-link">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="dashboard-main">
            <h1 class="section-title">
                <i class="fas fa-shopping-bag"></i>
                My Orders
            </h1>
            
            <?php if ($orders->num_rows > 0): ?>
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Products</th>
                        <th>Total Price</th>
                        <th>Payment Status</th>
                        <th>Order Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($order = $orders->fetch_assoc()): ?>
                    <tr>
                        <td class="order-id">#<?= $order['id'] ?></td>
                        <td><?= htmlspecialchars($order['total_products']) ?></td>
                        <td>Rs. <?= number_format($order['total_price'], 2) ?></td>
                        <td>
                            <span class="status-badge <?= strtolower($order['payment_status']) ?>">
                                <?= htmlspecialchars($order['payment_status']) ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($order['placed_on']) ?></td>
                        <td>
                            <a href="order_details.php?id=<?= $order['id'] ?>" class="btn btn-outline btn-sm">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-shopping-bag"></i>
                <h3>No orders found</h3>
                <p>You haven't placed any orders yet</p>
                <a href="products.php" class="btn btn-primary" style="margin-top: 20px;">
                    <i class="fas fa-shopping-cart"></i> Start Shopping
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    /* Additional Styles for Orders Page */
    .status-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 0.85rem;
        font-weight: 500;
        text-transform: capitalize;
    }

    .status-badge.pending {
        background: rgba(255, 193, 7, 0.1);
        color: #ffc107;
        border: 1px solid #ffc107;
    }

    .status-badge.completed {
        background: rgba(40, 167, 69, 0.1);
        color: #28a745;
        border: 1px solid #28a745;
    }

    .status-badge.cancelled {
        background: rgba(220, 53, 69, 0.1);
        color: #dc3545;
        border: 1px solid #dc3545;
    }

    .btn-sm {
        padding: 6px 12px;
        font-size: 0.85rem;
    }

    @media (max-width: 768px) {
        .orders-table {
            display: block;
            overflow-x: auto;
            white-space: nowrap;
        }
    }
</style>

<?php include '../includes/footer.php'; ?>
