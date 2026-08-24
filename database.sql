CREATE DATABASE IF NOT EXISTS nhomkinh_pro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nhomkinh_pro;

CREATE TABLE admins (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(60) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
INSERT INTO admins (username,password_hash) VALUES ('admin', '$2y$10$0t2Hnz/C/XbOLqzHrykkwOgW6zgjUJsuG3eq4KR1QEKrTTvFlWzW.');

CREATE TABLE products (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(150) NOT NULL, category VARCHAR(100) NOT NULL, summary TEXT NOT NULL, price_from VARCHAR(60) NOT NULL DEFAULT 'Liên hệ', image_url VARCHAR(500) NOT NULL, featured TINYINT(1) NOT NULL DEFAULT 1, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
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
