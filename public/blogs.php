<?php
include '../config/db.php';
include '../includes/header.php';

// Attempt to load posts from DB
$featured = null;
$posts = [];
// fetch featured published post
try {
    $fstmt = $conn->prepare("SELECT bp.*, bc.name as category_name, u.name as author_name FROM blog_posts bp LEFT JOIN blog_categories bc ON bp.category_id = bc.id LEFT JOIN users u ON bp.author_id = u.id WHERE bp.status='published' AND bp.is_featured=1 ORDER BY bp.created_at DESC LIMIT 1");
    if ($fstmt) { $fstmt->execute(); $fr = $fstmt->get_result(); if ($fr) $featured = $fr->fetch_assoc(); }

    $pstmt = $conn->prepare("SELECT bp.*, bc.name as category_name, u.name as author_name FROM blog_posts bp LEFT JOIN blog_categories bc ON bp.category_id = bc.id LEFT JOIN users u ON bp.author_id = u.id WHERE bp.status='published' ORDER BY bp.created_at DESC LIMIT 20");
    if ($pstmt) { $pstmt->execute(); $pr = $pstmt->get_result(); while ($r = $pr->fetch_assoc()) $posts[] = $r; }
} catch (Exception $ex) {
    // ignore DB errors and fall back to static content
}
?>

<div class="blog-container">
    <div class="blog-header">
        <h1>MP3 Player Blog</h1>
        <p>Discover the latest news, guides, and insights about MP3 players and audio technology</p>
    </div>

    <div class="blog-categories">
        <a href="#" class="category-tag active">All</a>
        <?php
        // list categories if available
        $cats = $conn->query('SELECT id, name FROM blog_categories ORDER BY name');
        if ($cats) {
            while ($c = $cats->fetch_assoc()) {
                echo '<a href="#" class="category-tag">' . htmlspecialchars($c['name']) . '</a>';
            }
        }
        ?>
    </div>

    <?php if ($featured): ?>
    <div class="featured-blog">
        <div class="featured-image">
            <img src="<?php echo $featured['featured_image'] ? '/mp3/public/assets/images/blog/' . htmlspecialchars($featured['featured_image']) : '/mp3/public/assets/images/default-blog.jpg'; ?>" alt="<?php echo htmlspecialchars($featured['title']); ?>">
        </div>
        <div class="featured-content">
            <span class="featured-tag">Featured</span>
            <h2 class="featured-title"><?php echo htmlspecialchars($featured['title']); ?></h2>
            <p class="featured-excerpt"><?php echo htmlspecialchars($featured['excerpt']); ?></p>
            <div class="featured-meta">
                <div class="author-info">
                    <div class="author-avatar">
                        <img src="<?php echo '/mp3/public/assets/images/authors/default-author.jpg'; ?>" alt="<?php echo htmlspecialchars($featured['author_name'] ?? 'Author'); ?>">
                    </div>
                    <div>
                        <div class="author-name"><?php echo htmlspecialchars($featured['author_name'] ?? 'Author'); ?></div>
                        <div class="post-date"><?php echo date('F j, Y', strtotime($featured['created_at'])); ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="blog-grid" id="blog-grid">
        <?php if (!empty($posts)): foreach ($posts as $post): ?>
            <div class="blog-card">
                <div class="blog-image">
                    <img src="<?php echo $post['featured_image'] ? '/mp3/public/assets/images/blog/' . htmlspecialchars($post['featured_image']) : '/mp3/public/assets/images/default-blog.jpg'; ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
                </div>
                <div class="blog-content">
                    <span class="blog-tag"><?php echo htmlspecialchars($post['category_name'] ?? 'General'); ?></span>
                    <h3 class="blog-title"><?php echo htmlspecialchars($post['title']); ?></h3>
                    <p class="blog-excerpt"><?php echo htmlspecialchars($post['excerpt']); ?></p>
                    <div class="blog-meta">
                        <div class="blog-author">
                            <div class="blog-author-avatar">
                                <img src="/mp3/public/assets/images/authors/default-author.jpg" alt="<?php echo htmlspecialchars($post['author_name'] ?? 'Author'); ?>">
                            </div>
                            <span class="blog-author-name"><?php echo htmlspecialchars($post['author_name'] ?? 'Author'); ?></span>
                        </div>
                        <span class="blog-date"><?php echo date('M j, Y', strtotime($post['created_at'])); ?></span>
                    </div>
                </div>
            </div>
        <?php endforeach; else: ?>
            <p id="no-posts">No posts yet.</p>
        <?php endif; ?>
    </div>

    <div class="pagination">
        <button class="page-btn">Previous</button>
        <button class="page-btn active">1</button>
        <button class="page-btn">2</button>
        <button class="page-btn">3</button>
        <button class="page-btn">Next</button>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<script>
// If there are no posts rendered server-side, try fetching via AJAX from the API endpoint
(function(){
    var grid = document.getElementById('blog-grid');
    var noPosts = document.getElementById('no-posts');
    if (!grid || !noPosts) return;

    fetch('/mp3/public/api/blogs.php')
        .then(function(res){ return res.json(); })
        .then(function(data){
            if (!data || (!data.posts || data.posts.length === 0)) return;
            // remove the "No posts" message
            if (noPosts) noPosts.remove();
            data.posts.forEach(function(post){
                var card = document.createElement('div');
                card.className = 'blog-card';
                var imgSrc = post.image_url ? post.image_url : '/mp3/public/assets/images/default-blog.jpg';
                card.innerHTML = '\n                    <div class="blog-image">\n                        <img src="' + imgSrc + '" alt="' + (post.title ? escapeHtml(post.title) : '') + '">\n                    </div>\n                    <div class="blog-content">\n                        <span class="blog-tag">' + (post.category_name ? escapeHtml(post.category_name) : 'General') + '</span>\n                        <h3 class="blog-title">' + (post.title ? escapeHtml(post.title) : '') + '</h3>\n                        <p class="blog-excerpt">' + (post.excerpt ? escapeHtml(post.excerpt) : '') + '</p>\n                        <div class="blog-meta">\n                            <div class="blog-author">\n                                <div class="blog-author-avatar">\n                                    <img src="/mp3/public/assets/images/authors/default-author.jpg" alt="' + (post.author_name ? escapeHtml(post.author_name) : 'Author') + '">\n                                </div>\n                                <span class="blog-author-name">' + (post.author_name ? escapeHtml(post.author_name) : 'Author') + '</span>\n                            </div>\n                            <span class="blog-date">' + (post.created_at ? formatDate(post.created_at) : '') + '</span>\n                        </div>\n                    </div>\n                ';
                grid.appendChild(card);
            });
        })
        .catch(function(err){
            // ignore
        });

    function escapeHtml(str){
        return String(str).replace(/[&<>\"]/g, function(s){
            return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'})[s];
        });
    }
    function formatDate(d){
        try { var dt = new Date(d); return dt.toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' }); } catch(e){ return d; }
    }
})();
</script>