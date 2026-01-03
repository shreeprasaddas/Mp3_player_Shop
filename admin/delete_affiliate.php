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
    
    // Check if affiliate has any related records before deleting
    $checkQuery = "SELECT COUNT(*) as count FROM orders WHERE affiliate_id = '$id'";
    $checkResult = mysqli_query($conn, $checkQuery);
    $hasOrders = mysqli_fetch_assoc($checkResult)['count'] > 0;
    
    if ($hasOrders) {
        // If affiliate has orders, just mark them as inactive instead of deleting
        if (mysqli_query($conn, "UPDATE affiliates SET status = 'inactive' WHERE id = '$id'")) {
            $_SESSION['success'] = 'Affiliate deactivated successfully. (Note: Cannot be deleted due to existing orders)';
        } else {
            $_SESSION['error'] = 'Failed to deactivate affiliate: ' . mysqli_error($conn);
        }
    } else {
        // If no orders, safe to delete
        if (mysqli_query($conn, "DELETE FROM affiliates WHERE id = '$id'")) {
            $_SESSION['success'] = 'Affiliate deleted successfully.';
        } else {
            $_SESSION['error'] = 'Failed to delete affiliate: ' . mysqli_error($conn);
        }
    }
} else {
    $_SESSION['error'] = 'Affiliate ID not provided.';
}

header('Location: affiliates.php');
exit();
?>