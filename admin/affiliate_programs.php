<?php
include '../config/db.php';
include 'includes/header.php';
?>

<div class="header">
    <div class="page-title">
        <h1>Affiliate Programs</h1>
    </div>
    <div class="header-actions">
        <button class="btn btn-primary" onclick="showAddProgramModal()">
            <i class="fas fa-plus"></i>
            Add New Program
        </button>
    </div>
</div>

<!-- Program Statistics -->
<div class="stats-grid">
    <?php
    // Total Programs
    $total_programs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM affiliate_programs"));
    
    // Active Programs
    $active_programs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM affiliate_programs WHERE status = 'active'"));
    
    // Total Affiliates
    $total_affiliates = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE user_type = 'affiliate'"));
    
    // Total Commission Paid
    $total_commission = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM affiliate_transactions WHERE status = 'paid'"));
    ?>
    
    <div class="stat-card">
        <div class="stat-title">Total Programs</div>
        <div class="stat-value"><?php echo $total_programs['count']; ?></div>
        <div class="stat-change">
            <i class="fas fa-handshake"></i>
            All affiliate programs
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-title">Active Programs</div>
        <div class="stat-value"><?php echo $active_programs['count']; ?></div>
        <div class="stat-change">
            <i class="fas fa-check-circle"></i>
            Currently running
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-title">Total Affiliates</div>
        <div class="stat-value"><?php echo $total_affiliates['count']; ?></div>
        <div class="stat-change">
            <i class="fas fa-users"></i>
            Registered affiliates
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-title">Total Commission Paid</div>
        <div class="stat-value">$<?php echo number_format($total_commission['total'] ?? 0, 2); ?></div>
        <div class="stat-change">
            <i class="fas fa-dollar-sign"></i>
            Lifetime payouts
        </div>
    </div>
</div>

<!-- Programs Table -->
<div class="data-table">
    <div class="table-header">
        <h2>Affiliate Programs</h2>
        <div class="table-actions">
            <input type="text" placeholder="Search programs..." class="search-input" id="programSearch">
            <select class="filter-select" id="statusFilter">
                <option value="">All Statuses</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                <option value="pending">Pending</option>
            </select>
        </div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Commission Rate</th>
                <th>Cookie Duration</th>
                <th>Status</th>
                <th>Affiliates</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT 
                        p.*, 
                        COUNT(DISTINCT u.id) as affiliate_count 
                     FROM affiliate_programs p 
                     LEFT JOIN users u ON u.affiliate_program_id = p.id 
                     GROUP BY p.id 
                     ORDER BY p.created_at DESC";
            $result = mysqli_query($conn, $query);
            
            while ($row = mysqli_fetch_assoc($result)) {
                $status_class = '';
                switch ($row['status']) {
                    case 'active': $status_class = 'status-success'; break;
                    case 'inactive': $status_class = 'status-danger'; break;
                    case 'pending': $status_class = 'status-warning'; break;
                }
                
                echo "<tr>";
                echo "<td>{$row['id']}</td>";
                echo "<td>{$row['name']}</td>";
                echo "<td>{$row['commission_rate']}%</td>";
                echo "<td>{$row['cookie_duration']} days</td>";
                echo "<td><span class='status-badge {$status_class}'>{$row['status']}</span></td>";
                echo "<td>{$row['affiliate_count']}</td>";
                echo "<td>
                        <button onclick='editProgram({$row['id']})' class='btn btn-secondary'><i class='fas fa-edit'></i></button>
                        <button onclick='viewAffiliates({$row['id']})' class='btn btn-primary'><i class='fas fa-users'></i></button>
                        <button onclick='deleteProgram({$row['id']})' class='btn btn-danger'><i class='fas fa-trash'></i></button>
                    </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<!-- Add/Edit Program Modal -->
<div id="programModal" class="modal" style="display: none;">
    <div class="modal-content">
        <h2 id="modalTitle">Add New Affiliate Program</h2>
        <form id="programForm">
            <input type="hidden" id="programId">
            <div class="form-group">
                <label for="name">Program Name</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3" required></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="commission_rate">Commission Rate (%)</label>
                    <input type="number" id="commission_rate" name="commission_rate" min="0" max="100" step="0.1" required>
                </div>
                <div class="form-group">
                    <label for="cookie_duration">Cookie Duration (days)</label>
                    <input type="number" id="cookie_duration" name="cookie_duration" min="1" required>
                </div>
            </div>
            <div class="form-group">
                <label for="terms">Terms & Conditions</label>
                <textarea id="terms" name="terms" rows="4" required></textarea>
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="pending">Pending</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Program</button>
            </div>
        </form>
    </div>
</div>

<script>
// Search functionality
document.getElementById('programSearch').addEventListener('input', function(e) {
    const searchText = e.target.value.toLowerCase();
    filterPrograms(searchText, document.getElementById('statusFilter').value);
});

// Status filter
document.getElementById('statusFilter').addEventListener('change', function(e) {
    filterPrograms(document.getElementById('programSearch').value.toLowerCase(), e.target.value);
});

function filterPrograms(searchText, status) {
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        const programData = row.children[1].textContent.toLowerCase();
        const rowStatus = row.children[4].textContent.toLowerCase();
        
        const matchesSearch = programData.includes(searchText);
        const matchesStatus = !status || rowStatus === status.toLowerCase();
        
        row.style.display = matchesSearch && matchesStatus ? '' : 'none';
    });
}

function showAddProgramModal() {
    document.getElementById('modalTitle').textContent = 'Add New Affiliate Program';
    document.getElementById('programForm').reset();
    document.getElementById('programId').value = '';
    document.getElementById('programModal').style.display = 'flex';
}

function editProgram(id) {
    document.getElementById('modalTitle').textContent = 'Edit Affiliate Program';
    document.getElementById('programId').value = id;
    
    fetch('get_program.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            document.getElementById('name').value = data.name;
            document.getElementById('description').value = data.description;
            document.getElementById('commission_rate').value = data.commission_rate;
            document.getElementById('cookie_duration').value = data.cookie_duration;
            document.getElementById('terms').value = data.terms;
            document.getElementById('status').value = data.status;
            document.getElementById('programModal').style.display = 'flex';
        });
}

function deleteProgram(id) {
    if (confirm('Are you sure you want to delete this program? This will affect all associated affiliates.')) {
        fetch('delete_program.php', {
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
                alert('Error deleting program: ' + data.message);
            }
        });
    }
}

function viewAffiliates(id) {
    window.location.href = 'program_affiliates.php?id=' + id;
}

function closeModal() {
    document.getElementById('programModal').style.display = 'none';
}

document.getElementById('programForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const programId = document.getElementById('programId').value;
    
    fetch(programId ? 'update_program.php' : 'add_program.php', {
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
    const modal = document.getElementById('programModal');
    if (event.target == modal) {
        closeModal();
    }
}
</script>

<?php include 'includes/footer.php'; ?>