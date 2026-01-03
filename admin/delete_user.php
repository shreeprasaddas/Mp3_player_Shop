<?php
include '../config/db.php';
include 'includes/session.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
if (!$id) {
    echo json_encode(['success' => false, 'message' => 'Missing user ID']);
    exit;
}

// Prevent self-deletion and admin deletion by non-admins
if ($id === $_SESSION['user_id']) {
    echo json_encode(['success' => false, 'message' => 'Cannot delete your own account']);
    exit;
}

$check = mysqli_query($conn, "SELECT user_type FROM users WHERE id = $id");
$user = mysqli_fetch_assoc($check);

if ($user['user_type'] === 'admin' && $_SESSION['user_type'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Insufficient permissions to delete an admin']);
    exit;
}

if (mysqli_query($conn, "DELETE FROM users WHERE id = $id")) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
}