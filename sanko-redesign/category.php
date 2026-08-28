<?php
require __DIR__ . '/config/database.php';
$pageTitle = 'Danh mục sản phẩm | Sanko';
try { $categories = database()->query('SELECT * FROM categories ORDER BY name')->fetchAll(); } catch (Throwable $e) { $categories = []; }
require __DIR__ . '/includes/header.php';
?>
<section class="container"><h1>Danh mục sản phẩm</h1><div class="product-grid"><?php foreach ($categories as $category): ?><article class="card"><h2><?= htmlspecialchars($category['name']) ?></h2><p><?= htmlspecialchars($category['description'] ?? '') ?></p><a href="/category.php?slug=<?= urlencode($category['slug']) ?>">Xem sản phẩm</a></article><?php endforeach; ?></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
