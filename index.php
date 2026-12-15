<?php
/**
 * Halaman awal aplikasi.
 * Sudah login -> dashboard.php, belum login -> auth/login.php
 */
require_once __DIR__ . '/includes/functions.php';

if (!empty($_SESSION['admin_id'])) {
    redirect('dashboard.php');
}
redirect('auth/login.php');
