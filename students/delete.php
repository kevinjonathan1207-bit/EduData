<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

$q        = trim((string) ($_POST['q'] ?? ''));
$backUrl  = 'index.php' . ($q !== '' ? '?q=' . urlencode($q) : '');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

if (!verifyCsrf()) {
    setFlash('danger', 'Sesi formulir tidak valid. Data tidak dihapus.');
    redirect($backUrl);
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    setFlash('danger', 'ID mahasiswa tidak valid.');
    redirect($backUrl);
}

$stmt = $pdo->prepare('SELECT full_name FROM students WHERE id = ?');
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    setFlash('danger', 'Data mahasiswa tidak ditemukan atau sudah dihapus.');
    redirect($backUrl);
}

$stmt = $pdo->prepare('DELETE FROM students WHERE id = ?');
$stmt->execute([$id]);

setFlash('success', 'Data ' . $student['full_name'] . ' berhasil dihapus.');
redirect($backUrl);
