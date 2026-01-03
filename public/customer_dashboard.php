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
if ($stmt === false) {
    die("Error preparing query: " . $conn->error);
}
$stmt->bind_param("s", $email);
if (!$stmt->execute()) {
    die("Error executing query: " . $stmt->error);
}
$result = $stmt->get_result();
$user = $result->fetch_assoc();
if (!$user) {
    die("User not found");
}
$user_id = $user['id'];

// Get recent orders
$orders_query = "SELECT * FROM orders 
                 WHERE user_id = ? 
                 ORDER BY placed_on DESC 
                 LIMIT 5";
$orders_stmt = $conn->prepare($orders_query);
if ($orders_stmt === false) {
    die("Error preparing orders query: " . $conn->error);
}
$orders_stmt->bind_param("i", $user_id);
if (!$orders_stmt->execute()) {
    die("Error executing orders query: " . $orders_stmt->error);
}
$orders = $orders_stmt->get_result();

// Get cart items
$cart_query = "SELECT c.*, p.name as product_name, p.price as product_price, p.image 
               FROM cart c 
               JOIN products p ON c.pid = p.id 
               WHERE c.user_id = ?";
$cart_stmt = $conn->prepare($cart_query);
if ($cart_stmt === false) {
    die("Error preparing cart query: " . $conn->error);
}
$cart_stmt->bind_param("i", $user_id);
if (!$cart_stmt->execute()) {
    die("Error executing cart query: " . $cart_stmt->error);
}
$cart_items = $cart_stmt->get_result();

// Get wishlist items
$wishlist_query = "SELECT w.*, p.name as product_name, p.price as product_price, p.image 
                   FROM wishlist w 
                   JOIN products p ON w.pid = p.id 
                   WHERE w.user_id = ?";
$wishlist_stmt = $conn->prepare($wishlist_query);
if ($wishlist_stmt === false) {
    die("Error preparing wishlist query: " . $conn->error);
}
$wishlist_stmt->bind_param("i", $user_id);
if (!$wishlist_stmt->execute()) {
    die("Error executing wishlist query: " . $wishlist_stmt->error);
}
$wishlist_items = $wishlist_stmt->get_result();

// Get recent messages
$messages_query = "SELECT * FROM message WHERE user_id = ? ORDER BY id DESC LIMIT 5";
$messages_stmt = $conn->prepare($messages_query);
if ($messages_stmt === false) {
    die("Error preparing messages query: " . $conn->error);
}
$messages_stmt->bind_param("i", $user_id);
if (!$messages_stmt->execute()) {
    die("Error executing messages query: " . $messages_stmt->error);
}
$messages = $messages_stmt->get_result();

// Get user's addresses
$address_query = "SELECT * FROM user_addresses WHERE user_id = ? ORDER BY is_default DESC, created_at DESC";
$address_stmt = $conn->prepare($address_query);
if ($address_stmt === false) {
    die("Error preparing address query: " . $conn->error);
}
$address_stmt->bind_param("i", $user_id);
if (!$address_stmt->execute()) {
    die("Error executing address query: " . $address_stmt->error);
}
$addresses = $address_stmt->get_result();

include '../includes/header.php';
?>

<link rel="stylesheet" href="../assets/css/dashboard-style.css">

<!-- Breadcrumb -->
<div class="container">
    <div class="breadcrumb">
        <a href="index.php"><i class="fas fa-home"></i> Home</a>
        <span>/</span>
        <a href="customer_dashboard.php" style="color: var(--primary);">My Account</a>
    </div>
</div>

<!-- Dashboard Content -->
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
                <a href="customer_dashboard.php" class="sidebar-link active">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                <a href="orders.php" class="sidebar-link">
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
            <h1 class="section-title">
                <i class="fas fa-tachometer-alt"></i>
                Dashboard
            </h1>
            
            <!-- Shipping Addresses -->
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-map-marker-alt"></i>
                    Shipping Addresses
                </h3>
                <a href="manage_addresses.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Manage Addresses
                </a>
            </div>

            <?php if ($addresses->num_rows > 0): ?>
            <div class="address-grid">
                <?php 
                $counter = 0;
                while($address = $addresses->fetch_assoc()): 
                    if ($counter >= 2) break; // Show only first 2 addresses
                ?>
                <div class="address-card">
                    <div class="address-card-header">
                        <div class="address-type">
                            <i class="fas <?= $address['address_type'] === 'home' ? 'fa-home' : ($address['address_type'] === 'office' ? 'fa-building' : 'fa-map-marker-alt') ?>"></i>
                            <?= ucfirst(htmlspecialchars($address['address_type'])) ?>
                            <?php if ($address['is_default']): ?>
                                <span class="default-badge">Default</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="address-details">
                        <p class="address-name"><strong><?= htmlspecialchars($address['name']) ?></strong></p>
                        <p class="address-phone"><?= htmlspecialchars($address['phone']) ?></p>
                        <p class="address-text">
                            <?= htmlspecialchars($address['street']) ?><br>
                            <?= htmlspecialchars($address['city']) ?>, <?= htmlspecialchars($address['state']) ?> <?= htmlspecialchars($address['postal_code']) ?><br>
                            <?= htmlspecialchars($address['country']) ?>
                        </p>
                    </div>
                </div>
                <?php 
                $counter++;
                endwhile; 
                if ($addresses->num_rows > 2):
                ?>
                <div class="address-card more-addresses">
                    <a href="manage_addresses.php" class="more-link">
                        <i class="fas fa-plus-circle"></i>
                        <span>View <?= $addresses->num_rows - 2 ?> More Addresses</span>
                    </a>
                </div>
                <?php endif; ?>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-map-marker-alt"></i>
                <h3>No addresses found</h3>
                <p>Add a new shipping address for easier checkout</p>
                <a href="manage_addresses.php" class="btn btn-primary" style="margin-top: 20px;">
                    <i class="fas fa-plus"></i> Add New Address
                </a>
            </div>
            <?php endif; ?>
            
            <!-- Recent Orders -->
            <h2 class="section-title">
                <i class="fas fa-shopping-bag"></i>
                Recent Orders
            </h2>
            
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
                        <td><?= htmlspecialchars($order['payment_status']) ?></td>
                        <td><?= htmlspecialchars($order['placed_on']) ?></td>
                        <td>
                            <a href="order_details.php?id=<?= $order['id'] ?>" class="view-btn">View</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <h3>Nothing to show...</h3>
                <p>You haven't placed any orders yet</p>
                <a href="products.php" class="btn btn-primary" style="margin-top: 20px;">
                    <i class="fas fa-shopping-cart"></i> Start Shopping
                </a>
            </div>
            <?php endif; ?>

            <!-- Cart Items -->
            <h2 class="section-title" style="margin-top: 40px;">
                <i class="fas fa-shopping-cart"></i>
                Shopping Cart
            </h2>
            
            <?php if ($cart_items->num_rows > 0): ?>
            <div class="cart-items">
                <?php while($item = $cart_items->fetch_assoc()): ?>
                <div class="product-card">
                    <div class="product-img">
                        <?php if ($item['image']): ?>
                            <img src="../assets/images/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                        <?php else: ?>
                            <i class="fas fa-music"></i>
                        <?php endif; ?>
                    </div>
                    <div class="product-details">
                        <h3 class="product-name"><?= htmlspecialchars($item['name']) ?></h3>
                        <div class="product-meta">
                            <span>Quantity: <?= $item['quantity'] ?></span>
                            <span>Price: Rs. <?= number_format($item['price'], 2) ?></span>
                        </div>
                        <div class="product-actions">
                            <a href="cart.php" class="btn btn-primary">
                                <i class="fas fa-shopping-cart"></i> View Cart
                            </a>
                            <form action="cart.php" method="post" style="display: inline;">
                                <input type="hidden" name="cart_id" value="<?= $item['id'] ?>">
                                <button type="submit" name="remove" class="btn btn-outline" 
                                        onclick="return confirm('Are you sure you want to remove this item?')">
                                    <i class="fas fa-trash"></i> Remove
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-shopping-cart"></i>
                <h3>Your cart is empty</h3>
                <p>Add items to your cart to purchase them</p>
                <a href="products.php" class="btn btn-primary" style="margin-top: 20px;">
                    <i class="fas fa-shopping-cart"></i> Shop Now
                </a>
            </div>
            <?php endif; ?>

            <!-- Wishlist Items -->
            <h2 class="section-title" style="margin-top: 40px;">
                <i class="fas fa-heart"></i>
                Wishlist
            </h2>
            
            <?php if ($wishlist_items->num_rows > 0): ?>
            <div class="wishlist-items">
                <?php while($item = $wishlist_items->fetch_assoc()): ?>
                <div class="product-card">
                    <div class="product-img">
                        <?php if ($item['image']): ?>
                            <img src="../assets/images/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                        <?php else: ?>
                            <i class="fas fa-music"></i>
                        <?php endif; ?>
                    </div>
                    <div class="product-details">
                        <h3 class="product-name"><?= htmlspecialchars($item['name']) ?></h3>
                        <div class="product-meta">
                            <span>Price: Rs. <?= number_format($item['price'], 2) ?></span>
                        </div>
                        <div class="product-actions">
                            <form action="cart.php" method="post" style="display: inline;">
                                <input type="hidden" name="pid" value="<?= $item['pid'] ?>">
                                <input type="hidden" name="name" value="<?= htmlspecialchars($item['name']) ?>">
                                <input type="hidden" name="price" value="<?= $item['price'] ?>">
                                <input type="hidden" name="image" value="<?= htmlspecialchars($item['image']) ?>">
                                <button type="submit" name="add_to_cart" class="btn btn-primary">
                                    <i class="fas fa-shopping-cart"></i> Add to Cart
                                </button>
                            </form>
                            <form action="wishlist.php" method="post" style="display: inline;">
                                <input type="hidden" name="wishlist_id" value="<?= $item['id'] ?>">
                                <button type="submit" name="delete" class="btn btn-outline">
                                    <i class="fas fa-trash"></i> Remove
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-heart"></i>
                <h3>Your wishlist is empty</h3>
                <p>Save items to your wishlist to buy them later</p>
                <a href="products.php" class="btn btn-primary" style="margin-top: 20px;">
                    <i class="fas fa-shopping-cart"></i> Browse Products
                </a>
            </div>
            <?php endif; ?>

            <!-- Recent Messages -->
            <h2 class="section-title" style="margin-top: 40px;">
                <i class="fas fa-envelope"></i>
                Recent Messages
            </h2>
            
            <?php if ($messages->num_rows > 0): ?>
            <div class="messages-list">
                <?php while($message = $messages->fetch_assoc()): ?>
                <div class="message-card">
                    <div class="message-header">
                        <div class="message-info">
                            <h3><?= htmlspecialchars($message['name']) ?></h3>
                            <p class="message-meta">
                                <?= htmlspecialchars($message['email']) ?>
                                <?php if($message['number']): ?>
                                    • <?= htmlspecialchars($message['number']) ?>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                    <div class="message-content">
                        <?= nl2br(htmlspecialchars($message['message'])) ?>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-envelope"></i>
                <h3>No messages</h3>
                <p>You haven't sent any messages yet</p>
                <a href="contact.php" class="btn btn-primary" style="margin-top: 20px;">
                    <i class="fas fa-paper-plane"></i> Contact Us
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>