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
?>

<div class="content-wrapper">
    <!-- Header -->
    <div class="header">
        <div class="page-title">
            <h1><i class="fas fa-plus-circle"></i> Add New Product</h1>
            <p>Create a new MP3 player product</p>
        </div>
        <div class="header-actions">
            <a href="products.php" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i> Back to Products
            </a>
        </div>
    </div>

    <!-- Add Product Form -->
    <div class="card">
        <div class="card-body">
            <form id="productForm" method="post" action="save_product.php" enctype="multipart/form-data">
                <div class="form-grid">
                    <!-- Basic Information -->
                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-info-circle"></i> Basic Information</h3>
                        <div class="form-group">
                            <label for="name">Product Name <span class="required">*</span></label>
                            <input type="text" id="name" name="name" required placeholder="Enter product name">
                        </div>
                        <div class="form-group">
                            <label for="price">Price ($) <span class="required">*</span></label>
                            <input type="number" id="price" name="price" required min="0" step="0.01" placeholder="Enter price">
                        </div>
                        <div class="form-group">
                            <label for="category_id">Category</label>
                            <select id="category_id" name="category_id">
                                <option value="">Select Category</option>
                                <?php
                                $categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");
                                while ($category = mysqli_fetch_assoc($categories)) {
                                    echo "<option value='{$category['id']}'>{$category['name']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <label class="status-toggle">
                                <input type="checkbox" name="status" id="status" checked>
                                <span class="status-slider"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Product Details -->
                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-file-alt"></i> Product Details</h3>
                        <div class="form-group">
                            <label for="details">Description</label>
                            <textarea id="details" name="details" rows="4" placeholder="Enter product description"></textarea>
                        </div>
                    </div>

                    <!-- Product Image -->
                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-image"></i> Product Image</h3>
                        <div class="form-group">
                            <div class="upload-area" onclick="document.getElementById('imageInput').click()">
                                <input type="file" id="imageInput" name="image" accept="image/*" style="display: none;" onchange="previewImage(this)" required>
                                <div id="uploadIcon" class="upload-icon">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </div>
                                <div id="imagePreview" class="image-preview" style="display: none;">
                                    <img id="preview" src="#" alt="Preview">
                                </div>
                                <div class="upload-text">Click to upload image <span class="required">*</span></div>
                                <div class="upload-info">Maximum file size: 2MB</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <a href="products.php" class="btn btn-outline">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            document.getElementById('preview').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
            document.getElementById('uploadIcon').style.display = 'none';
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

// Form validation
document.getElementById('productForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Basic validation
    const name = document.getElementById('name').value.trim();
    const price = document.getElementById('price').value.trim();
    const imageInput = document.getElementById('imageInput');
    
    if (!name) {
        alert('Please enter a product name');
        return;
    }
    if (!price || isNaN(price) || price <= 0) {
        alert('Please enter a valid price');
        return;
    }
    if (!imageInput.files.length) {
        alert('Please select a product image');
        return;
    }
    
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    
    // Submit the form
    this.submit();
});
</script>

<?php include 'includes/footer.php'; ?>