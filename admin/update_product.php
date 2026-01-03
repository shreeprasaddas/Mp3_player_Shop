<?php
include '../config/db.php';
include '../includes/session.php';
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../public/index.php');
    exit();
}
include '../includes/header.php';

// Product select dropdown
$products = mysqli_query($conn, "SELECT id, name FROM products ORDER BY name ASC");
$selected_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$product = null;
if ($selected_id) {
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$selected_id");
    $product = mysqli_fetch_assoc($result);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $selected_id) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $details = $_POST['details'];
    $sql = "UPDATE products SET name='$name', price=$price, details='$details' WHERE id=$selected_id";
    if (mysqli_query($conn, $sql)) {
        echo "<div style='color:var(--primary);margin-bottom:16px;'>Product updated successfully.</div>";
    } else {
        echo "<div style='color:red;margin-bottom:16px;'>Error: " . mysqli_error($conn) . "</div>";
    }
    // Refresh product data
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$selected_id");
    $product = mysqli_fetch_assoc($result);
}

echo "<div class='container card'>";
echo "<h2>Update Product</h2>";
echo "<form method='get' style='max-width:500px;margin-bottom:24px;'>
    <label for='id'>Select Product:</label>
    <select name='id' id='id' onchange='this.form.submit()'>
        <option value=''>-- Select --</option>";
while ($row = mysqli_fetch_assoc($products)) {
    $sel = ($row['id'] == $selected_id) ? 'selected' : '';
    echo "<option value='{$row['id']}' $sel>{$row['name']}</option>";
}
echo "    </select>
</form>";
if ($product) {
    echo "<form method='post' style='max-width:500px;'>
        <label for='name'>Name:</label>
        <input type='text' name='name' id='name' value='" . htmlspecialchars($product['name']) . "' required>
        <label for='price'>Price:</label>
        <input type='number' name='price' id='price' value='" . htmlspecialchars($product['price']) . "' required>
        <label for='details'>Details:</label>
        <textarea name='details' id='details' rows='3'>" . htmlspecialchars($product['details']) . "</textarea>
        <button type='submit' class='filter-btn'>Update Product</button>
    </form>";
}
echo "</div>";
include '../includes/footer.php';
