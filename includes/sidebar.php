<?php
/**
 * Sidebar + topbar (pengganti fungsi mountShell() di app.js).
 * Di-include setelah header.php. File ini juga membuka <main class="main-area">
 * dan <div class="page-content">, yang nanti ditutup oleh footer.php.
 * Variabel $base dan $page berasal dari header.php.
 */

// Ikon SVG yang sama dengan versi frontend
$icons = [
    'grid'   => '<rect x="3" y="3" width="7" height="7" rx="1.3"/><rect x="14" y="3" width="7" height="7" rx="1.3"/><rect x="3" y="14" width="7" height="7" rx="1.3"/><rect x="14" y="14" width="7" height="7" rx="1.3"/>',
    'users'  => '<path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
    'logout' => '<path d="M10 17l5-5-5-5M15 12H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>',
];
$icon = fn(string $name) => '<svg viewBox="0 0 24 24" aria-hidden="true">' . $icons[$name] . '</svg>';

// Menu aktif: halaman form tambah/edit tetap menandai menu "Data mahasiswa"
$current = $page === 'student-form' ? 'students' : $page;

$topbarTitle = [
    'dashboard'    => 'Dashboard',
    'students'     => 'Data mahasiswa',
    'student-form' => 'Form mahasiswa',
][$page] ?? 'EduData';

$adminName    = $_SESSION['admin_username'] ?? 'Admin';
$adminInitial = strtoupper(substr($adminName, 0, 2));
?>
<aside id="sidebar" class="sidebar">
  <a class="brand" href="<?= $base ?>dashboard.php"><span class="brand-mark">E</span><span>EduData</span></a>
  <div class="nav-caption">MENU UTAMA</div>
  <nav class="side-nav" aria-label="Navigasi utama">
    <a class="side-link <?= $current === 'dashboard' ? 'active' : '' ?>" href="<?= $base ?>dashboard.php">
      <span class="side-icon"><?= $icon('grid') ?></span>Dashboard
    </a>
    <a class="side-link <?= $current === 'students' ? 'active' : '' ?>" href="<?= $base ?>students/index.php">
      <span class="side-icon"><?= $icon('users') ?></span>Data mahasiswa
    </a>
  </nav>
  <div class="sidebar-bottom">
    <div class="sidebar-help">
      <span class="help-icon">?</span>
      <strong>Butuh bantuan?</strong>
      <p>Hubungi administrator sistem kampus Anda.</p>
    </div>
    <div class="sidebar-user">
      <span class="avatar"><?= e($adminInitial) ?></span>
      <span class="user-meta"><strong><?= e($adminName) ?></strong><span>Administrator</span></span>
      <a class="logout-button" href="<?= $base ?>auth/logout.php" data-logout aria-label="Keluar" title="Keluar"><?= $icon('logout') ?></a>
    </div>
  </div>
</aside>

<main class="main-area">
  <header id="topbar" class="topbar">
    <button class="mobile-menu" type="button" aria-label="Buka navigasi" data-menu>☰</button>
    <div class="topbar-left">
      <span class="breadcrumb-extra">EduData</span>
      <span class="breadcrumb-extra">/</span>
      <strong><?= e($topbarTitle) ?></strong>
    </div>
    <div class="topbar-right">
      <span class="topbar-date"><?= e(tanggalIndonesia()) ?></span>
      <span class="topbar-divider"></span>
      <span class="topbar-admin"><span class="avatar"><?= e($adminInitial) ?></span><span><?= e($adminName) ?></span></span>
    </div>
  </header>
  <div class="page-content">
