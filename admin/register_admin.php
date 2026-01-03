<?php
include '../includes/session.php';
if ($_SESSION['user_type'] !== 'admin') {
    header('Location: ../public/index.php');
    exit();
}
include '../includes/header.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    if ($password !== $confirm) {
        $message = "<div style='color:red;'>Passwords do not match.</div>";
    } else {
        $email = mysqli_real_escape_string($conn, $email);
        $name = mysqli_real_escape_string($conn, $name);
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $message = "<div style='color:red;'>Email already exists.</div>";
        } else {
            $sql = "INSERT INTO users (name, email, password, user_type) VALUES ('$name', '$email', '$passwordHash', 'admin')";
            if (mysqli_query($conn, $sql)) {
                $message = "<div style='color:green;'>New admin registered successfully.</div>";
            } else {
                $message = "<div style='color:red;'>Error: " . mysqli_error($conn) . "</div>";
            }
        }
    }
}
echo "<h2>Register New Admin</h2>";
echo $message;
echo '<form method="post" style="max-width:400px;">
    <label for="name">Name:</label>
    <input type="text" name="name" id="name" required><br>
    <label for="email">Email:</label>
    <input type="email" name="email" id="email" required><br>
    <label for="password">Password:</label>
    <input type="password" name="password" id="password" required><br>
    <label for="confirm_password">Confirm Password:</label>
    <input type="password" name="confirm_password" id="confirm_password" required><br>
    <button type="submit">Register Admin</button>
</form>';
include '../includes/footer.php';
?>
