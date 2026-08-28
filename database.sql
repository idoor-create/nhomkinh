CREATE DATABASE IF NOT EXISTS nhomkinh_pro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nhomkinh_pro;

CREATE TABLE admins (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(60) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
INSERT INTO admins (username,password_hash) VALUES ('admin', '$2y$10$0t2Hnz/C/XbOLqzHrykkwOgW6zgjUJsuG3eq4KR1QEKrTTvFlWzW.');

CREATE TABLE products (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(150) NOT NULL, category VARCHAR(100) NOT NULL, summary TEXT NOT NULL, price_from VARCHAR(60) NOT NULL DEFAULT 'Liên hệ', image_url VARCHAR(500) NOT NULL, featured TINYINT(1) NOT NULL DEFAULT 1, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
ALTER TABLE products ADD COLUMN slug VARCHAR(180) NULL UNIQUE AFTER id, ADD COLUMN price DECIMAL(12,0) NOT NULL DEFAULT 0 AFTER price_from, ADD COLUMN discount_percent TINYINT UNSIGNED NOT NULL DEFAULT 0 AFTER price, ADD COLUMN stock INT NOT NULL DEFAULT 20 AFTER discount_percent, ADD COLUMN seo_title VARCHAR(180) NULL, ADD COLUMN seo_description VARCHAR(255) NULL, ADD COLUMN seo_focus_keyword VARCHAR(160) NULL, ADD COLUMN seo_status ENUM('draft','ready','review') NOT NULL DEFAULT 'draft', ADD COLUMN active TINYINT(1) NOT NULL DEFAULT 1;
INSERT INTO products (name,category,summary,price_from,image_url) VALUES
('Cửa nhôm Xingfa Luxury','Cửa nhôm','Khung nhôm hệ cao cấp, kính cường lực an toàn, cách âm và cách nhiệt hiệu quả.','Từ 1.890.000đ/m²','https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1000&q=85'),
('Vách kính văn phòng','Kính cường lực','Tạo không gian mở, đón sáng tự nhiên với đường nét tinh giản, sang trọng.','Từ 850.000đ/m²','https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1000&q=85'),
('Cabin phòng tắm kính','Phòng tắm kính','Kính cường lực 10mm kết hợp phụ kiện inox 304 bền đẹp.','Từ 3.600.000đ/bộ','https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=1000&q=85'),
('Lan can kính hiện đại','Lan can kính','Giải pháp an toàn, thanh thoát và bền vững cho nhà phố, biệt thự.','Từ 1.250.000đ/md','https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1000&q=85');

CREATE TABLE projects (id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(160) NOT NULL, location VARCHAR(120) NOT NULL, image_url VARCHAR(500) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
INSERT INTO projects (title,location,image_url) VALUES
('Biệt thự kính khung nhôm hệ 65','Thủ Đức, TP.HCM','https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1200&q=85'),
('Không gian showroom mở','Quận 2, TP.HCM','https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1200&q=85'),
('Căn hộ nghỉ dưỡng ven biển','Vũng Tàu','https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=1200&q=85');

CREATE TABLE quotations (id INT AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(120) NOT NULL, phone VARCHAR(30) NOT NULL, email VARCHAR(160), service VARCHAR(120), message TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);

CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(120) NOT NULL, email VARCHAR(160) NOT NULL UNIQUE, phone VARCHAR(30) NULL, password_hash VARCHAR(255) NOT NULL, role ENUM('customer','admin') NOT NULL DEFAULT 'customer', active TINYINT(1) NOT NULL DEFAULT 1, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, last_login_at DATETIME NULL);
INSERT INTO users(full_name,email,password_hash,role) VALUES('Quản trị An Gia','admin@angiaglass.local','$2y$10$0t2Hnz/C/XbOLqzHrykkwOgW6zgjUJsuG3eq4KR1QEKrTTvFlWzW.','admin');
CREATE TABLE orders (id INT AUTO_INCREMENT PRIMARY KEY, order_code VARCHAR(24) NOT NULL UNIQUE, user_id INT NULL, customer_name VARCHAR(120) NOT NULL, email VARCHAR(160) NULL, phone VARCHAR(30) NOT NULL, address TEXT NOT NULL, note TEXT NULL, payment_method ENUM('cod','bank') NOT NULL DEFAULT 'cod', payment_status ENUM('pending','paid') NOT NULL DEFAULT 'pending', status ENUM('new','confirmed','processing','completed','cancelled') NOT NULL DEFAULT 'new', total DECIMAL(12,0) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, CONSTRAINT fk_order_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL);
CREATE TABLE order_items (id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, product_name VARCHAR(180) NOT NULL, unit_price DECIMAL(12,0) NOT NULL, quantity INT NOT NULL, CONSTRAINT fk_item_order FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE);
UPDATE products SET slug=CASE id WHEN 1 THEN 'cua-nhom-xingfa-luxury' WHEN 2 THEN 'vach-kinh-van-phong' WHEN 3 THEN 'cabin-phong-tam-kinh' WHEN 4 THEN 'lan-can-kinh-hien-dai' END, price=CASE id WHEN 1 THEN 1890000 WHEN 2 THEN 850000 WHEN 3 THEN 3600000 WHEN 4 THEN 1250000 END;
