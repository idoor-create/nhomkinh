USE nhomkinh_pro;
ALTER TABLE products ADD COLUMN IF NOT EXISTS discount_percent TINYINT UNSIGNED NOT NULL DEFAULT 0 AFTER price;
ALTER TABLE products ADD COLUMN IF NOT EXISTS seo_focus_keyword VARCHAR(160) NULL AFTER seo_description;
ALTER TABLE products ADD COLUMN IF NOT EXISTS seo_status ENUM('draft','ready','review') NOT NULL DEFAULT 'draft' AFTER seo_focus_keyword;
ALTER TABLE users ADD COLUMN IF NOT EXISTS last_login_at DATETIME NULL AFTER created_at;
UPDATE products SET discount_percent=10 WHERE slug IN ('lan-can-kinh-am-san','phong-tam-kinh-vuong-90x90','cua-nhom-xingfa-mo-quay-2-canh');
