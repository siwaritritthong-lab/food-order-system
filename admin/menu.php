<?php
require __DIR__ . '/_auth.php';

$msg = ''; $err = '';

function save_image(&$err) {
    if (empty($_FILES['image']['name'])) return null;
    $f = $_FILES['image'];
    if ($f['error'] !== UPLOAD_ERR_OK)  { $err = 'อัปโหลดรูปไม่สำเร็จ'; return false; }
    if ($f['size'] > 2 * 1024 * 1024)   { $err = 'รูปต้องมีขนาดไม่เกิน 2 MB'; return false; }
    $info = @getimagesize($f['tmp_name']);
    $ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'][$info[2] ?? 0] ?? null;
    if (!$ext)                          { $err = 'รองรับเฉพาะรูป JPG, PNG, WEBP'; return false; }
    $fn = bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], __DIR__ . '/../uploads/' . $fn)) { $err = 'บันทึกรูปไม่ได้'; return false; }
    return $fn;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['act'] ?? '';
    $id  = (int)($_POST['product_id'] ?? 0);

    if ($act === 'save') {
        $name  = trim($_POST['name'] ?? '');
        $cat   = trim($_POST['category'] ?? '') ?: 'อาหารจานเดียว';
        $desc  = trim($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $emoji = trim($_POST['emoji'] ?? '') ?: '🍽️';
        $avail = isset($_POST['is_available']) ? 1 : 0;
        if ($name === '' || $price <= 0) {
            $err = 'ใส่ชื่อเมนูและราคา (มากกว่า 0)';
        } else {
            $img = save_image($err);
            if ($img !== false) {
                if ($id) {
                    $st = $conn->prepare("UPDATE product_tbl SET name=?, description=?, category=?, price=?, emoji=?, is_available=? WHERE product_id=?");
                    $st->bind_param("sssdsii", $name, $desc, $cat, $price, $emoji, $avail, $id);
                    $st->execute();
                    if ($img) {
                        $st = $conn->prepare("UPDATE product_tbl SET image=? WHERE product_id=?");
                        $st->bind_param("si", $img, $id);
                        $st->execute();
                    }
                    $msg = 'แก้ไขเมนูแล้ว';
                } else {
                    $st = $conn->prepare("INSERT INTO product_tbl (name, description, category, price, emoji, image, is_available) VALUES (?,?,?,?,?,?,?)");
                    $st->bind_param("sssdssi", $name, $desc, $cat, $price, $emoji, $img, $avail);
                    $st->execute();
                    $msg = 'เพิ่มเมนูแล้ว';
                }
            }
        }
    } elseif ($act === 'toggle' && $id) {
        $conn->query("UPDATE product_tbl SET is_available = 1 - is_available WHERE product_id = $id");
        $msg = 'เปลี่ยนสถานะเมนูแล้ว';
    } elseif ($act === 'delete' && $id) {
        try {
            $st = $conn->prepare("DELETE FROM product_tbl WHERE product_id = ?");
            $st->bind_param("i", $id);
            $st->execute();
            $msg = 'ลบเมนูแล้ว';
        } catch (mysqli_sql_exception $ex) {
            // เมนูเคยถูกสั่งแล้ว ลบไม่ได้ ให้ซ่อนแทน
            $conn->query("UPDATE product_tbl SET is_available = 0 WHERE product_id = $id");
            $msg = 'เมนูนี้เคยมีคนสั่งแล้ว จึงลบไม่ได้ ระบบซ่อนเมนูไว้แทน';
        }
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    $edit = $conn->query("SELECT * FROM product_tbl WHERE product_id = $eid")->fetch_assoc();
}
$products = $conn->query("SELECT * FROM product_tbl ORDER BY product_id");
$cats = [];
foreach ($conn->query("SELECT DISTINCT category FROM product_tbl") as $c) $cats[] = $c['category'];

admin_head('จัดการเมนู', 'menu');
?>
<h1>จัดการเมนู</h1>
<?php if ($msg): ?><div class="flash ok" role="status"><?= e($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="flash err" role="alert"><?= e($err) ?></div><?php endif; ?>

<h2 style="font-size:1.15rem;margin-bottom:8px"><?= $edit ? 'แก้ไขเมนู' : 'เพิ่มเมนูใหม่' ?></h2>
<form class="formbox" method="post" enctype="multipart/form-data">
  <input type="hidden" name="act" value="save">
  <input type="hidden" name="product_id" value="<?= $edit['product_id'] ?? 0 ?>">
  <div><label for="name">ชื่อเมนู</label>
    <input class="field" id="name" name="name" required maxlength="100" value="<?= e($edit['name'] ?? '') ?>"></div>
  <div><label for="price">ราคา (บาท)</label>
    <input class="field" id="price" name="price" type="number" min="1" step="1" required value="<?= e($edit['price'] ?? '') ?>"></div>
  <div><label for="category">หมวด</label>
    <input class="field" id="category" name="category" list="cats" maxlength="50" value="<?= e($edit['category'] ?? '') ?>" placeholder="เช่น เครื่องดื่ม">
    <datalist id="cats"><?php foreach ($cats as $c): ?><option value="<?= e($c) ?>"><?php endforeach; ?></datalist></div>
  <div><label for="emoji">ไอคอน (ใช้เมื่อไม่มีรูป)</label>
    <input class="field" id="emoji" name="emoji" maxlength="8" value="<?= e($edit['emoji'] ?? '🍽️') ?>"></div>
  <div class="full"><label for="description">คำอธิบายสั้นๆ</label>
    <input class="field" id="description" name="description" maxlength="255" value="<?= e($edit['description'] ?? '') ?>"></div>
  <div><label for="image">รูปอาหาร (JPG/PNG/WEBP ไม่เกิน 2 MB)</label>
    <input class="field" id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"></div>
  <div><label>&nbsp;</label>
    <label style="font-weight:400"><input type="checkbox" name="is_available" <?= !$edit || $edit['is_available'] ? 'checked' : '' ?>> พร้อมขาย</label></div>
  <div class="full">
    <button class="btn" type="submit"><?= $edit ? 'บันทึกการแก้ไข' : 'เพิ่มเมนู' ?></button>
    <?php if ($edit): ?><a class="btn ghost" href="menu.php">ยกเลิก</a><?php endif; ?>
  </div>
</form>

<div class="wide">
<table class="tbl">
  <tr><th></th><th>เมนู</th><th>หมวด</th><th class="r">ราคา</th><th>สถานะ</th><th></th></tr>
  <?php while ($p = $products->fetch_assoc()): ?>
  <tr class="<?= $p['is_available'] ? '' : 'off' ?>">
    <td><div class="thumb t<?= $p['product_id'] % 6 ?>">
      <?php if ($p['image']): ?><img src="../uploads/<?= e($p['image']) ?>" alt=""><?php else: ?><span><?= e($p['emoji']) ?></span><?php endif; ?>
    </div></td>
    <td><b><?= e($p['name']) ?></b><br><small><?= e($p['description']) ?></small></td>
    <td><?= e($p['category']) ?></td>
    <td class="r"><?= number_format($p['price']) ?></td>
    <td><?= $p['is_available'] ? 'พร้อมขาย' : 'ซ่อนอยู่' ?></td>
    <td style="white-space:nowrap">
      <a class="btn sm ghost" href="menu.php?edit=<?= $p['product_id'] ?>">แก้ไข</a>
      <form method="post" style="display:inline">
        <input type="hidden" name="product_id" value="<?= $p['product_id'] ?>">
        <button class="btn sm ghost" name="act" value="toggle"><?= $p['is_available'] ? 'ซ่อน' : 'แสดง' ?></button>
        <button class="btn sm danger" name="act" value="delete" onclick="return confirm('ลบเมนู <?= e(addslashes($p['name'])) ?> ?')">ลบ</button>
      </form>
    </td>
  </tr>
  <?php endwhile; ?>
</table>
</div>
<?php admin_foot();
