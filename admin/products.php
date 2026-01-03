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

<div class="header">
    <div class="page-title">
        <h1>MP3 Players</h1>
        <p>Manage your MP3 player products</p>
    </div>
    <div class="header-actions">
        <button class="btn btn-outline" onclick="exportProducts()">
            <i class="fas fa-download"></i> Export
        </button>
        <a href="add_product.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Product
        </a>
    </div>
</div>

<!-- Filters Section -->
<div class="filters-section">
    <div class="table-header">
        <h2 class="section-title">
            <i class="fas fa-filter"></i>
            Filters
        </h2>
    </div>
    <div class="filters-grid">
        <div class="form-group">
            <label for="category">Category</label>
            <select id="category" name="category">
                <option value="">All Categories</option>
                <?php
                $categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");
                while ($category = mysqli_fetch_assoc($categories)) {
                    echo "<option value='{$category['id']}'>{$category['name']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-group">
            <label for="price_range">Price Range</label>
            <select id="price_range" name="price_range">
                <option value="">All Prices</option>
                <option value="0-1000">Under $1000</option>
                <option value="1000-5000">$1000 - $5000</option>
                <option value="5000+">Over $5000</option>
            </select>
        </div>
        <div class="form-group">
            <label for="search">Search</label>
            <input type="text" id="search" name="search" placeholder="Search products...">
        </div>
    </div>
</div>

<!-- Products Grid -->
<div class="data-table">
    <div class="table-header">
        <h2 class="section-title">
            <i class="fas fa-headphones-alt"></i>
            Products List
        </h2>
    </div>

    <div class="products-grid">
        <?php
        $query = "SELECT products.*, categories.name as category_name 
                 FROM products 
                 LEFT JOIN categories ON products.category_id = categories.id 
                 ORDER BY products.id DESC";
        $result = mysqli_query($conn, $query);
        
        while ($product = mysqli_fetch_assoc($result)) {
            // Set default status to 'active' if status column doesn't exist
            $status = isset($product['status']) ? $product['status'] : 'active';
            $status_class = $status == 'active' ? 'status-active' : 'status-inactive';
            echo "<div class='product-card'>
                    <div class='product-image'>
                        <img src='../assets/images/{$product['image']}' alt='{$product['name']}'>
                        <span class='status-badge {$status_class}'>{$status}</span>
                    </div>
                    <div class='product-details'>
                        <h3 class='product-name'>{$product['name']}</h3>
                        <div class='product-meta'>
                            <span class='product-price'>\${$product['price']}</span>
                            <span class='product-category'>{$product['category_name']}</span>
                        </div>
                        <p class='product-description'>{$product['details']}</p>
                        <div class='product-actions'>
                            <button class='btn btn-outline' onclick='editProduct({$product['id']})'>
                                <i class='fas fa-edit'></i> Edit
                            </button>
                            <button class='btn btn-outline btn-danger' onclick='deleteProduct({$product['id']})'>
                                <i class='fas fa-trash'></i> Delete
                            </button>
                        </div>
                    </div>
                </div>";
        }
        ?>
    </div>
</div>

<!-- Add/Edit Product Modal -->
<div id="productModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-headphones-alt"></i> <span id="modalTitle">Add New Product</span></h2>
            <span class="close" onclick="closeModal()">&times;</span>
        </div>
        <form id="productForm" method="post" action="save_product.php" enctype="multipart/form-data">
            <input type="hidden" name="id" id="productId">
            <div class="product-form">
                <div class="form-group">
                    <label for="name">Product Name</label>
                    <input type="text" id="name" name="name" required placeholder="Enter product name">
                </div>
                <div class="form-group">
                    <label for="price">Price ($)</label>
                    <input type="number" id="price" name="price" required min="0" step="0.01" placeholder="Enter price">
                </div>
                <div class="form-group full-width">
                    <label for="details">Description</label>
                    <textarea id="details" name="details" rows="4" placeholder="Enter product description"></textarea>
                </div>
                <div class="form-group">
                    <label for="image">Product Image</label>
                    <div class="upload-area" onclick="document.getElementById('imageInput').click()">
                        <input type="file" id="imageInput" name="image" accept="image/*" style="display: none;" onchange="previewImage(this)">
                        <div id="uploadIcon" class="upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div id="imagePreview" class="image-preview" style="display: none;">
                            <img id="preview" src="#" alt="Preview">
                        </div>
                        <div class="upload-text">Click to upload image</div>
                        <div class="upload-info">Maximum file size: 2MB</div>
                    </div>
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
            <div class="form-actions">
                <button type="button" class="btn btn-outline" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Product</button>
            </div>
        </form>
    </div>
</div>

<script>
function showAddProductModal() {
    document.getElementById('modalTitle').textContent = 'Add New Product';
    document.getElementById('productForm').reset();
    document.getElementById('productId').value = '';
    document.getElementById('imagePreview').style.display = 'none';
    document.getElementById('uploadIcon').style.display = 'block';
    document.getElementById('productModal').style.display = 'block';
    document.getElementById('status').checked = true; // Set default status to active
    
    // Clear any previous image
    const previewImg = document.getElementById('preview');
    if (previewImg) {
        previewImg.src = '#';
    }
}

function editProduct(id) {
    fetch(`get_product.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('modalTitle').textContent = 'Edit Product';
            document.getElementById('productId').value = data.id;
            document.getElementById('name').value = data.name;
            document.getElementById('price').value = data.price;
            document.getElementById('details').value = data.details;
            document.getElementById('category_id').value = data.category_id || '';
            document.getElementById('status').checked = data.status === 'active';
            
            if (data.image) {
                document.getElementById('preview').src = `../assets/images/${data.image}`;
                document.getElementById('imagePreview').style.display = 'block';
                document.getElementById('uploadIcon').style.display = 'none';
            }
            
            document.getElementById('productModal').style.display = 'block';
        });
}

function deleteProduct(id) {
    if (confirm('Are you sure you want to delete this product? This action cannot be undone.')) {
        window.location.href = 'delete_product.php?id=' + id;
    }
}

function closeModal() {
    document.getElementById('productModal').style.display = 'none';
}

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

function exportProducts() {
    window.location.href = 'export_products.php';
}

// Filter functionality
function applyFilters() {
    const category = document.getElementById('category').value;
    const priceRange = document.getElementById('price_range').value;
    const search = document.getElementById('search').value.toLowerCase();
    const cards = document.querySelectorAll('.product-card');
    
    cards.forEach(card => {
        let show = true;
        
        // Category filter
        if (category && card.querySelector('.product-category').textContent !== document.getElementById('category').options[document.getElementById('category').selectedIndex].text) {
            show = false;
        }
        
        // Price filter
        if (priceRange) {
            const price = parseFloat(card.querySelector('.product-price').textContent.replace('$', ''));
            const [min, max] = priceRange.split('-').map(v => v === '+' ? Infinity : parseFloat(v));
            if (price < min || (max !== Infinity && price > max)) {
                show = false;
            }
        }
        
        // Search filter
        if (search && !card.querySelector('.product-name').textContent.toLowerCase().includes(search)) {
            show = false;
        }
        
        card.style.display = show ? '' : 'none';
    });
}

// Add event listeners for filters
document.getElementById('category').addEventListener('change', applyFilters);
document.getElementById('price_range').addEventListener('change', applyFilters);
document.getElementById('search').addEventListener('input', applyFilters);

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target == document.getElementById('productModal')) {
        closeModal();
    }
}

// Form validation and smooth submission
document.getElementById('productForm').addEventListener('submit', function(e) {
    e.preventDefault(); // Prevent default form submission
    
    // Basic validation
    const name = document.getElementById('name').value.trim();
    const price = document.getElementById('price').value.trim();
    const imageInput = document.getElementById('imageInput');
    const productId = document.getElementById('productId').value;
    
    if (!name) {
        alert('Please enter a product name');
        return;
    }
    if (!price || isNaN(price) || price <= 0) {
        alert('Please enter a valid price');
        return;
    }
    if (!productId && !imageInput.files.length) {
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