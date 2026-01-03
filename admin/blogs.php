<?php
session_start();
include '../includes/session.php';
require_once '../config/db.php';
include 'includes/header.php';

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../public/index.php');
    exit();
}

// Diagnostic: check blog_posts table availability (visible to admin)
$diagRes = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM blog_posts");
if ($diagRes) {
    $diagRow = mysqli_fetch_assoc($diagRes);
    echo "<div class='alert alert-info'>blog_posts count: " . intval($diagRow['cnt']) . "</div>";
} else {
    echo "<div class='alert alert-danger'>blog_posts query error: " . htmlspecialchars(mysqli_error($conn)) . "</div>";
}

// Handle delete action
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // delete associated image if exists
    $qry = $conn->prepare("SELECT featured_image FROM blog_posts WHERE id = ?");
    $qry->bind_param('i', $id);
    $qry->execute();
    $res = $qry->get_result();
    if ($row = $res->fetch_assoc()) {
        if (!empty($row['featured_image'])) {
            $path = __DIR__ . '/../public/assets/images/blog/' . $row['featured_image'];
            if (file_exists($path)) @unlink($path);
        }
    }
    $del = $conn->prepare("DELETE FROM blog_posts WHERE id = ?");
    $del->bind_param('i', $id);
    if ($del->execute()) {
        $_SESSION['success'] = 'Blog post deleted successfully.';
    } else {
        $_SESSION['error'] = 'Unable to delete blog post.';
    }
    header('Location: blogs.php');
    exit();
}

// Handle toggle status (published/draft)
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $q = $conn->prepare("SELECT status FROM blog_posts WHERE id = ?");
    $q->bind_param('i', $id);
    $q->execute();
    $r = $q->get_result();
    if ($row = $r->fetch_assoc()) {
        $new = $row['status'] === 'published' ? 'draft' : 'published';
        $u = $conn->prepare("UPDATE blog_posts SET status = ? WHERE id = ?");
        $u->bind_param('si', $new, $id);
        $u->execute();
        $_SESSION['success'] = 'Post status updated.';
    }
    header('Location: blogs.php');
    exit();
}

// Display messages
if (isset($_SESSION['success'])) {
    echo "<div class='alert alert-success'>{$_SESSION['success']}</div>";
    unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
    echo "<div class='alert alert-danger'>{$_SESSION['error']}</div>";
    unset($_SESSION['error']);
}

?>

<div class="header">
    <div class="page-title">
        <h1>Blogs</h1>
        <p>Manage blog posts</p>
    </div>
    <div class="header-actions">
        <a href="add_blog.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Post</a>
    </div>
</div>

<div class="data-table">
    <div class="table-header">
        <h2 class="section-title"><i class="fas fa-blog"></i> Posts List</h2>
    </div>

    <div class="posts-list">
        <?php
        $sql = "SELECT bp.*, bc.name as category_name, u.name as author_name
                FROM blog_posts bp
                LEFT JOIN blog_categories bc ON bp.category_id = bc.id
                LEFT JOIN users u ON bp.author_id = u.id
                ORDER BY bp.id DESC";

        $res = mysqli_query($conn, $sql);
        if (!$res) {
            echo "<p>No posts found or database error: " . htmlspecialchars(mysqli_error($conn)) . "</p>";
        } else {
            while ($post = mysqli_fetch_assoc($res)) {
                $status_class = $post['status'] === 'published' ? 'status-active' : 'status-inactive';
                $img = !empty($post['featured_image']) ? '../public/assets/images/blog/' . $post['featured_image'] : '../assets/images/default-blog.jpg';
                $excerpt = htmlspecialchars(substr($post['excerpt'] ?? $post['content'], 0, 200));
                $editUrl = "edit_blog.php?id={$post['id']}";
                $toggleUrl = "?toggle={$post['id']}";
                $deleteUrl = "?delete={$post['id']}";
                echo '<div class="post-row">'
                    . '<div class="post-thumb"><img src="' . $img . '" alt=""></div>'
                    . '<div class="post-main">'
                        . '<h3>' . htmlspecialchars($post['title']) . '</h3>'
                        . '<div class="post-meta">By: ' . htmlspecialchars($post['author_name'] ?? 'Author') . ' | Category: ' . htmlspecialchars($post['category_name'] ?? '') . ' | <span class="' . $status_class . '">' . htmlspecialchars($post['status']) . '</span></div>'
                        . '<p class="excerpt">' . $excerpt . '</p>'
                        . '<div class="post-actions">'
                            . '<a class="btn btn-outline" href="' . $editUrl . '"><i class="fas fa-edit"></i> Edit</a>'
                            . '<a class="btn btn-outline" href="' . $toggleUrl . '"><i class="fas fa-exchange-alt"></i> Toggle Status</a>'
                            . '<a class="btn btn-outline btn-danger" href="' . $deleteUrl . '" onclick="return confirm(\'Delete this post? This cannot be undone.\');"><i class="fas fa-trash"></i> Delete</a>'
                        . '</div>'
                    . '</div>'
                . '</div>';
            }
        }
        ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
