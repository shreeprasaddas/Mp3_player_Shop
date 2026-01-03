<?php
include '../includes/session.php';
if ($_SESSION['user_type'] !== 'admin') {
    header('Location: ../public/index.php');
    exit();
}
include '../includes/header.php';

// Handle delete user
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $del = mysqli_query($conn, "DELETE FROM users WHERE id=$delete_id AND user_type='customer'");
    if ($del) {
        echo "<div style='color:green;'>User deleted successfully.</div>";
    } else {
        echo "<div style='color:red;'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// Handle update user
if (isset($_POST['update_id'])) {
    $uid = intval($_POST['update_id']);
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $sql = "UPDATE users SET name='$name', email='$email' WHERE id=$uid AND user_type='customer'";
    if (mysqli_query($conn, $sql)) {
        echo "<div style='color:green;'>User updated successfully.</div>";
    } else {
        echo "<div style='color:red;'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// List all users
$result = mysqli_query($conn, "SELECT * FROM users WHERE user_type='customer' ORDER BY id ASC");
echo "<h2>Manage Users</h2>";
echo "<table><tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<form method='post' style='display:inline;'>";
    echo "<td>{$row['id']}<input type='hidden' name='update_id' value='{$row['id']}'></td>";
    echo "<td><input type='text' name='name' value='" . htmlspecialchars($row['name']) . "' required></td>";
    echo "<td><input type='email' name='email' value='" . htmlspecialchars($row['email']) . "' required></td>";
    echo "<td>";
    echo "<button type='submit' class='filter-btn'>Update</button> ";
    echo "<a href='manage_users.php?delete={$row['id']}' class='register-btn' style='background:#e74c3c;color:#fff;margin-left:8px;'>Delete</a>";
    echo "</td>";
    echo "</form>";
    echo "</tr>";
}
echo "</table>";
include '../includes/footer.php';
?>
