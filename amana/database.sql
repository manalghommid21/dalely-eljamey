CREATE DATABASE IF NOT EXISTS student_guide
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_guide;

CREATE TABLE IF NOT EXISTS amana_items (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  type        ENUM('lost','found') NOT NULL,
  item        VARCHAR(60)  NOT NULL,
  place       VARCHAR(60)  NOT NULL,
  description VARCHAR(300) NOT NULL DEFAULT '',
  contact     VARCHAR(60)  NOT NULL,
  photo       VARCHAR(100) NULL,           -- اسم ملف الصورة
  delete_hash VARCHAR(255) NOT NULL,       -- الرقم السري مشفرًا
  created_at  DATETIME NOT NULL,           -- يوم النشر
  expires_at  DATETIME NOT NULL,           -- بعد شهرين
  INDEX (expires_at)
) ENGINE=InnoDB;
