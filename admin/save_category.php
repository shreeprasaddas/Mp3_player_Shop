<?php
session_start();
include '../includes/session.php';
require_once '../config/db.php';

// Check if user is admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../public/index.php');
    exit();
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? mysqli_real_escape_string($conn, $_POST['id']) : null;
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status = isset($_POST['status']) ? 'active' : 'inactive';
    
    if ($id) {
        // Update existing category
        $query = "UPDATE categories SET 
                  name = '$name',
                  description = '$description',
                  status = '$status'
                  WHERE id = '$id'";
        
        if (mysqli_query($conn, $query)) {
            $_SESSION['success'] = 'Category updated successfully.';
        } else {
            $_SESSION['error'] = 'Failed to update category: ' . mysqli_error($conn);
        }
    } else {
        // Create new category
        $query = "INSERT INTO categories (name, description, status) 
                  VALUES ('$name', '$description', '$status')";
        
        if (mysqli_query($conn, $query)) {
            $_SESSION['success'] = 'Category added successfully.';
        } else {
            $_SESSION['error'] = 'Failed to add category: ' . mysqli_error($conn);
        }
    }
} else {
    $_SESSION['error'] = 'Invalid request method.';
}

header('Location: categories.php');
exit();
?>