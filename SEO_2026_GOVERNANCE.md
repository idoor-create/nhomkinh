# SEO 2026 Governance — An Gia Glass

## Source inventory

| Source ID | Source | Scope | Reliability | Public use |
| --- | --- | --- | --- | --- |
| SRC-001 | `database.sql`, `seed_products.sql` | Tên, giá mẫu, mô tả mẫu | Internal draft | Review required |
| SRC-002 | Ảnh Unsplash / ảnh AI | Minh họa giao diện | Illustrative | Không dùng làm bằng chứng dự án |

## URL matrix

| URL | Intent | Required data | Publish state |
| --- | --- | --- | --- |
| `/categories.php` | Tìm/chọn sản phẩm | Product Master | Ready (catalog draft) |
| `/product.php?slug=` | Xem & mua một sản phẩm | Giá, tồn, mô tả, ảnh có quyền | Review |
| `/projects.php` | Chứng minh năng lực | Biên bản nghiệm thu + ảnh có quyền | Hold |
| `/process.php` | Hiểu quy trình | Quy trình nội bộ đã duyệt | Review |
| `/contact.php` | Liên hệ/báo giá | Hotline, địa chỉ, chính sách thật | Review |

## Quy tắc xuất bản

- Giá, tồn kho và giảm giá là dữ liệu biến động: review tối thiểu hàng tháng.
- Không công khai thông số kỹ thuật, bảo hành, thương hiệu hoặc địa điểm dự án nếu chưa có nguồn tài liệu chính thức.
- Mỗi sản phẩm có `SEO title`, `SEO description`, `Focus keyword`, `SEO status` tại `admin/products.php`.
- Chỉ chuyển `SEO status` sang `Ready` sau khi ảnh, giá, mô tả và quyền sử dụng đã được kiểm tra.

## Gaps cần bổ sung trước khi SEO public

1. Hồ sơ pháp lý/tên doanh nghiệp, địa chỉ, hotline xác thực.
2. Chính sách giá, bảo hành, giao hàng/thi công.
3. Ảnh công trình có quyền sử dụng và tài liệu nghiệm thu.
4. Catalogue/kỹ thuật chính thức cho từng hệ nhôm/kính.
