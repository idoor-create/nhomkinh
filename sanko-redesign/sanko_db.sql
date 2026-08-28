CREATE DATABASE IF NOT EXISTS `sanko_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sanko_db`;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY, `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL, `fullname` VARCHAR(100), `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY, `name` VARCHAR(150) NOT NULL, `slug` VARCHAR(150) NOT NULL UNIQUE,
  `description` TEXT, `image` VARCHAR(255), `meta_title` VARCHAR(255), `meta_description` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY, `category_id` INT, `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE, `sku` VARCHAR(50), `summary` TEXT, `content` LONGTEXT,
  `price` DECIMAL(12,2) DEFAULT 0, `image` VARCHAR(255), `is_featured` TINYINT(1) DEFAULT 0,
  `views` INT DEFAULT 0, `meta_title` VARCHAR(255), `meta_description` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP, `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
);
INSERT IGNORE INTO `categories` (`id`,`name`,`slug`,`description`) VALUES (1,'Sản phẩm nổi bật','san-pham-noi-bat','Các sản phẩm được Sanko tuyển chọn.');
INSERT IGNORE INTO `products` (`category_id`,`name`,`slug`,`sku`,`summary`,`price`,`is_featured`) VALUES (1,'Sản phẩm mẫu Sanko','san-pham-mau-sanko','SK-001','Sản phẩm mẫu để khởi tạo catalogue.',250000,1);
-- Tạo mật khẩu BCrypt trước khi thêm tài khoản quản trị, ví dụ trong PHP:
-- password_hash('admin_password_change_me', PASSWORD_DEFAULT)
