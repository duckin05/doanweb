<?php
session_start();
require '../config.php';
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '')!=='admin') {
    header('Location: ../login.php'); exit;
}
include '../includes/header.php';
?>
<div class="container mt-4">
  <h2>Trang quản trị</h2>
  <ul>
    <li><a href="manage_products.php">Quản lý sản phẩm</a></li>
    <li><a href="manage_categories.php">Quản lý danh mục</a></li>
    <li><a href="manage_orders.php">Quản lý đơn hàng</a></li>
    <li><a href="manage_users.php">Quản lý người dùng</a></li>
  </ul>
</div>
<?php include '../includes/footer.php'; ?>
