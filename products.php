<?php
session_start();
require 'config.php';
include 'includes/header.php';
// pagination simple
$page = max(1, intval($_GET['page'] ?? 1));
$per = 40;
$start = ($page-1)*$per;
$stmt = $pdo->prepare('SELECT p.id, p.name, p.price, p.image, c.name AS category FROM products p LEFT JOIN categories c ON p.category_id=c.id LIMIT  :start,:per');
$stmt->bindValue(':start', $start, PDO::PARAM_INT);
$stmt->bindValue(':per', $per, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();
?>
<div class="container mt-4">
  <h2>Sản phẩm</h2>
  <div class="row">
    <?php foreach($products as $p): ?>
      <div class="col-md-3 mb-4">
        <div class="card h-100">
          <img src="<?= htmlspecialchars($p['image']) ?>" class="card-img-top product-img" onerror="this.src='assets/images/placeholder.png'">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
            <p class="card-text"><?= htmlspecialchars($p['category']) ?></p>
            <p class="card-text fw-bold mt-auto"><?= number_format($p['price'],0,',','.') ?> VND</p>
            <a href="product_detail.php?id=<?= $p['id'] ?>" class="btn btn-outline-primary btn-sm mt-2">Xem chi tiết</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
