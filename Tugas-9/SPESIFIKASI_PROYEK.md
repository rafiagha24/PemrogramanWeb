# Spesifikasi Proyek Website — Tugas 8 (Portal Sekolah SMA Insan Cendekia Mandiri)

---

## 1. Nama Proyek
**Website Portal Sekolah — SMA Insan Cendekia Mandiri**

---

## 2. Deskripsi
Proyek ini adalah aplikasi web portal sekolah untuk **SMA Insan Cendekia Mandiri** yang dibangun menggunakan **PHP Native**, **MySQL**, dan **Bootstrap 5**. Website ini menyediakan halaman informasi profil sekolah, sistem autentikasi akun portal sekolah (*Register*, *Login*, *Logout*), halaman *dashboard* terproteksi sesi, serta fitur manajemen data akun pengguna (**CRUD**: *Create, Read, Update, Delete*).

---

## 3. Tujuan
1. Menyediakan halaman informasi resmi sekolah (Beranda, Profil Sekolah, dan Informasi Sekolah) dengan tampilan responsif.
2. Menerapkan sistem autentikasi pengguna portal sekolah menggunakan **PHP Session** dan enkripsi password.
3. Menerapkan pengelolaan data akun pengguna berbasis database MySQL (`mysqli`) dengan operasi lengkap **CRUD**.
4. Memisahkan peran **Front-End** (antarmuka pengguna) dan **Back-End** (logika bisnis, autentikasi, serta manajemen data).

---

## 4. Fitur Utama

### A. Front-End (HTML5, CSS, Bootstrap 5.3.3)
1. **Halaman Beranda Sekolah (`index.php`)**
   - Header navigasi menuju Beranda, Profil (`#profil`), Informasi (`#informasi`), dan tombol akses cepat ke Portal Sekolah (`login.php`).
   - Bagian kartu layanan: **Portal Sekolah** (Masuk), **Buat Akun** (Daftar), dan **Lingkungan Belajar** (Kenali Sekolah).
   - Bagian informasi statis **Profil Sekolah** dan **Informasi Sekolah**, serta notifikasi *alert* dinamis berdasarkan parameter `?status=`.
2. **Halaman Masuk / Login (`login.php`) & Buat Akun / Register (`register.php`)**
   - Desain *split-screen* responsif dengan latar gambar dari folder `asset/` dan *floating form labels*.
   - Validasi input form sisi klien (`required`, format `email`, dan `password`) serta tampilan pesan error.
3. **Halaman Portal Sekolah / Dashboard (`dashboard.php`)**
   - Halaman khusus pengguna yang telah login, menampilkan sapaan nama & email aktif, tombol menuju **Kelola Akun Pengguna** (`list-users.php`), Beranda, dan Logout.
4. **Halaman Data Akun (`list-users.php`)**
   - Tabel responsif daftar akun terdaftar (No, Nama Lengkap, Email, Tanggal Daftar, serta tombol Edit & Hapus dengan konfirmasi dialog).
5. **Halaman Edit Data Akun (`edit-user.php`)**
   - Form edit data akun yang sudah terisi nilai sebelumnya (*pre-filled*) beserta opsi ubah password secara opsional.

### B. Back-End (PHP Native & MySQL)
1. **Koneksi & Skema Database (`config.php` & `database.sql`)**
   - Menghubungkan aplikasi ke MySQL (`tugas7_db`) menggunakan `mysqli_connect` serta menyediakan skema tabel `users`.
2. **Proses Pendaftaran Akun (`proses-register.php`)**
   - Validasi kecocokan password & konfirmasi password, pengecekan duplikasi email, *hashing* password, lalu penyimpanan data ke tabel `users`.
3. **Proses Autentikasi & Sesi (`proses-login.php` & `logout.php`)**
   - Verifikasi email dan password menggunakan `password_verify()`, penyimpanan identitas ke `$_SESSION`, serta penghapusan sesi saat *logout*.
4. **Proses Pembaruan & Penghapusan Akun (`proses-edit-user.php` & `hapus-user.php`)**
   - Validasi agar email tidak bentrok dengan pengguna lain saat diubah, pembaruan data (dengan atau tanpa ganti password), dan penghapusan record berdasarkan `id`.

---

## 5. Ruang Lingkup Proyek

### 1. Pengelolaan Data
- **Database:** MySQL (`tugas7_db`).
- **Tabel Utama (`users`):**
  - `id` (`INT`, `AUTO_INCREMENT`, `PRIMARY KEY`)
  - `nama` (`VARCHAR(100)`, `NOT NULL`)
  - `email` (`VARCHAR(100)`, `NOT NULL`, `UNIQUE`)
  - `password` (`VARCHAR(255)`, `NOT NULL`)
  - `created_at` (`TIMESTAMP`, `DEFAULT CURRENT_TIMESTAMP`)
- **Operasi CRUD:**
  - *Create*: Pendaftaran akun baru melalui `register.php` → `proses-register.php`.
  - *Read*: Penampilan seluruh data akun di `list-users.php`.
  - *Update*: Pengubahan nama, email, dan/atau password melalui `edit-user.php` → `proses-edit-user.php`.
  - *Delete*: Penghapusan akun berdasarkan `id` melalui `hapus-user.php`.

### 2. Logika Bisnis
- **Pendaftaran Akun:** Password dan konfirmasi password wajib cocok; email yang sudah terdaftar ditolak oleh sistem.
- **Pembaruan Profil Akun:** Email baru tidak boleh sama dengan email milik akun lain (`id != $id`). Jika password baru dikosongkan, password lama tetap dipertahankan.
- **Kontrol Akses Portal:** Halaman `dashboard.php` hanya dapat diakses oleh pengguna yang sudah login (`$_SESSION['user_id']`); pengguna yang belum login otomatis diarahkan ke `login.php`.
- **Umpan Balik Sistem:** Setiap proses mengembalikan status/error melalui query string untuk menampilkan notifikasi kepada pengguna.

### 3. Authentifikasi dan Security
- **Enkripsi Password:** Password di-hash menggunakan `password_hash(..., PASSWORD_DEFAULT)` dan diverifikasi dengan `password_verify()`.
- **Manajemen Sesi:** Menggunakan `session_start()` untuk menyimpan data login (`user_id`, `user_nama`, `user_email`) dan `session_destroy()` saat keluar.
- **Proteksi XSS:** Output data pengguna ke HTML dibungkus dengan `htmlspecialchars()`.
- **Sanitasi Input:** Parameter `id` dikonversi ke integer `(int)` dan input string pada pembaruan data disaring dengan `mysqli_real_escape_string()`.
- **Rekomendasi Pengembangan Keamanan:** Migrasi seluruh query ke *Prepared Statements* (`mysqli_prepare`), penambahan *CSRF Token* pada form, serta pembatasan akses `list-users.php`, `edit-user.php`, dan `hapus-user.php` agar hanya dapat diakses oleh pengguna/admin yang sudah login.

### 4. API (*Application Programming Interface*)
- **Kondisi Saat Ini:** Aplikasi berjalan secara *monolithic server-side rendering* (PHP langsung merender HTML tanpa konsumsi endpoint JSON eksternal).
- **Ruang Lingkup & Rencana Integrasi API:**
  - **Payment Gateway API (Pembayaran Sekolah):** Dapat diintegrasikan dengan **Midtrans** atau **Xendit** melalui HTTP Request (`cURL`) untuk pembayaran SPP, uang gedung, atau pendaftaran siswa baru (PPDB) lengkap dengan *webhook/callback* otomatis ke database.
  - **Internal REST API (JSON):** Menyediakan endpoint JSON untuk data siswa, akun, atau pengumuman sekolah agar dapat diakses oleh aplikasi *mobile* sekolah.
  - **Notification / Email API:** Integrasi layanan email (SMTP/Mailgun) atau WhatsApp Gateway untuk notifikasi tagihan, verifikasi akun, dan reset password.

---

## 6. Rencana Implementasi

| Tahap | Kegiatan | Output / File Terkait | Status |
|---|---|---|---|
| **Tahap 1: Perancangan Database** | Menyiapkan database `tugas7_db`, tabel `users`, dan koneksi MySQL. | `database.sql`, `config.php` | Selesai |
| **Tahap 2: Front-End Portal Sekolah** | Membangun halaman beranda sekolah, profil, informasi, login, dan register dengan Bootstrap 5. | `index.php`, `login.php`, `register.php`, `asset/` | Selesai |
| **Tahap 3: Autentikasi & Session** | Mengimplementasikan register, login, proteksi dashboard portal sekolah, dan logout. | `proses-register.php`, `proses-login.php`, `dashboard.php`, `logout.php` | Selesai |
| **Tahap 4: Manajemen Akun (CRUD)** | Menyediakan halaman daftar akun, form edit, serta proses update dan hapus data. | `list-users.php`, `edit-user.php`, `proses-edit-user.php`, `hapus-user.php` | Selesai |
| **Tahap 5: Penguatan Keamanan** | Migrasi query ke *Prepared Statements* dan proteksi sesi untuk halaman pengelolaan akun. | Pembaruan file proses & halaman admin | Dalam Pengembangan |
| **Tahap 6: Integrasi API Sekolah** | Menghubungkan portal dengan Payment Gateway (pembayaran SPP/PPDB) dan REST API JSON. | Modul `api/` & *webhook* pembayaran | Rencana Lanjutan |
