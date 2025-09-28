<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nguyễn Đức Kiên Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">
</head>
<body>
  
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="assets/images/logo1.png" alt="Logo" height="80" class="me-2 rounded">
      <span>KINSHOP</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="index.php">Trang chủ</a></li>
        <li class="nav-item"><a class="nav-link" href="products.php">Sản phẩm</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">Giới thiệu</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Liên hệ</a></li>
      </ul>
      <ul class="navbar-nav ms-auto align-items-center">
        <?php if(isset($_SESSION['user_id'])): ?>
          <li class="nav-item">
            <a class="nav-link" href="#">
              Xin chào <?php echo htmlspecialchars($_SESSION['username']); ?>
            </a>
          </li>
          <?php if(isset($_SESSION['role']) && $_SESSION['role']==='admin'): ?>
            <li class="nav-item"><a class="nav-link" href="admin/index.php">Admin</a></li>
          <?php endif; ?>
          <li class="nav-item"><a class="nav-link" href="cart.php"><i class="fa fa-shopping-cart"></i> Giỏ hàng</a></li>
          <li class="nav-item"><a class="nav-link" href="logout.php">Đăng xuất</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="cart.php"><i class="fa fa-shopping-cart"></i> Giỏ hàng</a></li>
          <li class="nav-item"><a class="nav-link" href="login.php">Đăng nhập</a></li>
          <li class="nav-item"><a class="nav-link" href="register.php">Đăng ký</a></li>
        <?php endif; ?>

        <!-- Nút bật/tắt nhạc -->
        <li class="nav-item ms-3">
          <button id="music-btn" class="btn btn-sm btn-outline-primary rounded-circle" title="Bật/Tắt nhạc">
            <i class="fa fa-music"></i>
          </button>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Audio ẩn -->
<audio id="bg-music" loop>
  <source src="assets/music/nhac.mp3" type="audio/mp3">
  Trình duyệt không hỗ trợ audio.
</audio>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const music = document.getElementById("bg-music");
  const btn = document.getElementById("music-btn");
  let isPlaying = false;

  btn.addEventListener("click", () => {
    if (!isPlaying) {
      music.play();
      btn.innerHTML = '<i class="fa fa-pause"></i>';
    } else {
      music.pause();
      btn.innerHTML = '<i class="fa fa-music"></i>';
    }
    isPlaying = !isPlaying;
  });
});
</script>
