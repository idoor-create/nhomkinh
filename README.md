# An Gia Glass

Website nhôm kính với hai cách chạy:

1. **PHP + MySQL (XAMPP)**: website đã được setup tại `C:\xampp\htdocs\nhomkinh`. Mở `http://localhost/nhomkinh/`. Admin: `http://localhost/nhomkinh/login.php` với email `admin@angiaglass.local`, mật khẩu `admin123`, rồi mở `http://localhost/nhomkinh/admin/`.
2. **Vercel demo**: deploy thư mục này lên Vercel, hệ thống dùng `index.html` (không có PHP/MySQL). Form là demo. `index.php` là phiên bản thật dùng database.

`assets/hero-home.png` được tạo riêng cho dự án bằng OpenAI Image Generation; các ảnh card đang dùng Unsplash và nên thay bằng ảnh công trình thực tế trước khi bàn giao.

## Bảo mật & SEO

- Mật khẩu dùng `password_hash`, session HttpOnly/SameSite, CSRF token, prepared statements và phân quyền admin.
- `.htaccess` chặn xem trực tiếp file cấu hình/database và tắt directory listing. Đây là hardening web cơ bản, không thể thay thế antivirus/firewall của máy chủ.
- `robots.txt`, `sitemap.php`, title/description/canonical/OG meta và slug sản phẩm đã sẵn sàng. Khi đưa lên domain thật, thay URL localhost trong `robots.txt` bằng domain của bạn.
