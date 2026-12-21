-- ===== ระบบสั่งอาหาร: สร้างฐานข้อมูล food_db =====
-- วิธีใช้: phpMyAdmin > แท็บ Import > เลือกไฟล์นี้ > Go
-- คำเตือน: ไฟล์นี้จะลบตาราง 3 ตารางเดิมใน food_db แล้วสร้างใหม่

CREATE DATABASE IF NOT EXISTS food_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE food_db;

DROP TABLE IF EXISTS order_tbl;
DROP TABLE IF EXISTS customer_tbl;
DROP TABLE IF EXISTS product_tbl;

CREATE TABLE customer_tbl (
  customer_id INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100) NOT NULL,
  phone       VARCHAR(20)  NOT NULL,
  address     TEXT         NOT NULL,
  note        VARCHAR(255) NULL
);

CREATE TABLE product_tbl (
  product_id   INT AUTO_INCREMENT PRIMARY KEY,
  name         VARCHAR(100)  NOT NULL,
  description  VARCHAR(255)  NULL,
  category     VARCHAR(50)   NOT NULL DEFAULT 'อาหารจานเดียว',
  price        DECIMAL(10,2) NOT NULL,
  emoji        VARCHAR(10)   NOT NULL DEFAULT '🍽️',
  image        VARCHAR(100)  NULL,
  is_available TINYINT(1)    NOT NULL DEFAULT 1
);

-- 1 แถว = 1 เมนูในออเดอร์ (ออเดอร์เดียวกันจะมี customer_id เดียวกัน)
CREATE TABLE order_tbl (
  order_id    INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  product_id  INT NOT NULL,
  quantity    INT NOT NULL,
  total       DECIMAL(10,2) NOT NULL,
  status      VARCHAR(20) NOT NULL DEFAULT 'รอทำ',
  order_date  DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES customer_tbl(customer_id),
  FOREIGN KEY (product_id)  REFERENCES product_tbl(product_id)
);

INSERT INTO product_tbl (name, description, category, price, emoji) VALUES
('ผัดกะเพราหมูสับไข่ดาว', 'กะเพราหอมๆ เผ็ดจัดจ้าน ราดข้าวสวยร้อนๆ', 'อาหารจานเดียว', 60, '🍳'),
('ข้าวผัดกุ้ง',            'กุ้งตัวโต ผัดไฟแรง หอมกระทะ',            'อาหารจานเดียว', 70, '🍤'),
('ข้าวมันไก่',             'ไก่นุ่ม ข้าวมันหอม น้ำจิ้มสูตรเด็ด',       'อาหารจานเดียว', 50, '🍗'),
('ผัดไทยกุ้งสด',           'เส้นจันท์เหนียวนุ่ม ใส่ถั่วงอกกุยช่าย',     'อาหารจานเดียว', 80, '🍜'),
('ต้มยำกุ้งน้ำข้น',        'เปรี้ยวเผ็ดหอมสมุนไพร กุ้งแม่น้ำตัวใหญ่',   'ต้ม ยำ ตำ', 150, '🍲'),
('ส้มตำไทย',               'รสจัด ใส่ถั่วลิสง กุ้งแห้ง',               'ต้ม ยำ ตำ', 45, '🥗'),
('ยำวุ้นเส้นหมูสับ',       'แซ่บ เปรี้ยว หวาน เผ็ดครบรส',              'ต้ม ยำ ตำ', 70, '🥣'),
('ชาไทยเย็น',              'หอมมัน หวานกำลังดี',                        'เครื่องดื่ม', 35, '🧋'),
('น้ำมะพร้าวปั่น',         'มะพร้าวน้ำหอม ปั่นเย็นชื่นใจ',             'เครื่องดื่ม', 40, '🥥'),
('น้ำเปล่า',               'ขวดใหญ่ 600 มล.',                           'เครื่องดื่ม', 10, '💧');
