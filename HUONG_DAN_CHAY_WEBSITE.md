# Hướng dẫn chạy website An Gia Glass bằng XAMPP

Tài liệu này tóm tắt cách tạo source, kết nối PHP/MySQL và chạy website local.

## 1. Cấu trúc thư mục

Source được lưu tại:

```text
D:\nhomkinh\nhomkinh
```

Các file quan trọng:

```text
index.php             Trang chủ
categories.php        Catalog: danh mục, tìm kiếm, lọc giá
products.php          Danh sách sản phẩm
product.php           Chi tiết sản phẩm
cart.php              Giỏ hàng
checkout.php          Checkout (bắt buộc đăng nhập)
login.php             Đăng nhập
register.php          Đăng ký
orders.php            Lịch sử mua hàng
admin\index.php       Trang quản trị
config.php            Kết nối MySQL
database.sql          Schema + dữ liệu mẫu ban đầu
seed_products.sql     Bổ sung catalog sản phẩm mẫu
assets\              CSS, JavaScript và hình ảnh
```

## 2. Chép source vào XAMPP

1. Cài XAMPP tại `C:\xampp`.
2. Mở XAMPP Control Panel, bật **Apache** và **MySQL**.
3. Chép toàn bộ source vào:

```text
C:\xampp\htdocs\nhomkinh
```

Website sẽ có URL:

```text
http://localhost/nhomkinh/
```

## 3. Tạo database MySQL

Mở phpMyAdmin tại `http://localhost/phpmyadmin`.

1. Chọn tab **Import**.
2. Chọn file `C:\xampp\htdocs\nhomkinh\database.sql`.
3. Nhấn **Import**.
4. Import tiếp `seed_products.sql` để thêm catalog sản phẩm.

Database được tạo là `nhomkinh_pro`.

## 4. Cấu hình kết nối PHP/MySQL

Mở file `config.php`:

```php
$db = new mysqli('127.0.0.1', 'root', '', 'nhomkinh_pro');
```

Ý nghĩa:

- `127.0.0.1`: MySQL chạy trên máy local.
- `root`: tài khoản MySQL mặc định của XAMPP.
- Chuỗi rỗng: không có password mặc định.
- `nhomkinh_pro`: database website.

Nếu MySQL của bạn có mật khẩu, thay chuỗi rỗng bằng mật khẩu đó. Không đưa file `config.php` lên GitHub công khai nếu có mật khẩu thật.

## 5. Kiểm tra các trang chính

| Chức năng | URL local |
| --- | --- |
| Trang chủ | `http://localhost/nhomkinh/` |
| Danh mục / tìm kiếm / lọc giá | `http://localhost/nhomkinh/categories.php` |
| Giỏ hàng | `http://localhost/nhomkinh/cart.php` |
| Đăng nhập | `http://localhost/nhomkinh/login.php` |
| Lịch sử đơn | `http://localhost/nhomkinh/orders.php` |
| Quản trị | `http://localhost/nhomkinh/admin/` |

Tài khoản admin mẫu:

```text
Email: admin@angiaglass.local
Mật khẩu: admin123
```

Đổi mật khẩu sau lần đăng nhập đầu tiên tại `http://localhost/nhomkinh/admin/password.php`.

## 6. Luồng bán hàng

1. Khách vào catalog, tìm kiếm hoặc lọc sản phẩm.
2. Mở trang chi tiết, chọn số lượng và thêm vào giỏ.
3. Cập nhật số lượng tại giỏ hàng.
4. Checkout yêu cầu khách đăng nhập.
5. Khi tạo đơn, website kiểm tra tồn kho, lưu đơn vào MySQL và trừ tồn kho trong transaction.
6. Khách xem lại đơn tại trang lịch sử mua hàng.
7. Admin theo dõi/trạng thái đơn tại trang quản trị.

## 7. Email và thanh toán thực tế

Website đã có luồng gọi gửi email xác nhận đơn. Để gửi tới Gmail thật, XAMPP cần SMTP; mặc định `localhost:25` không gửi được ra Internet.

Để cấu hình, cần email doanh nghiệp hoặc Gmail App Password:

- SMTP host, ví dụ `smtp.gmail.com`
- Port `587`
- TLS
- Email gửi
- App Password

Không gửi App Password qua chat hoặc commit nó vào Git. Lưu bí mật trong file `.env` không public hoặc cấu hình server production.

Thanh toán VNPay/MoMo/ZaloPay cần tài khoản merchant và khóa API riêng. Chỉ tích hợp khi có thông tin merchant chính thức.

## 8. Khi cập nhật source

Sau khi sửa source ở `D:\nhomkinh\nhomkinh`, chép lại các file thay đổi sang:

```text
C:\xampp\htdocs\nhomkinh
```

Sau đó dùng `Ctrl + F5` trong trình duyệt để bỏ cache CSS/JavaScript.

## 9. Checklist trước khi đưa lên hosting

- Đổi mật khẩu admin mẫu.
- Đổi thông tin hotline, địa chỉ, email, tài khoản ngân hàng.
- Thay ảnh/giá/mô tả mẫu bằng dữ liệu doanh nghiệp thật.
- Cấu hình HTTPS, SMTP và backup MySQL.
- Không dùng tài khoản MySQL `root` trên hosting.
- Thiết lập gateway thanh toán theo thông tin merchant.
