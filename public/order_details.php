<?php
require_once '../includes/session.php';
require_once '../config/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if order ID is provided
if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit();
}

$order_id = (int)$_GET['id'];

// Get user information
$user_query = "SELECT * FROM users WHERE id = ?";
$user_stmt = $conn->prepare($user_query);
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user = $user_stmt->get_result()->fetch_assoc();

// Get order details
$order_query = "SELECT o.*, ua.name as shipping_name, 
                ua.phone as shipping_phone, ua.street as shipping_street,
                ua.city as shipping_city, ua.state as shipping_state,
                ua.postal_code as shipping_postal_code, ua.country as shipping_country
                FROM orders o
                LEFT JOIN user_addresses ua ON o.shipping_address_id = ua.id
                WHERE o.id = ? AND o.user_id = ?";
$order_stmt = $conn->prepare($order_query);
$order_stmt->bind_param("ii", $order_id, $user_id);
$order_stmt->execute();
$order = $order_stmt->get_result()->fetch_assoc();

// If order not found or doesn't belong to user
if (!$order) {
    header("Location: orders.php");
    exit();
}

// Get order products
$products_query = "SELECT op.*, p.name, p.image, p.price as unit_price
                  FROM order_products op
                  JOIN products p ON op.product_id = p.id
                  WHERE op.order_id = ?";
$products_stmt = $conn->prepare($products_query);
$products_stmt->bind_param("i", $order_id);
$products_stmt->execute();
$products = $products_stmt->get_result();

include '../includes/header.php';
?>

<link rel="stylesheet" href="../assets/css/dashboard-style.css">
<link rel="stylesheet" href="../assets/css/order-details.css">

<!-- Breadcrumb -->
<div class="container">
    <div class="breadcrumb">
        <a href="index.php"><i class="fas fa-home"></i> Home</a>
        <span>/</span>
        <a href="customer_dashboard.php">My Account</a>
        <span>/</span>
        <a href="orders.php">My Orders</a>
        <span>/</span>
        <a href="order_details.php?id=<?= $order_id ?>" style="color: var(--primary);">Order #<?= $order_id ?></a>
    </div>
</div>

<!-- Order Details Content -->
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
                <a href="edit_profile.php" class="sidebar-link">
                    <i class="fas fa-user"></i>
                    <span>Account Details</span>
                </a>
                <a href="cart.php" class="sidebar-link">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Cart</span>
                </a>
                <a href="products.php" class="sidebar-link">
                    <i class="fas fa-music"></i>
                    <span>Browse MP3 Players</span>
                </a>
                <a href="logout.php" class="sidebar-link">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="dashboard-main">
            <div class="content-header">
                <h1 class="section-title">
                    <i class="fas fa-shopping-bag"></i>
                    Order Details #<?= $order_id ?>
                </h1>
                <div class="order-actions">
                    <?php if ($order['payment_status'] === 'pending'): ?>
                        <a href="cancel_order.php?id=<?= $order_id ?>" class="btn btn-outline" 
                           onclick="return confirm('Are you sure you want to cancel this order?')">
                            <i class="fas fa-times"></i> Cancel Order
                        </a>
                    <?php endif; ?>
                    <button class="btn btn-primary" onclick="window.print()">
                        <i class="fas fa-print"></i> Print Order
                    </button>
                </div>
            </div>

            <div class="order-details-grid">
                <!-- Order Summary -->
                <div class="order-summary card">
                    <h3 class="card-title"><i class="fas fa-info-circle"></i> Order Summary</h3>
                    <div class="summary-grid">
                        <div class="summary-item">
                            <span class="label">Order Date:</span>
                            <span class="value"><?= date('M d, Y', strtotime($order['placed_on'])) ?></span>
                        </div>
                        <div class="summary-item">
                            <span class="label">Order Status:</span>
                            <span class="value status-badge <?= strtolower($order['payment_status']) ?>">
                                <?= ucfirst($order['payment_status']) ?>
                            </span>
                        </div>
                        <div class="summary-item">
                            <span class="label">Payment Method:</span>
                            <span class="value"><?= ucfirst($order['payment_method']) ?></span>
                        </div>
                        <div class="summary-item">
                            <span class="label">Payment Status:</span>
                            <span class="value"><?= ucfirst($order['payment_status']) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="shipping-address card">
                    <h3 class="card-title"><i class="fas fa-shipping-fast"></i> Shipping Information</h3>
                    <div class="address-details">
                        <p class="name"><?= htmlspecialchars($order['shipping_name']) ?></p>
                        <p class="phone"><?= htmlspecialchars($order['shipping_phone']) ?></p>
                        <p class="address">
                            <?= htmlspecialchars($order['shipping_street']) ?><br>
                            <?= htmlspecialchars($order['shipping_city']) ?>, 
                            <?= htmlspecialchars($order['shipping_state']) ?> 
                            <?= htmlspecialchars($order['shipping_postal_code']) ?><br>
                            <?= htmlspecialchars($order['shipping_country']) ?>
                        </p>
                    </div>
                </div>

                <!-- Price Summary -->
                <div class="price-summary card">
                    <h3 class="card-title"><i class="fas fa-calculator"></i> Price Details</h3>
                    <div class="price-details">
                        <div class="price-row">
                            <span>Subtotal</span>
                            <span>Rs. <?= number_format($order['total_price'] - $order['shipping_cost'], 2) ?></span>
                        </div>
                        <div class="price-row">
                            <span>Shipping</span>
                            <span>Rs. <?= number_format($order['shipping_cost'], 2) ?></span>
                        </div>
                        <?php if ($order['discount'] > 0): ?>
                        <div class="price-row discount">
                            <span>Discount</span>
                            <span>-Rs. <?= number_format($order['discount'], 2) ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="price-row total">
                            <span>Total</span>
                            <span>Rs. <?= number_format($order['total_price'], 2) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Products -->
            <div class="order-products card">
                <h3 class="card-title"><i class="fas fa-box-open"></i> Order Items</h3>
                <div class="products-list">
                    <?php while ($product = $products->fetch_assoc()): ?>
                        <div class="product-item">
                            <div class="product-image">
                                <?php if ($product['image']): ?>
                                    <img src="../assets/images/<?= htmlspecialchars($product['image']) ?>" 
                                         alt="<?= htmlspecialchars($product['name']) ?>">
                                <?php else: ?>
                                    <i class="fas fa-music"></i>
                                <?php endif; ?>
                            </div>
                            <div class="product-details">
                                <h4 class="product-name"><?= htmlspecialchars($product['name']) ?></h4>
                                <div class="product-meta">
                                    <span class="quantity">Qty: <?= $product['quantity'] ?></span>
                                    <span class="price">Rs. <?= number_format($product['unit_price'], 2) ?> each</span>
                                </div>
                            </div>
                            <div class="product-total">
                                Rs. <?= number_format($product['quantity'] * $product['unit_price'], 2) ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <!-- Order Timeline -->
            <div class="order-timeline card">
                <h3 class="card-title"><i class="fas fa-history"></i> Order Timeline</h3>
                <div class="timeline">
                    <div class="timeline-item <?= in_array($order['payment_status'], ['pending', 'processing', 'shipped', 'delivered']) ? 'active' : '' ?>">
                        <div class="timeline-icon"><i class="fas fa-check"></i></div>
                        <div class="timeline-content">
                            <h4>Order Placed</h4>
                            <p><?= date('M d, Y h:i A', strtotime($order['placed_on'])) ?></p>
                        </div>
                    </div>
                    <div class="timeline-item <?= in_array($order['payment_status'], ['processing', 'shipped', 'delivered']) ? 'active' : '' ?>">
                        <div class="timeline-icon"><i class="fas fa-cog"></i></div>
                        <div class="timeline-content">
                            <h4>Processing</h4>
                            <?php if ($order['payment_status'] === 'processing'): ?>
                                <p>Your order is being processed</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="timeline-item <?= in_array($order['payment_status'], ['shipped', 'delivered']) ? 'active' : '' ?>">
                        <div class="timeline-icon"><i class="fas fa-truck"></i></div>
                        <div class="timeline-content">
                            <h4>Shipped</h4>
                            <?php if ($order['payment_status'] === 'shipped'): ?>
                                <p>Your order is on the way</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="timeline-item <?= $order['payment_status'] === 'delivered' ? 'active' : '' ?>">
                        <div class="timeline-icon"><i class="fas fa-box"></i></div>
                        <div class="timeline-content">
                            <h4>Delivered</h4>
                            <?php if ($order['payment_status'] === 'delivered'): ?>
                                <p>Order has been delivered</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
