<?php
session_start();
include '../includes/session.php';
require_once '../config/db.php';

// Check if user is admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header('HTTP/1.1 403 Forbidden');
    echo json_encode(['error' => 'Unauthorized access']);
    exit();
}

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $query = "SELECT * FROM home_banners WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    
    if ($result && $banner = mysqli_fetch_assoc($result)) {
        echo json_encode($banner);
    } else {
        header('HTTP/1.1 404 Not Found');
        echo json_encode(['error' => 'Banner not found']);
    }
} else {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(['error' => 'Banner ID not provided']);
}
?>