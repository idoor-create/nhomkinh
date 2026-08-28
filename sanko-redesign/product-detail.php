<?php
require __DIR__ . '/config/database.php';
$slug = $_GET['slug'] ?? '';
$statement = database()->prepare('SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.slug=?'); $statement->execute([$slug]); $product = $statement->fetch();
if (!$product) { http_response_code(404); exit('Không tìm thấy sản phẩm.'); }
database()->prepare('UPDATE products SET views = views + 1 WHERE id=?')->execute([$product['id']]);
$pageTitle = $product['meta_title'] ?: $product['name'] . ' | Sanko'; $pageDescription = $product['meta_description'] ?: $product['summary']; require __DIR__ . '/includes/header.php';
?>
<article class="container product-detail"><img src="<?= htmlspecialchars($product['image'] ?: '/assets/images/placeholder.svg') ?>" alt="<?= htmlspecialchars($product['name']) ?>"><div><p><?= htmlspecialchars($product['category_name'] ?? '') ?></p><h1><?= htmlspecialchars($product['name']) ?></h1><p class="price"><?= number_format((float)$product['price'], 0, ',', '.') ?> đ</p><p><?= nl2br(htmlspecialchars($product['summary'])) ?></p></div><section><?= $product['content'] ?></section></article>
<?php require __DIR__ . '/includes/footer.php'; ?>
