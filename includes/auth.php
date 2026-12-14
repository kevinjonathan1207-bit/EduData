<?php
/**
 * Middleware login.
 * Taruh di baris paling atas setiap halaman internal:
 *   require_once __DIR__ . '/includes/auth.php';      (dari root)
 *   require_once __DIR__ . '/../includes/auth.php';   (dari students/)
 * Jika admin belum login, halaman langsung dialihkan ke auth/login.php.
 */
require_once __DIR__ . '/functions.php';

if (empty($_SESSION['admin_id'])) {
    setFlash('danger', 'Silakan login terlebih dahulu.');
    redirect(basePath() . 'auth/login.php');
}
