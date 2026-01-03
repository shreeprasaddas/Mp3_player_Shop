// Scroll Reveal Animation
function revealOnScroll() {
    const elements = document.querySelectorAll('.reveal');
    
    elements.forEach(element => {
        const elementTop = element.getBoundingClientRect().top;
        const elementVisible = 150;
        
        if (elementTop < window.innerHeight - elementVisible) {
            element.classList.add('active');
        }
    });
}

// Add to Cart Animation
function addToCartAnimation(button) {
    button.classList.add('success');
    setTimeout(() => {
        button.classList.remove('success');
    }, 1000);
}

// Image Loading Animation
function handleImageLoading() {
    const productImages = document.querySelectorAll('.product-img');
    
    productImages.forEach(imgContainer => {
        const img = imgContainer.querySelector('img');
        if (img) {
            imgContainer.classList.add('loading');
            
            img.onload = () => {
                imgContainer.classList.remove('loading');
            };
            
            // Fallback in case image is already loaded
            if (img.complete) {
                imgContainer.classList.remove('loading');
            }
        }
    });
}

// Initialize animations
document.addEventListener('DOMContentLoaded', () => {
    // Initial reveal check
    revealOnScroll();
    
    // Scroll event listener
    window.addEventListener('scroll', revealOnScroll);
    
    // Setup image loading animations
    handleImageLoading();
    
    // Setup cart button animations
    document.querySelectorAll('.cart-btn').forEach(button => {
        button.addEventListener('click', (e) => {
            e.preventDefault();
            addToCartAnimation(button);
        });
    });
});

// Cleanup event listeners (optional, for SPA)
function cleanupAnimations() {
    window.removeEventListener('scroll', revealOnScroll);
}