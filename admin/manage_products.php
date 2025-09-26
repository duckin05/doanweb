<?php
session_start();
require '../config.php';
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '')!=='admin') { header('Location: ../login.php'); exit; }
include '../includes/header.php';
// add product
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add'])) {
    $name=$_POST['name']; $price = floatval($_POST['price']); $cat=intval($_POST['category_id']);
    $image = $_POST['image'] ?: 'assets/images/placeholder.png';
    $desc = $_POST['description'] ?? '';
    $stmt = $pdo->prepare('INSERT INTO products (name,price,image,category_id,description) VALUES (:n,:p,:i,:c,:d)');
    $stmt->execute(['n'=>$name,'p'=>$price,'i'=>$image,'c'=>$cat,'d'=>$desc]);
}
$cats = $pdo->query('SELECT * FROM categories')->fetchAll();
$products = $pdo->query('SELECT p.*, c.name as category FROM products p LEFT JOIN categories c ON p.category_id=c.id')->fetchAll();
?>
<div class="container mt-4">
  <h2>Quản lý sản phẩm</h2>
  <form method="post" class="row g-2 mb-4">
    <div class="col-md-3"><input name="name" class="form-control" placeholder="Tên sản phẩm"></div>
    <div class="col-md-2"><input name="price" class="form-control" placeholder="Giá"></div>
    <div class="col-md-3">
      <select name="category_id" class="form-control">
        <?php foreach($cats as $c): ?><option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3"><input name="image" class="form-control" placeholder="Đường dẫn ảnh (ví dụ assets/images/sofa.jpg)"></div>
    <div class="col-md-12"><input name="description" class="form-control" placeholder="Mô tả"></div>
    <div class="col-md-12"><button name="add" class="btn btn-primary mt-2">Thêm sản phẩm</button></div>
  </form>
  <table class="table">
    <thead><tr><th>ID</th><th>Tên</th><th>Danh mục</th><th>Giá</th></tr></thead>
    <tbody>
      <?php foreach($products as $p): ?>
        <tr><td><?= $p['id'] ?></td><td><?= htmlspecialchars($p['name']) ?></td><td><?= htmlspecialchars($p['category']) ?></td><td><?= number_format($p['price'],0,',','.') ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include '../includes/footer.php'; ?>
