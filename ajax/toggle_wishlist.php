<?php
// ajax/toggle_wishlist.php
header('Content-Type: application/json; charset=utf-8');
if (session_status() === PHP_SESSION_NONE) session_start();
require_once(dirname(__DIR__) . '/config/db.php');

try {
    if (!isset($_SESSION['user_id'])) {
        throw new Exception('Not authenticated');
    }
    if (!isset($_POST['product_id'])) {
        throw new Exception('No product id');
    }

    $user_id = (int)$_SESSION['user_id'];
    $pid = (int)$_POST['product_id'];

    // Check if already in wishlist
    $check = $conn->prepare('SELECT id FROM wishlist WHERE user_id = ? AND pid = ? LIMIT 1');
    $check->bind_param('ii', $user_id, $pid);
    $check->execute();
    $res = $check->get_result();

    if ($res && $res->num_rows > 0) {
        // remove
        $row = $res->fetch_assoc();
        $del = $conn->prepare('DELETE FROM wishlist WHERE id = ?');
        $del->bind_param('i', $row['id']);
        $del->execute();
        $action = 'removed';
    } else {
        // insert - fetch product details to store
        $pstmt = $conn->prepare('SELECT name, price, image FROM products WHERE id = ? LIMIT 1');
        $pstmt->bind_param('i', $pid);
        $pstmt->execute();
        $pres = $pstmt->get_result();
        $pname = '';
        $pprice = 0;
        $pimage = null;
        if ($pres && $prow = $pres->fetch_assoc()) {
            $pname = $prow['name'];
            $pprice = (int)$prow['price'];
            $pimage = $prow['image'];
        }
        $ins = $conn->prepare('INSERT INTO wishlist (user_id, pid, name, price, image) VALUES (?, ?, ?, ?, ?)');
        $ins->bind_param('iisis', $user_id, $pid, $pname, $pprice, $pimage);
        $ins->execute();
        $action = 'added';
    }

    // return new count
    $countStmt = $conn->prepare('SELECT COUNT(*) as cnt FROM wishlist WHERE user_id = ?');
    $countStmt->bind_param('i', $user_id);
    $countStmt->execute();
    $countRes = $countStmt->get_result();
    $count = 0;
    if ($countRes && $row = $countRes->fetch_assoc()) $count = (int)$row['cnt'];

    echo json_encode(['status' => 'success', 'action' => $action, 'count' => $count]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

exit();
