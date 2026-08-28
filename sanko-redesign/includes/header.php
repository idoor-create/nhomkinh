<?php require_once __DIR__ . '/seo_helper.php'; ?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <?= seo_tags($pageTitle ?? 'Sanko', $pageDescription ?? 'Sản phẩm Sanko chính hãng') ?>
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="site-header"><a class="logo" href="/">SANKO</a><nav><a href="/">Trang chủ</a><a href="/category.php">Sản phẩm</a><a href="/admin/login.php">Quản trị</a></nav></header>
<main>
