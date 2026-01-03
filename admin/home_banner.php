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
            <h1><i class="fas fa-images"></i> Home Banner Management</h1>
            <p>Manage your homepage banner images and slides</p>
        </div>
        <div class="header-actions">
            <button class="btn btn-primary" onclick="showAddBannerModal()">
                <i class="fas fa-plus"></i> Add New Banner
            </button>
        </div>
    </div>

    <!-- Banner Grid -->
    <div class="banner-grid">
        <?php
        $query = "SELECT * FROM home_banners ORDER BY position ASC";
        $result = mysqli_query($conn, $query);
        
        if ($result && mysqli_num_rows($result) > 0) {
            while ($banner = mysqli_fetch_assoc($result)) {
                $status_class = $banner['status'] == 'active' ? 'status-active' : 'status-inactive';
                ?>
                <div class="banner-card" data-id="<?php echo $banner['id']; ?>">
                    <div class="banner-image">
                        <img src="../assets/images/banners/<?php echo $banner['image']; ?>" alt="<?php echo $banner['title']; ?>">
                        <span class="status-badge <?php echo $status_class; ?>"><?php echo $banner['status']; ?></span>
                        <div class="banner-overlay">
                            <div class="banner-actions">
                                <button class="btn btn-icon" onclick="editBanner(<?php echo $banner['id']; ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-icon btn-danger" onclick="deleteBanner(<?php echo $banner['id']; ?>)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="banner-details">
                        <h3 class="banner-title"><?php echo $banner['title']; ?></h3>
                        <div class="banner-meta">
                            <span class="banner-subtitle"><?php echo $banner['subtitle']; ?></span>
                            <span class="banner-position">Position: <?php echo $banner['position']; ?></span>
                        </div>
                        <?php if ($banner['link']): ?>
                        <div class="banner-link">
                            <i class="fas fa-link"></i> <?php echo $banner['link']; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php
            }
        } else {
            echo '<div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-images"></i>
                    </div>
                    <h3>No Banners Found</h3>
                    <p>Start by adding your first banner image.</p>
                    <button class="btn btn-primary" onclick="showAddBannerModal()">
                        <i class="fas fa-plus"></i> Add Banner
                    </button>
                </div>';
        }
        ?>
    </div>
</div>

<!-- Add/Edit Banner Modal -->
<div id="bannerModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-image"></i> <span id="modalTitle">Add New Banner</span></h2>
            <span class="close" onclick="closeModal()">&times;</span>
        </div>
        <form id="bannerForm" method="post" action="save_banner.php" enctype="multipart/form-data">
            <input type="hidden" name="id" id="bannerId">
            <div class="form-grid">
                <!-- Basic Information -->
                <div class="form-section">
                    <h3 class="section-title">Banner Information</h3>
                    <div class="form-group">
                        <label for="title">Banner Title <span class="required">*</span></label>
                        <input type="text" id="title" name="title" required placeholder="Enter banner title">
                    </div>
                    <div class="form-group">
                        <label for="subtitle">Subtitle</label>
                        <input type="text" id="subtitle" name="subtitle" placeholder="Enter banner subtitle">
                    </div>
                    <div class="form-group">
                        <label for="link">Link URL</label>
                        <input type="url" id="link" name="link" placeholder="Enter banner link URL">
                    </div>
                </div>

                <!-- Banner Settings -->
                <div class="form-section">
                    <h3 class="section-title">Banner Settings</h3>
                    <div class="form-group">
                        <label for="position">Position <span class="required">*</span></label>
                        <input type="number" id="position" name="position" required min="1" placeholder="Enter display position">
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <label class="status-toggle">
                            <input type="checkbox" name="status" id="status" checked>
                            <span class="status-slider"></span>
                        </label>
                    </div>
                </div>

                <!-- Banner Image -->
                <div class="form-section">
                    <h3 class="section-title">Banner Image</h3>
                    <div class="form-group">
                        <div class="upload-area" onclick="document.getElementById('imageInput').click()">
                            <input type="file" id="imageInput" name="image" accept="image/*" style="display: none;" onchange="previewImage(this)">
                            <div id="uploadIcon" class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div id="imagePreview" class="image-preview" style="display: none;">
                                <img id="preview" src="#" alt="Preview">
                            </div>
                            <div class="upload-text">Click to upload image <span class="required">*</span></div>
                            <div class="upload-info">Recommended size: 1920x600px (16:5 ratio)</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="button" class="btn btn-outline" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Banner</button>
            </div>
        </form>
    </div>
</div>

<script>
function showAddBannerModal() {
    document.getElementById('modalTitle').textContent = 'Add New Banner';
    document.getElementById('bannerForm').reset();
    document.getElementById('bannerId').value = '';
    document.getElementById('imagePreview').style.display = 'none';
    document.getElementById('uploadIcon').style.display = 'block';
    document.getElementById('status').checked = true;
    document.getElementById('bannerModal').style.display = 'block';
}

function editBanner(id) {
    fetch(`get_banner.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('modalTitle').textContent = 'Edit Banner';
            document.getElementById('bannerId').value = data.id;
            document.getElementById('title').value = data.title;
            document.getElementById('subtitle').value = data.subtitle || '';
            document.getElementById('link').value = data.link || '';
            document.getElementById('position').value = data.position;
            document.getElementById('status').checked = data.status === 'active';
            
            if (data.image) {
                document.getElementById('preview').src = `../assets/images/banners/${data.image}`;
                document.getElementById('imagePreview').style.display = 'block';
                document.getElementById('uploadIcon').style.display = 'none';
                document.getElementById('imageInput').required = false;
            }
            
            document.getElementById('bannerModal').style.display = 'block';
        });
}

function deleteBanner(id) {
    if (confirm('Are you sure you want to delete this banner? This action cannot be undone.')) {
        window.location.href = `delete_banner.php?id=${id}`;
    }
}

function closeModal() {
    document.getElementById('bannerModal').style.display = 'none';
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

// Form validation
document.getElementById('bannerForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const title = document.getElementById('title').value.trim();
    const position = document.getElementById('position').value.trim();
    const imageInput = document.getElementById('imageInput');
    const bannerId = document.getElementById('bannerId').value;
    
    if (!title) {
        alert('Please enter a banner title');
        return;
    }
    if (!position || isNaN(position) || position < 1) {
        alert('Please enter a valid position number');
        return;
    }
    if (!bannerId && !imageInput.files.length) {
        alert('Please select a banner image');
        return;
    }
    
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    
    this.submit();
});

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target == document.getElementById('bannerModal')) {
        closeModal();
    }
}
</script>

<?php include 'includes/footer.php'; ?>