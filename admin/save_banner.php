<?php
session_start();
include '../includes/session.php';
require_once '../config/db.php';

// Check if user is admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../public/index.php');
    exit();
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? mysqli_real_escape_string($conn, $_POST['id']) : null;
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $subtitle = mysqli_real_escape_string($conn, $_POST['subtitle']);
    $link = mysqli_real_escape_string($conn, $_POST['link']);
    $position = mysqli_real_escape_string($conn, $_POST['position']);
    $status = isset($_POST['status']) ? 'active' : 'inactive';
    
    // Handle image upload
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (!in_array($ext, $allowed)) {
            $_SESSION['error'] = 'Invalid file type. Only JPG, PNG, GIF, and WebP files are allowed.';
            header('Location: home_banner.php');
            exit();
        }
        
        // Generate unique filename
        $newFilename = time() . '-banner-' . uniqid() . '.' . $ext;
        $uploadPath = '../assets/images/banners/' . $newFilename;
        
        // Create banners directory if it doesn't exist
        if (!file_exists('../assets/images/banners/')) {
            mkdir('../assets/images/banners/', 0777, true);
        }
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
            $image = $newFilename;
        } else {
            $_SESSION['error'] = 'Failed to upload image.';
            header('Location: home_banner.php');
            exit();
        }
    }
    
    if ($id) {
        // Update existing banner
        $query = "UPDATE home_banners SET 
                  title = '$title',
                  subtitle = '$subtitle',
                  link = '$link',
                  position = '$position',
                  status = '$status'";
        
        // Only update image if a new one was uploaded
        if ($image) {
            // Delete old image
            $oldImage = mysqli_query($conn, "SELECT image FROM home_banners WHERE id = '$id'");
            if ($oldImage && $row = mysqli_fetch_assoc($oldImage)) {
                if ($row['image'] && file_exists('../assets/images/banners/' . $row['image'])) {
                    unlink('../assets/images/banners/' . $row['image']);
                }
            }
            $query .= ", image = '$image'";
        }
        
        $query .= " WHERE id = '$id'";
        
        if (mysqli_query($conn, $query)) {
            $_SESSION['success'] = 'Banner updated successfully.';
        } else {
            $_SESSION['error'] = 'Failed to update banner: ' . mysqli_error($conn);
        }
    } else {
        // Create new banner
        if (!$image) {
            $_SESSION['error'] = 'Banner image is required.';
            header('Location: home_banner.php');
            exit();
        }
        
        $query = "INSERT INTO home_banners (title, subtitle, link, image, position, status) 
                  VALUES ('$title', '$subtitle', '$link', '$image', '$position', '$status')";
        
        if (mysqli_query($conn, $query)) {
            $_SESSION['success'] = 'Banner added successfully.';
        } else {
            $_SESSION['error'] = 'Failed to add banner: ' . mysqli_error($conn);
            // Delete uploaded image if query fails
            if (file_exists('../assets/images/banners/' . $image)) {
                unlink('../assets/images/banners/' . $image);
            }
        }
    }
} else {
    $_SESSION['error'] = 'Invalid request method.';
}

header('Location: home_banner.php');
exit();
?>