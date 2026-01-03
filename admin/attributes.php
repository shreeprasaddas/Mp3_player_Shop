<?php
session_start();
include '../includes/session.php';
require_once '../config/db.php';
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../public/index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attributes - Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin-dashboard.css">
    <link rel="stylesheet" href="assets/css/attributes.css">
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="logo-area">
            <div class="logo">
                <i class="fas fa-music"></i>
                <span class="logo-text">MP3<span>PLAYER SHOP</span></span>
            </div>
        </div>

        <div class="sidebar-menu">
            <div class="menu-title">Main Menu</div>
            <a href="dashboard.php" class="menu-item">
                <i class="fas fa-chart-line"></i>
                <span class="menu-text">Dashboard</span>
            </a>
            <a href="products.php" class="menu-item">
                <i class="fas fa-headphones-alt"></i>
                <span class="menu-text">MP3 Players</span>
            </a>
            <a href="attribute_groups.php" class="menu-item">
                <i class="fas fa-layer-group"></i>
                <span class="menu-text">Attribute Groups</span>
            </a>
            <a href="attributes.php" class="menu-item active">
                <i class="fas fa-tags"></i>
                <span class="menu-text">Attributes</span>
            </a>
            <a href="categories.php" class="menu-item">
                <i class="fas fa-folder"></i>
                <span class="menu-text">Categories</span>
            </a>
            <a href="home_banner.php" class="menu-item">
                <i class="fas fa-image"></i>
                <span class="menu-text">Home Banner</span>
            </a>
            <a href="blogs.php" class="menu-item">
                <i class="fas fa-blog"></i>
                <span class="menu-text">Blogs</span>
            </a>
            <a href="add_blog.php" class="menu-item">
                <i class="fas fa-plus-circle"></i>
                <span class="menu-text">Add Blog</span>
            </a>
            <a href="orders.php" class="menu-item">
                <i class="fas fa-shopping-cart"></i>
                <span class="menu-text">Orders</span>
            </a>
            <a href="affiliates.php" class="menu-item">
                <i class="fas fa-users"></i>
                <span class="menu-text">Affiliate Users</span>
            </a>
            
            <div class="menu-title">System</div>
            <a href="settings.php" class="menu-item">
                <i class="fas fa-cog"></i>
                <span class="menu-text">Settings</span>
            </a>
            <a href="logout.php" class="menu-item">
                <i class="fas fa-sign-out-alt"></i>
                <span class="menu-text">Logout</span>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="header">
            <div class="page-title">
                <h1>Attributes Management</h1>
                <p>Manage product attributes and specifications</p>
            </div>
            
            <div class="header-actions">
                <div class="action-btn">
                    <i class="fas fa-bell"></i>
                </div>
                <div class="action-btn">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="user-profile">
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['name'], 0, 1)); ?></div>
                    <div class="user-info">
                        <div class="user-name"><?php echo $_SESSION['name']; ?></div>
                        <div class="user-role">Admin</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attributes Table -->
        <div class="data-table">
            <div class="table-header">
                <h2 class="section-title">
                    <i class="fas fa-tags"></i>
                    Product Attributes
                </h2>
                <div class="table-actions">
                    <button class="btn btn-outline" onclick="filterAttributes()">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <button class="btn btn-primary" onclick="showAddAttributeModal()">
                        <i class="fas fa-plus"></i> Add New Attribute
                    </button>
                </div>
            </div>
            
            <table class="attributes-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Group</th>
                        <th>Values</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // First, create the attribute_groups table if it doesn't exist
                    $create_groups_table_sql = "CREATE TABLE IF NOT EXISTS attribute_groups (
                        id INT PRIMARY KEY AUTO_INCREMENT,
                        name VARCHAR(100) NOT NULL,
                        status ENUM('active', 'inactive') DEFAULT 'active',
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                    )";
                    mysqli_query($conn, $create_groups_table_sql);

                    // Then create the attributes table
                    $create_attributes_table_sql = "CREATE TABLE IF NOT EXISTS attributes (
                        id INT PRIMARY KEY AUTO_INCREMENT,
                        name VARCHAR(100) NOT NULL,
                        group_id INT,
                        values_list TEXT,
                        status ENUM('active', 'inactive') DEFAULT 'active',
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        FOREIGN KEY (group_id) REFERENCES attribute_groups(id) ON DELETE SET NULL
                    )";
                    mysqli_query($conn, $create_attributes_table_sql);

                    // Insert a default group if none exists
                    $check_groups = mysqli_query($conn, "SELECT COUNT(*) as count FROM attribute_groups");
                    $group_count = mysqli_fetch_assoc($check_groups);
                    
                    if ($group_count['count'] == 0) {
                        mysqli_query($conn, "INSERT INTO attribute_groups (name) VALUES ('General')");
                    }

                    $result = mysqli_query($conn, "SELECT a.*, ag.name as group_name 
                                                 FROM attributes a 
                                                 LEFT JOIN attribute_groups ag ON a.group_id = ag.id 
                                                 ORDER BY a.id DESC");
                    
                    if (!$result) {
                        echo "<tr><td colspan='6' style='text-align: center;'>Error fetching attributes: " . mysqli_error($conn) . "</td></tr>";
                    } else if (mysqli_num_rows($result) == 0) {
                        echo "<tr><td colspan='6' style='text-align: center;'>No attributes found</td></tr>";
                    } else {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $status_class = $row['status'] == 'active' ? 'active' : 'pending';
                            $values = $row['values_list'] ? implode(', ', json_decode($row['values_list'], true)) : '';
                            
                            echo "<tr>";
                            echo "<td>#{$row['id']}</td>";
                            echo "<td>{$row['name']}</td>";
                            echo "<td>{$row['group_name']}</td>";
                            echo "<td>{$values}</td>";
                            echo "<td><span class='status {$status_class}'>{$row['status']}</span></td>";
                            echo "<td class='action-cell'>
                                    <div class='action-icon' onclick='editAttribute({$row['id']})'>
                                        <i class='fas fa-edit'></i>
                                    </div>
                                    <div class='action-icon' onclick='toggleAttributeStatus({$row['id']})'>
                                        <i class='fas fa-power-off'></i>
                                    </div>
                                    <div class='action-icon' onclick='deleteAttribute({$row['id']})'>
                                        <i class='fas fa-trash'></i>
                                    </div>
                                </td>";
                            echo "</tr>";
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Add/Edit Attribute Modal -->
        <div id="attributeModal" class="modal" style="display: none;">
            <div class="modal-content">
                <div class="modal-header">
                    <h2><i class="fas fa-tag"></i> <span id="modalTitle">Add New Attribute</span></h2>
                    <span class="close" onclick="closeModal()">&times;</span>
                </div>
                <form id="attributeForm" method="post" action="save_attribute.php">
                    <input type="hidden" name="id" id="attributeId">
                    <div class="form-group">
                        <label for="name">Attribute Name</label>
                        <input type="text" id="name" name="name" required placeholder="Enter attribute name">
                    </div>
                    <div class="form-group">
                        <label for="group_id">Attribute Group</label>
                        <select id="group_id" name="group_id" required>
                            <?php
                            echo "<option value=''>Select Group (Optional)</option>";
                            $groups = mysqli_query($conn, "SELECT * FROM attribute_groups WHERE status = 'active' ORDER BY name");
                            if (mysqli_num_rows($groups) > 0) {
                                while ($group = mysqli_fetch_assoc($groups)) {
                                    echo "<option value='{$group['id']}'>{$group['name']}</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="values">Values (comma-separated)</label>
                        <textarea id="values" name="values" rows="3" placeholder="Enter values, separated by commas"></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline" onclick="closeModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Attribute</button>
                    </div>
                </form>
            </div>
        </div>
    </main>



    <script>
    function showAddAttributeModal() {
        document.getElementById('modalTitle').textContent = 'Add New Attribute';
        document.getElementById('attributeForm').reset();
        document.getElementById('attributeId').value = '';
        document.getElementById('attributeModal').style.display = 'block';
        // Add event listener for escape key
        document.addEventListener('keydown', handleEscapeKey);
    }

    function editAttribute(id) {
        // Fetch attribute data and populate the form
        fetch(`get_attribute.php?id=${id}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('modalTitle').textContent = 'Edit Attribute';
                document.getElementById('attributeId').value = data.id;
                document.getElementById('name').value = data.name;
                document.getElementById('group_id').value = data.group_id;
                document.getElementById('values').value = data.values_list;
                document.getElementById('attributeModal').style.display = 'block';
                // Add event listener for escape key
                document.addEventListener('keydown', handleEscapeKey);
            });
    }

    function closeModal() {
        document.getElementById('attributeModal').style.display = 'none';
        // Remove event listener for escape key
        document.removeEventListener('keydown', handleEscapeKey);
    }

    function handleEscapeKey(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    }

    function deleteAttribute(id) {
        if(confirm('Are you sure you want to delete this attribute? This action cannot be undone.')) {
            window.location.href = 'delete_attribute.php?id=' + id;
        }
    }

    function toggleAttributeStatus(id) {
        if(confirm('Are you sure you want to toggle the status of this attribute?')) {
            window.location.href = 'toggle_attribute_status.php?id=' + id;
        }
    }

    function filterAttributes() {
        // Implement filter functionality
        alert('Filter functionality will be implemented here');
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        if (event.target == document.getElementById('attributeModal')) {
            closeModal();
        }
    }

    // Form validation and smooth submission
    document.getElementById('attributeForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const form = this;
        const submitBtn = form.querySelector('button[type="submit"]');
        
        // Disable submit button to prevent double submission
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
        
        // Submit the form
        form.submit();
    });
    </script>
</body>
</html>