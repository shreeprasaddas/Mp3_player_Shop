<?php
include '../config/db.php';
include '../includes/session.php';
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../public/index.php');
    exit();
}
include '../includes/header.php';

$result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");

if (!$result) {
    echo "<p>Error fetching products: " . mysqli_error($conn) . "</p>";
    include '../includes/footer.php';
    exit();
}

echo "<h2>All Products</h2><table border='1'><tr><th>ID</th><th>Name</th><th>Price</th><th>Details</th><th>Image</th><th>Actions</th></tr>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>{$row['id']}</td>";
    echo "<td>{$row['name']}</td>";
    echo "<td>\${$row['price']}</td>";
    echo "<td>{$row['details']}</td>";
    echo "<td><img src='../assets/images/{$row['image']}' width='50'></td>";
    echo "<td><a href='update_product.php?id={$row['id']}'>Update</a> | <a href='delete_product.php?id={$row['id']}'>Delete</a></td>";
    echo "</tr>";
}
echo "</table>";
include '../includes/footer.php';
?>
