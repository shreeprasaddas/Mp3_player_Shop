<?php
function getBanners($conn) {
    $sql = "SELECT * FROM banners WHERE is_active = 1 ORDER BY position ASC";
    $result = $conn->query($sql);
    $banners = [];
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $banners[] = $row;
        }
    }
    
    return $banners;
}
?>

<section class="hero-banner">
    <?php
    $banners = getBanners($conn);
    if (!empty($banners)):
        foreach($banners as $index => $banner):
    ?>
    <div class="hero-slide <?php echo $index === 0 ? 'active' : ''; ?>">
        <img src="../assets/images/banners/<?php echo htmlspecialchars($banner['image']); ?>" 
             alt="<?php echo htmlspecialchars($banner['title']); ?>" 
             class="hero-image">
        <div class="hero-content">
            <div class="hero-subtitle"><?php echo htmlspecialchars($banner['subtitle']); ?></div>
            <h1 class="hero-title"><?php echo htmlspecialchars($banner['title']); ?></h1>
            <p class="hero-description"><?php echo htmlspecialchars($banner['description']); ?></p>
            <?php if (!empty($banner['button_text']) && !empty($banner['button_link'])): ?>
            <a href="<?php echo htmlspecialchars($banner['button_link']); ?>" class="hero-button">
                <?php echo htmlspecialchars($banner['button_text']); ?>
            </a>
            <?php endif; ?>
        </div>
    </div>
    <?php
        endforeach;
    else:
    ?>
    <div class="hero-slide active">
        <div class="hero-content">
            <div class="hero-subtitle">Welcome to</div>
            <h1 class="hero-title">MP3 Player Shop</h1>
            <p class="hero-description">Discover the latest collection of high-quality MP3 players and audio accessories.</p>
            <a href="./products.php" class="hero-button">Shop Now</a>
        </div>
    </div>
    <?php endif; ?>

    <!-- Banner Navigation -->
    <?php if (count($banners) > 1): ?>
    <div class="banner-nav">
        <?php for($i = 0; $i < count($banners); $i++): ?>
        <div class="banner-dot <?php echo $i === 0 ? 'active' : ''; ?>" data-slide="<?php echo $i; ?>"></div>
        <?php endfor; ?>
    </div>

    <button class="banner-arrow banner-prev">
        <i class="fas fa-chevron-left"></i>
    </button>
    <button class="banner-arrow banner-next">
        <i class="fas fa-chevron-right"></i>
    </button>
    <?php endif; ?>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.banner-dot');
    const prev = document.querySelector('.banner-prev');
    const next = document.querySelector('.banner-next');
    let currentSlide = 0;
    let slideInterval;

    function goToSlide(index) {
        slides[currentSlide].classList.remove('active');
        dots[currentSlide].classList.remove('active');
        currentSlide = (index + slides.length) % slides.length;
        slides[currentSlide].classList.add('active');
        dots[currentSlide].classList.add('active');
    }

    function nextSlide() {
        goToSlide(currentSlide + 1);
    }

    function prevSlide() {
        goToSlide(currentSlide - 1);
    }

    // Initialize auto-slide
    function startSlideShow() {
        slideInterval = setInterval(nextSlide, 5000);
    }

    function stopSlideShow() {
        clearInterval(slideInterval);
    }

    // Event listeners
    if (prev && next) {
        prev.addEventListener('click', function() {
            prevSlide();
            stopSlideShow();
            startSlideShow();
        });

        next.addEventListener('click', function() {
            nextSlide();
            stopSlideShow();
            startSlideShow();
        });
    }

    dots.forEach((dot, index) => {
        dot.addEventListener('click', function() {
            goToSlide(index);
            stopSlideShow();
            startSlideShow();
        });
    });

    // Start slideshow
    if (slides.length > 1) {
        startSlideShow();
    }

    // Pause slideshow on hover
    const banner = document.querySelector('.hero-banner');
    banner.addEventListener('mouseenter', stopSlideShow);
    banner.addEventListener('mouseleave', startSlideShow);
});
</script>