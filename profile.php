<!-- profile.php -->
<?php
// nếu muốn lấy thông tin động, thay bằng DB hoặc session
$name = "Nguyễn Đức Kiên";
$class = "TH28.21";
$student_id = "2823250017";
$bio = "Designer nội thất, đam mê phong cách châu Âu.";
$image = "assets/images/kin.jpg"; // upload ảnh cá nhân ở đây
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Giới thiệu - <?=htmlspecialchars($name)?></title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="card mx-auto" style="max-width:700px;">
      <div class="row g-0">
        <div class="col-md-4">
          <img src="<?=htmlspecialchars($image)?>" class="img-fluid rounded-start" alt="Ảnh <?=htmlspecialchars($name)?>">
        </div>
        <div class="col-md-8">
          <div class="card-body">
            <h3 class="card-title"><?=htmlspecialchars($name)?></h3>
            <p class="mb-1"><strong>Lớp:</strong> <?=htmlspecialchars($class)?></p>
            <p class="mb-1"><strong>Mã SV:</strong> <?=htmlspecialchars($student_id)?></p>
            <p class="mt-3"><?=htmlspecialchars($bio)?></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
