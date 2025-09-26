<?php
session_start();
require '../config.php';
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '')!=='admin') { header('Location: ../login.php'); exit; }
include '../includes/header.php';
$orders = $pdo->query('SELECT o.*, u.username FROM orders o LEFT JOIN users u ON o.user_id=u.id ORDER BY o.created_at DESC')->fetchAll();
?>
<div class="container mt-4">
  <h2>Quản lý đơn hàng</h2>
  <table class="table"><thead><tr><th>ID</th><th>Khách</th><th>Tổng</th><th>Ngày</th></tr></thead><tbody>
  <?php foreach($orders as $o): ?>
    <tr><td><?= $o['id'] ?></td><td><?= htmlspecialchars($o['username']) ?></td><td><?= number_format($o['total'],0,',','.') ?></td><td><?= $o['created_at'] ?></td></tr>
  <?php endforeach; ?>
  </tbody></table>
</div>
<?php include '../includes/footer.php'; ?>
