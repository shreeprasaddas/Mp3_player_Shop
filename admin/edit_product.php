<?php
include '../config/db.php';
include 'includes/header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
    header('Location: products.php');
    exit();
}

$prodQuery = "SELECT * FROM products WHERE id = $id";
$prodRes = mysqli_query($conn, $prodQuery);
if ($prodRes === false) {
    echo '<div class="alert alert-danger">Database error fetching product: ' . htmlspecialchars(mysqli_error($conn)) . '</div>';
    include 'includes/footer.php';
    exit();
}
$product = mysqli_fetch_assoc($prodRes);
if (!$product) {
    // product not found, redirect to list
    header('Location: products.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    
    // Handle image upload
    $image = $product['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $image = time() . '-' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/$image");
        // Delete old image
        if ($product['image'] && file_exists("../assets/images/{$product['image']}")) {
            unlink("../assets/images/{$product['image']}");
        }
    }
    
    $sql = "UPDATE products SET 
            name = '$name', 
            price = $price, 
            category_id = $category_id, 
            details = '$details', 
            image = '$image' 
            WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        // Update attributes
        mysqli_query($conn, "DELETE FROM product_attributes WHERE product_id = $id");
        if (isset($_POST['attributes'])) {
            foreach ($_POST['attributes'] as $attr_id => $value) {
                if (!empty($value)) {
                    $attr_id = intval($attr_id);
                    $value = mysqli_real_escape_string($conn, $value);
                    mysqli_query($conn, "INSERT INTO product_attributes (product_id, attribute_id, value) 
                                      VALUES ($id, $attr_id, '$value')");
                }
            }
        }
        
        header('Location: products.php');
        exit();
    }
}

// Get existing attribute values
$product_attrs = [];
$attr_result = mysqli_query($conn, "SELECT * FROM product_attributes WHERE product_id = $id");
if ($attr_result === false) {
    echo '<div class="alert alert-danger">Error fetching product attributes: ' . htmlspecialchars(mysqli_error($conn)) . '</div>';
} else {
    while ($attr = mysqli_fetch_assoc($attr_result)) {
        $product_attrs[$attr['attribute_id']] = $attr['value'];
    }
}
?>

<div class="header">
    <div class="page-title">
        <h1>Edit Product</h1>
    </div>
    <div class="header-actions">
        <a href="products.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i>
            Back to Products
        </a>
    </div>
</div>

<form method="post" enctype="multipart/form-data" class="form-container">
    <div class="form-section">
        <h2>Basic Information</h2>
        <div class="form-group">
            <label for="name">Product Name</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="price">Price</label>
                <input type="number" id="price" name="price" step="0.01" value="<?php echo $product['price']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Select Category</option>
                    <?php
                    $catRes = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name ASC");
                    $categories = [];
                    if ($catRes === false) {
                        echo '<div class="alert alert-danger">Error fetching categories: ' . htmlspecialchars(mysqli_error($conn)) . '</div>';
                    } else {
                        while ($cat = mysqli_fetch_assoc($catRes)) {
                            $categories[] = $cat;
                        }
                    }
                    ?>
                </select>
            </div>
        </div>
        
        <div class="form-group">
            <label for="details">Product Details</label>
            <textarea id="details" name="details" rows="4"><?php echo htmlspecialchars($product['details']); ?></textarea>
        </div>
        
        <div class="form-group">
            <label>Product Image</label>
            <div class="image-upload" id="image-upload-area">
                <i class="fas fa-cloud-upload-alt"></i>
                <p class="upload-text">Drag and drop an image or click to select</p>
                <input type="file" id="image" name="image" accept="image/*">
            </div>
            <div class="image-preview" id="image-preview">
                <?php if ($product['image']): ?>
                <div class="preview-item">
                    <img src="../assets/images/<?php echo $product['image']; ?>" alt="Current Image">
                    <button type="button" class="remove-image" onclick="removeImage()">×</button>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="form-section">
        <h2>Product Attributes</h2>
        <?php
        $attr_groups = mysqli_query($conn, "SELECT * FROM attribute_groups ORDER BY name");
        if ($attr_groups === false) {
            echo '<div class="alert alert-danger">Error fetching attribute groups: ' . htmlspecialchars(mysqli_error($conn)) . '</div>';
        } else {
            while ($group = mysqli_fetch_assoc($attr_groups)) {
                echo "<div class='attribute-group'>";
                echo "<h3 class='attribute-group-title'>{$group['name']}</h3>";
                
                $attributes = mysqli_query($conn, "SELECT * FROM attributes WHERE group_id = {$group['id']} ORDER BY name");
                if ($attributes === false) {
                    echo '<div class="alert alert-danger">Error fetching attributes for group ' . htmlspecialchars($group['name']) . ': ' . htmlspecialchars(mysqli_error($conn)) . '</div>';
                } else {
                    while ($attr = mysqli_fetch_assoc($attributes)) {
                        $current_value = isset($product_attrs[$attr['id']]) ? $product_attrs[$attr['id']] : '';
                        
                        echo "<div class='form-group'>";
                        echo "<label for='attr_{$attr['id']}'>{$attr['name']}</label>";
                        if ($attr['type'] === 'select') {
                            echo "<select id='attr_{$attr['id']}' name='attributes[{$attr['id']}]'>";
                            echo "<option value=''>Select {$attr['name']}</option>";
                            $values = explode(',', $attr['values']);
                            foreach ($values as $value) {
                                $value = trim($value);
                                $selected = $value === $current_value ? 'selected' : '';
                                echo "<option value='$value' $selected>$value</option>";
                            }
                            echo "</select>";
                        } else {
                            echo "<input type='text' id='attr_{$attr['id']}' name='attributes[{$attr['id']}]' value='" . htmlspecialchars($current_value) . "'>";
                        }
                        echo "</div>";
                    }
                }
                echo "</div>";
            }
        }
        ?>
    </div>
    
    <div class="form-actions">
        <button type="button" onclick="window.location='products.php'" class="btn btn-secondary">Cancel</button>
        <button type="submit" class="btn btn-primary">Update Product</button>
    </div>
</form>

<script>
// Image preview functionality
document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('image-preview').innerHTML = `
                <div class="preview-item">
                    <img src="${e.target.result}" alt="Preview">
                    <button type="button" class="remove-image" onclick="removeImage()">×</button>
                </div>`;
        }
        reader.readAsDataURL(file);
    }
});

function removeImage() {
    document.getElementById('image').value = '';
    document.getElementById('image-preview').innerHTML = '';
}

// Drag and drop functionality
const uploadArea = document.getElementById('image-upload-area');

['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
    uploadArea.addEventListener(eventName, preventDefaults, false);
});

function preventDefaults(e) {
    e.preventDefault();
    e.stopPropagation();
}

['dragenter', 'dragover'].forEach(eventName => {
    uploadArea.addEventListener(eventName, highlight, false);
});

['dragleave', 'drop'].forEach(eventName => {
    uploadArea.addEventListener(eventName, unhighlight, false);
});

function highlight(e) {
    uploadArea.classList.add('highlight');
}

function unhighlight(e) {
    uploadArea.classList.remove('highlight');
}

uploadArea.addEventListener('drop', handleDrop, false);

function handleDrop(e) {
    const dt = e.dataTransfer;
    const files = dt.files;

    document.getElementById('image').files = files;
    const event = new Event('change');
    document.getElementById('image').dispatchEvent(event);
}
</script>

<?php include 'includes/footer.php'; ?>