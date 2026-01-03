<?php
require_once('../includes/header.php');
require_once('../config/db.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Minimal login stub
    $email = $_POST['email'] ?? '';
    if ($email === 'test@affiliate.com') {
        $error = 'Logged in (stub)';
    } else {
        $error = 'Invalid credentials (stub)';
    }
}
?>

<main class="container">
    <h1>Affiliate Login</h1>
    <?php if ($error): ?>
        <div class="notice"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form method="post">
        <label>Email</label>
        <input name="email" type="email" required>
        <label>Password</label>
        <input name="password" type="password" required>
        <button class="btn" type="submit">Login</button>
    </form>
</main>

<?php require_once('../includes/footer.php'); ?>
