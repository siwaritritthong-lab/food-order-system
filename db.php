<?php
// ============ ตั้งค่าระบบ (แก้ได้ตรงนี้) ============
const DB_HOST = 'localhost';
const DB_USER = 'root';          // XAMPP ค่าเริ่มต้น
const DB_PASS = '';              // XAMPP ค่าเริ่มต้น = ไม่มีรหัสผ่าน
const DB_NAME = 'food_db';

const SHOP_NAME      = 'ครัวบ้านเรา';
const SHOP_TAGLINE   = 'ทำสดทุกจาน สั่งง่าย ส่งไว';
const ADMIN_PASSWORD = 'admin1234';   // รหัสเข้าหลังร้าน (แนะนำให้เปลี่ยน)
// =====================================================

date_default_timezone_set('Asia/Bangkok');
session_start();

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $ex) {
    http_response_code(500);
    exit('<!DOCTYPE html><meta charset="UTF-8"><body style="font-family:sans-serif;padding:2rem">
    <h2>เชื่อมต่อฐานข้อมูลไม่ได้</h2>
    <p>ตรวจสอบว่า MySQL ใน XAMPP เปิดอยู่ และมีฐานข้อมูลชื่อ <b>' . DB_NAME . '</b> (Import ไฟล์ schema.sql แล้วหรือยัง)</p></body>');
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function baht($n) { return number_format((float)$n, 0) . ' บาท'; }
function order_no($id) { return '#' . str_pad((string)$id, 4, '0', STR_PAD_LEFT); }
const STATUSES = ['รอทำ', 'ทำอยู่', 'เสร็จแล้ว', 'ยกเลิก'];
