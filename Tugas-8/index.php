<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SMA Insan Cendekia Mandiri</title>
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Header -->
<header class="bg-primary text-white p-3">
<div class="container d-flex justify-content-between align-items-center">
<div>
<h2 class="mb-0">SMA Insan Cendekia Mandiri</h2>
<nav class="mt-2">
<a href="index.php" class="btn btn-light btn-sm me-2">Beranda</a>
<a href="#profil" class="btn btn-outline-light btn-sm me-2">Profil</a>
<a href="#informasi" class="btn btn-outline-light btn-sm">Informasi</a>
</nav>
</div>
<div>
<a href="login.php" class="btn btn-warning btn-sm fw-semibold">Portal Sekolah &rarr;</a>
</div>
</div>
</header>

<!-- Notifikasi Status -->
<?php if (isset($_GET['status'])): ?>
<div class="container mt-3">
    <?php if ($_GET['status'] == 'login_sukses'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Login berhasil! Selamat datang.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($_GET['status'] == 'login_gagal'): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            Email atau password salah.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($_GET['status'] == 'register_sukses'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Registrasi berhasil! Silakan login.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($_GET['status'] == 'register_gagal'): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            Registrasi gagal. Silakan coba lagi.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($_GET['status'] == 'logout'): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            Kamu telah logout.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- Main Content -->
<div class="container my-4">
<div class="row">

<!-- Konten -->
<main class="col-12">
<h3 class="fw-bold mb-2">Selamat Datang</h3>
<p class="text-muted mb-4">SMA Insan Cendekia Mandiri mendukung tumbuhnya generasi yang berilmu, berkarakter, dan mandiri.</p>
<div class="row">
<div class="col-md-4 mb-3">
<div class="card shadow-sm h-100">
<div class="card-body">
<h5 class="card-title">Portal Sekolah</h5>
<p class="card-text">Masuk ke akun Anda untuk melanjutkan.</p>
<a href="login.php" class="btn btn-primary">Masuk</a>
</div>
</div>
</div>
<div class="col-md-4 mb-3">
<div class="card shadow-sm h-100">
<div class="card-body">
<h5 class="card-title">Buat Akun</h5>
<p class="card-text">Buat akun untuk mengakses layanan portal sekolah.</p>
<a href="register.php" class="btn btn-success">Daftar</a>
</div>
</div>
</div>
<div class="col-md-4 mb-3">
<div class="card shadow-sm h-100">
<div class="card-body">
<h5 class="card-title">Lingkungan Belajar</h5>
<p class="card-text">Kami percaya pendidikan berkembang melalui ilmu, karakter, dan kemandirian.</p>
<a href="#profil" class="btn btn-outline-primary">Kenali Sekolah</a>
</div>
</div>
</div>
</div>

<div class="card shadow-sm mt-3" id="profil">
<div class="card-body">
<h5 class="card-title">Profil Sekolah</h5>
<p class="card-text mb-0">Selamat datang di SMA Insan Cendekia Mandiri. Kami berkomitmen menghadirkan pendidikan yang mendorong siswa untuk terus belajar, mengembangkan potensi, dan membangun karakter positif.</p>
</div>
</div>
<div class="card shadow-sm mt-3" id="informasi">
<div class="card-body">
<h5 class="card-title">Informasi Sekolah</h5>
<p class="card-text mb-0">Untuk informasi lebih lanjut, silakan hubungi pihak sekolah atau gunakan Portal Sekolah.</p>
</div>
</div>
</main>

</div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white py-3">
<div class="container d-flex justify-content-between">
<div>
<small>&copy; 2026 SMA Insan Cendekia Mandiri.</small>
</div>
<div>
<a href="#profil" class="text-white me-3">Profil</a>
<a href="#informasi" class="text-white">Informasi</a>
</div>
</div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
