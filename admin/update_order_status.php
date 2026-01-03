<?php
session_start();
include '../includes/session.php';
require_once '../config/db.php';

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../public/index.php');
    exit();
}

// Accept id and status via GET or POST for compatibility with existing admin code
$id = isset($_REQUEST['id']) && is_numeric($_REQUEST['id']) ? (int)$_REQUEST['id'] : null;
$status = isset($_REQUEST['status']) ? strtolower(trim($_REQUEST['status'])) : null;

if (!$id || !$status) {
    $_SESSION['error'] = 'Invalid request parameters.';
    header('Location: orders.php');
    exit();
}

$allowed = ['pending', 'processing', 'shipped', 'delivered', 'cancelled', 'completed'];
if (!in_array($status, $allowed)) {
    $_SESSION['error'] = 'Invalid status value.';
    header('Location: orders.php');
    exit();
}

$stmt = $conn->prepare("UPDATE orders SET payment_status = ? WHERE id = ?");
if (!$stmt) {
    $_SESSION['error'] = 'Database error: ' . $conn->error;
    header('Location: orders.php');
    exit();
}
$stmt->bind_param('si', $status, $id);
if ($stmt->execute()) {
    $_SESSION['success'] = 'Order status updated to ' . ucfirst($status) . '.';
} else {
    $_SESSION['error'] = 'Unable to update order status: ' . $stmt->error;
}

header('Location: orders.php');
exit();
