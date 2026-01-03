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
            <h1><i class="fas fa-users"></i> Affiliate Users</h1>
            <p>Manage your affiliate partners and their commissions</p>
        </div>
        <div class="header-actions">
            <button class="btn btn-outline" onclick="exportAffiliates()">
                <i class="fas fa-download"></i> Export
            </button>
            <button class="btn btn-primary" onclick="showAddAffiliateModal()">
                <i class="fas fa-plus"></i> Add New Affiliate
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-details">
                <h3>Total Affiliates</h3>
                <?php
                $totalQuery = "SELECT COUNT(*) as total FROM affiliates";
                $totalResult = mysqli_query($conn, $totalQuery);
                $total = mysqli_fetch_assoc($totalResult)['total'];
                echo "<p>{$total}</p>";
                ?>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-user-check"></i>
            </div>
            <div class="stat-details">
                <h3>Active Affiliates</h3>
                <?php
                $activeQuery = "SELECT COUNT(*) as active FROM affiliates WHERE status = 'active'";
                $activeResult = mysqli_query($conn, $activeQuery);
                $active = mysqli_fetch_assoc($activeResult)['active'];
                echo "<p>{$active}</p>";
                ?>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-details">
                <h3>Total Commission</h3>
                <?php
                $commissionQuery = "SELECT SUM(commission_earned) as total FROM affiliates";
                $commissionResult = mysqli_query($conn, $commissionQuery);
                $commission = mysqli_fetch_assoc($commissionResult)['total'] ?? 0;
                echo "<p>$" . number_format($commission, 2) . "</p>";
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
                <label for="status-filter">Status</label>
                <select id="status-filter" onchange="applyFilters()">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="pending">Pending</option>
                </select>
            </div>
            <div class="form-group">
                <label for="search">Search</label>
                <input type="text" id="search" placeholder="Search affiliates..." oninput="applyFilters()">
            </div>
        </div>
    </div>

    <!-- Affiliates Table -->
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Website</th>
                    <th>Commission Rate</th>
                    <th>Commission Earned</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT * FROM affiliates ORDER BY created_at DESC";
                $result = mysqli_query($conn, $query);
                
                while ($affiliate = mysqli_fetch_assoc($result)) {
                    $statusClass = 'status-' . $affiliate['status'];
                    echo "<tr>
                            <td>
                                <div class='user-info'>
                                    <div class='user-avatar'>" . strtoupper(substr($affiliate['name'], 0, 2)) . "</div>
                                    <div class='user-details'>
                                        <span class='user-name'>{$affiliate['name']}</span>
                                        <span class='user-date'>Joined " . date('M d, Y', strtotime($affiliate['created_at'])) . "</span>
                                    </div>
                                </div>
                            </td>
                            <td>{$affiliate['email']}</td>
                            <td><a href='{$affiliate['website']}' target='_blank' class='website-link'>{$affiliate['website']}</a></td>
                            <td>{$affiliate['commission_rate']}%</td>
                            <td>$" . number_format($affiliate['commission_earned'], 2) . "</td>
                            <td><span class='status-badge {$statusClass}'>{$affiliate['status']}</span></td>
                            <td>
                                <div class='action-buttons'>
                                    <button class='btn btn-icon' onclick='editAffiliate({$affiliate['id']})' title='Edit'>
                                        <i class='fas fa-edit'></i>
                                    </button>
                                    <button class='btn btn-icon btn-danger' onclick='deleteAffiliate({$affiliate['id']})' title='Delete'>
                                        <i class='fas fa-trash'></i>
                                    </button>
                                </div>
                            </td>
                          </tr>";
                }
                
                if (mysqli_num_rows($result) == 0) {
                    echo "<tr><td colspan='7' class='empty-state'>
                            <div class='empty-state-content'>
                                <i class='fas fa-users'></i>
                                <h3>No Affiliates Found</h3>
                                <p>Start by adding your first affiliate partner.</p>
                                <button class='btn btn-primary' onclick='showAddAffiliateModal()'>
                                    <i class='fas fa-plus'></i> Add Affiliate
                                </button>
                            </div>
                          </td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Affiliate Modal -->
<div id="affiliateModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-user"></i> <span id="modalTitle">Add New Affiliate</span></h2>
            <span class="close" onclick="closeModal()">&times;</span>
        </div>
        <form id="affiliateForm" method="post" action="save_affiliate.php">
            <input type="hidden" name="id" id="affiliateId">
            <div class="form-grid">
                <!-- Personal Information -->
                <div class="form-section">
                    <h3 class="section-title">Personal Information</h3>
                    <div class="form-group">
                        <label for="name">Full Name <span class="required">*</span></label>
                        <input type="text" id="name" name="name" required placeholder="Enter full name">
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" required placeholder="Enter email address">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" placeholder="Enter phone number">
                    </div>
                </div>

                <!-- Business Information -->
                <div class="form-section">
                    <h3 class="section-title">Business Information</h3>
                    <div class="form-group">
                        <label for="website">Website URL</label>
                        <input type="url" id="website" name="website" placeholder="Enter website URL">
                    </div>
                    <div class="form-group">
                        <label for="commission_rate">Commission Rate (%) <span class="required">*</span></label>
                        <input type="number" id="commission_rate" name="commission_rate" required min="0" max="100" step="0.1" placeholder="Enter commission rate">
                    </div>
                    <div class="form-group">
                        <label for="payment_info">Payment Information</label>
                        <textarea id="payment_info" name="payment_info" rows="3" placeholder="Enter payment details"></textarea>
                    </div>
                </div>

                <!-- Account Settings -->
                <div class="form-section">
                    <h3 class="section-title">Account Settings</h3>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="pending">Pending</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="notes">Additional Notes</label>
                        <textarea id="notes" name="notes" rows="3" placeholder="Enter additional notes"></textarea>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="button" class="btn btn-outline" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Affiliate</button>
            </div>
        </form>
    </div>
</div>

<script>
function showAddAffiliateModal() {
    document.getElementById('modalTitle').textContent = 'Add New Affiliate';
    document.getElementById('affiliateForm').reset();
    document.getElementById('affiliateId').value = '';
    document.getElementById('affiliateModal').style.display = 'block';
}

function editAffiliate(id) {
    fetch(`get_affiliate.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('modalTitle').textContent = 'Edit Affiliate';
            document.getElementById('affiliateId').value = data.id;
            document.getElementById('name').value = data.name;
            document.getElementById('email').value = data.email;
            document.getElementById('phone').value = data.phone || '';
            document.getElementById('website').value = data.website || '';
            document.getElementById('commission_rate').value = data.commission_rate;
            document.getElementById('payment_info').value = data.payment_info || '';
            document.getElementById('status').value = data.status;
            document.getElementById('notes').value = data.notes || '';
            
            document.getElementById('affiliateModal').style.display = 'block';
        });
}

function deleteAffiliate(id) {
    if (confirm('Are you sure you want to delete this affiliate? This action cannot be undone.')) {
        window.location.href = `delete_affiliate.php?id=${id}`;
    }
}

function closeModal() {
    document.getElementById('affiliateModal').style.display = 'none';
}

function applyFilters() {
    const status = document.getElementById('status-filter').value.toLowerCase();
    const search = document.getElementById('search').value.toLowerCase();
    const rows = document.querySelectorAll('.data-table tbody tr');
    
    rows.forEach(row => {
        if (row.classList.contains('empty-state')) return;
        
        const statusCell = row.querySelector('.status-badge').textContent.toLowerCase();
        const name = row.querySelector('.user-name').textContent.toLowerCase();
        const email = row.cells[1].textContent.toLowerCase();
        
        const matchesStatus = !status || statusCell === status;
        const matchesSearch = !search || 
                            name.includes(search) || 
                            email.includes(search);
        
        row.style.display = matchesStatus && matchesSearch ? '' : 'none';
    });
}

function exportAffiliates() {
    window.location.href = 'export_affiliates.php';
}

// Form validation
document.getElementById('affiliateForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Basic validation
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const commission = document.getElementById('commission_rate').value.trim();
    
    if (!name) {
        alert('Please enter affiliate name');
        return;
    }
    if (!email) {
        alert('Please enter email address');
        return;
    }
    if (!commission || isNaN(commission) || commission < 0 || commission > 100) {
        alert('Please enter a valid commission rate (0-100)');
        return;
    }
    
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    
    this.submit();
});

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target == document.getElementById('affiliateModal')) {
        closeModal();
    }
}
</script>

<?php include 'includes/footer.php'; ?>
