<?php
require __DIR__ . '/../db.php';
if (empty($_SESSION['admin'])) { header('Location: login.php'); exit; }

function admin_head($title, $active) {
    echo '<!DOCTYPE html><html lang="th"><head><meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>' . e($title) . ' - หลังร้าน</title>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@500;700&family=Sarabun:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../style.css"></head><body>
    <header class="top"><div class="wrap">
      <a class="brand" href="index.php">' . e(SHOP_NAME) . ' · หลังร้าน</a>
      <nav>
        <a class="' . ($active === 'orders' ? 'on' : '') . '" href="index.php">ออเดอร์</a>
        <a class="' . ($active === 'menu' ? 'on' : '') . '" href="menu.php">จัดการเมนู</a>
        <a href="../index.php">หน้าร้าน</a>
        <a href="logout.php">ออกจากระบบ</a>
      </nav></div></header>
    <main class="wrap adm">';
}
function admin_foot() { echo '</main></body></html>'; }
