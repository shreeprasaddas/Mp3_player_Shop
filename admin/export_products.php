<?php
session_start();
include '../includes/session.php';
require_once '../config/db.php';

// Check if user is admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../public/index.php');
    exit();
}

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="products_' . date('Y-m-d') . '.csv"');

// Create output stream
$output = fopen('php://output', 'w');

// Add UTF-8 BOM to fix CSV encoding in Excel
fputs($output, "\xEF\xBB\xBF");

// Write CSV header
fputcsv($output, [
    'ID',
    'Name',
    'Price',
    'Description',
    'Category',
    'Status',
    'Image'
]);

// Get all products with category names
$query = "SELECT products.*, categories.name as category_name 
          FROM products 
          LEFT JOIN categories ON products.category_id = categories.id 
          ORDER BY products.id";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, [
        $row['id'],
        $row['name'],
        $row['price'],
        $row['details'],
        $row['category_name'],
        $row['status'],
        $row['image']
    ]);
}

// Close the output stream
fclose($output);
exit();
?>