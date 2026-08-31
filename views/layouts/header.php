<?php
/**
 * File: views/layouts/header.php
 * Fungsi: Bagian <head> HTML — include di setiap halaman
 *
 * Variabel yang bisa diset sebelum include:
 *   $pageTitle   = 'Judul Halaman'
 *   $pageDesc    = 'Deskripsi halaman'
 */
$pageTitle = $pageTitle ?? APP_NAME;
$pageDesc  = $pageDesc  ?? 'Sistem Absensi Sekolah berbasis web';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="<?= htmlspecialchars($pageDesc) ?>" />
  <title><?= htmlspecialchars($pageTitle) ?> &mdash; <?= APP_NAME ?></title>
  <link rel="icon" type="image/png" href="<?= BASE_URL ?>/public/img/logo.png" />

  <!-- Bootstrap 5.3 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <!-- Custom CSS -->
  <link href="<?= BASE_URL ?>/public/css/style.css?v=<?= time() ?>" rel="stylesheet" />
  <link href="<?= BASE_URL ?>/public/css/dashboard.css?v=<?= time() ?>" rel="stylesheet" />
</head>
<body>
