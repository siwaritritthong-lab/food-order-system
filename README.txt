ระบบสั่งอาหารออนไลน์ (PHP + MySQL)
================================

วิธีติดตั้ง (XAMPP)
1) เปิด XAMPP Control Panel กด Start ที่ Apache และ MySQL
2) แตกไฟล์ zip แล้วนำโฟลเดอร์ food_app ไปวางที่ C:\xampp\htdocs\
3) เปิด http://localhost/phpmyadmin > แท็บ Import > เลือกไฟล์ schema.sql > Go
   (ได้ฐานข้อมูล food_db พร้อมตาราง customer_tbl, product_tbl, order_tbl และเมนูตัวอย่าง)
   * ถ้าสร้าง food_db ไว้แล้ว ก็ Import ได้เลย ไฟล์นี้จะสร้างตารางใหม่ในนั้น
4) เปิดใช้งาน
     หน้าร้าน  : http://localhost/food_app/
     หลังร้าน  : http://localhost/food_app/admin/   (รหัสผ่านเริ่มต้น: admin1234)

การตั้งค่า (ไฟล์ db.php)
- ชื่อร้าน / สโลแกน / รหัสผ่านหลังร้าน / ข้อมูลเชื่อมต่อ MySQL แก้ได้ที่ด้านบนของไฟล์
- ถ้า MySQL ตั้งรหัสผ่านไว้ ให้ใส่ใน DB_PASS

ไฟล์ในโปรเจกต์
  index.php        หน้าสั่งอาหาร (เมนู + ตะกร้า + ข้อมูลจัดส่ง)
  order.php        บันทึกออเดอร์ลงฐานข้อมูล
  success.php      ใบสรุปออเดอร์
  admin/index.php  ดูออเดอร์ / เปลี่ยนสถานะ / ยอดขายวันนี้
  admin/menu.php   เพิ่ม แก้ไข ซ่อน ลบเมนู และอัปโหลดรูป
  db.php           ตั้งค่าระบบ + เชื่อมต่อฐานข้อมูล
  style.css, app.js, uploads/ (เก็บรูปอาหาร)

หมายเหตุ: หน้าเว็บโหลดฟอนต์จาก Google Fonts ถ้าไม่มีอินเทอร์เน็ตจะใช้ฟอนต์สำรองแทน ระบบยังทำงานปกติ
