<?php
session_start();
require 'config.php';
include 'includes/header.php';
$cart = $_SESSION['cart'] ?? [];
// update quantities
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    foreach($_POST['qty'] as $id=>$q) {
        $q = max(0, intval($q));
        if ($q==0) unset($cart[$id]); else $cart[$id] = $q;
    }
    $_SESSION['cart']=$cart;
}
?>
<div class="container mt-4">
  <h2>Giỏ hàng</h2>
  <?php if (empty($cart)): ?>
    <p>Giỏ hàng trống. <a href="products.php">Xem sản phẩm</a></p>
  <?php else: ?>
    <?php
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT id,name,price FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $rows = $stmt->fetchAll();
    $total = 0;
    ?>
    <form method="post">
    <table class="table">
      <thead><tr><th>Sản phẩm</th><th>Giá</th><th>Số lượng</th><th>Thành tiền</th></tr></thead>
      <tbody>
      <?php foreach($rows as $r): $qty=$cart[$r['id']]; $subtotal=$r['price']*$qty; $total+=$subtotal; ?>
        <tr>
          <td><?= htmlspecialchars($r['name']) ?></td>
          <td><?= number_format($r['price'],0,',','.') ?></td>
          <td><input type="number" name="qty[<?= $r['id'] ?>]" value="<?= $qty ?>" min="0" class="form-control w-50"></td>
          <td><?= number_format($subtotal,0,',','.') ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <p class="fw-bold">Tổng: <?= number_format($total,0,',','.') ?> VND</p>
    <button name="update" class="btn btn-secondary">Cập nhật</button>
    <a href="checkout.php" class="btn btn-primary">Thanh toán</a>
    </form>
  <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
