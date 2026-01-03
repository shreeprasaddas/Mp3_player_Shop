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
    echo json_encode(['success' => false, 'message' => 'Missing program ID']);
    exit;
}

// Check if there are any affiliates using this program
$check = mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE affiliate_program_id = $id");
$affiliates = mysqli_fetch_assoc($check);

if ($affiliates['count'] > 0) {
    echo json_encode(['success' => false, 'message' => 'Cannot delete program with active affiliates']);
    exit;
}

if (mysqli_query($conn, "DELETE FROM affiliate_programs WHERE id = $id")) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
}