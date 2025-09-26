<?php
session_start();
require 'config.php';
include 'includes/header.php';
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $stmt = $pdo->prepare('SELECT id,password,role FROM users WHERE username=:u OR email=:u');
    $stmt->execute(['u'=>$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['username'] = $row['username']; // nhớ gán
        $redirect = $_SESSION['after_login'] ?? 'index.php';
       $_SESSION['username'] = $user['username'];

        header("Location: index.php");
       

        unset($_SESSION['after_login']);
        
        exit;
    } else $error='Thông tin đăng nhập không đúng.';  
}
?>
  
<<div class="container mt-4">
  <h2>Đăng nhập</h2>
  <?php if($error) echo '<div class="alert alert-danger">'.htmlspecialchars($error).'</div>'; ?>
  <form method="post" class="w-50">
    <div class="mb-3"><label>Username hoặc Email</label><input name="username" class="form-control"></div>
    <div class="mb-3"><label>Password</label><input name="password" type="password" class="form-control"></div>
    <button class="btn btn-primary">Đăng nhập</button>
  </form>
</div>
<?php include 'includes/footer.php'; ?>


