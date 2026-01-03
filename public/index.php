<?php
$pageTitle = "MP3 Player Shop | Your Ultimate Audio Destination";
include '../config/db.php';
include '../includes/header.php';
?>

<div class="main">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="category-box glass">
            <h3>Categories</h3>
            <ul>
                <li><a href="products.php?category=mp3">MP3 Players</a></li>
                <li><a href="products.php?category=hires">Hi-Res Audio</a></li>
                <li><a href="products.php?category=bluetooth">Bluetooth MP3</a></li>
                <li><a href="products.php?category=waterproof">Waterproof MP3</a></li>
                <li><a href="products.php?category=touchscreen">Touchscreen MP3</a></li>
                <li><a href="products.php?category=clip">Clip MP3</a></li>
                <li><a href="products.php?category=accessories">Audio Accessories</a></li>
                <li><a href="products.php?category=headphones">Headphones</a></li>
                <li><a href="products.php?category=speakers">Speakers</a></li>
                <li><a href="products.php?category=cases">Cases & Covers</a></li>
            </ul>
        </div>
        
        <div class="deal-box glass">
            <h3>Special Deal!</h3>
            <?php
            // Get the latest deal from products
            $deal_query = "SELECT * FROM products WHERE price < 100 ORDER BY RAND() LIMIT 1";
            $deal_result = mysqli_query($conn, $deal_query);
            if ($deal = mysqli_fetch_assoc($deal_result)) {
                echo "<p>" . htmlspecialchars($deal['name']) . "</p>";
                echo "<p>Only <span style='color: var(--green-light); font-weight: bold;'>$" . 
                     number_format($deal['price'], 2) . "</span></p>";
                echo "<p><small>Limited time offer</small></p>";
                echo "<a href='products.php?id=" . $deal['id'] . "' class='deal-btn'>Grab Deal</a>";
            }
            ?>
        </div>
    </aside>

    <!-- Content Area -->
    <section class="content">
        <!-- Hero Banner -->
        <div id="heroBanner" class="hero glass">
            <?php
            // Get all active banner images
            $banner_query = "SELECT * FROM banners WHERE status = 'active' ORDER BY created_at DESC";
            $banner_result = mysqli_query($conn, $banner_query);
            $banners = [];
            if ($banner_result && mysqli_num_rows($banner_result) > 0) {
                while ($banner = mysqli_fetch_assoc($banner_result)) {
                    $banners[] = $banner;
                }
            }
            
                // If no banners, show default (use attached banner if available in project assets)
                if (empty($banners)) {
                    $banners[] = [
                        'title' => "MP3 Players & Audio Accessories",
                        'description' => "Discover the latest MP3 players, hi-res audio, and accessories for music lovers and audiophiles.",
                        // this filename exists in project root assets folder
                        'image' => '1707489014-innioasis-mp3-65c636ea6b3c7.png',
                        'link' => 'products.php'
                    ];
                }
                ?>

                <div class="banner-slides">
                    <?php foreach ($banners as $banner): 
                        // compute a usable URL for the banner image: prefer public assets/banners, then root assets
                        $imgName = isset($banner['image']) ? $banner['image'] : '';
                        $publicBannerPath = __DIR__ . '/assets/images/banners/' . $imgName;
                        $rootBannerPath = __DIR__ . '/../assets/images/' . $imgName;
                        if (!empty($imgName) && file_exists($publicBannerPath)) {
                            $bannerUrl = '/mp3/public/assets/images/banners/' . $imgName;
                        } elseif (!empty($imgName) && file_exists($rootBannerPath)) {
                            $bannerUrl = '/mp3/assets/images/' . $imgName;
                        } else {
                            $bannerUrl = '/mp3/public/assets/images/default-banner.jpg';
                        }
                    ?>
                    <div class="banner-slide" style="background-image: url('<?php echo $bannerUrl; ?>');">
                        <div class="hero-content">
                            <h1><?php echo htmlspecialchars($banner['title']); ?></h1>
                            <p><?php echo htmlspecialchars($banner['description']); ?></p>
                            <a href="<?php echo !empty($banner['link']) ? htmlspecialchars($banner['link']) : 'products.php'; ?>" class="hero-btn">
                                Shop Now <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            ?>
            
            <div class="banner-slides">
                <?php foreach ($banners as $banner): ?>
                <div class="banner-slide" style="background-image: url('/mp3/public/assets/images/banners/<?php echo htmlspecialchars($banner['image']); ?>');">
                    <div class="hero-content">
                        <h1><?php echo htmlspecialchars($banner['title']); ?></h1>
                        <p><?php echo htmlspecialchars($banner['description']); ?></p>
                        <a href="<?php echo !empty($banner['link']) ? htmlspecialchars($banner['link']) : 'products.php'; ?>" class="hero-btn">
                            Shop Now <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <?php if (count($banners) > 1): ?>
            <div class="banner-controls">
                <button class="banner-prev"><i class="fas fa-chevron-left"></i></button>
                <div class="banner-dots">
                    <?php for ($i = 0; $i < count($banners); $i++): ?>
                    <button class="banner-dot <?php echo $i === 0 ? 'active' : ''; ?>" data-slide="<?php echo $i; ?>"></button>
                    <?php endfor; ?>
                </div>
                <button class="banner-next"><i class="fas fa-chevron-right"></i></button>
            </div>
            <?php endif; ?>
        </div>
        
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const banner = document.getElementById('heroBanner');
            const slides = banner.querySelectorAll('.banner-slide');
            const dots = banner.querySelectorAll('.banner-dot');
            const prevBtn = banner.querySelector('.banner-prev');
            const nextBtn = banner.querySelector('.banner-next');
            let currentSlide = 0;
            let slideInterval;
            
            function showSlide(n) {
                slides.forEach(slide => slide.style.display = 'none');
                dots.forEach(dot => dot.classList.remove('active'));
                
                currentSlide = (n + slides.length) % slides.length;
                slides[currentSlide].style.display = 'block';
                dots[currentSlide].classList.add('active');
            }
            
            function nextSlide() {
                showSlide(currentSlide + 1);
            }
            
            function prevSlide() {
                showSlide(currentSlide - 1);
            }
            
            function startSlideShow() {
                slideInterval = setInterval(nextSlide, 5000); // Change slide every 5 seconds
            }
            
            function stopSlideShow() {
                clearInterval(slideInterval);
            }
            
            // Event listeners
            if (prevBtn && nextBtn) {
                prevBtn.addEventListener('click', () => {
                    prevSlide();
                    stopSlideShow();
                    startSlideShow();
                });
                
                nextBtn.addEventListener('click', () => {
                    nextSlide();
                    stopSlideShow();
                    startSlideShow();
                });
            }
            
            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    showSlide(index);
                    stopSlideShow();
                    startSlideShow();
                });
            });
            
            banner.addEventListener('mouseenter', stopSlideShow);
            banner.addEventListener('mouseleave', startSlideShow);
            
            // Start the slideshow
            showSlide(0);
            startSlideShow();
        });
        </script>

        <div class="main-content">
    <!-- Featured Categories -->
   

    <!-- Featured Products -->
    <section class="featured-products">
        <div class="section-header">
            <h2>Featured Products</h2>
            <p>Check out our most popular MP3 players</p>
        </div>
        <div class="product-grid">
            <?php
            $product_sql = "SELECT * FROM products ORDER BY id DESC LIMIT 4";
            $product_result = mysqli_query($conn, $product_sql);
            
            if ($product_result && mysqli_num_rows($product_result) > 0) {
                while($product = mysqli_fetch_assoc($product_result)):
                ?>
                <div class="product-card">
                    <div class="product-image">
                        <?php
                        // Prefer the real product image if the file exists in either public assets or root assets.
                        $productImage = isset($product['image']) ? $product['image'] : '';
                        $imgUrl = '/mp3/public/assets/images/default-product.jpg';
                        if (!empty($productImage)) {
                            // path in public assets
                            $publicPath = __DIR__ . '/assets/images/' . $productImage;
                            // path in project root assets
                            $rootPath = __DIR__ . '/../assets/images/' . $productImage;
                            if (file_exists($publicPath)) {
                                $imgUrl = '/mp3/public/assets/images/' . $productImage;
                            } elseif (file_exists($rootPath)) {
                                $imgUrl = '/mp3/assets/images/' . $productImage;
                            }
                        }
                        ?>
                        <img src="<?php echo $imgUrl; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <?php
                        // Debug comment to help diagnose missing images (visible in page source)
                        $publicExists = !empty($productImage) && file_exists(__DIR__ . '/assets/images/' . $productImage);
                        $rootExists = !empty($productImage) && file_exists(__DIR__ . '/../assets/images/' . $productImage);
                        echo '<!-- productImage=' . htmlspecialchars($productImage) . ' publicExists=' . ($publicExists ? '1' : '0') . ' rootExists=' . ($rootExists ? '1' : '0') . ' imgUrl=' . htmlspecialchars($imgUrl) . ' -->';
                        ?>
                    </div>
                    <div class="product-content">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <?php if (isset($product['details'])): ?>
                            <p class="product-description"><?php echo htmlspecialchars($product['details']); ?></p>
                        <?php endif; ?>
                        <p class="product-price">$<?php echo number_format($product['price'], 2); ?></p>
                        <div class="product-actions">
                            <a href="products.php?id=<?php echo $product['id']; ?>" class="btn-view">View Details</a>
                            <button class="btn-wishlist"><i class="far fa-heart"></i></button>
                        </div>
                    </div>
                </div>
                <?php 
                endwhile;
            } else {
                echo '<div class="no-products">No products available at the moment.</div>';
            }
            ?>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="why-choose-us">
        <div class="section-header">
            <h2>Why Choose Us</h2>
            <p>We offer the best MP3 player shopping experience</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <i class="fas fa-truck-fast"></i>
                <h3>Fast Delivery</h3>
                <p>Free shipping on orders over $50</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-shield-halved"></i>
                <h3>Secure Payments</h3>
                <p>100% secure payment processing</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-headset"></i>
                <h3>24/7 Support</h3>
                <p>Dedicated support team</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-rotate-left"></i>
                <h3>Easy Returns</h3>
                <p>30-day return policy</p>
            </div>
        </div>
    </section>

    <!-- Latest Blog Posts -->
    <section class="latest-blogs">
        <div class="section-header">
            <h2>Latest from Our Blog</h2>
            <p>Stay updated with the latest news and tips</p>
        </div>
        <?php
        // Try to load latest blog posts from the database
        $featured = null;
        $latest_posts = [];
        try {
            $fstmt = $conn->prepare("SELECT bp.*, bc.name as category_name, u.name as author_name FROM blog_posts bp LEFT JOIN blog_categories bc ON bp.category_id = bc.id LEFT JOIN users u ON bp.author_id = u.id WHERE bp.status='published' AND bp.is_featured=1 ORDER BY bp.created_at DESC LIMIT 1");
            if ($fstmt) { $fstmt->execute(); $fr = $fstmt->get_result(); if ($fr) $featured = $fr->fetch_assoc(); }

            $pstmt = $conn->prepare("SELECT bp.*, bc.name as category_name, u.name as author_name FROM blog_posts bp LEFT JOIN blog_categories bc ON bp.category_id = bc.id LEFT JOIN users u ON bp.author_id = u.id WHERE bp.status='published' ORDER BY bp.created_at DESC LIMIT 3");
            if ($pstmt) { $pstmt->execute(); $pr = $pstmt->get_result(); while ($r = $pr->fetch_assoc()) $latest_posts[] = $r; }
        } catch (Exception $ex) {
            // ignore DB errors and fall back to defaults or API
        }
        ?>

        <div class="blog-grid" id="home-blog-grid">
            <?php if (!empty($latest_posts)): foreach ($latest_posts as $post): ?>
                <div class="blog-card">
                    <div class="blog-image">
                        <img src="<?php echo $post['featured_image'] ? '/mp3/public/assets/images/blog/' . htmlspecialchars($post['featured_image']) : '/mp3/public/assets/images/default-blog.jpg'; ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
                    </div>
                    <div class="blog-content">
                        <h3><?php echo htmlspecialchars($post['title']); ?></h3>
                        <p><?php echo htmlspecialchars($post['excerpt']); ?></p>
                        <a href="blog.php" class="read-more">Read More</a>
                    </div>
                </div>
            <?php endforeach; else: ?>
                <p id="home-no-posts">No posts yet.</p>
            <?php endif; ?>
        </div>
    </section>

    <script>
    // Fallback: if no posts server-side, fetch from API
    (function(){
        var grid = document.getElementById('home-blog-grid');
        var noPosts = document.getElementById('home-no-posts');
        if (!grid || !noPosts) return;

    fetch('api/blogs.php')
            .then(function(r){ return r.json(); })
            .then(function(data){
                if (!data || !data.posts || data.posts.length === 0) return;
                if (noPosts) noPosts.remove();
                data.posts.slice(0,3).forEach(function(post){
                    var card = document.createElement('div');
                    card.className = 'blog-card';
                    var imgSrc = post.image_url ? post.image_url : ('/mp3/public/assets/images/default-blog.jpg');
                    card.innerHTML = '\n+                        <div class="blog-image">\n+                            <img src="' + imgSrc + '" alt="' + (post.title ? escapeHtml(post.title) : '') + '">\n+                        </div>\n+                        <div class="blog-content">\n+                            <h3>' + (post.title ? escapeHtml(post.title) : '') + '</h3>\n+                            <p>' + (post.excerpt ? escapeHtml(post.excerpt) : '') + '</p>\n+                            <a href="/mp3/public/blogs.php" class="read-more">Read More</a>\n+                        </div>\n+                    ';
                    grid.appendChild(card);
                });
            }).catch(function(){ /* ignore */ });

        function escapeHtml(str){
            return String(str).replace(/[&<>\"]/g, function(s){
                return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'})[s];
            });
        }
    })();
    </script>

    <!-- Newsletter -->
    <section class="newsletter">
        <div class="newsletter-content">
            <h2>Subscribe to Our Newsletter</h2>
            <p>Get the latest updates on new products and upcoming sales</p>
            <form class="newsletter-form" method="post" action="subscribe.php">
                <input type="email" name="email" placeholder="Enter your email address" required>
                <button type="submit">Subscribe</button>
            </form>
        </div>
    </section>
    </div><!-- end of main-content -->
</div><!-- end of container -->

<?php include '../includes/footer.php'; ?>