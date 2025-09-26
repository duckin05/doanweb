<?php
session_start();
require 'config.php';
include 'includes/header.php';
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT p.*, c.name AS category FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.id=:id');
$stmt->execute(['id'=>$id]);
$p = $stmt->fetch();
if (!$p) {
    echo '<div class="container mt-4">Sản phẩm không tồn tại</div>';
    include 'includes/footer.php';
    exit;
}
// handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qty = max(1, intval($_POST['quantity'] ?? 1));
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id] += $qty; else $_SESSION['cart'][$id] = $qty;
    header('Location: cart.php');
    exit;
}
?>
<div class="container mt-4">
  <div class="row">
    <div class="col-md-6">
      <img src="<?= htmlspecialchars($p['image']) ?>" class="img-fluid" onerror="this.src='assets/images/placeholder.png'">
    </div>
    <div class="col-md-6">
      <h2><?= htmlspecialchars($p['name']) ?></h2>
      <p class="text-muted"><?= htmlspecialchars($p['category']) ?></p>
      <h4 class="text-danger"><?= number_format($p['price'],0,',','.') ?> VND</h4>
      <p><?= nl2br(htmlspecialchars($p['description'])) ?></p>
      <form method="post" class="d-flex align-items-center">
        <input type="number" name="quantity" value="1" min="1" class="form-control w-25 me-2">
        <button class="btn btn-primary">Thêm vào giỏ hàng</button>
      </form>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
