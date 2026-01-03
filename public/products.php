<?php
include '../config/db.php';
include '../includes/header.php';

// Filters from query string
$category = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$price = isset($_GET['price']) ? trim($_GET['price']) : '';
$sort = isset($_GET['sort']) ? trim($_GET['sort']) : 'newest';

// Build base SQL and dynamic where clauses
$whereParts = [];
if ($category > 0) {
    $whereParts[] = "p.category_id = " . $category;
}

// Parse price range filters like '0-50', '201+'
if ($price !== '') {
    if (strpos($price, '+') !== false) {
        // e.g. '201+'
        $min = (int)rtrim($price, '+');
        $whereParts[] = "p.price >= " . $min;
    } elseif (strpos($price, '-') !== false) {
        list($min, $max) = array_map('intval', explode('-', $price));
        $whereParts[] = "(p.price >= " . $min . " AND p.price <= " . $max . ")";
    }
}

$orderSql = "ORDER BY p.id DESC"; // default newest
switch ($sort) {
    case 'price-low':
        $orderSql = "ORDER BY p.price ASC";
        break;
    case 'price-high':
        $orderSql = "ORDER BY p.price DESC";
        break;
    case 'name':
        $orderSql = "ORDER BY p.name ASC";
        break;
    default:
        $orderSql = "ORDER BY p.id DESC";
}

$sql = "SELECT p.*, c.name as category_name FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id";
if (count($whereParts) > 0) {
    $sql .= ' WHERE ' . implode(' AND ', $whereParts);
}
$sql .= ' ' . $orderSql;

$result = mysqli_query($conn, $sql);

// Fetch user's wishlist product ids if logged in
$userWishlist = [];
if (isset($_SESSION['user_id'])) {
    $uid = (int)$_SESSION['user_id'];
    $wq = $conn->prepare('SELECT pid FROM wishlist WHERE user_id = ?');
    if ($wq) {
        $wq->bind_param('i', $uid);
        $wq->execute();
        $wr = $wq->get_result();
        while ($r = $wr->fetch_assoc()) $userWishlist[] = (int)$r['pid'];
    }
}
?>

<div class="products-container">
    <div class="products-header">
        <h1>Our Products</h1>
        <p>Discover our collection of high-quality MP3 Players</p>
    </div>

    <div class="filters-section">
        <div class="filters-grid">
            <div class="filter-group">
                <label for="category">Category</label>
                <select class="filter-input" id="category">
                    <option value="">All Categories</option>
                    <?php
                    $cat_sql = "SELECT * FROM categories";
                    $cat_result = mysqli_query($conn, $cat_sql);
                    while ($cat = mysqli_fetch_assoc($cat_result)) {
                        $sel = ($category > 0 && $category == $cat['id']) ? ' selected' : '';
                        echo "<option value='" . $cat['id'] . "'" . $sel . ">" . htmlspecialchars($cat['name']) . "</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="filter-group">
                <label for="price">Price Range</label>
                <select class="filter-input" id="price">
                    <?php $priceSel = $price; ?>
                    <option value=""<?php echo ($priceSel === '') ? ' selected' : ''; ?>>All Prices</option>
                    <option value="0-50"<?php echo ($priceSel === '0-50') ? ' selected' : ''; ?>>$0 - $50</option>
                    <option value="51-100"<?php echo ($priceSel === '51-100') ? ' selected' : ''; ?>>$51 - $100</option>
                    <option value="101-200"<?php echo ($priceSel === '101-200') ? ' selected' : ''; ?>>$101 - $200</option>
                    <option value="201+"<?php echo ($priceSel === '201+') ? ' selected' : ''; ?>>$201+</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="sort">Sort By</label>
                <select class="filter-input" id="sort">
                    <?php $sortSel = $sort; ?>
                    <option value="newest"<?php echo ($sortSel === 'newest') ? ' selected' : ''; ?>>Newest First</option>
                    <option value="price-low"<?php echo ($sortSel === 'price-low') ? ' selected' : ''; ?>>Price: Low to High</option>
                    <option value="price-high"<?php echo ($sortSel === 'price-high') ? ' selected' : ''; ?>>Price: High to Low</option>
                    <option value="name"<?php echo ($sortSel === 'name') ? ' selected' : ''; ?>>Name: A to Z</option>
                </select>
            </div>
        </div>
    </div>

    <div class="products-grid">
        <?php while ($row = mysqli_fetch_assoc($result)) : ?>
            <div class="product-card">
                <?php if (isset($row['is_featured']) && $row['is_featured']) : ?>
                    <div class="product-badge">Featured</div>
                <?php endif; ?>
                
                <div class="product-image">
                    <?php
                        $imgSrc = !empty($row['image']) ? '../assets/images/' . $row['image'] : '../assets/images/default-product.jpg';
                    ?>
                    <div class="image-box" style="background-image: url('<?php echo htmlspecialchars($imgSrc); ?>'); background-size: contain; background-repeat: no-repeat; background-position: center center;">
                        <img class="product-thumb" loading="lazy" src="<?php echo htmlspecialchars($imgSrc); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" style="opacity:0; width:1px; height:1px; position:absolute; left:-9999px;" aria-hidden="true">
                    </div>
                </div>
                
                <div class="product-content">
                    <div class="product-category"><?php echo htmlspecialchars($row['category_name'] ?? 'Uncategorized'); ?></div>
                    <h3 class="product-title"><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p class="product-description"><?php echo htmlspecialchars($row['details'] ?? $row['description'] ?? 'No description available'); ?></p>
                    <div class="product-price">$<?php echo number_format($row['price'], 2); ?></div>
                    
                    <form method="get" action="cart.php" class="product-actions">
                        <input type="hidden" name="add" value="<?php echo $row['id']; ?>">
                        <input type="hidden" name="qty" value="1">
                        <button type="submit" class="add-to-cart">
                            <i class="fas fa-shopping-cart"></i>
                            Add to Cart
                        </button>
                        <?php $inWishlist = in_array((int)$row['id'], $userWishlist); ?>
                        <button type="button" class="wishlist-btn <?php echo $inWishlist ? 'in-wishlist' : ''; ?>" data-product-id="<?php echo $row['id']; ?>">
                            <i class="<?php echo $inWishlist ? 'fas' : 'far'; ?> fa-heart"></i>
                        </button>
                    </form>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<style>
/* Make product thumbnails fill the card top area */
.products-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; }
.product-card { background: #0e0e0e; border-radius: 8px; overflow: hidden; }
.product-card .product-image { padding: 0; }
.product-card .product-image .image-box {
    width: 100%;
    height: 0;
    padding-bottom: 75%; /* taller box (4:3) to give more visual area */
    position: relative;
    overflow: hidden;
    background: linear-gradient(180deg,#0e2933 0,#08151a 100%);
    display: flex;
    align-items: center;
    justify-content: center;
}
/* High-specificity rules to override global styles that may shrink images */
.product-card .product-image .image-box img.product-thumb {
    /* Use intrinsic sizing and center via flexbox so the entire image is visible */
    position: static !important;
    display: block !important;
    width: auto !important;
    height: auto !important;
    max-width: 100% !important;
    max-height: 100% !important;
    object-fit: contain !important; /* ensure the image aspect is preserved */
    object-position: center center !important;
    padding: 0 !important;
    box-sizing: border-box !important;
    margin: 0 auto !important;
}

@media (max-width: 1000px) {
    .products-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 600px) {
    .products-grid { grid-template-columns: 1fr; }
}
</style>

<?php include '../includes/footer.php'; ?>

<script>
// Redirect when category select changes
document.addEventListener('DOMContentLoaded', function() {
    function buildUrl(params) {
        var parts = [];
        for (var k in params) {
            if (params[k] !== '' && params[k] !== null && typeof params[k] !== 'undefined') {
                parts.push(encodeURIComponent(k) + '=' + encodeURIComponent(params[k]));
            }
        }
        return 'products.php' + (parts.length ? ('?' + parts.join('&')) : '');
    }

    var catSelect = document.getElementById('category');
    var priceSelect = document.getElementById('price');
    var sortSelect = document.getElementById('sort');

    function onFilterChange() {
        var params = {
            category: catSelect ? catSelect.value : '',
            price: priceSelect ? priceSelect.value : '',
            sort: sortSelect ? sortSelect.value : ''
        };
        window.location.href = buildUrl(params);
    }

    if (catSelect) catSelect.addEventListener('change', onFilterChange);
    if (priceSelect) priceSelect.addEventListener('change', onFilterChange);
    if (sortSelect) sortSelect.addEventListener('change', onFilterChange);
});
</script>