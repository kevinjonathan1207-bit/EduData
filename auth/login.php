<?php
/**
 * Halaman login admin.
 * Desain: login.html (frontend). Logika: PDO + password_verify() + session.
 */
require_once __DIR__ . '/../includes/functions.php';

// Sudah login? langsung ke dashboard
if (!empty($_SESSION['admin_id'])) {
    redirect('../dashboard.php');
}

$error    = '';
$identity = '';

// Batas percobaan: 5x gagal -> kunci 60 detik
$maxAttempts = 5;
$lockSeconds = 60;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identity    = trim((string) ($_POST['identity'] ?? ''));
    $password    = (string) ($_POST['password'] ?? '');
    $lockedUntil = $_SESSION['login_locked_until'] ?? 0;

    if (!verifyCsrf()) {
        $error = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } elseif ($lockedUntil > time()) {
        $error = 'Terlalu banyak percobaan gagal. Coba lagi dalam ' . ($lockedUntil - time()) . ' detik.';
    } elseif ($identity === '' || $password === '') {
        $error = 'Username/email dan kata sandi wajib diisi.';
    } else {
        require_once __DIR__ . '/../config/database.php';

        // Cari admin berdasarkan username ATAU email (prepared statement)
        $stmt = $pdo->prepare('SELECT id, username, email, password FROM users WHERE username = ? OR email = ? LIMIT 1');
        $stmt->execute([$identity, $identity]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Login berhasil: ganti ID session untuk mencegah session fixation
            session_regenerate_id(true);
            unset($_SESSION['login_attempts'], $_SESSION['login_locked_until']);

            $_SESSION['admin_id']       = (int) $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['admin_email']    = $user['email'];

            setFlash('success', 'Selamat datang, ' . $user['username'] . '!');
            redirect('../dashboard.php');
        }

        // Login gagal
        $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
        if ($_SESSION['login_attempts'] >= $maxAttempts) {
            $_SESSION['login_attempts']     = 0;
            $_SESSION['login_locked_until'] = time() + $lockSeconds;
            $error = 'Terlalu banyak percobaan gagal. Coba lagi dalam ' . $lockSeconds . ' detik.';
        } else {
            $error = 'Username/email atau kata sandi salah.';
        }
    }
}

// Pesan dari halaman lain (mis. "berhasil keluar" atau "silakan login")
$flash = getFlash();
if ($error !== '') {
    $alertType = 'danger';
    $alertText = $error;
} elseif ($flash) {
    $alertType = $flash['type'];
    $alertText = $flash['message'];
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f8fafc">
  <title>Masuk | EduData</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="login-page" data-page="login">
  <main class="login-shell">
    <section class="login-visual" aria-label="Tentang EduData">
      <a class="brand brand-light" href="login.php"><span class="brand-mark">E</span><span>EduData</span></a>
      <div class="visual-copy">
        <span class="eyebrow eyebrow-light">STUDENT MANAGEMENT SYSTEM</span>
        <h1>Data tertata.<br>Fokus tetap<br>pada masa depan.</h1>
        <p>Kelola informasi mahasiswa dalam satu ruang kerja yang rapi, aman, dan mudah digunakan.</p>
      </div>
      <div class="visual-footer"><span class="status-dot"></span> Ruang kerja admin <span class="footer-separator">·</span> EduData</div>
      <div class="visual-orbit orbit-one"></div><div class="visual-orbit orbit-two"></div>
    </section>
    <section class="login-panel">
      <div class="login-form-wrap">
        <span class="eyebrow">SELAMAT DATANG KEMBALI</span>
        <h2>Masuk ke akun Anda</h2>
        <p class="muted-copy">Gunakan akun admin untuk melanjutkan.</p>

        <div id="login-alert" class="alert alert-<?= e($alertType ?? 'danger') ?> <?= isset($alertText) ? '' : 'd-none' ?>" role="alert"><?= e($alertText ?? '') ?></div>

        <form id="login-form" method="POST" action="login.php" novalidate>
          <?= csrfField() ?>
          <div class="mb-3">
            <label class="form-label" for="identity">Username atau email</label>
            <input class="form-control form-control-lg" id="identity" name="identity" type="text" maxlength="100"
                   value="<?= e($identity) ?>" placeholder="admin atau admin@edudata.com" autocomplete="username" required>
            <div class="invalid-feedback">Masukkan username atau email.</div>
          </div>
          <div class="mb-2">
            <div class="label-row"><label class="form-label" for="password">Kata sandi</label><span class="field-hint">Akses khusus admin</span></div>
            <div class="password-wrap"><input class="form-control form-control-lg" id="password" name="password" type="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required><button class="password-toggle" type="button" aria-label="Tampilkan kata sandi" data-toggle-password="password"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.6"/></svg></button></div>
            <div class="invalid-feedback">Kata sandi wajib diisi.</div>
          </div>
          <button class="btn btn-primary btn-lg w-100 login-submit" type="submit">Masuk <span aria-hidden="true">→</span></button>
        </form>
        <div class="login-note"><span class="lock-icon" aria-hidden="true">◈</span> Sesi Anda dilindungi dan hanya dapat diakses oleh admin.</div>
      </div>
      <div class="login-bottom">© <?= date('Y') ?> EduData <span>Student Management System</span></div>
    </section>
  </main>
  <script src="../assets/js/script.js"></script>
</body>
</html>
