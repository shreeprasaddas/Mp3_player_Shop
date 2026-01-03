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
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    $category_id = !empty($_POST['category_id']) ? mysqli_real_escape_string($conn, $_POST['category_id']) : null;
    $status = isset($_POST['status']) ? 'active' : 'inactive';
    
    // Handle image upload
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (!in_array($ext, $allowed)) {
            $_SESSION['error'] = 'Invalid file type. Only JPG, PNG, GIF, and WebP files are allowed.';
            header('Location: products.php');
            exit();
        }
        
        // Generate unique filename
        $newFilename = time() . '-' . uniqid() . '.' . $ext;
        $uploadPath = '../assets/images/' . $newFilename;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
            $image = $newFilename;
        } else {
            $_SESSION['error'] = 'Failed to upload image.';
            header('Location: products.php');
            exit();
        }
    }
    
    if ($id) {
        // Update existing product
        $query = "UPDATE products SET 
                  name = '$name',
                  price = '$price',
                  details = '$details',
                  category_id = " . ($category_id ? "'$category_id'" : "NULL") . ",
                  status = '$status'";
        
        // Only update image if a new one was uploaded
        if ($image) {
            // Delete old image
            $oldImage = mysqli_query($conn, "SELECT image FROM products WHERE id = '$id'");
            if ($oldImage && $row = mysqli_fetch_assoc($oldImage)) {
                if ($row['image'] && file_exists('../assets/images/' . $row['image'])) {
                    unlink('../assets/images/' . $row['image']);
                }
            }
            $query .= ", image = '$image'";
        }
        
        $query .= " WHERE id = '$id'";
        
        if (mysqli_query($conn, $query)) {
            $_SESSION['success'] = 'Product updated successfully.';
        } else {
            $_SESSION['error'] = 'Failed to update product: ' . mysqli_error($conn);
        }
    } else {
        // Create new product
        if (!$image) {
            $_SESSION['error'] = 'Product image is required.';
            header('Location: products.php');
            exit();
        }
        
        $query = "INSERT INTO products (name, price, details, image, category_id, status) 
                  VALUES ('$name', '$price', '$details', '$image', " . 
                  ($category_id ? "'$category_id'" : "NULL") . ", '$status')";
        
        if (mysqli_query($conn, $query)) {
            $_SESSION['success'] = 'Product added successfully.';
        } else {
            $_SESSION['error'] = 'Failed to add product: ' . mysqli_error($conn);
            // Delete uploaded image if query fails
            if (file_exists('../assets/images/' . $image)) {
                unlink('../assets/images/' . $image);
            }
        }
    }
} else {
    $_SESSION['error'] = 'Invalid request method.';
}

header('Location: products.php');
exit();
?>