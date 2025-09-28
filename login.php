<?php
session_start();
require 'config.php';
include 'includes/header.php';
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $stmt = $pdo->prepare('SELECT id,username,password,role FROM users WHERE username=:u OR email=:u');
    $stmt->execute(['u'=>$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['username'] = $user['username'];
        $redirect = $_SESSION['after_login'] ?? 'index.php';
        unset($_SESSION['after_login']);
        header("Location: $redirect");
        exit;
    } else $error='Thông tin đăng nhập không đúng.';  
}
?>

<style>
body {
    background: url('assets/images/login1.jpg') center/cover no-repeat fixed;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}
.login-container {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
}
.login-card {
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

<div class="login-container">
  <div class="login-card">
    <h2 class="text-center mb-4">Đăng nhập</h2>
    <?php if($error) echo '<div class="alert alert-danger">'.htmlspecialchars($error).'</div>'; ?>
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Username hoặc Email</label>
        <input name="username" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input name="password" type="password" class="form-control" required>
      </div>
      <button class="btn btn-primary w-100">Đăng nhập</button>
    </form>
    <p class="mt-3 text-center">
      Chưa có tài khoản? <a href="register.php">Đăng ký</a>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
