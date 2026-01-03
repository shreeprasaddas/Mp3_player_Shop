<?php
include 'includes/header.php';
include '../config/db.php';

$msg = '';
// fetch categories for select
$categories = [];
$catStmt = $conn->query('SELECT id, name FROM blog_categories ORDER BY name');
if ($catStmt) {
    while ($c = $catStmt->fetch_assoc()) $categories[] = $c;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $status = ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft';

    // simple slug generator
    $slug = preg_replace('/[^a-z0-9]+/i', '-', strtolower(trim($title)));
    $slug = trim($slug, '-');

    // handle featured image upload
    $featured_image = null;
    if (!empty($_FILES['featured_image']['name'])) {
        $uploadDir = dirname(__DIR__) . '/public/assets/images/blog/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $ext = pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION);
        $fname = $slug . '-' . time() . '.' . $ext;
        $target = $uploadDir . $fname;
        if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $target)) {
            $featured_image = $fname;
        }
    }

    // insert into DB
    $sql = 'INSERT INTO blog_posts (category_id, title, slug, excerpt, content, featured_image, author_id, is_featured, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)';
    $stmt = $conn->prepare($sql);
    $author_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
    if ($stmt) {
        $stmt->bind_param('isssssiss', $category_id, $title, $slug, $excerpt, $content, $featured_image, $author_id, $is_featured, $status);
        if ($stmt->execute()) {
            $msg = 'Blog post created successfully.';
            // redirect to admin posts list if exists
            header('Location: blogs.php');
            exit();
        } else {
            $msg = 'DB error: ' . $stmt->error;
        }
    } else {
        $msg = 'Failed to prepare statement: ' . $conn->error;
    }
}
?>
<div class="admin-content">
    <h2>Add Blog Post</h2>
    <?php if ($msg): ?><div class="notice"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <div class="form-row">
            <label>Title</label>
            <input type="text" name="title" required>
        </div>

        <div class="form-row">
            <label>Category</label>
            <select name="category_id">
                <option value="">-- Select Category --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo (int)$cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-row">
            <label>Excerpt</label>
            <textarea name="excerpt" rows="3"></textarea>
        </div>

        <div class="form-row">
            <label>Content</label>
            <textarea name="content" rows="8"></textarea>
        </div>

        <div class="form-row">
            <label>Featured Image</label>
            <input type="file" name="featured_image" accept="image/*">
        </div>

        <div class="form-row">
            <label><input type="checkbox" name="is_featured"> Mark as featured</label>
        </div>

        <div class="form-row">
            <label>Status</label>
            <select name="status">
                <option value="draft">Draft</option>
                <option value="published">Published</option>
            </select>
        </div>

        <div class="form-row">
            <button class="btn" type="submit">Create Post</button>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
