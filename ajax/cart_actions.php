<?php
session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit();
}

$user_id = $_SESSION['user_id'];
$response = ['success' => false, 'message' => 'Invalid action'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'add':
            $pid = (int)$_POST['product_id'];
            $qty = max(1, (int)($_POST['quantity'] ?? 1));
            
            // Check if product exists and is in stock
            $product = mysqli_fetch_assoc(mysqli_query($conn, 
                "SELECT * FROM products WHERE id = $pid AND stock_quantity >= $qty"
            ));
            
            if (!$product) {
                $response = ['success' => false, 'message' => 'Product not available'];
                break;
            }
            
            // Check if already in cart
            $cart_item = mysqli_fetch_assoc(mysqli_query($conn, 
                "SELECT * FROM cart WHERE user_id = $user_id AND pid = $pid"
            ));
            
            if ($cart_item) {
                $new_qty = $cart_item['quantity'] + $qty;
                if ($new_qty > $product['stock_quantity']) {
                    $response = ['success' => false, 'message' => 'Not enough stock'];
                    break;
                }
                
                mysqli_query($conn, 
                    "UPDATE cart SET quantity = $new_qty 
                     WHERE id = {$cart_item['id']}"
                );
            } else {
                mysqli_query($conn, 
                    "INSERT INTO cart (user_id, pid, name, price, quantity, image) 
                     VALUES ($user_id, $pid, 
                            '{$product['name']}', 
                            {$product['price']}, 
                            $qty, 
                            '{$product['image']}')"
                );
            }
            
            $_SESSION['cart_count'] = getCartCount($conn, $user_id);
            $response = [
                'success' => true, 
                'message' => 'Product added to cart',
                'cart_count' => $_SESSION['cart_count']
            ];
            break;
            
        case 'update':
            $pid = (int)$_POST['product_id'];
            $qty = max(1, (int)$_POST['quantity']);
            
            // Check stock
            $product = mysqli_fetch_assoc(mysqli_query($conn, 
                "SELECT stock_quantity FROM products WHERE id = $pid"
            ));
            
            if ($qty > $product['stock_quantity']) {
                $response = ['success' => false, 'message' => 'Not enough stock'];
                break;
            }
            
            mysqli_query($conn, 
                "UPDATE cart SET quantity = $qty 
                 WHERE user_id = $user_id AND pid = $pid"
            );
            
            $_SESSION['cart_count'] = getCartCount($conn, $user_id);
            
            // Get updated cart totals
            $cart_result = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = $user_id");
            $subtotal = 0;
            while ($row = mysqli_fetch_assoc($cart_result)) {
                $subtotal += $row['price'] * $row['quantity'];
            }
            
            $shipping = 10.00;
            $tax = $subtotal * 0.10;
            $total = $subtotal + $shipping + $tax;
            
            $response = [
                'success' => true,
                'message' => 'Cart updated',
                'cart_count' => $_SESSION['cart_count'],
                'item_total' => number_format($qty * $_POST['price'], 2),
                'subtotal' => number_format($subtotal, 2),
                'shipping' => number_format($shipping, 2),
                'tax' => number_format($tax, 2),
                'total' => number_format($total, 2)
            ];
            break;
            
        case 'remove':
            $pid = (int)$_POST['product_id'];
            mysqli_query($conn, 
                "DELETE FROM cart WHERE user_id = $user_id AND pid = $pid"
            );
            
            $_SESSION['cart_count'] = getCartCount($conn, $user_id);
            
            // Get updated cart totals
            $cart_result = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = $user_id");
            $subtotal = 0;
            while ($row = mysqli_fetch_assoc($cart_result)) {
                $subtotal += $row['price'] * $row['quantity'];
            }
            
            $shipping = 10.00;
            $tax = $subtotal * 0.10;
            $total = $subtotal + $shipping + $tax;
            
            $response = [
                'success' => true,
                'message' => 'Item removed from cart',
                'cart_count' => $_SESSION['cart_count'],
                'subtotal' => number_format($subtotal, 2),
                'shipping' => number_format($shipping, 2),
                'tax' => number_format($tax, 2),
                'total' => number_format($total, 2)
            ];
            break;
            
        case 'clear':
            mysqli_query($conn, "DELETE FROM cart WHERE user_id = $user_id");
            $_SESSION['cart_count'] = 0;
            $response = [
                'success' => true,
                'message' => 'Cart cleared',
                'cart_count' => 0
            ];
            break;
            
        case 'toggle_wishlist':
            $pid = (int)$_POST['product_id'];
            
            // Check if already in wishlist
            $result = mysqli_query($conn, 
                "SELECT 1 FROM wishlist 
                 WHERE user_id = $user_id AND product_id = $pid"
            );
            
            if (mysqli_num_rows($result) > 0) {
                mysqli_query($conn, 
                    "DELETE FROM wishlist 
                     WHERE user_id = $user_id AND product_id = $pid"
                );
                $response = [
                    'success' => true,
                    'action' => 'removed',
                    'message' => 'Removed from wishlist'
                ];
            } else {
                mysqli_query($conn, 
                    "INSERT INTO wishlist (user_id, product_id) 
                     VALUES ($user_id, $pid)"
                );
                $response = [
                    'success' => true,
                    'action' => 'added',
                    'message' => 'Added to wishlist'
                ];
            }
            break;
    }
}

echo json_encode($response);
