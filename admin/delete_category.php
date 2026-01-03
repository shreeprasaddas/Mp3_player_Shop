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
    
    // Check if category has products
    $check_products = mysqli_query($conn, "SELECT COUNT(*) as count FROM products WHERE category_id = '$id'");
    $product_count = mysqli_fetch_assoc($check_products)['count'];
    
    if ($product_count > 0) {
        $_SESSION['error'] = 'Cannot delete category. It has ' . $product_count . ' product(s) assigned to it.';
    } else {
        // Delete the category
        if (mysqli_query($conn, "DELETE FROM categories WHERE id = '$id'")) {
            $_SESSION['success'] = 'Category deleted successfully.';
        } else {
            $_SESSION['error'] = 'Failed to delete category: ' . mysqli_error($conn);
        }
    }
} else {
    $_SESSION['error'] = 'Category ID is required.';
}

header('Location: categories.php');
exit();
?>