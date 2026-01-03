<?php
include '../config/db.php';
include '../includes/session.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('location:login.php');
    exit();
}

// Handle banner upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_banner'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $link = mysqli_real_escape_string($conn, $_POST['link']);
    
    // Handle file upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['image']['name'];
        $filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($filetype, $allowed)) {
            $new_filename = time() . '-banner-' . uniqid() . '.' . $filetype;
            $upload_path = '../assets/images/banners/' . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $sql = "INSERT INTO banners (title, description, image, link) VALUES (?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssss", $title, $description, $new_filename, $link);
                
                if ($stmt->execute()) {
                    $success_msg = "Banner uploaded successfully!";
                } else {
                    $error_msg = "Error uploading banner to database.";
                }
            } else {
                $error_msg = "Error moving uploaded file.";
            }
        } else {
            $error_msg = "Invalid file type. Allowed: jpg, jpeg, png, webp";
        }
    } else {
        $error_msg = "Please select an image file.";
    }
}

// Handle banner status toggle
if (isset($_GET['toggle']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = $_GET['toggle'] === 'activate' ? 'active' : 'inactive';
    
    $sql = "UPDATE banners SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $id);
    
    if ($stmt->execute()) {
        $success_msg = "Banner status updated successfully!";
    } else {
        $error_msg = "Error updating banner status.";
    }
}

// Handle banner deletion
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Get image filename first
    $sql = "SELECT image FROM banners WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($banner = $result->fetch_assoc()) {
        $image_path = "../assets/images/banners/" . $banner['image'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
        
        $sql = "DELETE FROM banners WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $success_msg = "Banner deleted successfully!";
        } else {
            $error_msg = "Error deleting banner.";
        }
    }
}

// Get all banners
$banners = [];
$sql = "SELECT * FROM banners ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $banners[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Banners - Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/admin-theme.css">
</head>
<body>
    <?php include 'admin_header.php'; ?>
    
    <div class="container">
        <h2>Manage Banners</h2>
        
        <?php if (isset($success_msg)): ?>
            <div class="alert success"><?php echo $success_msg; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error_msg)): ?>
            <div class="alert error"><?php echo $error_msg; ?></div>
        <?php endif; ?>
        
        <!-- Upload Form -->
        <div class="form-container">
            <h3>Upload New Banner</h3>
            <form action="" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Banner Title:</label>
                    <input type="text" id="title" name="title" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description:</label>
                    <textarea id="description" name="description" rows="3" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="link">Link (optional):</label>
                    <input type="text" id="link" name="link" placeholder="e.g., products.php">
                </div>
                
                <div class="form-group">
                    <label for="image">Banner Image:</label>
                    <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" required>
                </div>
                
                <button type="submit" name="upload_banner" class="btn">Upload Banner</button>
            </form>
        </div>
        
        <!-- Banners List -->
        <div class="table-container">
            <h3>Existing Banners</h3>
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($banners as $banner): ?>
                    <tr>
                        <td>
                            <img src="../assets/images/banners/<?php echo htmlspecialchars($banner['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($banner['title']); ?>"
                                 style="max-width: 100px;">
                        </td>
                        <td><?php echo htmlspecialchars($banner['title']); ?></td>
                        <td><?php echo htmlspecialchars($banner['description']); ?></td>
                        <td>
                            <?php if ($banner['status'] === 'active'): ?>
                                <span class="status active">Active</span>
                            <?php else: ?>
                                <span class="status inactive">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo date('M j, Y', strtotime($banner['created_at'])); ?></td>
                        <td>
                            <?php if ($banner['status'] === 'active'): ?>
                                <a href="?toggle=deactivate&id=<?php echo $banner['id']; ?>" 
                                   class="btn small">Deactivate</a>
                            <?php else: ?>
                                <a href="?toggle=activate&id=<?php echo $banner['id']; ?>" 
                                   class="btn small">Activate</a>
                            <?php endif; ?>
                            <a href="?delete=1&id=<?php echo $banner['id']; ?>" 
                               class="btn small danger" 
                               onclick="return confirm('Are you sure you want to delete this banner?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($banners)): ?>
                    <tr>
                        <td colspan="6" class="text-center">No banners found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>