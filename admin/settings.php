<?php
session_start();
include '../includes/session.php';
require_once '../config/db.php';
include 'includes/header.php';

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../public/index.php');
    exit();
}

// Display success/error messages
if (isset($_SESSION['success'])) {
    echo "<div class='alert alert-success'>{$_SESSION['success']}</div>";
    unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
    echo "<div class='alert alert-danger'>{$_SESSION['error']}</div>";
    unset($_SESSION['error']);
}

// Fetch current settings
$settings = [];
$query = "SELECT * FROM settings";
$result = mysqli_query($conn, $query);
while ($row = mysqli_fetch_assoc($result)) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>

<div class="content-wrapper">
    <!-- Header -->
    <div class="header">
        <div class="page-title">
            <h1><i class="fas fa-cog"></i> Settings</h1>
            <p>Configure your store settings and preferences</p>
        </div>
    </div>

    <!-- Settings Form -->
    <form id="settingsForm" method="post" action="save_settings.php" enctype="multipart/form-data">
        <div class="settings-grid">
            <!-- General Settings -->
            <div class="settings-section">
                <h2 class="section-title">
                    <i class="fas fa-store"></i>
                    Store Settings
                </h2>
                <div class="form-group">
                    <label for="store_name">Store Name</label>
                    <input type="text" id="store_name" name="settings[store_name]" 
                           value="<?php echo htmlspecialchars($settings['store_name'] ?? ''); ?>" 
                           placeholder="Enter store name">
                </div>
                <div class="form-group">
                    <label for="store_email">Store Email</label>
                    <input type="email" id="store_email" name="settings[store_email]" 
                           value="<?php echo htmlspecialchars($settings['store_email'] ?? ''); ?>" 
                           placeholder="Enter store email">
                </div>
                <div class="form-group">
                    <label for="store_phone">Store Phone</label>
                    <input type="tel" id="store_phone" name="settings[store_phone]" 
                           value="<?php echo htmlspecialchars($settings['store_phone'] ?? ''); ?>" 
                           placeholder="Enter store phone">
                </div>
                <div class="form-group">
                    <label for="store_address">Store Address</label>
                    <textarea id="store_address" name="settings[store_address]" rows="3" 
                              placeholder="Enter store address"><?php echo htmlspecialchars($settings['store_address'] ?? ''); ?></textarea>
                </div>
            </div>

            <!-- Payment Settings -->
            <div class="settings-section">
                <h2 class="section-title">
                    <i class="fas fa-money-bill"></i>
                    Payment Settings
                </h2>
                <div class="form-group">
                    <label for="currency">Currency</label>
                    <select id="currency" name="settings[currency]">
                        <option value="USD" <?php echo ($settings['currency'] ?? '') == 'USD' ? 'selected' : ''; ?>>USD ($)</option>
                        <option value="EUR" <?php echo ($settings['currency'] ?? '') == 'EUR' ? 'selected' : ''; ?>>EUR (€)</option>
                        <option value="GBP" <?php echo ($settings['currency'] ?? '') == 'GBP' ? 'selected' : ''; ?>>GBP (£)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="tax_rate">Tax Rate (%)</label>
                    <input type="number" id="tax_rate" name="settings[tax_rate]" 
                           value="<?php echo htmlspecialchars($settings['tax_rate'] ?? '0'); ?>" 
                           min="0" max="100" step="0.01">
                </div>
                <div class="form-group">
                    <label for="shipping_cost">Default Shipping Cost</label>
                    <input type="number" id="shipping_cost" name="settings[shipping_cost]" 
                           value="<?php echo htmlspecialchars($settings['shipping_cost'] ?? '0'); ?>" 
                           min="0" step="0.01">
                </div>
            </div>

            <!-- Email Settings -->
            <div class="settings-section">
                <h2 class="section-title">
                    <i class="fas fa-envelope"></i>
                    Email Settings
                </h2>
                <div class="form-group">
                    <label for="smtp_host">SMTP Host</label>
                    <input type="text" id="smtp_host" name="settings[smtp_host]" 
                           value="<?php echo htmlspecialchars($settings['smtp_host'] ?? ''); ?>" 
                           placeholder="Enter SMTP host">
                </div>
                <div class="form-group">
                    <label for="smtp_port">SMTP Port</label>
                    <input type="number" id="smtp_port" name="settings[smtp_port]" 
                           value="<?php echo htmlspecialchars($settings['smtp_port'] ?? '587'); ?>" 
                           placeholder="Enter SMTP port">
                </div>
                <div class="form-group">
                    <label for="smtp_user">SMTP Username</label>
                    <input type="text" id="smtp_user" name="settings[smtp_user]" 
                           value="<?php echo htmlspecialchars($settings['smtp_user'] ?? ''); ?>" 
                           placeholder="Enter SMTP username">
                </div>
                <div class="form-group">
                    <label for="smtp_pass">SMTP Password</label>
                    <input type="password" id="smtp_pass" name="settings[smtp_pass]" 
                           value="<?php echo htmlspecialchars($settings['smtp_pass'] ?? ''); ?>" 
                           placeholder="Enter SMTP password">
                </div>
            </div>

            <!-- Social Media Settings -->
            <div class="settings-section">
                <h2 class="section-title">
                    <i class="fas fa-share-alt"></i>
                    Social Media
                </h2>
                <div class="form-group">
                    <label for="facebook_url">Facebook URL</label>
                    <input type="url" id="facebook_url" name="settings[facebook_url]" 
                           value="<?php echo htmlspecialchars($settings['facebook_url'] ?? ''); ?>" 
                           placeholder="Enter Facebook URL">
                </div>
                <div class="form-group">
                    <label for="twitter_url">Twitter URL</label>
                    <input type="url" id="twitter_url" name="settings[twitter_url]" 
                           value="<?php echo htmlspecialchars($settings['twitter_url'] ?? ''); ?>" 
                           placeholder="Enter Twitter URL">
                </div>
                <div class="form-group">
                    <label for="instagram_url">Instagram URL</label>
                    <input type="url" id="instagram_url" name="settings[instagram_url]" 
                           value="<?php echo htmlspecialchars($settings['instagram_url'] ?? ''); ?>" 
                           placeholder="Enter Instagram URL">
                </div>
            </div>

            <!-- SEO Settings -->
            <div class="settings-section">
                <h2 class="section-title">
                    <i class="fas fa-search"></i>
                    SEO Settings
                </h2>
                <div class="form-group">
                    <label for="meta_title">Meta Title</label>
                    <input type="text" id="meta_title" name="settings[meta_title]" 
                           value="<?php echo htmlspecialchars($settings['meta_title'] ?? ''); ?>" 
                           placeholder="Enter meta title">
                </div>
                <div class="form-group">
                    <label for="meta_description">Meta Description</label>
                    <textarea id="meta_description" name="settings[meta_description]" rows="3" 
                              placeholder="Enter meta description"><?php echo htmlspecialchars($settings['meta_description'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="meta_keywords">Meta Keywords</label>
                    <textarea id="meta_keywords" name="settings[meta_keywords]" rows="3" 
                              placeholder="Enter meta keywords"><?php echo htmlspecialchars($settings['meta_keywords'] ?? ''); ?></textarea>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Save Settings
            </button>
        </div>
    </form>
</div>

<script>
// Form validation
document.getElementById('settingsForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const email = document.getElementById('store_email').value.trim();
    const phone = document.getElementById('store_phone').value.trim();
    
    // Basic email validation
    if (email && !isValidEmail(email)) {
        alert('Please enter a valid email address');
        return;
    }
    
    // Submit form
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    
    this.submit();
});

function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}
</script>

<?php include 'includes/footer.php'; ?>