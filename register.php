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
        } catch (Exception $e) { 
            $error='Tài khoản hoặc email đã tồn tại.'; 
        }
    }
}
?>

<style>
body {
    background: url('assets/images/login1.jpg') center/cover no-repeat fixed;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}
.register-container {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
}
.register-card {
    background: rgba(255,255,255,0.9);
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    max-width: 400px;
    width: 100%;
}
footer {
    margin-top: auto;
}
</style>

<div class="register-container">
  <div class="register-card">
    <h2 class="text-center mb-4">Đăng ký</h2>
    <?php if($error) echo '<div class="alert alert-danger">'.htmlspecialchars($error).'</div>'; ?>
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input name="username" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input name="email" type="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input name="password" type="password" class="form-control" required>
      </div>
      <button class="btn btn-success w-100">Đăng ký</button>
    </form>
    <p class="mt-3 text-center">
      Đã có tài khoản? <a href="login.php">Đăng nhập</a>
    </p>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
