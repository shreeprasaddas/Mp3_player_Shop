<?php
$pageTitle = "Affiliate Program - MP3 Player Shop";
include '../config/db.php';
include '../includes/header.php';
?>

<!-- Affiliate Hero -->
<section class="affiliate-hero">
    <div class="container">
        <h1>Join Our Affiliate Program</h1>
        <p>Partner with us and earn competitive commissions by promoting our premium MP3 players and accessories</p>
        <div class="hero-stats">
            <div class="stat-item">
                <div class="stat-number">15%</div>
                <div class="stat-label">Commission Rate</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">30 Days</div>
                <div class="stat-label">Cookie Duration</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">$100+</div>
                <div class="stat-label">Average Order Value</div>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<div class="container">
    <!-- Benefits Section -->
    <section class="benefits-section">
        <div class="section-header">
            <h2>Why Become Our Affiliate?</h2>
            <p>Join our growing network of successful affiliates and enjoy these amazing benefits</p>
        </div>

        <div class="affiliate-grid">
            <div class="affiliate-card">
                <div class="affiliate-icon">
                    <i class="fas fa-percentage"></i>
                </div>
                <h3>High Commission Rates</h3>
                <p>Earn up to 15% commission on every sale you generate through your unique affiliate link.</p>
                <div class="affiliate-features">
                    <span class="affiliate-feature">15% Commission</span>
                    <span class="affiliate-feature">Recurring Income</span>
                </div>
            </div>

            <div class="affiliate-card">
                <div class="affiliate-icon">
                    <i class="fas fa-tools"></i>
                </div>
                <h3>Marketing Tools</h3>
                <p>Access exclusive banners, product feeds, and promotional materials to boost your success.</p>
                <div class="affiliate-features">
                    <span class="affiliate-feature">Custom Banners</span>
                    <span class="affiliate-feature">Product API</span>
                </div>
            </div>

            <div class="affiliate-card">
                <div class="affiliate-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Real-Time Analytics</h3>
                <p>Track your performance with detailed reports and real-time statistics.</p>
                <div class="affiliate-features">
                    <span class="affiliate-feature">Live Dashboard</span>
                    <span class="affiliate-feature">Sales Tracking</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Commission Structure -->
    <section class="commission-section">
        <div class="section-header">
            <h2>Commission Structure</h2>
            <p>Earn more as you grow with our tiered commission structure</p>
        </div>

        <div class="commission-grid">
            <div class="commission-tier">
                <h3 class="tier-name">Starter</h3>
                <div class="tier-rate">10% <span>commission</span></div>
                <p class="tier-requirements">0-10 sales per month</p>
                <ul class="tier-features">
                    <li><i class="fas fa-check"></i> Basic affiliate tools</li>
                    <li><i class="fas fa-check"></i> Monthly payments</li>
                    <li><i class="fas fa-check"></i> Email support</li>
                </ul>
            </div>

            <div class="commission-tier">
                <h3 class="tier-name">Professional</h3>
                <div class="tier-rate">15% <span>commission</span></div>
                <p class="tier-requirements">11-50 sales per month</p>
                <ul class="tier-features">
                    <li><i class="fas fa-check"></i> Advanced marketing tools</li>
                    <li><i class="fas fa-check"></i> Bi-weekly payments</li>
                    <li><i class="fas fa-check"></i> Priority support</li>
                </ul>
            </div>

            <div class="commission-tier">
                <h3 class="tier-name">Elite</h3>
                <div class="tier-rate">20% <span>commission</span></div>
                <p class="tier-requirements">50+ sales per month</p>
                <ul class="tier-features">
                    <li><i class="fas fa-check"></i> Custom promotional materials</li>
                    <li><i class="fas fa-check"></i> Weekly payments</li>
                    <li><i class="fas fa-check"></i> Dedicated account manager</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="how-it-works">
        <div class="section-header">
            <h2>How It Works</h2>
            <p>Get started with our affiliate program in four simple steps</p>
        </div>

        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">1</div>
                <h3>Sign Up</h3>
                <p>Complete our simple registration form and create your affiliate account</p>
            </div>

            <div class="step-card">
                <div class="step-number">2</div>
                <h3>Get Approved</h3>
                <p>We'll review your application and approve it within 24-48 hours</p>
            </div>

            <div class="step-card">
                <div class="step-number">3</div>
                <h3>Promote</h3>
                <p>Use your unique affiliate link and marketing tools to promote our products</p>
            </div>

            <div class="step-card">
                <div class="step-number">4</div>
                <h3>Earn</h3>
                <p>Start earning commissions on every successful sale you generate</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="affiliate-cta">
        <div class="cta-content">
            <h2>Ready to Start Earning?</h2>
            <p>Join our affiliate program today and start earning competitive commissions</p>
            <div class="cta-buttons">
                <a href="affiliate-register.php" class="affiliate-btn">Join Now <i class="fas fa-arrow-right"></i></a>
                <a href="affiliate-login.php" class="affiliate-btn outline">Affiliate Login <i class="fas fa-sign-in-alt"></i></a>
            </div>
        </div>
    </section>
</div>

<?php include '../includes/footer.php'; ?>