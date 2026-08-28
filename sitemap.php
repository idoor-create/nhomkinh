<?php require 'config.php'; header('Content-Type: application/xml; charset=UTF-8');
$base=(isset($_SERVER['HTTPS'])?'https':'http').'://'.($_SERVER['HTTP_HOST']??'localhost').'/nhomkinh/';
echo '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
foreach(['','products.php'] as $path) echo '<url><loc>'.htmlspecialchars($base.$path,ENT_XML1).'</loc><changefreq>weekly</changefreq><priority>0.9</priority></url>';
$r=$db->query('SELECT slug,created_at FROM products WHERE active=1');while($p=$r->fetch_assoc())echo '<url><loc>'.htmlspecialchars($base.'product.php?slug='.rawurlencode($p['slug']),ENT_XML1).'</loc><lastmod>'.substr($p['created_at'],0,10).'</lastmod><changefreq>monthly</changefreq><priority>0.8</priority></url>';
echo '</urlset>';
