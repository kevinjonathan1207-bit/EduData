<?php
/**
 * Dashboard admin.
 * Desain: dashboard.html (frontend). Data: query statistik dari MySQL (PDO).
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

$pageTitle = 'Dashboard';

// ---------- Kartu statistik ----------
$stmt = $pdo->prepare(
    'SELECT
        (SELECT COUNT(*) FROM students)       AS total_students,
        (SELECT COUNT(*) FROM study_programs) AS total_programs,
        (SELECT COUNT(*) FROM academic_years) AS total_years'
);
$stmt->execute();
$stats = $stmt->fetch();

$totalStudents = (int) $stats['total_students'];

// ---------- Jumlah mahasiswa per program studi ----------
// LEFT JOIN agar program studi tanpa mahasiswa tetap tampil (jumlah 0)
$stmt = $pdo->prepare(
    'SELECT sp.program_name, COUNT(s.id) AS total
     FROM study_programs sp
     LEFT JOIN students s ON s.program_id = sp.id
     GROUP BY sp.id, sp.program_name
     ORDER BY sp.id'
);
$stmt->execute();
$programSummary = $stmt->fetchAll();

// ---------- Mahasiswa terbaru ----------
$latestLimit = 4;
$stmt = $pdo->prepare(
    'SELECT s.nim, s.full_name, sp.program_name
     FROM students s
     JOIN study_programs sp ON sp.id = s.program_id
     ORDER BY s.created_at DESC, s.id DESC
     LIMIT ?'
);
$stmt->bindValue(1, $latestLimit, PDO::PARAM_INT);
$stmt->execute();
$latestStudents = $stmt->fetchAll();

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/sidebar.php';
?>
    <div class="page-heading">
      <div>
        <span class="eyebrow">RINGKASAN</span>
        <h1>Dashboard</h1>
        <p>Pantau data mahasiswa dan informasi akademik Anda.</p>
      </div>
      <a class="btn btn-primary" href="students/create.php"><span class="btn-plus">+</span> Tambah mahasiswa</a>
    </div>

    <section class="stats-grid" aria-label="Ringkasan data">
      <article class="stat-card">
        <div class="stat-top"><span class="stat-label">Total mahasiswa</span><span class="stat-icon icon-blue">♧</span></div>
        <strong id="stat-students"><?= $totalStudents ?></strong>
        <span class="stat-foot">Data yang terdaftar</span>
      </article>
      <article class="stat-card">
        <div class="stat-top"><span class="stat-label">Program studi</span><span class="stat-icon icon-violet">▤</span></div>
        <strong id="stat-programs"><?= (int) $stats['total_programs'] ?></strong>
        <span class="stat-foot">Program aktif</span>
      </article>
      <article class="stat-card">
        <div class="stat-top"><span class="stat-label">Tahun akademik</span><span class="stat-icon icon-green">◷</span></div>
        <strong id="stat-years"><?= (int) $stats['total_years'] ?></strong>
        <span class="stat-foot">Tahun tersedia</span>
      </article>
    </section>

    <section class="content-grid">
      <article class="surface-card program-card">
        <div class="card-heading">
          <div><h2>Mahasiswa per program studi</h2><p>Distribusi mahasiswa saat ini</p></div>
          <span class="subtle-badge">Ringkasan</span>
        </div>
        <div id="program-summary" class="program-summary">
          <?php foreach ($programSummary as $row):
              $count = (int) $row['total'];
              // Sama seperti versi frontend: bar minimal 7% jika ada datanya
              $percent = $totalStudents > 0 ? max($count / $totalStudents * 100, $count > 0 ? 7 : 0) : 0;
          ?>
            <div class="program-row">
              <span class="program-name"><?= e($row['program_name']) ?></span>
              <div class="program-track"><div class="program-fill" style="width:<?= round($percent, 2) ?>%"></div></div>
              <span class="program-value"><?= $count ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </article>

      <article class="surface-card latest-card">
        <div class="card-heading">
          <div><h2>Mahasiswa terbaru</h2><p>Data yang baru ditambahkan</p></div>
          <a href="students/index.php" class="text-link">Lihat semua <span>→</span></a>
        </div>
        <div id="latest-students" class="latest-list">
          <?php if (!$latestStudents): ?>
            <p class="muted-copy">Belum ada data mahasiswa.</p>
          <?php endif; ?>
          <?php foreach ($latestStudents as $student): ?>
            <div class="latest-item">
              <span class="avatar <?= avatarClass($student['full_name']) ?>"><?= e(initials($student['full_name'])) ?></span>
              <span class="latest-info"><strong><?= e($student['full_name']) ?></strong><span><?= e($student['program_name']) ?></span></span>
              <span class="latest-nim"><?= e($student['nim']) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </article>
    </section>
<?php require __DIR__ . '/includes/footer.php'; ?>
