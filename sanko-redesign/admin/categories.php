<?php require __DIR__ . '/../config/database.php'; $adminTitle = 'Quản lý danh mục'; require __DIR__ . '/includes/header.php'; $categories = database()->query('SELECT * FROM categories ORDER BY name')->fetchAll(); ?>
<h1>Quản lý danh mục</h1><table><tr><th>Tên</th><th>Slug</th><th>Mô tả</th></tr><?php foreach ($categories as $item): ?><tr><td><?= htmlspecialchars($item['name']) ?></td><td><?= htmlspecialchars($item['slug']) ?></td><td><?= htmlspecialchars($item['description'] ?? '') ?></td></tr><?php endforeach; ?></table>
<?php require __DIR__ . '/includes/footer.php'; ?>
