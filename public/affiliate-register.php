<?php
require_once('../includes/header.php');
require_once('../config/db.php');

// Minimal registration form (no full implementation)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // In a real implementation you'd validate, hash passwords, and insert into an affiliates table
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = 'Thank you, ' . htmlspecialchars($name) . '. We received your application.';
}
?>

<main class="container">
    <h1>Affiliate Registration</h1>
    <?php if (!empty($message)): ?>
        <div class="notice"><?php echo $message; ?></div>
    <?php else: ?>
        <form method="post">
            <label>Name</label>
            <input name="name" required>
            <label>Email</label>
            <input name="email" type="email" required>
            <button class="btn" type="submit">Apply</button>
        </form>
    <?php endif; ?>
</main>

<?php require_once('../includes/footer.php'); ?>
