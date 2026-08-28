# Đưa bản demo lên Vercel

`index.html` là bản demo tĩnh dành cho Vercel. Nó không có đăng nhập, quản trị, giỏ hàng, email hay MySQL vì Vercel không chạy trực tiếp PHP/MySQL/XAMPP.

## Triển khai

1. Đăng nhập GitHub và Vercel bằng tài khoản có quyền với repository `idoor-create/nhomkinh`.
2. Trong Vercel chọn **Add New → Project → Import Git Repository**.
3. Chọn repository, giữ **Framework Preset: Other** và không nhập Build Command.
4. Nhấn **Deploy**. Vercel sẽ nhận `vercel.json` và xuất bản `index.html`.

## Bản bán hàng hoàn chỉnh

Bản PHP/XAMPP cần máy chủ có PHP 8.2+, MySQL 8+, HTTPS và SMTP, ví dụ shared hosting/cPanel hoặc VPS. Có thể giữ giao diện trên Vercel và chuyển đăng nhập, dữ liệu, đơn hàng, email và tải ảnh sang backend/API riêng.
