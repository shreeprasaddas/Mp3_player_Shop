<?php
require_once('../includes/header.php');
require_once('../config/db.php');

$items = [];
if (isset($_SESSION['user_id'])) {
    $uid = (int)$_SESSION['user_id'];
    $stmt = $conn->prepare('SELECT pid, name, price, image FROM wishlist WHERE user_id = ?');
    if ($stmt) {
        $stmt->bind_param('i', $uid);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $items[] = $row;
        }
    }
}
?>

<main class="container wishlist-page">
    <h1>Your Wishlist</h1>
    <?php if (empty($items)): ?>
        <p>Your wishlist is empty.</p>
        <a href="products.php" class="btn">Shop Now</a>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($items as $it): ?>
                <div class="card">
                    <?php
                        $img = '/mp3/public/assets/images/default-product.jpg';
                        if (!empty($it['image'])) {
                            $candidatePublic = dirname(__DIR__) . '/public/assets/images/' . $it['image'];
                            $candidateRoot = dirname(__DIR__) . '/assets/images/' . $it['image'];
                            if (file_exists($candidatePublic)) {
                                $img = '/mp3/public/assets/images/' . $it['image'];
                            } elseif (file_exists($candidateRoot)) {
                                $img = '/mp3/assets/images/' . $it['image'];
                            }
                        }
                    ?>
                    <img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($it['name']); ?>">
                    <h3><?php echo htmlspecialchars($it['name']); ?></h3>
                    <p>₹<?php echo number_format((float)$it['price'], 2); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php require_once('../includes/footer.php'); ?>
