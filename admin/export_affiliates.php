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
header('Content-Disposition: attachment; filename="affiliates_' . date('Y-m-d') . '.csv"');

// Create output stream
$output = fopen('php://output', 'w');

// Add UTF-8 BOM for proper Excel encoding
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Add headers
fputcsv($output, [
    'ID',
    'Name',
    'Email',
    'Phone',
    'Website',
    'Commission Rate',
    'Commission Earned',
    'Status',
    'Payment Info',
    'Notes',
    'Created At'
]);

// Get affiliates data
$query = "SELECT * FROM affiliates ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

// Add data rows
while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, [
        $row['id'],
        $row['name'],
        $row['email'],
        $row['phone'],
        $row['website'],
        $row['commission_rate'] . '%',
        '$' . number_format($row['commission_earned'], 2),
        $row['status'],
        $row['payment_info'],
        $row['notes'],
        $row['created_at']
    ]);
}

// Close the output stream
fclose($output);
exit();
?>