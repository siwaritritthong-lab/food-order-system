<?php
require __DIR__ . '/_auth.php';

// เปลี่ยนสถานะ (ทุกเมนูในออเดอร์เดียวกัน)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cid = (int)($_POST['customer_id'] ?? 0);
    $s = $_POST['status'] ?? '';
    if ($cid && in_array($s, STATUSES, true)) {
        $st = $conn->prepare("UPDATE order_tbl SET status = ? WHERE customer_id = ?");
        $st->bind_param("si", $s, $cid);
        $st->execute();
    }
    $back = $_POST['filter'] ?? '';
    header('Location: index.php' . ($back !== '' ? '?s=' . urlencode($back) : ''));
    exit;
}

$sql = "SELECT o.customer_id, o.quantity, o.total, o.status, o.order_date,
               c.name AS cname, c.phone, c.address, c.note, p.name AS pname
        FROM order_tbl o
        JOIN customer_tbl c ON o.customer_id = c.customer_id
        JOIN product_tbl  p ON o.product_id  = p.product_id
        ORDER BY o.customer_id DESC, o.order_id LIMIT 400";
$orders = [];
$rs = $conn->query($sql);
while ($r = $rs->fetch_assoc()) {
    $id = $r['customer_id'];
    if (!isset($orders[$id])) {
        $orders[$id] = ['id' => $id, 'name' => $r['cname'], 'phone' => $r['phone'], 'address' => $r['address'],
                        'note' => $r['note'], 'status' => $r['status'], 'date' => $r['order_date'],
                        'sum' => 0, 'items' => []];
    }
    $orders[$id]['sum'] += $r['total'];
    $orders[$id]['items'][] = $r['pname'] . ' × ' . $r['quantity'];
}

$counts = array_fill_keys(STATUSES, 0);
$todayN = 0; $todaySum = 0;
foreach ($orders as $o) {
    $counts[$o['status']] = ($counts[$o['status']] ?? 0) + 1;
    if (substr($o['date'], 0, 10) === date('Y-m-d') && $o['status'] !== 'ยกเลิก') {
        $todayN++; $todaySum += $o['sum'];
    }
}
$filter = $_GET['s'] ?? '';
if ($filter !== '' && !in_array($filter, STATUSES, true)) $filter = '';

admin_head('ออเดอร์', 'orders');
?>
<h1>ออเดอร์</h1>
<div class="stats">
  <div class="stat"><span>ออเดอร์วันนี้</span><b><?= $todayN ?></b></div>
  <div class="stat"><span>ยอดขายวันนี้</span><b><?= baht($todaySum) ?></b></div>
  <div class="stat"><span>รอทำอยู่</span><b><?= $counts['รอทำ'] ?></b></div>
</div>

<div class="tabs">
  <a class="<?= $filter === '' ? 'on' : '' ?>" href="index.php">ทั้งหมด (<?= count($orders) ?>)</a>
  <?php foreach (STATUSES as $s): ?>
    <a class="<?= $filter === $s ? 'on' : '' ?>" href="index.php?s=<?= urlencode($s) ?>"><?= e($s) ?> (<?= $counts[$s] ?>)</a>
  <?php endforeach; ?>
</div>

<?php $shown = 0; foreach ($orders as $o):
    if ($filter !== '' && $o['status'] !== $filter) continue; $shown++; ?>
  <div class="ord s<?= array_search($o['status'], STATUSES) ?>">
    <div>
      <h3><?= order_no($o['id']) ?> · <?= e($o['name']) ?></h3>
      <div class="meta"><?= e($o['phone']) ?> · <?= date('d/m/Y H:i', strtotime($o['date'])) ?></div>
      <div class="meta">ส่งที่: <?= e($o['address']) ?></div>
      <?php if ($o['note']): ?><div class="meta">หมายเหตุ: <b><?= e($o['note']) ?></b></div><?php endif; ?>
      <ul><?php foreach ($o['items'] as $it): ?><li><?= e($it) ?></li><?php endforeach; ?></ul>
    </div>
    <div class="side">
      <div class="t"><?= baht($o['sum']) ?></div>
      <form method="post">
        <input type="hidden" name="customer_id" value="<?= $o['id'] ?>">
        <input type="hidden" name="filter" value="<?= e($filter) ?>">
        <select name="status" aria-label="สถานะออเดอร์ <?= order_no($o['id']) ?>">
          <?php foreach (STATUSES as $s): ?>
            <option <?= $s === $o['status'] ? 'selected' : '' ?>><?= e($s) ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn sm" type="submit">บันทึก</button>
      </form>
    </div>
  </div>
<?php endforeach; ?>
<?php if (!$shown): ?><p>ไม่มีออเดอร์ในหมวดนี้</p><?php endif; ?>

<script>
// รีเฟรชทุก 30 วินาที (ไม่รีเฟรชถ้ากำลังเลือกสถานะอยู่)
setInterval(function () {
  if (document.activeElement && document.activeElement.tagName === 'SELECT') return;
  location.reload();
}, 30000);
</script>
<?php admin_foot();
