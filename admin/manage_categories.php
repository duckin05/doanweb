<?php
session_start();
require '../config.php';
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '')!=='admin') { header('Location: ../login.php'); exit; }
include '../includes/header.php';
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add'])) {
    $name = $_POST['name']; $pdo->prepare('INSERT INTO categories (name) VALUES (:n)')->execute(['n'=>$name]);
}
$cats = $pdo->query('SELECT * FROM categories')->fetchAll();
?>

<div class="container mt-4">
  <h2>Quản lý danh mục</h2>
  <form method="post" class="mb-3"><input name="name" class="form-control w-50 d-inline-block" placeholder="Tên danh mục"><button name="add" class="btn btn-primary ms-2">Thêm</button></form>
  <ul>
    <?php foreach($cats as $c): ?><li><?= htmlspecialchars($c['name']) ?></li><?php endforeach; ?>
  </ul>
</div>
<?php include '../includes/footer.php'; ?>
