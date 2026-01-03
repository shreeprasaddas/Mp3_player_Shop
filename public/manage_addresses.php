<?php
require_once '../includes/session.php';
require_once '../config/db.php';

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

// Get user information
$email = $_SESSION['email'];
$query = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$user_id = $user['id'];

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_address']) || isset($_POST['update_address'])) {
        $name = $_POST['name'];
        $phone = $_POST['phone'];
        $street = $_POST['street'];
        $city = $_POST['city'];
        $state = $_POST['state'];
        $postal_code = $_POST['postal_code'];
        $country = $_POST['country'];
        $address_type = $_POST['address_type'];
        $is_default = isset($_POST['is_default']) ? 1 : 0;

        if ($is_default) {
            // Reset all other addresses to non-default
            $reset_query = "UPDATE user_addresses SET is_default = 0 WHERE user_id = ?";
            $reset_stmt = $conn->prepare($reset_query);
            $reset_stmt->bind_param("i", $user_id);
            $reset_stmt->execute();
        }

        if (isset($_POST['add_address'])) {
            $insert_query = "INSERT INTO user_addresses (user_id, name, phone, street, city, state, postal_code, country, address_type, is_default) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_query);
            $insert_stmt->bind_param("issssssssi", $user_id, $name, $phone, $street, $city, $state, $postal_code, $country, $address_type, $is_default);
            
            if ($insert_stmt->execute()) {
                $_SESSION['success_msg'] = "Address added successfully!";
            } else {
                $_SESSION['error_msg'] = "Error adding address: " . $conn->error;
            }
        } elseif (isset($_POST['update_address'])) {
            $address_id = $_POST['address_id'];
            $update_query = "UPDATE user_addresses 
                           SET name = ?, phone = ?, street = ?, city = ?, state = ?, 
                               postal_code = ?, country = ?, address_type = ?, is_default = ?
                           WHERE id = ? AND user_id = ?";
            $update_stmt = $conn->prepare($update_query);
            $update_stmt->bind_param("ssssssssiis", $name, $phone, $street, $city, $state, 
                                   $postal_code, $country, $address_type, $is_default, $address_id, $user_id);
            
            if ($update_stmt->execute()) {
                $_SESSION['success_msg'] = "Address updated successfully!";
            } else {
                $_SESSION['error_msg'] = "Error updating address: " . $conn->error;
            }
        }
    } elseif (isset($_POST['delete_address'])) {
        $address_id = $_POST['address_id'];
        $delete_query = "DELETE FROM user_addresses WHERE id = ? AND user_id = ?";
        $delete_stmt = $conn->prepare($delete_query);
        $delete_stmt->bind_param("ii", $address_id, $user_id);
        
        if ($delete_stmt->execute()) {
            $_SESSION['success_msg'] = "Address deleted successfully!";
        } else {
            $_SESSION['error_msg'] = "Error deleting address: " . $conn->error;
        }
    }
    
    header("Location: manage_addresses.php");
    exit();
}

// Get user's addresses
$addresses_query = "SELECT * FROM user_addresses WHERE user_id = ? ORDER BY is_default DESC, created_at DESC";
$addresses_stmt = $conn->prepare($addresses_query);
$addresses_stmt->bind_param("i", $user_id);
$addresses_stmt->execute();
$addresses = $addresses_stmt->get_result();

include '../includes/header.php';
?>

<link rel="stylesheet" href="../assets/css/dashboard-style.css">
<link rel="stylesheet" href="../assets/css/address-style.css">

<!-- Breadcrumb -->
<div class="container">
    <div class="breadcrumb">
        <a href="index.php"><i class="fas fa-home"></i> Home</a>
        <span>/</span>
        <a href="customer_dashboard.php">My Account</a>
        <span>/</span>
        <a href="manage_addresses.php" style="color: var(--primary);">Manage Addresses</a>
    </div>
</div>

<!-- Main Content -->
<div class="container">
    <div class="dashboard-content">
        <!-- Sidebar -->
        <div class="dashboard-sidebar">
            <div class="user-profile">
                <div class="user-avatar"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
                <h2 class="user-name"><?= htmlspecialchars($user['name']) ?></h2>
                <p class="user-email"><?= htmlspecialchars($user['email']) ?></p>
                <p class="user-type"><?= ucfirst(htmlspecialchars($user['user_type'])) ?></p>
            </div>
            
            <div class="sidebar-menu">
                <a href="customer_dashboard.php" class="sidebar-link">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                <a href="orders.php" class="sidebar-link">
                    <i class="fas fa-shopping-bag"></i>
                    <span>Orders</span>
                </a>
                <a href="manage_addresses.php" class="sidebar-link active">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Addresses</span>
                </a>
                <a href="edit_profile.php" class="sidebar-link">
                    <i class="fas fa-user"></i>
                    <span>Account Details</span>
                </a>
                <a href="cart.php" class="sidebar-link">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Cart</span>
                </a>
                <a href="logout.php" class="sidebar-link">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="dashboard-main">
            <div class="section-header">
                <h1 class="section-title">
                    <i class="fas fa-map-marker-alt"></i>
                    Manage Addresses
                </h1>
                <button class="btn btn-primary" onclick="showAddressForm()">
                    <i class="fas fa-plus"></i> Add New Address
                </button>
            </div>

            <?php if (isset($_SESSION['success_msg'])): ?>
                <div class="alert alert-success">
                    <?= $_SESSION['success_msg'] ?>
                    <?php unset($_SESSION['success_msg']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error_msg'])): ?>
                <div class="alert alert-error">
                    <?= $_SESSION['error_msg'] ?>
                    <?php unset($_SESSION['error_msg']); ?>
                </div>
            <?php endif; ?>

            <!-- Address List -->
            <div class="address-list">
                <?php if ($addresses->num_rows > 0): ?>
                    <?php while($address = $addresses->fetch_assoc()): ?>
                        <div class="address-card">
                            <div class="address-card-header">
                                <div class="address-type">
                                    <i class="fas <?= $address['address_type'] === 'home' ? 'fa-home' : ($address['address_type'] === 'office' ? 'fa-building' : 'fa-map-marker-alt') ?>"></i>
                                    <?= ucfirst(htmlspecialchars($address['address_type'])) ?>
                                    <?php if ($address['is_default']): ?>
                                        <span class="default-badge">Default</span>
                                    <?php endif; ?>
                                </div>
                                <div class="address-actions">
                                    <button class="btn btn-outline" onclick="editAddress(<?= htmlspecialchars(json_encode($address)) ?>)">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <form action="" method="POST" style="display: inline;">
                                        <input type="hidden" name="address_id" value="<?= $address['id'] ?>">
                                        <button type="submit" name="delete_address" class="btn btn-outline btn-danger" onclick="return confirm('Are you sure you want to delete this address?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="address-details">
                                <p class="address-name"><strong><?= htmlspecialchars($address['name']) ?></strong></p>
                                <p class="address-phone"><?= htmlspecialchars($address['phone']) ?></p>
                                <p class="address-text">
                                    <?= htmlspecialchars($address['street']) ?><br>
                                    <?= htmlspecialchars($address['city']) ?>, <?= htmlspecialchars($address['state']) ?> <?= htmlspecialchars($address['postal_code']) ?><br>
                                    <?= htmlspecialchars($address['country']) ?>
                                </p>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-map-marker-alt"></i>
                        <h3>No addresses found</h3>
                        <p>Add a new address to save it for future orders</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Address Form Modal -->
            <div id="addressModal" class="modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 id="modalTitle">Add New Address</h2>
                        <span class="close" onclick="closeAddressModal()">&times;</span>
                    </div>
                    <form id="addressForm" action="" method="POST">
                        <input type="hidden" name="address_id" id="addressId">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" required>
                        </div>
                        <div class="form-group">
                            <label for="street">Street Address *</label>
                            <input type="text" id="street" name="street" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">City *</label>
                                <input type="text" id="city" name="city" required>
                            </div>
                            <div class="form-group">
                                <label for="state">State/Province *</label>
                                <input type="text" id="state" name="state" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="postal_code">Postal Code *</label>
                                <input type="text" id="postal_code" name="postal_code" required>
                            </div>
                            <div class="form-group">
                                <label for="country">Country *</label>
                                <input type="text" id="country" name="country" value="Nepal" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="address_type">Address Type *</label>
                            <select id="address_type" name="address_type" required>
                                <option value="home">Home</option>
                                <option value="office">Office</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" id="is_default" name="is_default">
                                Set as default address
                            </label>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="btn btn-outline" onclick="closeAddressModal()">Cancel</button>
                            <button type="submit" class="btn btn-primary" name="add_address" id="submitBtn">Save Address</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showAddressForm() {
    document.getElementById('modalTitle').textContent = 'Add New Address';
    document.getElementById('addressForm').reset();
    document.getElementById('addressId').value = '';
    document.getElementById('submitBtn').name = 'add_address';
    document.getElementById('addressModal').style.display = 'block';
}

function editAddress(address) {
    document.getElementById('modalTitle').textContent = 'Edit Address';
    document.getElementById('addressId').value = address.id;
    document.getElementById('name').value = address.name;
    document.getElementById('phone').value = address.phone;
    document.getElementById('street').value = address.street;
    document.getElementById('city').value = address.city;
    document.getElementById('state').value = address.state;
    document.getElementById('postal_code').value = address.postal_code;
    document.getElementById('country').value = address.country;
    document.getElementById('address_type').value = address.address_type;
    document.getElementById('is_default').checked = address.is_default == 1;
    document.getElementById('submitBtn').name = 'update_address';
    document.getElementById('addressModal').style.display = 'block';
}

function closeAddressModal() {
    document.getElementById('addressModal').style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target == document.getElementById('addressModal')) {
        closeAddressModal();
    }
}
</script>

<?php include '../includes/footer.php'; ?>
