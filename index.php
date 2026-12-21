<?php
require 'db.php';

$res = $conn->query("SELECT * FROM product_tbl WHERE is_available = 1 ORDER BY product_id");
$groups = [];
while ($p = $res->fetch_assoc()) { $groups[$p['category']][] = $p; }

$flash = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']);
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(SHOP_NAME) ?> - สั่งอาหารออนไลน์</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@500;700&family=Sarabun:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="top"><div class="wrap">
  <a class="brand" href="index.php"><?= e(SHOP_NAME) ?></a>
  <nav><a class="on" href="index.php">สั่งอาหาร</a><a href="admin/">หลังร้าน</a></nav>
</div></header>

<div class="hero"><div class="wrap">
  <h1><?= e(SHOP_TAGLINE) ?></h1>
  <p>เลือกเมนู ใส่ข้อมูลจัดส่ง แล้วกดสั่งได้เลย ชำระเงินสดเมื่อรับอาหาร</p>
</div></div>

<?php if ($groups): ?>
<nav class="chips" aria-label="หมวดเมนู"><div class="wrap">
  <?php $i = 0; foreach ($groups as $cat => $_): ?>
    <a href="#cat<?= $i++ ?>"><?= e($cat) ?></a>
  <?php endforeach; ?>
</div></nav>
<?php endif; ?>

<form id="orderForm" action="order.php" method="post">
<div class="wrap shop">

  <section class="menu" aria-label="เมนูอาหาร">
    <?php if ($flash): ?><div class="flash err" role="alert"><?= e($flash) ?></div><?php endif; ?>
    <?php if (!$groups): ?>
      <p>ตอนนี้ยังไม่มีเมนู ให้เจ้าของร้านเพิ่มเมนูที่หน้า <a href="admin/menu.php">หลังร้าน</a></p>
    <?php endif; ?>

    <?php $i = 0; foreach ($groups as $cat => $items): ?>
      <h2 class="cat" id="cat<?= $i++ ?>"><?= e($cat) ?></h2>
      <?php foreach ($items as $p): ?>
      <div class="dish" data-id="<?= $p['product_id'] ?>" data-name="<?= e($p['name']) ?>" data-price="<?= (float)$p['price'] ?>">
        <div class="thumb t<?= $p['product_id'] % 6 ?>">
          <?php if ($p['image']): ?>
            <img src="uploads/<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>">
          <?php else: ?>
            <span aria-hidden="true"><?= e($p['emoji']) ?></span>
          <?php endif; ?>
        </div>
        <div>
          <h3><?= e($p['name']) ?></h3>
          <?php if ($p['description']): ?><div class="desc"><?= e($p['description']) ?></div><?php endif; ?>
          <div class="price"><?= baht($p['price']) ?></div>
        </div>
        <div class="ctl">
          <button type="button" class="add">เพิ่ม</button>
          <div class="step" hidden>
            <button type="button" class="minus" aria-label="ลด <?= e($p['name']) ?>">−</button>
            <span class="q">0</span>
            <button type="button" class="plus" aria-label="เพิ่ม <?= e($p['name']) ?>">+</button>
          </div>
          <input type="hidden" name="qty[<?= $p['product_id'] ?>]" value="0">
        </div>
      </div>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </section>

  <aside class="cart" id="cart" aria-label="ตะกร้าและข้อมูลจัดส่ง">
    <h2>ออเดอร์ของคุณ</h2>
    <ul id="cartList"></ul>
    <div class="sum"><span>รวม</span><span id="cartTotal">0 บาท</span></div>

    <label for="name">ชื่อผู้สั่ง</label>
    <input type="text" id="name" name="name" required maxlength="100" autocomplete="name">
    <label for="phone">เบอร์โทร</label>
    <input type="tel" id="phone" name="phone" required pattern="[0-9]{9,10}" maxlength="10" inputmode="numeric" title="ตัวเลข 9-10 หลัก" autocomplete="tel">
    <label for="address">ที่อยู่จัดส่ง</label>
    <textarea id="address" name="address" rows="3" required maxlength="500" autocomplete="street-address"></textarea>
    <label for="note">หมายเหตุถึงร้าน (ไม่บังคับ)</label>
    <input type="text" id="note" name="note" maxlength="255" placeholder="เช่น ไม่เผ็ด ไม่ใส่ผัก">

    <p class="pay">ชำระเงินสดเมื่อรับอาหาร</p>
    <button type="submit" id="submitBtn" class="btn block" disabled>สั่งอาหาร</button>
  </aside>
</div>
</form>

<div class="bar" id="bar">
  <div><b id="barTotal">0 บาท</b><br><small id="barCount">0 รายการ</small></div>
  <a href="#cart">ไปที่ตะกร้า</a>
</div>

<script src="app.js"></script>
</body>
</html>
