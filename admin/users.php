<?php
include '../config/db.php';
include 'includes/header.php';
?>

<div class="header">
    <div class="page-title">
        <h1>User Management</h1>
    </div>
    <div class="header-actions">
        <button class="btn btn-primary" onclick="showAddUserModal()">
            <i class="fas fa-plus"></i>
            Add New User
        </button>
    </div>
</div>

<!-- User Statistics -->
<div class="stats-grid">
    <?php
    // Total Users
    $total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE user_type = 'customer'"));
    
    // New Users Today
    $new_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE user_type = 'customer' AND DATE(created_at) = CURDATE()"));
    
    // Active Users (made an order in last 30 days)
    $active_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT user_id) as count FROM orders WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)"));
    
    // Total Admins
    $total_admins = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE user_type = 'admin'"));
    ?>
    
    <div class="stat-card">
        <div class="stat-title">Total Users</div>
        <div class="stat-value"><?php echo $total_users['count']; ?></div>
        <div class="stat-change">
            <i class="fas fa-users"></i>
            Registered customers
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-title">New Users Today</div>
        <div class="stat-value"><?php echo $new_users['count']; ?></div>
        <div class="stat-change">
            <i class="fas fa-user-plus"></i>
            Last 24 hours
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-title">Active Users</div>
        <div class="stat-value"><?php echo $active_users['count']; ?></div>
        <div class="stat-change">
            <i class="fas fa-shopping-cart"></i>
            Last 30 days
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-title">Admin Users</div>
        <div class="stat-value"><?php echo $total_admins['count']; ?></div>
        <div class="stat-change">
            <i class="fas fa-user-shield"></i>
            System administrators
        </div>
    </div>
</div>

<!-- Users Table -->
<div class="data-table">
    <div class="table-header">
        <h2>User List</h2>
        <div class="table-actions">
            <input type="text" placeholder="Search users..." class="search-input" id="userSearch">
            <select class="filter-select" id="userTypeFilter">
                <option value="">All Users</option>
                <option value="customer">Customers</option>
                <option value="admin">Administrators</option>
            </select>
        </div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Type</th>
                <th>Joined Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM users ORDER BY created_at DESC";
            $result = mysqli_query($conn, $query);
            
            while ($row = mysqli_fetch_assoc($result)) {
                $type_badge = $row['user_type'] === 'admin' ? 'status-primary' : 'status-info';
                $status_badge = $row['status'] === 'active' ? 'status-success' : 'status-danger';
                
                echo "<tr>";
                echo "<td>{$row['id']}</td>";
                echo "<td>{$row['name']}</td>";
                echo "<td>{$row['email']}</td>";
                echo "<td><span class='status-badge {$type_badge}'>{$row['user_type']}</span></td>";
                echo "<td>" . date('M d, Y', strtotime($row['created_at'])) . "</td>";
                echo "<td><span class='status-badge {$status_badge}'>{$row['status']}</span></td>";
                echo "<td>
                        <button onclick='editUser({$row['id']})' class='btn btn-secondary'><i class='fas fa-edit'></i></button>
                        " . ($row['id'] !== $_SESSION['user_id'] ? "<button onclick='deleteUser({$row['id']})' class='btn btn-danger'><i class='fas fa-trash'></i></button>" : "") . "
                    </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<!-- Add/Edit User Modal -->
<div id="userModal" class="modal" style="display: none;">
    <div class="modal-content">
        <h2 id="modalTitle">Add New User</h2>
        <form id="userForm">
            <input type="hidden" id="userId">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password">
                <small class="form-hint">Leave empty to keep existing password when editing</small>
            </div>
            <div class="form-group">
                <label for="user_type">User Type</label>
                <select id="user_type" name="user_type" required>
                    <option value="customer">Customer</option>
                    <option value="admin">Administrator</option>
                </select>
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">Save User</button>
            </div>
        </form>
    </div>
</div>

<script>
// Search functionality
document.getElementById('userSearch').addEventListener('input', function(e) {
    const searchText = e.target.value.toLowerCase();
    filterUsers(searchText, document.getElementById('userTypeFilter').value);
});

// User type filter
document.getElementById('userTypeFilter').addEventListener('change', function(e) {
    filterUsers(document.getElementById('userSearch').value.toLowerCase(), e.target.value);
});

function filterUsers(searchText, userType) {
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        const userData = row.children[1].textContent.toLowerCase() + ' ' + 
                        row.children[2].textContent.toLowerCase();
        const rowType = row.children[3].textContent.toLowerCase();
        
        const matchesSearch = userData.includes(searchText);
        const matchesType = !userType || rowType === userType.toLowerCase();
        
        row.style.display = matchesSearch && matchesType ? '' : 'none';
    });
}

function showAddUserModal() {
    document.getElementById('modalTitle').textContent = 'Add New User';
    document.getElementById('userForm').reset();
    document.getElementById('userId').value = '';
    document.getElementById('password').required = true;
    document.getElementById('userModal').style.display = 'flex';
}

function editUser(id) {
    document.getElementById('modalTitle').textContent = 'Edit User';
    document.getElementById('userId').value = id;
    document.getElementById('password').required = false;
    
    // Fetch user data and populate form
    fetch('get_user.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            document.getElementById('name').value = data.name;
            document.getElementById('email').value = data.email;
            document.getElementById('user_type').value = data.user_type;
            document.getElementById('status').value = data.status;
            document.getElementById('userModal').style.display = 'flex';
        });
}

function deleteUser(id) {
    if (confirm('Are you sure you want to delete this user?')) {
        fetch('delete_user.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'id=' + id
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error deleting user: ' + data.message);
            }
        });
    }
}

function closeModal() {
    document.getElementById('userModal').style.display = 'none';
}

document.getElementById('userForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const userId = document.getElementById('userId').value;
    
    fetch(userId ? 'update_user.php' : 'add_user.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    });
});

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('userModal');
    if (event.target == modal) {
        closeModal();
    }
}
</script>

<style>
.status-primary {
    background: #e3f2fd;
    color: #2196f3;
}

.form-hint {
    color: var(--grey);
    font-size: 12px;
    margin-top: 4px;
}
</style>

<?php include 'includes/footer.php'; ?>