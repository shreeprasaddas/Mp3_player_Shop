<?php
require_once('../includes/header.php');
require_once('../config/db.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = null;
if ($id > 0) {
    $stmt = $conn->prepare('SELECT id, name, details, price, image FROM products WHERE id = ? LIMIT 1');
    if ($stmt) {
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $product = $res->fetch_assoc();
    }
}

// Check if product is in user's wishlist
$inWishlist = false;
if ($product && isset($_SESSION['user_id'])) {
    $wq = $conn->prepare('SELECT id FROM wishlist WHERE user_id = ? AND pid = ? LIMIT 1');
    if ($wq) {
        $wq->bind_param('ii', $_SESSION['user_id'], $product['id']);
        $wq->execute();
        $wr = $wq->get_result();
        if ($wr && $wr->num_rows > 0) $inWishlist = true;
    }
}
?>

<style>
/* Product detail responsive layout - image scales to card size */
.product-detail {
    display: flex;
    gap: 24px;
    align-items: flex-start;
}
.product-media {
    flex: 0 0 420px; /* media column width on desktop */
    max-width: 50%;
}
.product-media .image-box {
    width: 100%;
    height: 0;
    padding-bottom: 75%; /* 4:3 aspect ratio - adjust as needed */
    position: relative;
    overflow: hidden;
    border-radius: 6px;
    background: #fff;
}
.product-media img.product-image {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover; /* fill the box, cropping if necessary */
}
.product-info {
    flex: 1 1 auto;
}

@media (max-width: 900px) {
    .product-detail { flex-direction: column; }
    .product-media { width: 100%; flex: 0 0 auto; max-width: 100%; }
    .product-media img.product-image { max-height: 420px; }
}

@media (max-width: 480px) {
    .product-media img.product-image { max-height: 320px; }
}
</style>

<main class="container">
    <?php if ($product): ?>
        <div class="product-detail">
            <div class="product-media">
                <?php
                    $pimg = '/mp3/public/assets/images/default-product.jpg';
                    if (!empty($product['image'])) {
                        $cPub = dirname(__DIR__) . '/public/assets/images/' . $product['image'];
                        $cRoot = dirname(__DIR__) . '/../assets/images/' . $product['image'];
                        if (file_exists($cPub)) $pimg = '/mp3/public/assets/images/' . $product['image'];
                        elseif (file_exists($cRoot)) $pimg = '/mp3/assets/images/' . $product['image'];
                    }
                ?>
                <div class="image-box">
                    <img src="<?php echo $pimg; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
                </div>
            </div>
            <div class="product-info">
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                <p class="price">₹<?php echo number_format((float)$product['price'], 2); ?></p>
                <p class="details"><?php echo nl2br(htmlspecialchars($product['details'])); ?></p>
                <div style="display:flex; gap:12px; align-items:center;">
                    <a href="cart.php?add=<?php echo $product['id']; ?>&qty=1" class="btn">Add to Cart</a>
                    <button class="wishlist-btn <?php echo $inWishlist ? 'in-wishlist' : ''; ?>" data-product-id="<?php echo $product['id']; ?>" style="padding:8px 10px; border-radius:6px;">
                        <i class="<?php echo $inWishlist ? 'fas' : 'far'; ?> fa-heart"></i>
                    </button>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="notice">
            <h2>Product not found</h2>
            <p>The product you requested could not be found.</p>
            <a href="products.php" class="btn">Back to Shop</a>
        </div>
    <?php endif; ?>
</main>

<?php require_once('../includes/footer.php'); ?>
