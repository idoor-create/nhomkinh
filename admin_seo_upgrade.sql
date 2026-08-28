USE nhomkinh_pro;
ALTER TABLE products ADD COLUMN IF NOT EXISTS seo_canonical VARCHAR(255) NULL AFTER seo_focus_keyword;
ALTER TABLE products ADD COLUMN IF NOT EXISTS seo_robots VARCHAR(80) NOT NULL DEFAULT 'index,follow' AFTER seo_canonical;
ALTER TABLE products ADD COLUMN IF NOT EXISTS seo_schema VARCHAR(40) NOT NULL DEFAULT 'Product' AFTER seo_robots;
ALTER TABLE products ADD COLUMN IF NOT EXISTS seo_updated_at DATETIME NULL AFTER seo_status;
