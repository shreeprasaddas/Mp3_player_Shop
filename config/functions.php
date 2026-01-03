<?php
function sanitize($conn, $data) {
    return mysqli_real_escape_string($conn, trim($data));
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function flashMessage($message, $type = 'success') {
    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type
    ];
}

function displayFlashMessage() {
    if (isset($_SESSION['flash'])) {
        $message = $_SESSION['flash']['message'];
        $type = $_SESSION['flash']['type'];
        unset($_SESSION['flash']);
        return "<div class='alert alert-$type'>$message</div>";
    }
    return '';
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function formatPrice($price) {
    return number_format($price, 2);
}

function getCartCount($conn, $user_id) {
    $result = mysqli_query($conn, "SELECT SUM(quantity) as count FROM cart WHERE user_id = $user_id");
    $row = mysqli_fetch_assoc($result);
    return $row['count'] ?? 0;
}

function generateOrderNumber() {
    return 'ORD-' . strtoupper(uniqid());
}

function uploadImage($file, $destination = '../assets/images/') {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB

    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('File upload failed');
    }

    if (!in_array($file['type'], $allowedTypes)) {
        throw new Exception('Invalid file type. Only JPG, PNG, and WebP files are allowed.');
    }

    if ($file['size'] > $maxSize) {
        throw new Exception('File size too large. Maximum size is 5MB.');
    }

    $fileName = time() . '-' . preg_replace("/[^a-zA-Z0-9]/", "-", strtolower($file['name']));
    $filePath = $destination . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $filePath)) {
        throw new Exception('Failed to move uploaded file.');
    }

    return $fileName;
}

function getCategories($conn) {
    $result = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");
    $categories = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $categories[] = $row;
    }
    return $categories;
}

function getFeaturedProducts($conn, $limit = 8) {
    $query = "SELECT p.*, c.name as category_name 
              FROM products p 
              LEFT JOIN categories c ON p.category_id = c.id 
              WHERE p.featured = 1 
              ORDER BY p.created_at DESC 
              LIMIT $limit";
    $result = mysqli_query($conn, $query);
    $products = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
    return $products;
}

function getProductsByCategory($conn, $category_id, $limit = 12, $offset = 0) {
    $query = "SELECT p.*, c.name as category_name 
              FROM products p 
              LEFT JOIN categories c ON p.category_id = c.id 
              WHERE p.category_id = $category_id 
              ORDER BY p.created_at DESC 
              LIMIT $limit OFFSET $offset";
    $result = mysqli_query($conn, $query);
    $products = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
    return $products;
}

function getProductReviews($conn, $product_id) {
    $query = "SELECT r.*, u.username, u.email 
              FROM reviews r 
              JOIN users u ON r.user_id = u.id 
              WHERE r.product_id = $product_id 
              ORDER BY r.created_at DESC";
    $result = mysqli_query($conn, $query);
    $reviews = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $reviews[] = $row;
    }
    return $reviews;
}

function calculateAverageRating($conn, $product_id) {
    $query = "SELECT AVG(rating) as avg_rating FROM reviews WHERE product_id = $product_id";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return round($row['avg_rating'], 1) ?? 0;
}

function isInWishlist($conn, $user_id, $product_id) {
    $query = "SELECT 1 FROM wishlist WHERE user_id = $user_id AND product_id = $product_id";
    $result = mysqli_query($conn, $query);
    return mysqli_num_rows($result) > 0;
}

function sendOrderConfirmationEmail($order) {
    // Implement email sending functionality here
    // You can use PHPMailer or other email libraries
}

function generateInvoicePDF($order) {
    // Implement PDF generation functionality here
    // You can use TCPDF or other PDF libraries
}

// Error handling function
function handleError($errno, $errstr, $errfile, $errline) {
    $error_message = "Error [$errno]: $errstr in $errfile on line $errline";
    error_log($error_message);
    
    if (ini_get('display_errors')) {
        echo "<div class='alert alert-danger'>An error occurred. Please try again later.</div>";
    }
    
    return true;
}

// Set error handler
set_error_handler('handleError');
?>
