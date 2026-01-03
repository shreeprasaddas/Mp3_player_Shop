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
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['settings'])) {
    $settings = $_POST['settings'];
    $success = true;
    $errors = [];
    
    // Begin transaction
    mysqli_begin_transaction($conn);
    
    try {
        foreach ($settings as $key => $value) {
            $key = mysqli_real_escape_string($conn, $key);
            $value = mysqli_real_escape_string($conn, $value);
            
            // Check if setting exists
            $checkQuery = "SELECT id FROM settings WHERE setting_key = '$key'";
            $result = mysqli_query($conn, $checkQuery);
            
            if (mysqli_num_rows($result) > 0) {
                // Update existing setting
                $updateQuery = "UPDATE settings SET setting_value = '$value' WHERE setting_key = '$key'";
                if (!mysqli_query($conn, $updateQuery)) {
                    throw new Exception("Failed to update setting: $key");
                }
            } else {
                // Insert new setting
                $insertQuery = "INSERT INTO settings (setting_key, setting_value) VALUES ('$key', '$value')";
                if (!mysqli_query($conn, $insertQuery)) {
                    throw new Exception("Failed to insert setting: $key");
                }
            }
        }
        
        // Commit transaction
        mysqli_commit($conn);
        $_SESSION['success'] = 'Settings updated successfully.';
        
    } catch (Exception $e) {
        // Rollback transaction
        mysqli_rollback($conn);
        $_SESSION['error'] = 'Failed to update settings: ' . $e->getMessage();
    }
} else {
    $_SESSION['error'] = 'Invalid request method.';
}

header('Location: settings.php');
exit();
?>