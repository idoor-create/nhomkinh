<?php
require __DIR__ . '/config/database.php';
$pageTitle = 'Sanko | Sản phẩm chất lượng';
$pageDescription = 'Khám phá danh mục sản phẩm Sanko.';
try { $featured = database()->query('SELECT * FROM products WHERE is_featured = 1 ORDER BY created_at DESC LIMIT 6')->fetchAll(); } catch (Throwable $e) { $featured = []; }
require __DIR__ . '/includes/header.php';
?>
<section class="hero"><p>THƯƠNG HIỆU SANKO</p><h1>Thiết kế cho cuộc sống tốt hơn</h1><a class="button" href="/category.php">Khám phá sản phẩm</a></section>
<section class="container"><h2>Sản phẩm nổi bật</h2><div class="product-grid"><?php foreach ($featured as $product): ?><article class="card"><img src="<?= htmlspecialchars($product['image'] ?: '/assets/images/placeholder.svg') ?>" alt="<?= htmlspecialchars($product['name']) ?>"><h3><?= htmlspecialchars($product['name']) ?></h3><a href="/product-detail.php?slug=<?= urlencode($product['slug']) ?>">Xem chi tiết</a></article><?php endforeach; ?><?php if (!$featured): ?><p>Chưa có sản phẩm nổi bật. Hãy import file <code>sanko_db.sql</code>.</p><?php endif; ?></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
