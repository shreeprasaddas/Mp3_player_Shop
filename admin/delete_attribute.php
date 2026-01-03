<?php
session_start();
include '../includes/session.php';
require_once '../config/db.php';

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../public/index.php');
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Check if the attribute is being used before deleting
    $check_sql = "SELECT COUNT(*) as count FROM product_attributes WHERE attribute_id = $id";
    $check_result = mysqli_query($conn, $check_sql);
    $row = mysqli_fetch_assoc($check_result);
    
    if ($row['count'] > 0) {
        header('Location: attributes.php?error=' . urlencode('Cannot delete: Attribute is in use by products'));
        exit();
    }
    
    // Safe to delete
    if (mysqli_query($conn, "DELETE FROM attributes WHERE id = $id")) {
        header('Location: attributes.php?success=1');
    } else {
        header('Location: attributes.php?error=' . urlencode(mysqli_error($conn)));
    }
} else {
    header('Location: attributes.php');
}
?>