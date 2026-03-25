-- =====================================================
-- SUNSHINE BOOKING SYSTEM — Database Schema
-- วิธีใช้: เปิด http://localhost/phpmyadmin
--   1. สร้างฐานข้อมูลชื่อ  restaurant_db
--   2. คลิก Import → เลือกไฟล์นี้ → Go
-- =====================================================

CREATE DATABASE IF NOT EXISTS restaurant_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE restaurant_db;

-- ─────────────────────────────────────────
-- 1. การจอง (bookings)
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS bookings (
  id          VARCHAR(20)  NOT NULL PRIMARY KEY,   -- BK001, BK002 …
  customer    VARCHAR(100) NOT NULL,
  phone       VARCHAR(20)  NOT NULL DEFAULT '-',
  book_date   DATE         NOT NULL,               -- วันที่จอง (YYYY-MM-DD)
  date_label  VARCHAR(80)  NOT NULL DEFAULT '',    -- ป้ายวันที่ภาษาไทย
  book_time   VARCHAR(10)  NOT NULL DEFAULT '18:00',
  persons     INT          NOT NULL DEFAULT 1,
  note        TEXT,
  seats       TEXT         NOT NULL,               -- JSON array เช่น ["CM20","CM21"]
  status      ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  mode        ENUM('free','paid') NOT NULL DEFAULT 'free',
  slip        LONGTEXT,                            -- base64 image
  created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_date (book_date),
  INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─────────────────────────────────────────
-- 2. สถานะปิดที่นั่งรายวัน (seat_closed)
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS seat_closed (
  book_date   DATE        NOT NULL,
  seat_id     VARCHAR(20) NOT NULL,
  is_closed   TINYINT(1)  NOT NULL DEFAULT 1,
  PRIMARY KEY (book_date, seat_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─────────────────────────────────────────
-- 3. ตั้งค่าร้าน (settings)  — 1 row เสมอ
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS settings (
  id           INT         NOT NULL PRIMARY KEY DEFAULT 1,
  shop_name    VARCHAR(100) NOT NULL DEFAULT 'SUNSHINE CONCERT',
  acct_name    VARCHAR(100) NOT NULL DEFAULT 'KNOCK OUT CONCERT CO.,LTD.',
  acct_number  VARCHAR(50)  NOT NULL DEFAULT '0-1234-56789-0',
  acct_bank    VARCHAR(50)  NOT NULL DEFAULT 'กสิกรไทย (KBANK)',
  booking_mode ENUM('free','paid') NOT NULL DEFAULT 'free',
  updated_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ค่าเริ่มต้น settings
INSERT IGNORE INTO settings (id) VALUES (1);

-- ─────────────────────────────────────────
-- 4. โปรโมชัน (promos)
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS promos (
  id        INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title     VARCHAR(150) NOT NULL DEFAULT '',
  subtitle  VARCHAR(200) NOT NULL DEFAULT '',
  color     VARCHAR(200) NOT NULL DEFAULT 'linear-gradient(135deg,#1a0533,#3a0966)',
  img       LONGTEXT,                             -- base64 image (optional)
  sort_order INT         NOT NULL DEFAULT 0,
  created_at TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- โปรโมชันตัวอย่าง
INSERT IGNORE INTO promos (id,title,subtitle,color,sort_order) VALUES
  (1,'SUNSHINE CONCERT','15 กันยายน 2568 · Thunder Dome','linear-gradient(135deg,#1a0533,#3a0966)',1),
  (2,'KNOCK OUT ZONE NEW!','โซนใหม่เปิดแล้ว · จำนวนจำกัด','linear-gradient(135deg,#1a0000,#4a0000)',2),
  (3,'EARLY BIRD','จองล่วงหน้า รับส่วนลดพิเศษ','linear-gradient(135deg,#001a0a,#004a20)',3);
