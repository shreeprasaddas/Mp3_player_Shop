<?php
include '../config/config.php';
include '../includes/session.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = intval($_GET['id']);
    
    $sql = "SELECT * FROM attribute_groups WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $group = $result->fetch_assoc();
    
    if ($group) {
        header('Content-Type: application/json');
        echo json_encode($group);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Group not found']);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request']);
}
?>