<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

$pageTitle = 'Data Mahasiswa';

// Kata kunci pencarian dari URL: index.php?q=...
$q = trim((string) ($_GET['q'] ?? ''));

$sql = 'SELECT s.id, s.nim, s.full_name, s.email, s.gender,
               sp.program_name, ay.year_name
        FROM students s
        JOIN study_programs sp ON sp.id = s.program_id
        JOIN academic_years ay ON ay.id = s.academic_year_id';
$params = [];

if ($q !== '') {
    $sql .= ' WHERE s.nim LIKE ? OR s.full_name LIKE ? OR sp.program_name LIKE ?';
    $keyword = '%' . addcslashes($q, '%_\\') . '%'; // % dan _ diketik user dianggap huruf biasa
    $params  = [$keyword, $keyword, $keyword];
}
$sql .= ' ORDER BY s.created_at DESC, s.id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();

// Total semua mahasiswa (untuk teks "x dari y")
$stmt = $pdo->prepare('SELECT COUNT(*) FROM students');
$stmt->execute();
$totalAll = (int) $stmt->fetchColumn();

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/sidebar.php';
?>
  <div class="page-heading"><div><span class="eyebrow">PENGELOLAAN DATA</span><h1>Data mahasiswa</h1><p>Kelola informasi mahasiswa dalam satu daftar.</p></div><a href="create.php" class="btn btn-primary"><span class="btn-plus">+</span> Tambah mahasiswa</a></div>
  <section class="surface-card table-card"><div class="table-toolbar"><div class="table-count"><strong id="student-count"><?= count($students) ?> mahasiswa</strong><span>·</span><span>Daftar mahasiswa</span></div><form class="search-wrap" method="GET" action="index.php" role="search"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg><input id="student-search" name="q" value="<?= e($q) ?>" maxlength="100" class="form-control" type="search" placeholder="Cari NIM, nama, atau program studi..." aria-label="Cari mahasiswa"></form></div>
    <?php if ($students): ?>
    <div class="table-responsive"><table class="table align-middle student-table"><thead><tr><th>NO.</th><th>MAHASISWA</th><th>NIM</th><th>PROGRAM STUDI</th><th>TAHUN AKADEMIK</th><th>EMAIL</th><th class="text-end">AKSI</th></tr></thead><tbody id="student-rows">
      <?php foreach ($students as $i => $s): ?>
      <tr>
        <td><?= $i + 1 ?></td>
        <td><div class="student-cell"><span class="avatar <?= avatarClass($s['full_name']) ?>"><?= e(initials($s['full_name'])) ?></span><span><strong><?= e($s['full_name']) ?></strong><span><?= e($s['gender']) ?></span></span></div></td>
        <td><?= e($s['nim']) ?></td>
        <td><span class="program-pill"><?= e($s['program_name']) ?></span></td>
        <td><?= e($s['year_name']) ?></td>
        <td><?= e($s['email']) ?></td>
        <td><div class="action-group">
          <a class="icon-button" href="edit.php?id=<?= (int) $s['id'] ?>" aria-label="Edit <?= e($s['full_name']) ?>" title="Edit">↗</a>
          <form method="POST" action="delete.php" data-confirm-delete="<?= e($s['full_name']) ?>">
            <?= csrfField() ?>
            <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
            <input type="hidden" name="q" value="<?= e($q) ?>">
            <button class="icon-button delete" type="submit" aria-label="Hapus <?= e($s['full_name']) ?>" title="Hapus">×</button>
          </form>
        </div></td>
      </tr>
      <?php endforeach; ?>
    </tbody></table></div>
    <?php else: ?>
    <div id="empty-state" class="empty-state"><span>⌕</span><strong>Mahasiswa tidak ditemukan</strong><p>Coba kata kunci lain atau tambahkan data baru.</p></div>
    <?php endif; ?>
    <div class="table-bottom"><span id="table-summary"><?= $q !== '' ? 'Menampilkan ' . count($students) . ' hasil pencarian' : 'Menampilkan ' . count($students) . ' dari ' . $totalAll . ' mahasiswa' ?></span><div class="pagination-note">Daftar lengkap · <span id="footer-count"><?= $totalAll ?></span> data</div></div>
  </section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
