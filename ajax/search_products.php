<?php
// ajax/search_products.php
// Returns JSON search results for products

// Start output buffering to prevent accidental output
ob_start();

// Set JSON header
header('Content-Type: application/json; charset=utf-8');

// Suppress PHP errors from being output (we log them instead)
error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once(dirname(__DIR__) . '/config/db.php');

try {
    // Input validation
    if (!isset($_POST['search'])) {
        throw new Exception('No search term provided');
    }

    $search = trim($_POST['search']);
    if (strlen($search) < 2) {
        throw new Exception('Search term must be at least 2 characters long');
    }

    // Ensure DB connection
    if (!$conn || $conn->connect_error) {
        throw new Exception('Database connection failed');
    }

    // We'll search both products and categories. Return mixed results with a `type` field.
    $like = "%{$search}%";

    // 1) Search products (name, details)
    $sqlP = "SELECT id, name, price, image, details FROM products WHERE name LIKE ? OR details LIKE ? LIMIT 6";
    $stmtP = $conn->prepare($sqlP);
    if (!$stmtP) {
        throw new Exception('Prepare failed (products): ' . $conn->error);
    }
    $stmtP->bind_param('ss', $like, $like);
    if (!$stmtP->execute()) {
        throw new Exception('Execute failed (products): ' . $stmtP->error);
    }
    $resultP = $stmtP->get_result();

    $results = [];
    while ($row = $resultP->fetch_assoc()) {
        // ensure image exists on disk; check both public and root assets folders, use default if missing
        $imgPath = '/mp3/public/assets/images/default-product.jpg';
        if (!empty($row['image'])) {
            $candidatePublic = dirname(__DIR__) . '/public/assets/images/' . $row['image'];
            $candidateRoot = dirname(__DIR__) . '/assets/images/' . $row['image'];
            if (file_exists($candidatePublic)) {
                $imgPath = '/mp3/public/assets/images/' . $row['image'];
            } elseif (file_exists($candidateRoot)) {
                $imgPath = '/mp3/assets/images/' . $row['image'];
            }
        }

        $results[] = [
            'type' => 'product',
            'id' => (int)$row['id'],
            'name' => $row['name'],
            'price' => number_format((float)$row['price'], 2, '.', ''),
            'details' => isset($row['details']) ? $row['details'] : '',
            'image' => $imgPath,
            'url' => '/mp3/public/product.php?id=' . $row['id']
        ];
    }

    // 2) Search categories (name, description if exists)
    // Some schemas use `description` or `details` — try both safely.
    $sqlC = "SELECT id, name FROM categories WHERE name LIKE ? LIMIT 6";
    $stmtC = $conn->prepare($sqlC);
    if ($stmtC) {
        $stmtC->bind_param('s', $like);
        if ($stmtC->execute()) {
            $resultC = $stmtC->get_result();
            while ($crow = $resultC->fetch_assoc()) {
                $results[] = [
                    'type' => 'category',
                    'id' => (int)$crow['id'],
                    'name' => $crow['name'],
                    'url' => '/mp3/public/products.php?category=' . $crow['id']
                ];
            }
        }
    }

    // Clean any accidental output
    while (ob_get_level()) {
        ob_end_clean();
    }

    if (count($results) > 0) {
        echo json_encode(['status' => 'success', 'results' => $results], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(['status' => 'no_results']);
    }

} catch (Exception $e) {
    // Log server-side error
    error_log('Search error: ' . $e->getMessage());

    // Clean buffers and return a safe JSON error
    while (ob_get_level()) {
        ob_end_clean();
    }

    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

exit();
