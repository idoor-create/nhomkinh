# Sanko Redesign

Website catalogue PHP thuần, sử dụng MySQL/PDO và khu vực quản trị.

## Cài đặt

1. Tạo cơ sở dữ liệu bằng cách import `sanko_db.sql`.
2. Cập nhật thông số MySQL trong `config/database.php`.
3. Tạo admin với mật khẩu BCrypt (không lưu mật khẩu thô), ví dụ:
   `INSERT INTO users (username,password,fullname) VALUES ('admin', '<gia-tri-password_hash>', 'Sanko Administrator');`
4. Trỏ web root vào thư mục này và bật `mod_rewrite` nếu dùng Apache.

## Cấu trúc

- `admin/`: màn hình quản trị và đăng nhập.
- `assets/`: CSS, JavaScript và ảnh giao diện.
- `includes/`: layout và helper SEO.
- `uploads/`: ảnh do quản trị viên tải lên.
