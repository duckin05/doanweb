<?php
session_start();
require '../config.php';
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '')!=='admin') { header('Location: ../login.php'); exit; }
include '../includes/header.php';
$users = $pdo->query('SELECT id,username,email,role FROM users')->fetchAll();
?>

<div class="container mt-4">
  <h2>Quản lý người dùng</h2>
  <table class="table"><thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th></tr></thead><tbody>
  <?php foreach($users as $u): ?>
    <tr><td><?= $u['id'] ?></td><td><?= htmlspecialchars($u['username']) ?></td><td><?= htmlspecialchars($u['email']) ?></td><td><?= $u['role'] ?></td></tr>
  <?php endforeach; ?>
  </tbody></table>
</div>
<?php include '../includes/footer.php'; ?>
