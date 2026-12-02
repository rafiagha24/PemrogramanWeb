<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pertemuan 7</title>
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Header -->
<header class="bg-primary text-white p-3">
<div class="container d-flex justify-content-between align-items-center">
<div>
<h2 class="mb-0">Pertemuan 7</h2>
<nav class="mt-2">
<a href="index.php" class="btn btn-light btn-sm me-2">Home</a>
<a href="list-users.php" class="btn btn-outline-light btn-sm me-2">Data Users</a>
<a href="#" class="btn btn-outline-light btn-sm me-2">About</a>
<a href="#" class="btn btn-outline-light btn-sm">Contact</a>
</nav>
</div>
<div>
<a href="list-users.php" class="btn btn-warning btn-sm fw-semibold">Lihat Tabel Users &rarr;</a>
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
<main class="col-md-9">
<h3 class="fw-bold mb-3">Konten</h3>
<div class="row">
<div class="col-md-4 mb-3">
<div class="card bg-dark text-white h-100">
<div class="card-body">
<h5 class="card-title">Login</h5>
<p class="card-text">Click here to log in to your account. Benefit of login is to access many things.</p>
<a href="login.php" class="btn btn-primary">Login</a>
</div>
</div>
</div>
<div class="col-md-4 mb-3">
<div class="card bg-dark text-white h-100">
<div class="card-body">
<h5 class="card-title">Register</h5>
<p class="card-text">If you don't have an account yet, click here to create a new one.</p>
<a href="register.php" class="btn btn-success">Register</a>
</div>
</div>
</div>
<div class="col-md-4 mb-3">
<div class="card bg-dark text-white h-100">
<div class="card-body">
<h5 class="card-title">Data Users</h5>
<p class="card-text">Lihat preview tabel seluruh data user yang terdaftar, edit atau kelola.</p>
<a href="list-users.php" class="btn btn-info text-white">Lihat Tabel</a>
</div>
</div>
</div>
</div>

<div class="card bg-dark text-white mt-3">
<div class="card-body">
<h5 class="card-title">Main Article</h5>
<p class="card-text">
Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium.<br>
Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni
dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia
dolor sit amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore
et dolore magnam aliquam quaerat voluptatem. lorem ipsum dolor sit amet, consectetur adipiscing elit,
sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
</p>
</div>
</div>
</main>

</div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white py-3">
<div class="container d-flex justify-content-between">
<div>
<small>&copy; 2024 Rafi Atha Maulana. All rights reserved.</small>
</div>
<div>
<a href="#" class="text-white me-3">Privacy</a>
<a href="#" class="text-white me-3">Terms</a>
<a href="#" class="text-white">Support</a>
</div>
</div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
