<?php
session_start();
require 'config.php';
include 'includes/header.php';
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    if (!$username || !$email || !$password) $error='Vui lòng điền đủ thông tin.';
    else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare('INSERT INTO users (username,email,password) VALUES (:u,:e,:p)');
            $stmt->execute(['u'=>$username,'e'=>$email,'p'=>$hash]);
            echo '<div class="container mt-4">Đăng ký thành công. <a href="login.php">Đăng nhập</a></div>';
            include 'includes/footer.php'; exit;
        } catch (Exception $e) { $error='Tài khoản hoặc email đã tồn tại.'; }
    }
}
?>
<div class="container mt-4">
  <h2>Đăng ký</h2>
  <?php if($error) echo '<div class="alert alert-danger">'.htmlspecialchars($error).'</div>'; ?>
  <form method="post" class="w-50">
    <div class="mb-3"><label>Username</label><input name="username" class="form-control"></div>
    <div class="mb-3"><label>Email</label><input name="email" type="email" class="form-control"></div>
    <div class="mb-3"><label>Password</label><input name="password" type="password" class="form-control"></div>
    <button class="btn btn-primary">Đăng ký</button>
  </form>
</div>
<?php include 'includes/footer.php'; ?>
