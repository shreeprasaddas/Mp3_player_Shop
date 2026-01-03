<?php
require_once '../includes/session.php';
require_once '../config/db.php';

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

$user_id = $user['id'];
$success_message = '';
$error_message = '';

// Handle Add to Cart
if (isset($_GET['add'])) {
    $pid = intval($_GET['add']);
    $qty = isset($_GET['qty']) ? max(1, intval($_GET['qty'])) : 1;

    // Get product details
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $pid);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if ($product) {
        // Check if product already in cart
        $stmt = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND pid = ?");
        $stmt->bind_param("ii", $user_id, $pid);
        $stmt->execute();
        $cart_item = $stmt->get_result()->fetch_assoc();

        if ($cart_item) {
            // Update quantity
            $new_qty = $cart_item['quantity'] + $qty;
            $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            $stmt->bind_param("ii", $new_qty, $cart_item['id']);
            if ($stmt->execute()) {
                $success_message = "Cart updated successfully!";
            }
        } else {
            // Insert new item
            $stmt = $conn->prepare("INSERT INTO cart (user_id, pid, name, price, quantity, image) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iisdis", $user_id, $pid, $product['name'], $product['price'], $qty, $product['image']);
            if ($stmt->execute()) {
                $success_message = "Item added to cart!";
            }
        }
    }
    header("Location: cart.php");
    exit();
}

// Handle Remove from Cart
if (isset($_POST['remove'])) {
    $cart_id = intval($_POST['cart_id']);
    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $cart_id, $user_id);
    if ($stmt->execute()) {
        $success_message = "Item removed from cart!";
    }
}

// Get cart items
$stmt = $conn->prepare("SELECT c.*, p.image as product_image FROM cart c LEFT JOIN products p ON c.pid = p.id WHERE c.user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_result = $stmt->get_result();

include '../includes/header.php';
?>

<link rel="stylesheet" href="../assets/css/dashboard-style.css">
<link rel="stylesheet" href="../assets/css/cart.css">

<!-- Breadcrumb -->
<div class="container">
    <div class="breadcrumb">
        <a href="index.php"><i class="fas fa-home"></i> Home</a>
        <span>/</span>
        <a href="customer_dashboard.php">My Account</a>
        <span>/</span>
        <a href="cart.php" style="color: var(--primary);">Shopping Cart</a>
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
                <a href="orders.php" class="sidebar-link">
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
                <a href="cart.php" class="sidebar-link active">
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
            <div class="content-header">
                <h1 class="section-title">
                    <i class="fas fa-shopping-cart"></i>
                    Shopping Cart
                </h1>
            </div>

            <?php if ($success_message): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success_message) ?></div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error_message) ?></div>
            <?php endif; ?>

            <?php if ($cart_result->num_rows > 0): ?>
                <div class="cart-items">
                    <?php 
                    $total = 0;
                    while ($row = $cart_result->fetch_assoc()):
                        $line_total = $row['price'] * $row['quantity'];
                        $total += $line_total;
                    ?>
                    <div class="cart-item">
                        <div class="product-card">
                            <div class="product-img">
                                <?php if ($row['image']): ?>
                                    <img src="../assets/images/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                                <?php else: ?>
                                    <i class="fas fa-music"></i>
                                <?php endif; ?>
                            </div>
                            <div class="product-info">
                                <h3 class="product-name"><?= htmlspecialchars($row['name']) ?></h3>
                                <div class="product-meta">
                                    <span class="product-price">Price: Rs. <?= number_format($row['price'], 2) ?></span>
                                    <span class="product-quantity">Quantity: <?= $row['quantity'] ?></span>
                                    <span class="subtotal">Subtotal: Rs. <?= number_format($line_total, 2) ?></span>
                                </div>
                                <div class="product-actions">
                                    <form method="POST">
                                        <input type="hidden" name="cart_id" value="<?= $row['id'] ?>">
                                        <button type="submit" name="remove" class="btn btn-outline btn-danger" 
                                                onclick="return confirm('Are you sure you want to remove this item?')">
                                            <i class="fas fa-trash"></i> Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>

                <div class="cart-summary">
                    <div class="summary-header">Order Summary</div>
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>Rs. <?= number_format($total, 2) ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span>Free</span>
                    </div>
                    <div class="summary-total">
                        <span>Total Amount</span>
                        <span class="total-amount">Rs. <?= number_format($total, 2) ?></span>
                    </div>
                    <div class="summary-actions">
                        <a href="products.php" class="btn btn-outline">
                            <i class="fas fa-arrow-left"></i> Continue Shopping
                        </a>
                        <a href="checkout.php" class="btn btn-primary">
                            <i class="fas fa-shopping-bag"></i> Proceed to Checkout
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-shopping-cart"></i>
                    <h3>Your cart is empty</h3>
                    <p>Looks like you haven't added anything to your cart yet</p>
                    <a href="products.php" class="btn btn-primary" style="margin-top: 20px;">
                        <i class="fas fa-shopping-bag"></i> Browse Products
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>