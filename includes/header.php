<?php
/**
 * Bagian <head> dan pembuka layout halaman internal.
 * Set $pageTitle sebelum include (opsional), contoh: $pageTitle = 'Dashboard';
 * Path CSS/JS dihitung otomatis lewat basePath(), aman dari root maupun students/.
 */
require_once __DIR__ . '/functions.php';

$base      = basePath();
$page      = currentPage();
$pageTitle = $pageTitle ?? 'EduData';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f8fafc">
  <title><?= e($pageTitle) ?> | EduData</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link href="<?= $base ?>assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= $base ?>assets/css/style.css" rel="stylesheet">
</head>
<body data-page="<?= e($page) ?>">
<div class="app-layout">
