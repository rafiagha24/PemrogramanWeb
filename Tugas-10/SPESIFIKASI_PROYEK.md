# Spesifikasi Proyek Website — Tugas 10 (Portal Sekolah SMA Insan Cendekia Mandiri)

---

## 1. Nama Proyek
**Website Portal Sekolah — SMA Insan Cendekia Mandiri (dengan Fitur Upload Foto Profil)**

---

## 2. Deskripsi
Proyek ini adalah aplikasi web portal sekolah untuk **SMA Insan Cendekia Mandiri** yang dibangun menggunakan **PHP Native**, **MySQL**, dan **Bootstrap 5**. Website ini menyediakan halaman informasi profil sekolah, sistem autentikasi akun portal sekolah (*Register*, *Login*, *Logout*), halaman *dashboard* terproteksi sesi, manajemen data akun pengguna (**CRUD**: *Create, Read, Update, Delete*), serta fitur **Upload & Pengelolaan Foto Profil Akun**.

---

## 3. Tujuan
1. Menyediakan halaman informasi resmi sekolah (Beranda, Profil Sekolah, Fasilitas, dan Informasi Sekolah) dengan tampilan responsif.
2. Menerapkan sistem autentikasi pengguna portal sekolah menggunakan **PHP Session** dan enkripsi password.
3. Menerapkan pengelolaan data akun pengguna berbasis database MySQL (`mysqli`) dengan operasi lengkap **CRUD**.
4. Mengimplementasikan fitur **Upload File Gambar** (`multipart/form-data` & `$_FILES`) untuk mengatur, mengganti, dan menghapus foto profil pengguna secara aman.

---

## 4. Fitur Utama

### A. Front-End (HTML5, CSS, Bootstrap 5.3.3)
1. **Halaman Beranda Sekolah (`index.php`)**
   - Header navigasi menuju Beranda, Profil (`#profil`), Fasilitas (`#fasilitas`), Informasi (`#informasi`), dan tombol akses cepat ke Portal Sekolah (`login.php`).
   - Bagian kartu layanan, profil visi-misi, fasilitas sekolah, informasi prestasi, serta notifikasi *alert* dinamis berdasarkan parameter `?status=`.
2. **Halaman Masuk / Login (`login.php`) & Buat Akun / Register (`register.php`)**
   - Desain *split-screen* responsif dengan latar gambar dari folder `asset/` dan *floating form labels*.
   - Form pendaftaran mewajibkan upload **Foto Profil** lengkap dengan pratinjau (*live preview*) gambar sebelum dikirim.
3. **Halaman Portal Sekolah / Dashboard (`dashboard.php`)**
   - Halaman khusus pengguna yang telah login, menampilkan foto profil aktif di header dan banner sambutan, sapaan nama & email aktif, pintasan **Ubah Foto & Profil Saya**, serta menu navigasi.
4. **Halaman Data Akun (`list-users.php`)**
   - Tabel responsif daftar akun terdaftar yang menampilkan **Foto Profil** (atau avatar standar `asset/default-avatar.svg`), Nama Lengkap, Email, Tanggal Daftar, serta tombol Edit & Hapus.
5. **Halaman Edit Data Akun (`edit-user.php`)**
   - Form edit data akun yang sudah terisi nilai sebelumnya (*pre-filled*), pratinjau foto profil saat ini, input upload foto baru, opsi centang untuk menghapus foto profil, serta ubah password opsional.

### B. Back-End (PHP Native & MySQL)
1. **Koneksi & Skema Database (`config.php` & `database.sql`)**
   - Menghubungkan aplikasi ke MySQL (`tugas7_db`) menggunakan `mysqli_connect`, menyediakan skema tabel `users` beserta kolom `foto_profil`, serta migrasi otomatis kolom `foto_profil` bila tabel lama belum memilikinya.
2. **Proses Pendaftaran Akun & Upload Foto (`proses-register.php`)**
   - Validasi kecocokan password, pengecekan duplikasi email, validasi tipe gambar (`jpg`, `jpeg`, `png`, `webp`) & ukuran maksimal (`2 MB`), penyimpanan file dengan nama unik ke folder `uploads/`, *hashing* password, lalu penyimpanan ke tabel `users`.
3. **Proses Autentikasi & Sesi (`proses-login.php` & `logout.php`)**
   - Verifikasi email dan password menggunakan `password_verify()`, penyimpanan identitas beserta `foto_profil` ke `$_SESSION`, serta penghapusan sesi saat *logout*.
4. **Proses Pembaruan & Penghapusan Akun (`proses-edit-user.php` & `hapus-user.php`)**
   - Validasi email unik, penggantian atau penghapusan file foto lama (`unlink()`) di folder `uploads/` agar penyimpanan tetap bersih, serta penghapusan record beserta file fotonya saat akun dihapus.

---

## 5. Ruang Lingkup Proyek

### 1. Pengelolaan Data
- **Database:** MySQL (`tugas7_db`).
- **Tabel Utama (`users`):**
  - `id` (`INT`, `AUTO_INCREMENT`, `PRIMARY KEY`)
  - `nama` (`VARCHAR(100)`, `NOT NULL`)
  - `email` (`VARCHAR(100)`, `NOT NULL`, `UNIQUE`)
  - `password` (`VARCHAR(255)`, `NOT NULL`)
  - `foto_profil` (`VARCHAR(255)`, `DEFAULT NULL`)
  - `created_at` (`TIMESTAMP`, `DEFAULT CURRENT_TIMESTAMP`)
- **Penyimpanan File:** Folder `uploads/` untuk foto yang diunggah pengguna, dan `asset/default-avatar.svg` sebagai gambar profil bawaan jika pengguna belum mengunggah foto.
