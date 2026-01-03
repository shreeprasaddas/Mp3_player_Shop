<?php
session_start();
include '../includes/session.php';
require_once '../config/db.php';
include 'includes/header.php';

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../public/index.php');
    exit();
}

// Get blog post ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo '<div class="alert alert-danger">Invalid blog post ID.</div>';
    include 'includes/footer.php';
    exit();
}
$id = (int)$_GET['id'];

// Fetch categories
$catRes = mysqli_query($conn, "SELECT id, name FROM blog_categories ORDER BY name ASC");
$categories = [];
while ($row = mysqli_fetch_assoc($catRes)) {
    $categories[] = $row;
}

// Fetch authors
$authorRes = mysqli_query($conn, "SELECT id, name FROM users WHERE user_type = 'admin' OR user_type = 'author' ORDER BY name ASC");
$authors = [];
while ($row = mysqli_fetch_assoc($authorRes)) {
    $authors[] = $row;
}

// Fetch post
$postRes = $conn->prepare("SELECT * FROM blog_posts WHERE id = ?");
$postRes->bind_param('i', $id);
$postRes->execute();
$post = $postRes->get_result()->fetch_assoc();
if (!$post) {
    echo '<div class="alert alert-danger">Blog post not found.</div>';
    include 'includes/footer.php';
    exit();
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category_id = intval($_POST['category_id'] ?? 0);
    $author_id = intval($_POST['author_id'] ?? 0);
    $status = $_POST['status'] === 'published' ? 'published' : 'draft';
    $excerpt = trim($_POST['excerpt'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $featured_image = $post['featured_image'];

    // Handle image upload
    if (!empty($_FILES['featured_image']['name'])) {
        $imgName = time() . '-' . basename($_FILES['featured_image']['name']);
        $target = __DIR__ . '/../public/assets/images/blog/' . $imgName;
        if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $target)) {
            // Delete old image
            if (!empty($featured_image)) {
                $oldPath = __DIR__ . '/../public/assets/images/blog/' . $featured_image;
                if (file_exists($oldPath)) @unlink($oldPath);
            }
            $featured_image = $imgName;
        }
    }

    $stmt = $conn->prepare("UPDATE blog_posts SET title=?, category_id=?, author_id=?, status=?, excerpt=?, content=?, featured_image=? WHERE id=?");
    $stmt->bind_param('siissssi', $title, $category_id, $author_id, $status, $excerpt, $content, $featured_image, $id);
    if ($stmt->execute()) {
        $_SESSION['success'] = 'Blog post updated.';
        header('Location: blogs.php');
        exit();
    } else {
        echo '<div class="alert alert-danger">Failed to update post: ' . htmlspecialchars($conn->error) . '</div>';
    }
}

?>
<div class="header">
    <div class="page-title">
        <h1>Edit Blog Post</h1>
        <p>Update blog post details</p>
    </div>
    <div class="header-actions">
        <a href="blogs.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to List</a>
    </div>
</div>

<form method="post" enctype="multipart/form-data" class="form-main">
    <div class="form-group">
        <label>Title</label>
        <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($post['title']); ?>" required>
    </div>
    <div class="form-group">
        <label>Category</label>
        <select name="category_id" class="form-control" required>
            <option value="">Select Category</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat['id']; ?>" <?php if ($cat['id'] == $post['category_id']) echo 'selected'; ?>><?php echo htmlspecialchars($cat['name']); ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label>Author</label>
        <select name="author_id" class="form-control" required>
            <option value="">Select Author</option>
            <?php foreach ($authors as $author): ?>
                <option value="<?php echo $author['id']; ?>" <?php if ($author['id'] == $post['author_id']) echo 'selected'; ?>><?php echo htmlspecialchars($author['name']); ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="published" <?php if ($post['status'] === 'published') echo 'selected'; ?>>Published</option>
            <option value="draft" <?php if ($post['status'] === 'draft') echo 'selected'; ?>>Draft</option>
        </select>
    </div>
    <div class="form-group">
        <label>Excerpt</label>
        <textarea name="excerpt" class="form-control" rows="2"><?php echo htmlspecialchars($post['excerpt']); ?></textarea>
    </div>
    <div class="form-group">
        <label>Content</label>
        <textarea name="content" class="form-control" rows="8" required><?php echo htmlspecialchars($post['content']); ?></textarea>
    </div>
    <div class="form-group">
        <label>Featured Image</label><br>
        <?php if (!empty($post['featured_image'])): ?>
            <img src="../public/assets/images/blog/<?php echo htmlspecialchars($post['featured_image']); ?>" alt="Featured" style="max-width:120px;max-height:120px;">
        <?php endif; ?>
        <input type="file" name="featured_image" accept="image/*">
    </div>
    <button type="submit" class="btn btn-primary">Update Post</button>
</form>

<?php include 'includes/footer.php'; ?>
