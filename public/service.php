<?php
$pageTitle = "Our Services - MP3 Player Shop";
include '../config/db.php';
include '../includes/header.php';
?>

<!-- Service Hero -->
<section class="service-hero">
    <div class="container">
        <h1>Professional MP3 Player Services</h1>
        <p>From repairs to customization, we provide comprehensive services to keep your MP3 players in perfect condition</p>
    </div>
</section>

<!-- Main Content -->
<div class="container">
    <!-- Services Grid -->
    <section class="services-grid">
        <!-- Repair Service -->
        <div class="service-card">
            <div class="service-icon">
                <i class="fas fa-tools"></i>
            </div>
            <div class="service-content">
                <h3>Repair Services</h3>
                <p>Expert repair services for all types of MP3 players. We fix hardware issues, battery replacements, and screen repairs.</p>
                <a href="#repair" class="service-btn">Learn More <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <!-- Software Updates -->
        <div class="service-card">
            <div class="service-icon">
                <i class="fas fa-sync"></i>
            </div>
            <div class="service-content">
                <h3>Software Updates</h3>
                <p>Keep your device up to date with the latest firmware updates and software optimizations.</p>
                <a href="#software" class="service-btn">Learn More <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <!-- Data Recovery -->
        <div class="service-card">
            <div class="service-icon">
                <i class="fas fa-database"></i>
            </div>
            <div class="service-content">
                <h3>Data Recovery</h3>
                <p>Lost your music files? Our experts can help recover your valuable audio collections.</p>
                <a href="#recovery" class="service-btn">Learn More <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="process-section">
        <div class="process-header">
            <h2>How It Works</h2>
            <p>Our simple and efficient service process ensures your device gets the care it needs</p>
        </div>
        
        <div class="process-steps">
            <div class="process-step">
                <h3>Book Service</h3>
                <p>Schedule your service appointment online or visit our store</p>
            </div>
            
            <div class="process-step">
                <h3>Diagnosis</h3>
                <p>Our experts will examine your device and provide a detailed report</p>
            </div>
            
            <div class="process-step">
                <h3>Service</h3>
                <p>We'll fix your device using genuine parts and tools</p>
            </div>
            
            <div class="process-step">
                <h3>Quality Check</h3>
                <p>Thorough testing to ensure everything works perfectly</p>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="faq-header">
            <h2>Frequently Asked Questions</h2>
            <p>Find answers to common questions about our services</p>
        </div>
        
        <div class="faq-grid">
            <div class="faq-item">
                <div class="faq-question">
                    <h3>How long does a typical repair take?</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Most repairs are completed within 24-48 hours, depending on the issue and parts availability. Complex repairs might take 3-5 business days.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <h3>Do you offer warranty on repairs?</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Yes, all our repairs come with a 90-day warranty. If the same issue occurs within this period, we'll fix it free of charge.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <h3>What brands do you service?</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>We service all major MP3 player brands including Apple iPod, Sony Walkman, SanDisk, and more. Our technicians are certified to work on various models.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <h3>Can you recover deleted music files?</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>In most cases, yes. Our data recovery success rate is over 90%. However, the success depends on various factors like the deletion method and time elapsed.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-content">
            <h2>Ready to Get Started?</h2>
            <p>Book your service appointment today and get your MP3 player back to perfect condition</p>
            <div class="cta-buttons">
                <a href="contact.php" class="service-btn">Book Service <i class="fas fa-calendar-alt"></i></a>
                <a href="tel:+1234567890" class="service-btn">Call Us <i class="fas fa-phone"></i></a>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // FAQ Accordion
    const faqItems = document.querySelectorAll('.faq-item');
    
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        question.addEventListener('click', () => {
            const isActive = item.classList.contains('active');
            
            // Close all FAQ items
            faqItems.forEach(faq => faq.classList.remove('active'));
            
            // If the clicked item wasn't active, open it
            if (!isActive) {
                item.classList.add('active');
            }
        });
    });
});
</script>

<?php include '../includes/footer.php'; ?>