<?php require __DIR__ . '/../config/database.php'; $adminTitle = 'Dashboard | Sanko'; require __DIR__ . '/includes/header.php'; $counts = ['products' => 0, 'categories' => 0]; foreach (array_keys($counts) as $table) { $counts[$table] = (int) database()->query("SELECT COUNT(*) FROM {$table}")->fetchColumn(); } ?>
<h1>Dashboard</h1><div class="stats"><div><strong><?= $counts['products'] ?></strong> Sản phẩm</div><div><strong><?= $counts['categories'] ?></strong> Danh mục</div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
