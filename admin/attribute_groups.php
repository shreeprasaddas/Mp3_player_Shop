<?php
session_start();
require_once '../config/db.php';
include 'includes/header.php';

// Initialize variables
$total = 0;
$attributes = 0;
$products = 0;

// Display success/error messages
if (isset($_SESSION['success'])) {
    echo "<div class='alert alert-success'>{$_SESSION['success']}</div>";
    unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
    echo "<div class='alert alert-danger'>{$_SESSION['error']}</div>";
    unset($_SESSION['error']);
}

// Handle Delete Operation
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $group_id = $_GET['delete'];
    
    // First check if there are any attributes in this group
    $check_sql = "SELECT COUNT(*) as count FROM attributes WHERE group_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $group_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    $row = $result->fetch_assoc();
    
    if ($row['count'] > 0) {
        $_SESSION['error'] = "Cannot delete group. Please delete all attributes in this group first.";
    } else {
        $sql = "DELETE FROM attribute_groups WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $group_id);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Attribute group deleted successfully.";
        } else {
            $_SESSION['error'] = "Error deleting attribute group.";
        }
    }
    header('Location: attribute_groups.php');
    exit();
}

// Handle Add/Edit Operations
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    
    if (empty($name)) {
        $_SESSION['error'] = "Group name is required.";
    } else {
        if (isset($_POST['id']) && !empty($_POST['id'])) {
            // Update existing group
            $id = $_POST['id'];
            $sql = "UPDATE attribute_groups SET name = ?, description = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssi", $name, $description, $id);
        } else {
            // Add new group
            $sql = "INSERT INTO attribute_groups (name, description) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $name, $description);
        }
        
        if ($stmt->execute()) {
            $_SESSION['success'] = isset($_POST['id']) ? "Attribute group updated successfully." : "Attribute group added successfully.";
        } else {
            $_SESSION['error'] = "Error " . (isset($_POST['id']) ? "updating" : "adding") . " attribute group.";
        }
        header('Location: attribute_groups.php');
        exit();
    }
}

// Get attribute groups for listing
$sql = "SELECT * FROM attribute_groups ORDER BY name ASC";
$result = $conn->query($sql);
$groups = $result->fetch_all(MYSQLI_ASSOC);

// Get specific group for editing if ID is provided
$edit_group = null;
if (isset($_GET['edit']) && !empty($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $sql = "SELECT * FROM attribute_groups WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $edit_group = $stmt->get_result()->fetch_assoc();
}

?>
<div class="content-wrapper">
    <!-- Header -->
    <div class="header">
        <div class="page-title">
            <h1><i class="fas fa-tags"></i> Attribute Groups</h1>
            <p>Manage product attributes and specifications</p>
        </div>
        <div class="header-actions">
            <button class="btn btn-outline" onclick="exportGroups()">
                <i class="fas fa-download"></i> Export
            </button>
            <button class="btn btn-primary" onclick="showAddGroupModal()">
                <i class="fas fa-plus"></i> Add New Group
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-layer-group"></i>
            </div>
            <div class="stat-details">
                <h3>Total Groups</h3>
                <?php
                // Check if table exists before querying
                $total = 0;
                $tableCheck = mysqli_query($conn, "SHOW TABLES LIKE 'attribute_groups'");
                if (mysqli_num_rows($tableCheck) > 0) {
                    $totalQuery = "SELECT COUNT(*) as total FROM attribute_groups";
                    $totalResult = mysqli_query($conn, $totalQuery);
                    $total = mysqli_fetch_assoc($totalResult)['total'];
                }
                echo "<p>{$total}</p>";
                ?>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-tags"></i>
            </div>
            <div class="stat-details">
                <h3>Total Attributes</h3>
                <?php
                // Check if table exists before querying
                $attributes = 0;
                $tableCheck = mysqli_query($conn, "SHOW TABLES LIKE 'attributes'");
                if (mysqli_num_rows($tableCheck) > 0) {
                    $attrQuery = "SELECT COUNT(*) as total FROM attributes";
                    $attrResult = mysqli_query($conn, $attrQuery);
                    $attributes = mysqli_fetch_assoc($attrResult)['total'];
                }
                echo "<p>{$attributes}</p>";
                ?>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-link"></i>
            </div>
            <div class="stat-details">
                <h3>Products Using Attributes</h3>
                <?php
                // Check if table exists before querying
                $products = 0;
                $tableCheck = mysqli_query($conn, "SHOW TABLES LIKE 'product_attributes'");
                if (mysqli_num_rows($tableCheck) > 0) {
                    $productsQuery = "SELECT COUNT(DISTINCT product_id) as total FROM product_attributes";
                    $productsResult = mysqli_query($conn, $productsQuery);
                    $products = mysqli_fetch_assoc($productsResult)['total'];
                }
                echo "<p>{$products}</p>";
                ?>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="filters-section">
        <div class="section-title">
            <i class="fas fa-filter"></i> Filters
        </div>
        <div class="filters-grid">
            <div class="form-group">
                <label for="search">Search</label>
                <input type="text" id="search" placeholder="Search by name or description..." oninput="applyFilters()">
            </div>
        </div>
    </div>

    <!-- Groups Table -->
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Attributes Count</th>
                    <th>Last Modified</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT ag.*, 
                         (SELECT COUNT(*) FROM attributes WHERE group_id = ag.id) as attr_count 
                         FROM attribute_groups ag 
                         ORDER BY ag.name ASC";
                $result = mysqli_query($conn, $query);
                
                if (mysqli_num_rows($result) == 0) {
                    echo "<tr><td colspan='5' class='empty-state'>
                            <div class='empty-state-content'>
                                <i class='fas fa-tags'></i>
                                <h3>No Attribute Groups Found</h3>
                                <p>Start by adding your first attribute group.</p>
                                <button class='btn btn-primary' onclick='showAddGroupModal()'>
                                    <i class='fas fa-plus'></i> Add Group
                                </button>
                            </div>
                          </td></tr>";
                } else {
                    while ($group = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td>
                                    <div class='group-info'>
                                        <div class='group-icon'>" . strtoupper(substr($group['name'], 0, 2)) . "</div>
                                        <div class='group-details'>
                                            <span class='group-name'>{$group['name']}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>{$group['description']}</td>
                                <td>{$group['attr_count']}</td>
                                <td>-</td>
                                <td>
                                    <div class='action-buttons'>
                                        <button class='btn btn-icon' onclick='editGroup({$group['id']})' title='Edit'>
                                            <i class='fas fa-edit'></i>
                                        </button>
                                        <button class='btn btn-icon btn-danger' onclick='deleteGroup({$group['id']})' title='Delete'>
                                            <i class='fas fa-trash'></i>
                                        </button>
                                        <button class='btn btn-icon btn-info' onclick='viewAttributes({$group['id']})' title='View Attributes'>
                                            <i class='fas fa-list'></i>
                                        </button>
                                    </div>
                                </td>
                              </tr>";
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Group Modal -->
<div id="groupModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-tags"></i> <span id="modalTitle">Add New Group</span></h2>
            <span class="close" onclick="closeModal()">&times;</span>
        </div>
        <form id="groupForm" method="post" action="attribute_groups.php">
            <input type="hidden" name="id" id="groupId">
            <div class="form-grid">
                <!-- Basic Information -->
                <div class="form-section">
                    <h3 class="section-title">Basic Information</h3>
                    <div class="form-group">
                        <label for="name">Group Name <span class="required">*</span></label>
                        <input type="text" id="name" name="name" required placeholder="Enter group name">
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="3" placeholder="Enter group description"></textarea>
                    </div>
                </div>

                <!-- Display Settings -->
                <div class="form-section">
                    <h3 class="section-title">Display Settings</h3>
                    <div class="form-group">
                        <label for="display_order">Display Order</label>
                        <input type="number" id="display_order" name="display_order" min="0" placeholder="Enter display order">
                    </div>
                    <div class="form-group">
                        <label for="is_visible">Visibility</label>
                        <select id="is_visible" name="is_visible">
                            <option value="1">Visible</option>
                            <option value="0">Hidden</option>
                        </select>
                    </div>
                </div>

                <!-- Additional Settings -->
                <div class="form-section">
                    <h3 class="section-title">Additional Settings</h3>
                    <div class="form-group">
                        <label for="notes">Internal Notes</label>
                        <textarea id="notes" name="notes" rows="3" placeholder="Enter internal notes"></textarea>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="button" class="btn btn-outline" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Group</button>
            </div>
        </form>
    </div>
</div>

<script>
function showAddGroupModal() {
    document.getElementById('modalTitle').textContent = 'Add New Group';
    document.getElementById('groupForm').reset();
    document.getElementById('groupId').value = '';
    document.getElementById('groupModal').style.display = 'block';
}

function editGroup(id) {
    fetch(`get_attribute_group.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('modalTitle').textContent = 'Edit Group';
            document.getElementById('groupId').value = data.id;
            document.getElementById('name').value = data.name;
            document.getElementById('description').value = data.description || '';
            document.getElementById('display_order').value = data.display_order || '';
            document.getElementById('is_visible').value = data.is_visible || '1';
            document.getElementById('notes').value = data.notes || '';
            
            document.getElementById('groupModal').style.display = 'block';
        });
}

function deleteGroup(id) {
    if (confirm('Are you sure you want to delete this group? This action cannot be undone.')) {
        window.location.href = 'attribute_groups.php?delete=' + id;
    }
}

function viewAttributes(id) {
    // Redirect to attributes management page for this group
    window.location.href = `attributes.php?group_id=${id}`;
}

function exportGroups() {
    window.location.href = 'export_groups.php';
}

function closeModal() {
    document.getElementById('groupModal').style.display = 'none';
}

function applyFilters() {
    const search = document.getElementById('search').value.toLowerCase();
    const rows = document.querySelectorAll('.data-table tbody tr');
    
    rows.forEach(row => {
        if (row.classList.contains('empty-state')) return;
        
        const name = row.querySelector('.group-name').textContent.toLowerCase();
        const description = row.cells[1].textContent.toLowerCase();
        
        const matchesSearch = !search || 
                            name.includes(search) || 
                            description.includes(search);
        
        row.style.display = matchesSearch ? '' : 'none';
    });
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target == document.getElementById('groupModal')) {
        closeModal();
    }
}

// Form validation
document.getElementById('groupForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const name = document.getElementById('name').value.trim();
    if (!name) {
        alert('Please enter a group name');
        return;
    }
    
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    
    this.submit();
});
</script>

