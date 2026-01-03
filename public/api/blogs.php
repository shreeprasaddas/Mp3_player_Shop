<?php
header('Content-Type: application/json; charset=utf-8');
// Simple API to return published blog posts and featured post
require_once __DIR__ . '/../../config/db.php';

$response = ['featured' => null, 'posts' => []];
$blogImageDir = realpath(__DIR__ . '/../assets/images/blog') ?: (__DIR__ . '/../assets/images/blog');
try {
    $fsql = "SELECT bp.*, bc.name as category_name, u.name as author_name FROM blog_posts bp LEFT JOIN blog_categories bc ON bp.category_id = bc.id LEFT JOIN users u ON bp.author_id = u.id WHERE bp.status='published' AND bp.is_featured=1 ORDER BY bp.created_at DESC LIMIT 1";
    $fres = $conn->query($fsql);
    if ($fres && $fres->num_rows) {
        $row = $fres->fetch_assoc();
        if (!empty($row['featured_image']) && file_exists($blogImageDir . '/' . $row['featured_image'])) {
            $row['image_url'] = '/mp3/public/assets/images/blog/' . $row['featured_image'];
        } else {
            $row['image_url'] = '/mp3/public/assets/images/default-blog.jpg';
        }
        $response['featured'] = $row;
    }

    $psql = "SELECT bp.*, bc.name as category_name, u.name as author_name FROM blog_posts bp LEFT JOIN blog_categories bc ON bp.category_id = bc.id LEFT JOIN users u ON bp.author_id = u.id WHERE bp.status='published' ORDER BY bp.created_at DESC LIMIT 100";
    $pres = $conn->query($psql);
    if ($pres) {
        while ($row = $pres->fetch_assoc()) {
            if (!empty($row['featured_image']) && file_exists($blogImageDir . '/' . $row['featured_image'])) {
                $row['image_url'] = '/mp3/public/assets/images/blog/' . $row['featured_image'];
            } else {
                $row['image_url'] = '/mp3/public/assets/images/default-blog.jpg';
            }
            $response['posts'][] = $row;
        }
    }
} catch (Exception $ex) {
    // return empty list on error
}

echo json_encode($response, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
exit;
