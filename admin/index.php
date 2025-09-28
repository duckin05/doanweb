<?php
session_start();
require '../config.php';
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '')!=='admin') {
    header('Location: ../login.php'); exit;
}
include 'admin_header.php';
?>

<div class="container my-5">
  <div class="row">
    
    <!-- Cột trái: Dashboard -->
    <div class="col-md-8">
      <h2 class="text-center mb-4">Trang Quản Trị</h2>
      <div class="row g-4">

        <!-- Quản lý sản phẩm -->
        <div class="col-md-6 col-lg-3">
          <a href="manage_products.php" class="text-decoration-none">
            <div class="card text-center shadow-sm h-100 border-0 hover-card">
              <div class="card-body">
                <i class="fa-solid fa-couch fa-3x mb-3 text-primary"></i>
                <h5 class="card-title">Quản lý sản phẩm</h5>
              </div>
            </div>
          </a>
        </div>

        <!-- Quản lý danh mục -->
        <div class="col-md-6 col-lg-3">
          <a href="manage_categories.php" class="text-decoration-none">
            <div class="card text-center shadow-sm h-100 border-0 hover-card">
              <div class="card-body">
                <i class="fa-solid fa-tags fa-3x mb-3 text-success"></i>
                <h5 class="card-title">Quản lý danh mục</h5>
              </div>
            </div>
          </a>
        </div>

        <!-- Quản lý đơn hàng -->
        <div class="col-md-6 col-lg-3">
          <a href="manage_orders.php" class="text-decoration-none">
            <div class="card text-center shadow-sm h-100 border-0 hover-card">
              <div class="card-body">
                <i class="fa-solid fa-shopping-cart fa-3x mb-3 text-warning"></i>
                <h5 class="card-title">Quản lý đơn hàng</h5>
              </div>
            </div>
          </a>
        </div>

        <!-- Quản lý người dùng -->
        <div class="col-md-6 col-lg-3">
          <a href="manage_users.php" class="text-decoration-none">
            <div class="card text-center shadow-sm h-100 border-0 hover-card">
              <div class="card-body">
                <i class="fa-solid fa-users fa-3x mb-3 text-danger"></i>
                <h5 class="card-title">Quản lý người dùng</h5>
              </div>
            </div>
          </a>
        </div>

      </div>
    </div>

    <!-- Cột phải: Ảnh -->
    <div class="col-md-4 d-flex align-items-center">
      <div class="card shadow-sm w-100 border-0">
        <div class="card-body text-center">
          <img src="../assets/images/kin.jpg" alt="Admin Banner" class="img-fluid rounded-3 shadow">
          <p class="mt-2 text-muted">Ảnh trang quản trị</p>
        </div>
      </div>
    </div>

  </div>
</div>

<style>
  .hover-card {
    transition: transform 0.2s, box-shadow 0.2s;
  }
  .hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
  }
</style>

<?php include '../includes/footer.php'; ?>
