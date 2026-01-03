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
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $website = mysqli_real_escape_string($conn, $_POST['website']);
    $commission_rate = mysqli_real_escape_string($conn, $_POST['commission_rate']);
    $payment_info = mysqli_real_escape_string($conn, $_POST['payment_info']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);
    
    if ($id) {
        // Update existing affiliate
        $query = "UPDATE affiliates SET 
                  name = '$name',
                  email = '$email',
                  phone = '$phone',
                  website = '$website',
                  commission_rate = '$commission_rate',
                  payment_info = '$payment_info',
                  status = '$status',
                  notes = '$notes'
                  WHERE id = '$id'";
        
        if (mysqli_query($conn, $query)) {
            $_SESSION['success'] = 'Affiliate updated successfully.';
        } else {
            $_SESSION['error'] = 'Failed to update affiliate: ' . mysqli_error($conn);
        }
    } else {
        // Check if email already exists
        $check = mysqli_query($conn, "SELECT id FROM affiliates WHERE email = '$email'");
        if (mysqli_num_rows($check) > 0) {
            $_SESSION['error'] = 'An affiliate with this email already exists.';
            header('Location: affiliates.php');
            exit();
        }
        
        // Create new affiliate
        $query = "INSERT INTO affiliates (name, email, phone, website, commission_rate, payment_info, status, notes) 
                  VALUES ('$name', '$email', '$phone', '$website', '$commission_rate', '$payment_info', '$status', '$notes')";
        
        if (mysqli_query($conn, $query)) {
            $_SESSION['success'] = 'Affiliate added successfully.';
        } else {
            $_SESSION['error'] = 'Failed to add affiliate: ' . mysqli_error($conn);
        }
    }
} else {
    $_SESSION['error'] = 'Invalid request method.';
}

header('Location: affiliates.php');
exit();
?>