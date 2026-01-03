<?php
session_start();
include '../includes/session.php';
require_once '../config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin-dashboard.css">
    <link rel="stylesheet" href="assets/css/categories.css">
</head>
<body>

<?php include 'includes/header.php';

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../public/index.php');
    exit();
}

// Check if we need to create the categories table
$check_table = mysqli_query($conn, "SHOW TABLES LIKE 'categories'");
if (mysqli_num_rows($check_table) == 0) {
    $create_table = "CREATE TABLE categories (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        description TEXT,
        status ENUM('active', 'inactive') DEFAULT 'active'
    )";
    mysqli_query($conn, $create_table);
}
?>

<div class="header">
    <div class="page-title">
        <h1>Categories</h1>
        <p>Manage product categories</p>
    </div>
    <div class="header-actions">
        <button class="btn btn-primary" onclick="showAddCategoryModal()">
            <i class="fas fa-plus"></i> Add New Category
        </button>
    </div>
</div>

<div class="data-table">
    <div class="table-header">
        <h2 class="section-title">
            <i class="fas fa-folder"></i>
            Categories List
        </h2>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Products</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT c.*, COUNT(p.id) as product_count 
                     FROM categories c 
                     LEFT JOIN products p ON c.id = p.category_id 
                     GROUP BY c.id 
                     ORDER BY c.id DESC";
            $result = mysqli_query($conn, $query);
            
            while ($category = mysqli_fetch_assoc($result)) {
                $status_class = $category['status'] == 'active' ? 'status-active' : 'status-inactive';
                echo "<tr>
                        <td>{$category['id']}</td>
                        <td>{$category['name']}</td>
                        <td>{$category['description']}</td>
                        <td>{$category['product_count']}</td>
                        <td><span class='status-badge {$status_class}'>{$category['status']}</span></td>
                        <td>
                            <button class='btn btn-sm btn-outline' onclick='editCategory({$category['id']})'>
                                <i class='fas fa-edit'></i>
                            </button>
                            <button class='btn btn-sm btn-outline btn-danger' onclick='deleteCategory({$category['id']}, {$category['product_count']})'>
                                <i class='fas fa-trash'></i>
                            </button>
                        </td>
                    </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<!-- Add/Edit Category Modal -->
<div id="categoryModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-folder"></i> <span id="modalTitle">Add New Category</span></h2>
            <span class="close" onclick="closeModal()">&times;</span>
        </div>
        <form id="categoryForm" method="post" action="save_category.php">
            <input type="hidden" name="id" id="categoryId">
            <div class="form">
                <div class="form-group">
                    <label for="name">Category Name</label>
                    <input type="text" id="name" name="name" required placeholder="Enter category name">
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4" placeholder="Enter category description"></textarea>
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
                <button type="submit" class="btn btn-primary">Save Category</button>
            </div>
        </form>
    </div>
</div>

<script>
function showAddCategoryModal() {
    document.getElementById('modalTitle').textContent = 'Add New Category';
    document.getElementById('categoryForm').reset();
    document.getElementById('categoryId').value = '';
    document.getElementById('categoryModal').style.display = 'block';
}

function editCategory(id) {
    fetch(`get_category.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('modalTitle').textContent = 'Edit Category';
            document.getElementById('categoryId').value = data.id;
            document.getElementById('name').value = data.name;
            document.getElementById('description').value = data.description;
            document.getElementById('status').checked = data.status === 'active';
            document.getElementById('categoryModal').style.display = 'block';
        });
}

function deleteCategory(id, productCount) {
    if (productCount > 0) {
        alert(`Cannot delete this category. It has ${productCount} product(s) assigned to it.`);
        return;
    }
    
    if (confirm('Are you sure you want to delete this category? This action cannot be undone.')) {
        window.location.href = `delete_category.php?id=${id}`;
    }
}

function closeModal() {
    document.getElementById('categoryModal').style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target == document.getElementById('categoryModal')) {
        closeModal();
    }
}

// Form validation and smooth submission
document.getElementById('categoryForm').addEventListener('submit', function(e) {
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
});
</script>

<?php include 'includes/footer.php'; ?>