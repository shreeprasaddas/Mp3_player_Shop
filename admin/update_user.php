<?php
include '../config/db.php';
include 'includes/session.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$name = isset($_POST['name']) ? mysqli_real_escape_string($conn, $_POST['name']) : '';
$email = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';
$user_type = isset($_POST['user_type']) ? mysqli_real_escape_string($conn, $_POST['user_type']) : '';
$status = isset($_POST['status']) ? mysqli_real_escape_string($conn, $_POST['status']) : '';

if (!$id || !$name || !$email || !$user_type || !$status) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

// Check email uniqueness excluding current user
$check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email' AND id != $id");
if (mysqli_num_rows($check) > 0) {
    echo json_encode(['success' => false, 'message' => 'Email already exists']);
    exit;
}

// Build update query
$sql = "UPDATE users SET 
        name = '$name',
        email = '$email',
        user_type = '$user_type',
        status = '$status'";

// Add password to update if provided
if (!empty($_POST['password'])) {
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $sql .= ", password = '$password'";
}

$sql .= " WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
}