<?php
require 'db.php';
$r = $_SESSION['receipt'] ?? null;
if (!$r) { header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>รับออเดอร์แล้ว - <?= e(SHOP_NAME) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@500;700&family=Sarabun:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="top"><div class="wrap">
  <a class="brand" href="index.php"><?= e(SHOP_NAME) ?></a>
</div></header>

<main class="receipt">
  <h1>รับออเดอร์แล้ว</h1>
  <div class="who">เลขออเดอร์ <b><?= order_no($r['id']) ?></b> · <?= date('d/m/Y H:i') ?></div>

  <table>
    <?php foreach ($r['lines'] as $l): ?>
      <tr><td><?= e($l['name']) ?> × <?= $l['qty'] ?></td><td><?= number_format($l['total']) ?></td></tr>
    <?php endforeach; ?>
    <tr class="grand"><td>รวมทั้งหมด</td><td><?= baht($r['sum']) ?></td></tr>
  </table>

  <div class="who">
    ผู้สั่ง: <?= e($r['name']) ?> (<?= e($r['phone']) ?>)<br>
    จัดส่งที่: <?= e($r['address']) ?><br>
    <?php if ($r['note']): ?>หมายเหตุ: <?= e($r['note']) ?><br><?php endif; ?>
    ชำระเงินสดเมื่อรับอาหาร
  </div>
  <p><a class="btn" href="index.php">สั่งเพิ่ม</a></p>
</main>
</body>
</html>
