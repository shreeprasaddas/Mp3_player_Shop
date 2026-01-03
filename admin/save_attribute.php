<?php
session_start();
include '../includes/session.php';
require_once '../config/db.php';

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../public/index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $group_id = !empty($_POST['group_id']) ? intval($_POST['group_id']) : null;
    $values = array_map('trim', explode(',', $_POST['values']));
    $values_json = json_encode(array_filter($values));

    // Validate group_id if it's provided
    if ($group_id !== null) {
        $check_group = mysqli_query($conn, "SELECT id FROM attribute_groups WHERE id = $group_id");
        if (!$check_group || mysqli_num_rows($check_group) === 0) {
            header('Location: attributes.php?error=' . urlencode('Selected attribute group does not exist'));
            exit();
        }
    }

    if ($id > 0) {
        // Update existing attribute
        $group_id_sql = $group_id !== null ? "group_id = $group_id" : "group_id = NULL";
        $sql = "UPDATE attributes SET 
                name = '$name', 
                $group_id_sql, 
                values_list = '$values_json' 
                WHERE id = $id";
    } else {
        // Insert new attribute
        $group_id_sql = $group_id !== null ? "$group_id" : "NULL";
        $sql = "INSERT INTO attributes (name, group_id, values_list) 
                VALUES ('$name', $group_id_sql, '$values_json')";
    }

    if (mysqli_query($conn, $sql)) {
        header('Location: attributes.php?success=1');
    } else {
        header('Location: attributes.php?error=' . urlencode(mysqli_error($conn)));
    }
} else {
    header('Location: attributes.php');
}
?>