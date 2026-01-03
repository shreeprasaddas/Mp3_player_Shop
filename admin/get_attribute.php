<?php
session_start();
include '../includes/session.php';
require_once '../config/db.php';

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header('HTTP/1.1 403 Forbidden');
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM attributes WHERE id = $id");
    
    if ($result && $row = mysqli_fetch_assoc($result)) {
        // Convert values_list back to comma-separated string
        if ($row['values_list']) {
            $values = json_decode($row['values_list'], true);
            $row['values_list'] = implode(', ', $values);
        }
        
        echo json_encode($row);
    } else {
        header('HTTP/1.1 404 Not Found');
        echo json_encode(['error' => 'Attribute not found']);
    }
} else {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(['error' => 'Missing ID parameter']);
}
?>