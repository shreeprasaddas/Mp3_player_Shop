<?php
session_start();
include '../includes/session.php';
require_once '../config/db.php';

// Check if user is admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../public/index.php');
    exit();
}

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Get the product image before deleting
    $result = mysqli_query($conn, "SELECT image FROM products WHERE id = '$id'");
    if ($result && $row = mysqli_fetch_assoc($result)) {
        $image = $row['image'];
        
        // Delete the product
        if (mysqli_query($conn, "DELETE FROM products WHERE id = '$id'")) {
            // Delete the image file if exists
            if ($image && file_exists('../assets/images/' . $image)) {
                unlink('../assets/images/' . $image);
            }
            $_SESSION['success'] = 'Product deleted successfully.';
        } else {
            $_SESSION['error'] = 'Failed to delete product: ' . mysqli_error($conn);
        }
    } else {
        $_SESSION['error'] = 'Product not found.';
    }
} else {
    $_SESSION['error'] = 'Product ID is required.';
}

header('Location: products.php');
exit();
?>
