<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }

function fail($msg) {
    $_SESSION['flash_error'] = $msg;
    header('Location: index.php');
    exit;
}

$name    = trim($_POST['name'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$note    = trim($_POST['note'] ?? '');

if ($name === '' || $address === '')            fail('กรอกชื่อและที่อยู่จัดส่งให้ครบ');
if (!preg_match('/^[0-9]{9,10}$/', $phone))      fail('เบอร์โทรต้องเป็นตัวเลข 9-10 หลัก');

$items = [];
foreach (($_POST['qty'] ?? []) as $pid => $q) {
    $pid = (int)$pid; $q = min(99, (int)$q);
    if ($pid > 0 && $q > 0) $items[$pid] = $q;
}
if (!$items) fail('ยังไม่ได้เลือกเมนู');

$conn->begin_transaction();
try {
    // 1) ลูกค้า
    $st = $conn->prepare("INSERT INTO customer_tbl (name, phone, address, note) VALUES (?,?,?,?)");
    $st->bind_param("ssss", $name, $phone, $address, $note);
    $st->execute();
    $customer_id = $conn->insert_id;

    // 2) รายการอาหาร (ราคาอ่านจากฐานข้อมูลเสมอ)
    $find = $conn->prepare("SELECT name, price FROM product_tbl WHERE product_id = ? AND is_available = 1");
    $ins  = $conn->prepare("INSERT INTO order_tbl (customer_id, product_id, quantity, total) VALUES (?,?,?,?)");
    $lines = []; $sum = 0;
    foreach ($items as $pid => $q) {
        $find->bind_param("i", $pid);
        $find->execute();
        $p = $find->get_result()->fetch_assoc();
        if (!$p) throw new RuntimeException('มีเมนูที่เพิ่งหมด กรุณาเลือกใหม่');
        $total = $p['price'] * $q;
        $ins->bind_param("iiid", $customer_id, $pid, $q, $total);
        $ins->execute();
        $lines[] = ['name' => $p['name'], 'qty' => $q, 'total' => $total];
        $sum += $total;
    }
    $conn->commit();
} catch (RuntimeException $ex) {
    $conn->rollback();
    fail($ex->getMessage());
} catch (Throwable $ex) {
    $conn->rollback();
    fail('บันทึกออเดอร์ไม่สำเร็จ กรุณาลองใหม่อีกครั้ง');
}

$_SESSION['receipt'] = [
    'id' => $customer_id, 'name' => $name, 'phone' => $phone,
    'address' => $address, 'note' => $note, 'lines' => $lines, 'sum' => $sum,
];
header('Location: success.php');   // กันการกด refresh แล้วสั่งซ้ำ
exit;
