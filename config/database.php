<?php
/**
 * Koneksi database dengan PDO.
 */

// Nama variabel diberi awalan db_ agar tidak menimpa variabel halaman
// (mis. $password di auth/login.php) saat file ini di-require.
$dbHost = 'localhost';
$dbName = 'edudata_db';
$dbUser = 'root';
$dbPass = ''; // Default XAMPP kosong

try {
    $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4", $dbUser, $dbPass);
    // Lempar exception jika ada query SQL yang salah
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Hasil query default berupa array asosiatif
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    // Pakai prepared statement asli dari MySQL (bukan emulasi)
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
    // Jangan tampilkan detail error ke pengguna (bisa membocorkan info server)
    error_log('Koneksi database gagal: ' . $e->getMessage());
    http_response_code(500);
    exit('Koneksi database gagal. Pastikan MySQL di XAMPP berjalan dan database edudata_db sudah di-import.');
}
