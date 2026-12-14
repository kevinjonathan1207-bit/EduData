<?php
/**
 * Logout: kosongkan data session, ganti ID session, lalu kembali ke halaman login.
 */
require_once __DIR__ . '/../includes/functions.php';

// 1. Hapus semua data login di session
$_SESSION = [];

// 2. Buat ID session baru dan hapus file session lama,
//    sehingga cookie session lama tidak bisa dipakai lagi
session_regenerate_id(true);

// 3. Session baru (kosong) hanya dipakai untuk pesan "berhasil logout"
setFlash('success', 'Anda berhasil keluar.');
redirect('login.php');
