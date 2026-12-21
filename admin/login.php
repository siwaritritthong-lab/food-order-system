<?php
require __DIR__ . '/../db.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (hash_equals(ADMIN_PASSWORD, $_POST['password'] ?? '')) {
        session_regenerate_id(true);
        $_SESSION['admin'] = true;
        header('Location: index.php'); exit;
    }
    $err = 'รหัสผ่านไม่ถูกต้อง';
}
?>
<!DOCTYPE html>
<html lang="th"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>เข้าสู่ระบบหลังร้าน</title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@500;700&family=Sarabun:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../style.css"></head>
<body>
<form class="login" method="post">
  <h1 style="font-size:1.4rem;margin-bottom:12px">เข้าสู่ระบบหลังร้าน</h1>
  <?php if ($err): ?><div class="flash err" role="alert"><?= e($err) ?></div><?php endif; ?>
  <label for="password" style="font-weight:600">รหัสผ่าน</label>
  <input class="field" type="password" id="password" name="password" required autofocus>
  <p><button class="btn block" type="submit">เข้าสู่ระบบ</button></p>
  <p style="text-align:center"><a href="../index.php">กลับหน้าร้าน</a></p>
</form>
</body></html>
