<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

$pageTitle = 'Edit Mahasiswa';

// 1. Ambil id dari URL (edit.php?id=3) dan pastikan angka
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    setFlash('danger', 'ID mahasiswa tidak valid.');
    redirect('index.php');
}

// 2. Ambil data mahasiswa yang dipilih untuk mengisi form
$stmt = $pdo->prepare(
    'SELECT id, nim, full_name, email, gender, phone, address, program_id, academic_year_id
     FROM students WHERE id = ?'
);
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    setFlash('danger', 'Data mahasiswa tidak ditemukan.');
    redirect('index.php');
}

[$programs, $years] = getReferenceData($pdo);

$data   = $student; // form terisi data lama
$errors = [];

// 3. Proses simpan perubahan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        setFlash('danger', 'Sesi formulir tidak valid. Silakan coba lagi.');
        redirect('edit.php?id=' . $id);
    }

    $data   = getStudentInput();
    $errors = validateStudent($pdo, $data, $id); // $id: NIM milik sendiri tidak dianggap ganda

    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE students
             SET nim = ?, full_name = ?, email = ?, gender = ?, phone = ?, address = ?,
                 program_id = ?, academic_year_id = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $data['nim'], $data['full_name'], $data['email'], $data['gender'],
            $data['phone'], $data['address'], $data['program_id'], $data['academic_year_id'], $id,
        ]);

        setFlash('success', 'Perubahan berhasil disimpan.');
        redirect('index.php');
    }
}

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/sidebar.php';
?>
<div class="breadcrumbs"><a href="index.php">Data mahasiswa</a><span>/</span><span>Edit mahasiswa</span></div><div class="page-heading form-page-heading"><div><span class="eyebrow">PERBARUI DATA</span><h1>Edit mahasiswa</h1><p>Perbarui informasi mahasiswa yang dipilih.</p></div></div>
  <form id="student-form" class="form-layout" method="POST" action="edit.php?id=<?= (int) $id ?>" novalidate>
    <?= csrfField() ?>
    <section class="surface-card form-card"><div class="form-section-title"><span class="section-number">01</span><div><h2>Informasi pribadi</h2><p>Data identitas dan kontak mahasiswa.</p></div></div><div class="form-fields">
      <div class="field"><label class="form-label" for="nim">Nomor Induk Mahasiswa <span class="required-mark">*</span></label><input class="form-control<?= invalidClass($errors, 'nim') ?>" id="nim" name="nim" value="<?= e($data['nim']) ?>" maxlength="20" pattern="[0-9]{8,20}" inputmode="numeric" data-digits-only required><div class="invalid-feedback"><?= errorText($errors, 'nim', 'NIM wajib diisi, berupa angka 8–20 digit.') ?></div></div>
      <div class="field"><label class="form-label" for="full_name">Nama lengkap <span class="required-mark">*</span></label><input class="form-control<?= invalidClass($errors, 'full_name') ?>" id="full_name" name="full_name" value="<?= e($data['full_name']) ?>" minlength="3" maxlength="100" required><div class="invalid-feedback"><?= errorText($errors, 'full_name', 'Nama lengkap wajib diisi.') ?></div></div>
      <div class="field"><label class="form-label" for="email">Email <span class="required-mark">*</span></label><input class="form-control<?= invalidClass($errors, 'email') ?>" id="email" name="email" type="email" value="<?= e($data['email']) ?>" maxlength="100" required><div class="invalid-feedback"><?= errorText($errors, 'email', 'Masukkan alamat email yang valid.') ?></div></div>
      <div class="field"><label class="form-label" for="gender">Jenis kelamin <span class="required-mark">*</span></label><select class="form-select<?= invalidClass($errors, 'gender') ?>" id="gender" name="gender" required><option value="">Pilih jenis kelamin</option>
        <?php foreach (GENDERS as $gender): ?>
          <option value="<?= e($gender) ?>" <?= $data['gender'] === $gender ? 'selected' : '' ?>><?= e($gender) ?></option>
        <?php endforeach; ?>
      </select><div class="invalid-feedback"><?= errorText($errors, 'gender', 'Pilih jenis kelamin.') ?></div></div>
      <div class="field"><label class="form-label" for="phone">Nomor telepon <span class="required-mark">*</span></label><input class="form-control<?= invalidClass($errors, 'phone') ?>" id="phone" name="phone" type="tel" value="<?= e($data['phone']) ?>" maxlength="20" pattern="\+?[0-9]{10,15}" required><div class="invalid-feedback"><?= errorText($errors, 'phone', 'Nomor telepon wajib diisi, 10–15 digit angka.') ?></div></div>
      <div class="field field-full"><label class="form-label" for="address">Alamat <span class="required-mark">*</span></label><textarea class="form-control<?= invalidClass($errors, 'address') ?>" id="address" name="address" rows="3" minlength="5" maxlength="500" required><?= e($data['address']) ?></textarea><div class="invalid-feedback"><?= errorText($errors, 'address', 'Alamat wajib diisi (minimal 5 karakter).') ?></div></div>
    </div></section>
    <section class="surface-card form-card"><div class="form-section-title"><span class="section-number">02</span><div><h2>Informasi akademik</h2><p>Pilih program studi dan tahun akademik.</p></div></div><div class="form-fields">
      <div class="field"><label class="form-label" for="program_id">Program studi <span class="required-mark">*</span></label><select class="form-select<?= invalidClass($errors, 'program_id') ?>" id="program_id" name="program_id" required><option value="">Pilih program studi</option>
        <?php foreach ($programs as $program): ?>
          <option value="<?= (int) $program['id'] ?>" <?= (int) $data['program_id'] === (int) $program['id'] ? 'selected' : '' ?>><?= e($program['program_name']) ?></option>
        <?php endforeach; ?>
      </select><div class="invalid-feedback"><?= errorText($errors, 'program_id', 'Pilih program studi.') ?></div></div>
      <div class="field"><label class="form-label" for="academic_year_id">Tahun akademik <span class="required-mark">*</span></label><select class="form-select<?= invalidClass($errors, 'academic_year_id') ?>" id="academic_year_id" name="academic_year_id" required><option value="">Pilih tahun akademik</option>
        <?php foreach ($years as $year): ?>
          <option value="<?= (int) $year['id'] ?>" <?= (int) $data['academic_year_id'] === (int) $year['id'] ? 'selected' : '' ?>><?= e($year['year_name']) ?></option>
        <?php endforeach; ?>
      </select><div class="invalid-feedback"><?= errorText($errors, 'academic_year_id', 'Pilih tahun akademik.') ?></div></div>
    </div></section>
    <div class="form-actions"><a class="btn btn-outline-secondary" href="index.php">Kembali</a><button class="btn btn-primary" type="submit">Simpan perubahan</button></div>
  </form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
