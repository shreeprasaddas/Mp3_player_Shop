<?php
session_start();
if (isset($_SESSION['user_id']) && isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin') {
    header('Location: dashboard.php');
    exit();
}
// If not logged in, show login form
include 'login.php';
?>