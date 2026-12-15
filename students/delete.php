<?php
/**
 * Hapus data mahasiswa berdasarkan id (PDO + prepared statement).
 * Hanya menerima POST dari form hapus di students/index.php.
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

// Kembali ke daftar, pertahankan kata kunci pencarian jika ada
$q        = trim((string) ($_POST['q'] ?? ''));
$backUrl  = 'index.php' . ($q !== '' ? '?q=' . urlencode($q) : '');

// 1. Tolak akses selain POST (mis. membuka delete.php?id=1 langsung di browser)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

// 2. Cek token CSRF
if (!verifyCsrf()) {
    setFlash('danger', 'Sesi formulir tidak valid. Data tidak dihapus.');
    redirect($backUrl);
}

// 3. Pastikan id berupa angka positif
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    setFlash('danger', 'ID mahasiswa tidak valid.');
    redirect($backUrl);
}

// 4. Ambil nama mahasiswa untuk pesan notifikasi
$stmt = $pdo->prepare('SELECT full_name FROM students WHERE id = ?');
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    setFlash('danger', 'Data mahasiswa tidak ditemukan atau sudah dihapus.');
    redirect($backUrl);
}

// 5. Hapus data
$stmt = $pdo->prepare('DELETE FROM students WHERE id = ?');
$stmt->execute([$id]);

setFlash('success', 'Data ' . $student['full_name'] . ' berhasil dihapus.');
redirect($backUrl);
