# EduData – Student Management System

> **Manage Student Data Easily.**

EduData adalah aplikasi web untuk membantu admin mengelola data mahasiswa, program studi, dan tahun akademik. Admin dapat login, melihat ringkasan data di dashboard, serta menambah, melihat, mengubah, menghapus, dan mencari data mahasiswa. Seluruh data disimpan di MySQL dan diproses dengan PHP Native.

Proyek ini dibuat untuk **Final Project / Ujian Praktik Pemrograman Web** dengan topik *Student Management*.

---

## Daftar Isi

1. [Anggota Kelompok](#anggota-kelompok)
2. [Teknologi](#teknologi)
3. [Fitur](#fitur)
4. [Status Pengerjaan](#status-pengerjaan)
5. [Struktur Folder](#struktur-folder)
6. [Instalasi](#instalasi)
7. [Penggunaan](#penggunaan)
8. [Desain Database](#desain-database)
9. [Keamanan](#keamanan)
10. [Desain UI](#desain-ui)
11. [Screenshot](#screenshot)
12. [Video Demonstrasi](#video-demonstrasi)
13. [Berkas Pengumpulan](#berkas-pengumpulan)

---

## Anggota Kelompok

| No. | Nama | NRP| Tugas |
|:---:|------|-----|-------|
| 1 | Kevin Jonathan | `NRP` | `isi tugas` |
| 2 | Anargya Sean | `NRP` | `isi tugas` |
| 3 | Dylan | `5025251189` | `Dokumentasi README, integrasi modul dashboard & CRUD ke repository, perbaikan bug login (config/database.php), pengujian fungsional & keamanan` |

---

## Teknologi

| Teknologi | Fungsi |
|-----------|--------|
| HTML5 | Struktur halaman |
| CSS3 | Tampilan dan tata letak |
| JavaScript | Validasi form dan interaksi di browser |
| Bootstrap 5 | Komponen UI dan tampilan responsive (disimpan lokal di `assets/vendor/`, bisa jalan offline) |
| PHP Native (8.x) | Autentikasi, CRUD, pencarian, dan koneksi database (PDO) |
| MySQL / MariaDB | Penyimpanan data admin, mahasiswa, program studi, dan tahun akademik |

**Tools:** VS Code, XAMPP, browser (Chrome/Firefox/Edge).

---

## Fitur

- **Login & logout admin** dengan username atau email. Password diperiksa dengan `password_verify()` dan sesi dikelola lewat PHP Session.
- **Dashboard** yang berisi total mahasiswa, total program studi, total tahun akademik, ringkasan mahasiswa per program studi, dan daftar mahasiswa terbaru.
- **CRUD data mahasiswa:**
  - *Create*: tambah mahasiswa (NIM, nama lengkap, email, jenis kelamin, telepon, alamat, program studi, tahun akademik).
  - *Read*: tabel seluruh mahasiswa.
  - *Update*: edit data mahasiswa yang sudah tersimpan.
  - *Delete*: hapus data setelah konfirmasi.
- **Pencarian** mahasiswa berdasarkan NIM, nama, atau program studi.
- **Data referensi** program studi dan tahun akademik dari database, dipakai sebagai dropdown pada form.
- **Tampilan responsive** untuk desktop dan mobile (sidebar bisa dibuka/tutup di layar kecil).
- **Notifikasi toast** ketika aksi berhasil atau gagal.

**Di luar ruang lingkup versi ini:** registrasi/login mahasiswa, nilai, UKT, KRS/KHS, cetak PDF, dan grafik analisis kompleks.

---

## Status Pengerjaan

> Bagian ini diperbarui seiring progres. Terakhir diperbarui: **15 Desember 2026**.

| Komponen | File | Status |
|----------|------|:------:|
| Database & data contoh | `database.sql` | ✅ Selesai |
| Koneksi database (PDO) | `config/database.php` | ✅ Selesai |
| Fungsi bantu (session, CSRF, flash, validasi) | `includes/functions.php` | ✅ Selesai |
| Middleware login | `includes/auth.php` | ✅ Selesai |
| Layout (header, sidebar, footer) | `includes/header.php`, `sidebar.php`, `footer.php` | ✅ Selesai |
| Login & logout | `auth/login.php`, `auth/logout.php` | ✅ Selesai |
| Halaman awal (redirect) | `index.php` | ✅ Selesai |
| Dashboard | `dashboard.php` | ✅ Selesai |
| Daftar & pencarian mahasiswa | `students/index.php` | ✅ Selesai |
| Tambah mahasiswa | `students/create.php` | ✅ Selesai |
| Edit mahasiswa | `students/edit.php` | ✅ Selesai |
| Hapus mahasiswa | `students/delete.php` | ✅ Selesai |
| CSS, JavaScript, font lokal | `assets/` | ✅ Selesai |
| Screenshot & video demo | `docs/` | ⏳ Belum |

### Checklist Persyaratan

- [x] HTML, CSS, dan Bootstrap 5
- [x] JavaScript (validasi & interaksi)
- [x] Backend PHP Native
- [x] Database MySQL
- [x] Login dan logout
- [x] CRUD data mahasiswa
- [x] Pencarian mahasiswa
- [x] Dashboard
- [x] Responsive desktop dan mobile
- [x] Data ditampilkan dari database
- [x] `password_hash()` dan `password_verify()`
- [x] Prepared statements (PDO)
- [ ] Screenshot login dan dashboard
- [ ] Screenshot proses CRUD
- [ ] Screenshot hasil pengujian
- [ ] Source code ZIP dan database SQL
- [ ] README dan video demonstrasi 3–5 menit

---

## Struktur Folder

```
EduData/
├── assets/
│   ├── css/
│   │   ├── fonts.css            # Font lokal DM Sans & Manrope
│   │   └── style.css            # Gaya tampilan aplikasi
│   ├── fonts/                   # File font .woff2 + lisensi
│   ├── img/
│   ├── js/script.js             # Validasi form, toast, konfirmasi hapus, menu mobile
│   └── vendor/bootstrap/        # Bootstrap 5 (CSS & JS) versi lokal
├── auth/
│   ├── login.php                # Halaman & proses login
│   └── logout.php               # Proses logout
├── config/
│   ├── .htaccess                # Blokir akses langsung dari browser
│   └── database.php             # Koneksi PDO ke MySQL
├── includes/
│   ├── .htaccess                # Blokir akses langsung dari browser
│   ├── auth.php                 # Cek login, dipasang di setiap halaman internal
│   ├── functions.php            # Session, CSRF, flash message, validasi mahasiswa
│   ├── header.php               # <head> dan pembuka layout
│   ├── sidebar.php              # Sidebar navigasi & topbar
│   └── footer.php               # Toast notifikasi & script
├── students/
│   ├── index.php                # Daftar + pencarian mahasiswa
│   ├── create.php               # Form tambah
│   ├── edit.php                 # Form edit
│   └── delete.php               # Proses hapus (POST + CSRF)
├── dashboard.php                # Halaman dashboard
├── index.php                    # Arahkan ke login / dashboard
├── database.sql                 # Struktur & data awal database edudata_db
└── README.md
```

---

## Instalasi

### Prasyarat

- [XAMPP](https://www.apachefriends.org/) dengan PHP 8.0 atau lebih baru (diuji dengan PHP 8.2 dan MariaDB 10.4)
- Browser modern
- Git (opsional)

### Langkah-langkah

1. **Unduh source code**

   Clone repository ke folder `htdocs` XAMPP:

   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/kevinjonathan1207-bit/EduData.git
   ```

   Atau unduh ZIP dari GitHub, lalu ekstrak ke `C:\xampp\htdocs\EduData`.

2. **Jalankan XAMPP**

   Buka XAMPP Control Panel, lalu klik **Start** pada modul **Apache** dan **MySQL**.

3. **Import database**

   - Buka `http://localhost/phpmyadmin`.
   - Pilih tab **Import**, lalu pilih file `database.sql` dari folder proyek.
   - Klik **Import** (atau **Go**). File ini otomatis membuat database `edudata_db` beserta tabel dan data contohnya. File ini juga aman di-import ulang: tabel lama dihapus dulu, lalu dibuat lagi dengan data awal.

   Bisa juga lewat terminal:

   ```bash
   mysql -u root < database.sql
   ```

4. **Sesuaikan koneksi database (jika perlu)**

   Konfigurasi default di `config/database.php` mengikuti XAMPP:

   ```php
   $host     = 'localhost';
   $dbname   = 'edudata_db';
   $username = 'root';
   $password = '';
   ```

   Ubah nilainya jika MySQL di komputer Anda memakai user atau password lain.

5. **Buka aplikasi**

   ```
   http://localhost/EduData/
   ```

   Halaman ini otomatis mengarahkan ke login, atau ke dashboard jika sudah login.

### Akun Default

| Username | Email | Password |
|----------|-------|----------|
| `admin` | `admin@edudata.com` | `admin123` |

### Troubleshooting

| Masalah | Solusi |
|---------|--------|
| *"Koneksi database gagal…"* | Pastikan MySQL di XAMPP sudah berjalan dan `database.sql` sudah di-import. |
| *"Username/email atau kata sandi salah"* dengan akun default | Pastikan `database.sql` yang di-import adalah versi terbaru dari repo. |
| Login terkunci 60 detik | Terjadi setelah 5 kali gagal login. Tunggu sebentar lalu coba lagi. |
| Halaman tampil tanpa gaya | Pastikan folder `assets/` (termasuk `vendor/bootstrap/` dan `fonts/`) ikut tersalin. |
| Port 80 / 3306 bentrok | Ubah port Apache/MySQL di XAMPP, lalu akses misalnya `http://localhost:8080/EduData/`. |

---

## Penggunaan

1. **Login.** Buka halaman login, masukkan username atau email beserta password, lalu klik **Masuk**.
2. **Dashboard.** Setelah login, lihat ringkasan total mahasiswa, program studi, tahun akademik, sebaran mahasiswa per program studi, dan mahasiswa terbaru.
3. **Lihat data.** Pilih menu **Data mahasiswa** di sidebar untuk melihat tabel berisi No., NIM, Nama, Program Studi, Tahun Akademik, Email, dan Aksi.
4. **Cari data.** Ketik NIM, nama, atau program studi pada kolom pencarian. Kosongkan kolom untuk menampilkan semua data lagi.
5. **Tambah data.** Klik **Tambah Mahasiswa**, isi form, lalu klik **Simpan**.
6. **Edit data.** Klik **Edit** pada baris mahasiswa, ubah data, lalu klik **Simpan Perubahan**.
7. **Hapus data.** Klik **Hapus**, lalu konfirmasi pada dialog yang muncul.
8. **Logout.** Klik ikon keluar di bagian bawah sidebar.

Di layar kecil, sidebar dibuka dengan tombol **☰** di kiri atas.

### Aturan Validasi Form Mahasiswa

Validasi dilakukan di browser (JavaScript) dan diulang di server (PHP).

| Field | Aturan |
|-------|--------|
| NIM | Wajib, angka 8–20 digit, tidak boleh sama dengan NIM lain |
| Nama lengkap | Wajib, 3–100 karakter, hanya huruf dan tanda baca nama |
| Email | Wajib, format email valid, maksimal 100 karakter |
| Jenis kelamin | Wajib, `Laki-laki` atau `Perempuan` |
| Nomor telepon | Wajib, 10–15 digit (boleh diawali `+`) |
| Alamat | Wajib, 5–500 karakter |
| Program studi | Wajib, harus ada di tabel `study_programs` |
| Tahun akademik | Wajib, harus ada di tabel `academic_years` |

---

## Desain Database

Nama database: **`edudata_db`**

```
study_programs (1) ────< (N) students (N) >──── (1) academic_years

users  (berdiri sendiri, untuk autentikasi admin)
```

### `users`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT | Primary key, auto increment |
| username | VARCHAR(50) | Username admin, unik |
| email | VARCHAR(100) | Email admin, unik |
| password | VARCHAR(255) | Hash dari `password_hash()` |

### `study_programs`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT | Primary key, auto increment |
| program_code | VARCHAR(20) | Kode program studi, unik |
| program_name | VARCHAR(100) | Nama program studi |

Data awal: Informatika (IF), Sistem Informasi (SI), Teknologi Informasi (TI).

### `academic_years`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT | Primary key, auto increment |
| year_name | VARCHAR(20) | Tahun akademik, unik |

Data awal: 2024/2025, 2025/2026, 2026/2027.

### `students`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT | Primary key, auto increment |
| nim | VARCHAR(20) | Nomor Induk Mahasiswa, unik |
| full_name | VARCHAR(100) | Nama lengkap |
| email | VARCHAR(100) | Email mahasiswa |
| gender | ENUM | `Laki-laki` / `Perempuan` |
| phone | VARCHAR(20) | Nomor telepon |
| address | TEXT | Alamat |
| program_id | INT | Foreign key ke `study_programs.id` |
| academic_year_id | INT | Foreign key ke `academic_years.id` |
| created_at | TIMESTAMP | Waktu data dibuat |
| updated_at | TIMESTAMP | Waktu data terakhir diubah (otomatis) |

`database.sql` juga berisi 8 data mahasiswa contoh.

---

## Keamanan

| Mekanisme | Penerapan |
|-----------|-----------|
| Hash password | Password admin disimpan dengan `password_hash()` dan dicek dengan `password_verify()` |
| Prepared statements | Semua query memakai PDO prepared statement, dengan emulasi dimatikan |
| Proteksi halaman | `includes/auth.php` mengalihkan pengguna yang belum login ke halaman login |
| Session aman | Cookie `httponly` + `SameSite=Lax`, dan `session_regenerate_id()` saat login/logout |
| CSRF token | Setiap form POST membawa token yang diverifikasi dengan `hash_equals()` |
| Anti-XSS | Semua output di-escape dengan `htmlspecialchars()` (fungsi `e()`) |
| Batas percobaan login | 5 kali gagal → login dikunci 60 detik |
| Validasi ganda | Validasi di browser (JavaScript) dan di server (PHP) |
| Pesan error aman | Detail error database dicatat ke log, tidak ditampilkan ke pengguna |
| Proteksi folder | `config/` dan `includes/` ditolak jika dibuka langsung lewat browser (`.htaccess`) |

---

## Desain UI

Konsep: **Minimalist Admin Dashboard** dengan navigasi sidebar, tabel yang mudah dibaca, dan form ringkas.

| Elemen | Warna | Kode |
|--------|-------|------|
| Primary | Biru | `#2563EB` |
| Secondary | Abu-abu | `#64748B` |
| Background | Putih kebiruan | `#F8FAFC` |
| Surface / Card | Putih | `#FFFFFF` |
| Text | Biru gelap | `#1E293B` |
| Success | Hijau | `#16A34A` |
| Danger | Merah | `#DC2626` |

Font: **Manrope** (judul) dan **DM Sans** (teks), disimpan lokal di `assets/fonts/` sehingga tampilan tetap sama walau offline.

---

## Screenshot

> Simpan gambar di folder `docs/screenshots/`, lalu gambar akan muncul otomatis di sini.

| Halaman | Screenshot |
|---------|------------|
| Login | ![Login](docs/screenshots/login.png) |
| Dashboard | ![Dashboard](docs/screenshots/dashboard.png) |
| Data mahasiswa | ![Data mahasiswa](docs/screenshots/students.png) |
| Tambah mahasiswa | ![Tambah](docs/screenshots/create.png) |
| Edit mahasiswa | ![Edit](docs/screenshots/edit.png) |
| Hapus mahasiswa | ![Hapus](docs/screenshots/delete.png) |
| Pencarian | ![Pencarian](docs/screenshots/search.png) |
| Tampilan mobile | ![Mobile](docs/screenshots/mobile.png) |

### Hasil Pengujian

| No. | Skenario | Hasil yang Diharapkan | Status |
|:---:|----------|-----------------------|:------:|
| 1 | Login dengan akun benar | Masuk ke dashboard | ☐ |
| 2 | Login dengan password salah | Muncul pesan kesalahan | ☐ |
| 3 | Buka `dashboard.php` tanpa login | Dialihkan ke halaman login | ☐ |
| 4 | Tambah mahasiswa dengan data valid | Data tersimpan, muncul notifikasi berhasil | ☐ |
| 5 | Tambah mahasiswa dengan NIM yang sudah ada | Muncul pesan "NIM sudah terdaftar" | ☐ |
| 6 | Kirim form dengan field kosong | Muncul pesan validasi | ☐ |
| 7 | Edit data mahasiswa | Data berubah di tabel | ☐ |
| 8 | Hapus data mahasiswa | Muncul konfirmasi, data terhapus | ☐ |
| 9 | Cari berdasarkan NIM / nama / prodi | Tabel hanya menampilkan data yang cocok | ☐ |
| 10 | Buka di layar mobile | Layout menyesuaikan, sidebar bisa dibuka | ☐ |
| 11 | Logout | Kembali ke login, dashboard tidak bisa diakses | ☐ |

---

## Video Demonstrasi

Video demo (3–5 menit): **`tautan video`**

---

## Berkas Pengumpulan

| Berkas | Nama File |
|--------|-----------|
| Source code | `UAS_PemrogramanWeb_NIM_Nama.zip` |
| Database | `UAS_PemrogramanWeb_NIM_Nama.sql` |
| Laporan & screenshot | `UAS_PemrogramanWeb_NIM_Nama.pdf` |
| README | `README.md` (file ini) |
| Video demo | Tautan di bagian [Video Demonstrasi](#video-demonstrasi) |
