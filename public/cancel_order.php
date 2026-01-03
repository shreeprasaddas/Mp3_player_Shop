<?php
session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit();
}

$user_id = $_SESSION['user_id'];
$order_id = (int)($_POST['order_id'] ?? 0);

// Get order details
$order_result = mysqli_query($conn, "
    SELECT * FROM orders 
    WHERE id = $order_id AND user_id = $user_id
");

if (!$order_result || mysqli_num_rows($order_result) === 0) {
    echo json_encode(['success' => false, 'message' => 'Order not found']);
    exit();
}

$order = mysqli_fetch_assoc($order_result);

// Can only cancel pending orders
if ($order['order_status'] !== 'pending') {
    echo json_encode(['success' => false, 'message' => 'This order cannot be cancelled']);
    exit();
}

// Start transaction
mysqli_begin_transaction($conn);

try {
    // Update order status
    mysqli_query($conn, "
        UPDATE orders 
        SET order_status = 'cancelled' 
        WHERE id = $order_id
    ");

    // Restore product quantities
    $items_result = mysqli_query($conn, "
        SELECT product_id, quantity 
        FROM order_items 
        WHERE order_id = $order_id
    ");

    while ($item = mysqli_fetch_assoc($items_result)) {
        mysqli_query($conn, "
            UPDATE products 
            SET stock_quantity = stock_quantity + {$item['quantity']} 
            WHERE id = {$item['product_id']}
        ");
    }

    mysqli_commit($conn);

    // Send cancellation email
    $user_result = mysqli_query($conn, "
        SELECT email FROM users WHERE id = $user_id
    ");
    $user = mysqli_fetch_assoc($user_result);

    $to = $user['email'];
    $subject = "Order #$order_id Cancelled";
    $headers = "From: MP3 Store <noreply@mp3store.com>\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    $message = "<h2>Order Cancellation Confirmation</h2>";
    $message .= "<p>Your order #$order_id has been cancelled successfully.</p>";
    $message .= "<p>If you have any questions, please contact our customer support.</p>";

    mail($to, $subject, $message, $headers);

    echo json_encode([
        'success' => true, 
        'message' => 'Order cancelled successfully'
    ]);

} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode([
        'success' => false, 
        'message' => 'An error occurred while cancelling the order'
    ]);
}
