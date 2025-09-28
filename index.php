<?php
session_start();
require 'config.php';
include 'includes/header.php';

// Fetch latest products
 $stmt = $pdo->query('SELECT p.id, p.name, p.price, p.image, c.name AS category FROM products p LEFT JOIN categories c ON p.category_id=c.id ORDER BY p.id DESC LIMIT 12');
 $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<body>
    <!-- Banner -->
    <div class="banner"></div>
<div class="hero-text">
    <h1>Chào mừng đến với Vương Quốc Nội Thất</h1>
    <p>Chúng tôi mang đến cho bạn những sản phẩm nội thất phong cách Châu Âu sang trọng.</p>
</div>

    <!-- Nội dung chính 
    <div class="container">
        <h1>Chào mừng đến với Vương Quốc Nội Thất</h1>
        <p>Chúng tôi mang đến cho bạn những sản phẩm nội thất phong cách Châu Âu sang trọng.</p>
         <a href="products.php" class="btn btn-primary btn-lg">Xem sản phẩm</a> -->
    </div><script src="assets/js/script.js"></script>
</body>
<div class="hero-section text-center text-white d-flex align-items-center" 
     style="background: url('assets/images/nen2.png') no-repeat center center; 
            background-size: cover; height: 80vh;">
  <div class="container">
    <!-- <a href="products.php" class="btn btn-primary btn-lg">Xem sản phẩm</a> -->
  </div>
</div>


<!-- <div class="container mt-4">
  <div class="jumbotron text-center py-5">
    <h1 class="display-4">Nguyễn Đức Kiên</h1>
    <p class="lead">Phong cách châu Âu — tinh tế &amp; sang trọng</p>
    <a href="products.php" class="btn btn-primary">Xem sản phẩm</a>
    
  </div> -->
  <h2 class="section-title">Sản phẩm Mới</h2>

  <div class="row">
    <?php foreach($products as $p): ?>
      <div class="col-md-3 mb-4">
        <div class="card h-100">
          <img src="<?= htmlspecialchars($p['image']) ?>" class="card-img-top product-img" alt="<?= htmlspecialchars($p['name']) ?>" onerror="this.src='assets/images/placeholder.png'">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
            <p class="card-text mb-1"><?= htmlspecialchars($p['category']) ?></p>
            <p class="card-text fw-bold mt-auto"><?= number_format($p['price'],0,',','.') ?> VND</p>
            <a href="product_detail.php?id=<?= $p['id'] ?>" class="btn btn-outline-primary btn-sm mt-2">Xem chi tiết</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<script src="assets/js/script.js"></script>

<?php include 'includes/footer.php'; ?>
