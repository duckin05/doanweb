<?php
session_start();
require '../config.php';
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '')!=='admin') {
    header('Location: ../login.php');
    exit;
}
include '../includes/header.php';

$message = '';
$error = '';

// Lấy danh mục
$cats = $pdo->query('SELECT * FROM categories')->fetchAll(PDO::FETCH_ASSOC);

// Hàm kiểm tra category hợp lệ
function getValidCategory($pdo, $catRaw) {
    if ($catRaw === null || $catRaw === '') return null;
    $cat = intval($catRaw);
    $chk = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE id = :id");
    $chk->execute(['id' => $cat]);
    return ($chk->fetchColumn() > 0) ? $cat : null;
}

// Xử lý thêm
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add'])) {
    $name = trim($_POST['name'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $cat = getValidCategory($pdo, $_POST['category_id'] ?? null);
    $image = trim($_POST['image'] ?? '') ?: 'assets/images/placeholder.png';
    $desc = trim($_POST['description'] ?? '');

    if ($name === '') {
        $error = 'Tên sản phẩm không được để trống.';
    } else {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO products (name,price,image,category_id,description) 
                 VALUES (:n,:p,:i,:c,:d)"
            );
            $stmt->bindValue(':n', $name);
            $stmt->bindValue(':p', $price);
            $stmt->bindValue(':i', $image);
            $stmt->bindValue(':d', $desc);
            if ($cat === null) $stmt->bindValue(':c', null, PDO::PARAM_NULL);
            else $stmt->bindValue(':c', $cat, PDO::PARAM_INT);
            $stmt->execute();
            $message = 'Thêm sản phẩm thành công.';
        } catch (PDOException $e) {
            $error = 'Lỗi thêm sản phẩm: '.$e->getMessage();
        }
    }
}

// Xử lý xóa
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id=:id");
        $stmt->execute(['id'=>$id]);
        header("Location: manage_products.php");
        exit;
    } catch (PDOException $e) {
        $error = 'Lỗi xóa sản phẩm: '.$e->getMessage();
    }
}

// Xử lý sửa
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['edit'])) {
    $id = intval($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $cat = getValidCategory($pdo, $_POST['category_id'] ?? null);
    $image = trim($_POST['image'] ?? '') ?: 'assets/images/placeholder.png';
    $desc = trim($_POST['description'] ?? '');

    if ($id<=0 || $name==='') {
        $error = 'Dữ liệu không hợp lệ.';
    } else {
        try {
            $stmt = $pdo->prepare(
                "UPDATE products 
                 SET name=:n, price=:p, image=:i, category_id=:c, description=:d 
                 WHERE id=:id"
            );
            $stmt->bindValue(':n', $name);
            $stmt->bindValue(':p', $price);
            $stmt->bindValue(':i', $image);
            $stmt->bindValue(':d', $desc);
            if ($cat === null) $stmt->bindValue(':c', null, PDO::PARAM_NULL);
            else $stmt->bindValue(':c', $cat, PDO::PARAM_INT);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $message = 'Cập nhật sản phẩm thành công.';
        } catch (PDOException $e) {
            $error = 'Lỗi cập nhật: '.$e->getMessage();
        }
    }
}

// Lấy danh sách sản phẩm
$products = $pdo->query(
    "SELECT p.*, c.name as category 
     FROM products p 
     LEFT JOIN categories c ON p.category_id = c.id"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
  <h2>Quản lý sản phẩm</h2>

  <?php if($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
  <?php if($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

  <!-- Form thêm -->
  <form method="post" class="row g-2 mb-4">
    <div class="col-md-3"><input name="name" class="form-control" placeholder="Tên sản phẩm" required></div>
    <div class="col-md-2"><input name="price" class="form-control" placeholder="Giá"></div>
    <div class="col-md-3">
      <select name="category_id" class="form-control">
        <option value="">-- Chọn danh mục (tùy chọn) --</option>
        <?php foreach($cats as $c): ?>
          <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3"><input name="image" class="form-control" placeholder="Đường dẫn ảnh"></div>
    <div class="col-md-12"><input name="description" class="form-control" placeholder="Mô tả"></div>
    <div class="col-md-12"><button name="add" class="btn btn-primary mt-2">Thêm sản phẩm</button></div>
  </form>

  <!-- Bảng sản phẩm -->
  <table class="table">
    <thead><tr><th>ID</th><th>Tên</th><th>Danh mục</th><th>Giá</th><th>Hành động</th></tr></thead>
    <tbody>
      <?php foreach($products as $p): ?>
        <tr>
          <td><?= $p['id'] ?></td>
          <td><?= htmlspecialchars($p['name']) ?></td>
          <td><?= htmlspecialchars($p['category'] ?? '-') ?></td>
          <td><?= number_format($p['price'],0,',','.') ?></td>
          <td>
            <button class="btn btn-sm btn-warning"
              onclick="fillEditForm('<?= $p['id'] ?>','<?= htmlspecialchars($p['name'],ENT_QUOTES) ?>','<?= $p['price'] ?>','<?= $p['category_id'] ?? '' ?>','<?= htmlspecialchars($p['image'] ?? '',ENT_QUOTES) ?>','<?= htmlspecialchars($p['description'] ?? '',ENT_QUOTES) ?>')">
              Sửa
            </button>
            <a href="?delete=<?= $p['id'] ?>" onclick="return confirm('Xóa sản phẩm này?')" class="btn btn-sm btn-danger">Xóa</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <!-- Form sửa -->
  <h3>Sửa sản phẩm</h3>
  <form method="post" class="row g-2" id="editForm">
    <input type="hidden" name="id" id="edit_id">
    <div class="col-md-3"><input name="name" id="edit_name" class="form-control" required></div>
    <div class="col-md-2"><input name="price" id="edit_price" class="form-control"></div>
    <div class="col-md-3">
      <select name="category_id" id="edit_category" class="form-control">
        <option value="">-- Chọn danh mục (tùy chọn) --</option>
        <?php foreach($cats as $c): ?>
          <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3"><input name="image" id="edit_image" class="form-control"></div>
    <div class="col-md-12"><input name="description" id="edit_description" class="form-control"></div>
    <div class="col-md-12"><button name="edit" class="btn btn-success mt-2">Cập nhật</button></div>
  </form>
</div>

<script>
function fillEditForm(id,name,price,cat,image,desc){
  document.getElementById('edit_id').value = id;
  document.getElementById('edit_name').value = name;
  document.getElementById('edit_price').value = price;
  document.getElementById('edit_category').value = cat;
  document.getElementById('edit_image').value = image;
  document.getElementById('edit_description').value = desc;
  window.scrollTo(0,document.getElementById('editForm').offsetTop);
}
</script>

<?php include '../includes/footer.php'; ?>
