<?php
include '../config/db.php';
include 'includes/session.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$name = isset($_POST['name']) ? mysqli_real_escape_string($conn, $_POST['name']) : '';
$description = isset($_POST['description']) ? mysqli_real_escape_string($conn, $_POST['description']) : '';
$commission_rate = isset($_POST['commission_rate']) ? floatval($_POST['commission_rate']) : 0;
$cookie_duration = isset($_POST['cookie_duration']) ? intval($_POST['cookie_duration']) : 0;
$terms = isset($_POST['terms']) ? mysqli_real_escape_string($conn, $_POST['terms']) : '';
$status = isset($_POST['status']) ? mysqli_real_escape_string($conn, $_POST['status']) : 'pending';

if (!$name || !$description || !$commission_rate || !$cookie_duration || !$terms) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

$sql = "INSERT INTO affiliate_programs (name, description, commission_rate, cookie_duration, terms, status) 
        VALUES ('$name', '$description', $commission_rate, $cookie_duration, '$terms', '$status')";

if (mysqli_query($conn, $sql)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
}