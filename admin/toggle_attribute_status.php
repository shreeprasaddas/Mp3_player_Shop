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
    
    // Toggle the status
    $sql = "UPDATE attributes 
            SET status = CASE 
                WHEN status = 'active' THEN 'inactive' 
                ELSE 'active' 
            END 
            WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        header('Location: attributes.php?success=1');
    } else {
        header('Location: attributes.php?error=' . urlencode(mysqli_error($conn)));
    }
} else {
    header('Location: attributes.php');
}
?>