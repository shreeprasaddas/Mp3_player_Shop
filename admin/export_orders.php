<?php
include '../config/db.php';
include 'includes/session.php';

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="orders-' . date('Y-m-d') . '.csv"');

// Create output stream
$output = fopen('php://output', 'w');

// Add BOM for Excel UTF-8 compatibility
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// CSV headers
fputcsv($output, [
    'Order ID',
    'Customer Name',
    'Email',
    'Total Price',
    'Status',
    'Payment Status',
    'Date'
]);

// Get orders data
$query = "SELECT orders.*, users.name as customer_name, users.email 
          FROM orders 
          JOIN users ON orders.user_id = users.id 
          ORDER BY orders.created_at DESC";
$result = mysqli_query($conn, $query);

// Write data rows
while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, [
        $row['id'],
        $row['customer_name'],
        $row['email'],
        $row['total_price'],
        $row['status'],
        $row['payment_status'],
        $row['created_at']
    ]);
}

fclose($output);