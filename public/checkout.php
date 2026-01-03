<?php
session_start();
include '../config/db.php';
include '../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<div class='checkout-container'><p>Please <a href='login.php'>login</a> to checkout.</p></div>";
    include '../includes/footer.php';
    exit();
}

$user_id = $_SESSION['user_id'];

// Get cart items
$cart_query = "SELECT c.*, p.name as product_name, p.image as product_image, p.price as product_price 
               FROM cart c 
               LEFT JOIN products p ON c.pid = p.id 
               WHERE c.user_id = ?";

$cart_stmt = $conn->prepare($cart_query);
if (!$cart_stmt) {
    die("Error preparing cart query: " . $conn->error);
}

$cart_stmt->bind_param("i", $user_id);
$cart_stmt->execute();
$cart_result = $cart_stmt->get_result();

$total_price = 0;
$cart_items = [];
while ($row = mysqli_fetch_assoc($cart_result)) {
    $cart_items[] = $row;
    $total_price += $row['product_price'] * $row['quantity'];
}
$cart_stmt->close();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $number = mysqli_real_escape_string($conn, $_POST['number']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $method = mysqli_real_escape_string($conn, $_POST['method']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $total_products = [];
    foreach ($cart_items as $item) {
        $total_products[] = $item['product_name'] . ' (x' . $item['quantity'] . ')';
    }
    $total_products_str = implode(', ', $total_products);
    $placed_on = date('Y-m-d H:i:s');
    $payment_status = 'Pending';

    $order_sql = "INSERT INTO orders (user_id, name, number, email, method, address, total_products, total_price, placed_on, payment_status) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($order_sql);
    $stmt->bind_param("issssssdss", $user_id, $name, $number, $email, $method, $address, $total_products_str, $total_price, $placed_on, $payment_status);
    $stmt->execute();

    // Clear cart
    mysqli_query($conn, "DELETE FROM cart WHERE user_id=$user_id");
    header("Location: thankyou.php");
    exit();
}

// Get user details for pre-filling the form
$user_query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($user_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_result = $stmt->get_result();
$user_data = $user_result->fetch_assoc();
?>

<div class="checkout-container">
    <div class="checkout-header">
        <h1>Checkout</h1>
        <p>Complete your purchase by providing your shipping and payment details</p>
    </div>

    <div class="checkout-grid">
        <div class="checkout-form">
            <div class="note-section">
                <i class="fas fa-info-circle note-icon"></i>
                <div class="note-text">
                    All fields marked with an asterisk (*) are required.
                </div>
            </div>

            <form method="post" id="checkout-form">
                <div class="form-section">
                    <h2><i class="fas fa-user"></i> Personal Information</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" class="form-input" required 
                                   value="<?php echo htmlspecialchars($user_data['name'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" class="form-input" required 
                                   value="<?php echo htmlspecialchars($user_data['email'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="number">Phone Number *</label>
                            <input type="tel" id="number" name="number" class="form-input" required 
                                   value="<?php echo htmlspecialchars($user_data['phone'] ?? ''); ?>">
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h2><i class="fas fa-map-marker-alt"></i> Shipping Address</h2>
                    <div class="form-group full-width">
                        <label for="address">Complete Address *</label>
                        <input type="text" id="address" name="address" class="form-input" required 
                               placeholder="Street address, City, State, Zip code">
                    </div>
                </div>

                <div class="form-section">
                    <h2><i class="fas fa-credit-card"></i> Payment Method</h2>
                    <div class="payment-options">
                        <label class="payment-option selected">
                            <input type="radio" name="method" value="Cash on Delivery" checked hidden>
                            <div class="payment-icon"><i class="fas fa-money-bill-wave"></i></div>
                            <div class="payment-title">Cash on Delivery</div>
                            <div class="payment-desc">Pay when you receive</div>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="method" value="Card Payment" hidden>
                            <div class="payment-icon"><i class="fas fa-credit-card"></i></div>
                            <div class="payment-title">Card Payment</div>
                            <div class="payment-desc">Coming soon</div>
                        </label>
                    </div>
                </div>
            </form>
        </div>

        <div class="order-summary">
            <h2 class="section-title"><i class="fas fa-shopping-cart"></i> Order Summary</h2>
            
            <?php 
            if (empty($cart_items)) {
                echo '<div class="note-section">
                    <i class="fas fa-shopping-cart note-icon"></i>
                    <div class="note-text">Your cart is empty</div>
                </div>';
            } else {
                foreach ($cart_items as $item) {
                    echo '<div class="order-item">
                        <div class="order-image">
                            <img src="' . (!empty($item['product_image']) ? '../assets/images/' . $item['product_image'] : '../assets/images/default-product.jpg') . '" 
                                 alt="' . htmlspecialchars($item['product_name']) . '">
                        </div>
                        <div class="order-details">
                            <div class="order-name">' . htmlspecialchars($item['product_name']) . '</div>
                            <div class="order-sku">Quantity: ' . $item['quantity'] . '</div>
                            <div class="order-price">$' . number_format($item['product_price'] * $item['quantity'], 2) . '</div>
                        </div>
                    </div>';
                }
            }
            ?>

            <div class="summary-total">
                <div class="summary-row">
                    <div class="summary-label">Subtotal</div>
                    <div class="summary-value">$<?php echo number_format($total_price, 2); ?></div>
                </div>
                <div class="summary-row">
                    <div class="summary-label">Shipping</div>
                    <div class="summary-value">Free</div>
                </div>
                <div class="summary-row total-row">
                    <div class="summary-label">Total</div>
                    <div class="summary-value total-value">$<?php echo number_format($total_price, 2); ?></div>
                </div>
            </div>

            <button type="submit" form="checkout-form" class="place-order-btn">
                <i class="fas fa-lock"></i> Place Order
            </button>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
