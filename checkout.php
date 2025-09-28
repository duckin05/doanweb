<?php
session_start();
require 'config.php';
include 'includes/header.php';
$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    echo '<div class="container mt-4">Giỏ hàng trống. <a href="products.php">Xem sản phẩm</a></div>';
    include 'includes/footer.php';
    exit;
}
// simple checkout - requires login
if (!isset($_SESSION['user_id'])) {
    $_SESSION['after_login'] = 'checkout.php';
    header('Location: login.php');
    exit;
}
// insert order
$pdo->beginTransaction();
try {
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT id,price FROM products WHERE id IN ($placeholders) FOR UPDATE");
    $stmt->execute($ids);
    $rows = $stmt->fetchAll();
    $total = 0;
    foreach($rows as $r) $total += $r['price']*$cart[$r['id']];
    $stmt = $pdo->prepare('INSERT INTO orders (user_id,total) VALUES (:uid,:total)');
    $stmt->execute(['uid'=>$_SESSION['user_id'],'total'=>$total]);
    $order_id = $pdo->lastInsertId();
    $stmt = $pdo->prepare('INSERT INTO order_details (order_id,product_id,quantity) VALUES (:oid,:pid,:qty)');
    foreach($rows as $r) {
        $stmt->execute(['oid'=>$order_id,'pid'=>$r['id'],'qty'=>$cart[$r['id']]]);
    }
    $pdo->commit();
    unset($_SESSION['cart']);
    echo '<div class="container mt-4">Cảm ơn! Đơn hàng của bạn đã được tạo. <a href="index.php">Về trang chủ</a></div>';
} catch (Exception $e) {
    $pdo->rollBack();
    echo '<div class="container mt-4">Lỗi khi tạo đơn: '.htmlspecialchars($e->getMessage()).'</div>';
}
include 'includes/footer.php';

