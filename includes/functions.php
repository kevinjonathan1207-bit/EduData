<?php
/**
 * Fungsi bantu yang dipakai semua halaman:
 * session, path dinamis, escape output, flash message (toast), CSRF,
 * tampilan avatar, serta data referensi & validasi form mahasiswa.
 */

// ---------------------------------------------------------------
// Session (cookie httponly agar tidak bisa dibaca JavaScript)
// ---------------------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// ---------------------------------------------------------------
// Path & halaman aktif
// ---------------------------------------------------------------

/**
 * Prefix path relatif dari halaman yang sedang dibuka ke root aplikasi.
 * dashboard.php          -> ''
 * students/index.php     -> '../'
 * Otomatis, jadi aman dipanggil dari root maupun subfolder.
 */
function basePath(): string
{
    $appRoot   = str_replace('\\', '/', realpath(__DIR__ . '/..'));
    $scriptDir = str_replace('\\', '/', realpath(dirname($_SERVER['SCRIPT_FILENAME'])));

    if ($appRoot === false || $scriptDir === false || stripos($scriptDir, $appRoot) !== 0) {
        return '';
    }
    $relative = trim(substr($scriptDir, strlen($appRoot)), '/');
    return $relative === '' ? '' : str_repeat('../', substr_count($relative, '/') + 1);
}

/**
 * Nama halaman untuk atribut <body data-page> dan menu aktif:
 * 'dashboard', 'students', 'student-form', atau 'login'.
 */
function currentPage(): string
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
    $file   = basename($script);
    $folder = basename(dirname($script));

    if ($folder === 'students') {
        return in_array($file, ['create.php', 'edit.php'], true) ? 'student-form' : 'students';
    }
    if ($folder === 'auth') {
        return 'login';
    }
    return 'dashboard';
}

// ---------------------------------------------------------------
// Keamanan & utilitas
// ---------------------------------------------------------------

/** Escape output HTML (mencegah XSS). */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/** Simpan notifikasi untuk ditampilkan sebagai toast di halaman berikutnya. */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/** Ambil lalu hapus notifikasi. */
function getFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

/** Token CSRF untuk setiap form POST. */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function verifyCsrf(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    return is_string($token) && hash_equals(csrfToken(), $token);
}

// ---------------------------------------------------------------
// Tampilan (sama dengan fungsi initials/avatarClass di JS frontend)
// ---------------------------------------------------------------

/** "Nadia Putri Ramadhan" -> "NP" */
function initials(string $name): string
{
    $parts  = preg_split('/\s+/', trim($name), -1, PREG_SPLIT_NO_EMPTY);
    $result = '';
    foreach (array_slice($parts, 0, 2) as $part) {
        $result .= mb_strtoupper(mb_substr($part, 0, 1));
    }
    return $result !== '' ? $result : 'ED';
}

/** Warna avatar berdasarkan huruf pertama nama. */
function avatarClass(string $name): string
{
    if ($name === '') {
        return '';
    }
    $classes = ['', 'avatar-green', 'avatar-violet', 'avatar-amber'];
    return $classes[mb_ord(mb_substr($name, 0, 1)) % 4];
}

/** Tanggal format Indonesia, mis. "15 Desember 2026". */
function tanggalIndonesia(?int $timestamp = null): string
{
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
              'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $timestamp = $timestamp ?? time();
    return date('j', $timestamp) . ' ' . $bulan[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp);
}

// ---------------------------------------------------------------
// Bantuan form: tandai field error dari validasi PHP
// ---------------------------------------------------------------

/** ' is-invalid' jika field punya error, '' jika tidak. */
function invalidClass(array $errors, string $field): string
{
    return isset($errors[$field]) ? ' is-invalid' : '';
}

/** Pesan error dari PHP, atau pesan bawaan jika tidak ada error. */
function errorText(array $errors, string $field, string $default): string
{
    return e($errors[$field] ?? $default);
}

// ---------------------------------------------------------------
// Data mahasiswa (dipakai students/create.php & students/edit.php)
// ---------------------------------------------------------------

const GENDERS = ['Laki-laki', 'Perempuan'];

/** Data dropdown program studi & tahun akademik dari database. */
function getReferenceData(PDO $pdo): array
{
    $stmt = $pdo->prepare('SELECT id, program_code, program_name FROM study_programs ORDER BY program_name');
    $stmt->execute();
    $programs = $stmt->fetchAll();

    $stmt = $pdo->prepare('SELECT id, year_name FROM academic_years ORDER BY year_name');
    $stmt->execute();
    $years = $stmt->fetchAll();

    return [$programs, $years];
}

/** Ambil & rapikan input form mahasiswa dari $_POST. */
function getStudentInput(): array
{
    return [
        'nim'              => trim($_POST['nim'] ?? ''),
        'full_name'        => preg_replace('/\s+/', ' ', trim($_POST['full_name'] ?? '')),
        'email'            => strtolower(trim($_POST['email'] ?? '')),
        'gender'           => $_POST['gender'] ?? '',
        'phone'            => preg_replace('/[\s-]/', '', trim($_POST['phone'] ?? '')),
        'address'          => trim($_POST['address'] ?? ''),
        'program_id'       => (int) ($_POST['program_id'] ?? 0),
        'academic_year_id' => (int) ($_POST['academic_year_id'] ?? 0),
    ];
}

/**
 * Validasi data mahasiswa di sisi server.
 * $excludeId diisi id mahasiswa saat edit, agar NIM miliknya sendiri tidak dianggap ganda.
 * Mengembalikan array pesan error per field (kosong = valid).
 */
function validateStudent(PDO $pdo, array $data, int $excludeId = 0): array
{
    $errors = [];

    if (!preg_match('/^[0-9]{8,20}$/', $data['nim'])) {
        $errors['nim'] = 'NIM wajib diisi, berupa angka 8–20 digit.';
    } else {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM students WHERE nim = ? AND id <> ?');
        $stmt->execute([$data['nim'], $excludeId]);
        if ($stmt->fetchColumn() > 0) {
            $errors['nim'] = 'NIM sudah terdaftar.';
        }
    }

    $nameLength = mb_strlen($data['full_name']);
    if ($nameLength < 3 || $nameLength > 100 || !preg_match("/^[\p{L} .,'-]+$/u", $data['full_name'])) {
        $errors['full_name'] = 'Nama lengkap wajib diisi (3–100 huruf).';
    }

    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($data['email']) > 100) {
        $errors['email'] = 'Masukkan alamat email yang valid.';
    }

    if (!in_array($data['gender'], GENDERS, true)) {
        $errors['gender'] = 'Pilih jenis kelamin.';
    }

    if (!preg_match('/^\+?[0-9]{10,15}$/', $data['phone'])) {
        $errors['phone'] = 'Nomor telepon wajib diisi, 10–15 digit angka.';
    }

    $addressLength = mb_strlen($data['address']);
    if ($addressLength < 5 || $addressLength > 500) {
        $errors['address'] = 'Alamat wajib diisi (5–500 karakter).';
    }

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM study_programs WHERE id = ?');
    $stmt->execute([$data['program_id']]);
    if ($stmt->fetchColumn() == 0) {
        $errors['program_id'] = 'Pilih program studi.';
    }

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM academic_years WHERE id = ?');
    $stmt->execute([$data['academic_year_id']]);
    if ($stmt->fetchColumn() == 0) {
        $errors['academic_year_id'] = 'Pilih tahun akademik.';
    }

    return $errors;
}
