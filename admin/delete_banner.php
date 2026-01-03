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
    
    // Get banner image before deleting
    $result = mysqli_query($conn, "SELECT image FROM home_banners WHERE id = '$id'");
    if ($result && $banner = mysqli_fetch_assoc($result)) {
        // Delete banner image
        if ($banner['image'] && file_exists('../assets/images/banners/' . $banner['image'])) {
            unlink('../assets/images/banners/' . $banner['image']);
        }
        
        // Delete banner record
        if (mysqli_query($conn, "DELETE FROM home_banners WHERE id = '$id'")) {
            $_SESSION['success'] = 'Banner deleted successfully.';
        } else {
            $_SESSION['error'] = 'Failed to delete banner: ' . mysqli_error($conn);
        }
    } else {
        $_SESSION['error'] = 'Banner not found.';
    }
} else {
    $_SESSION['error'] = 'Banner ID not provided.';
}

header('Location: home_banner.php');
exit();
?>