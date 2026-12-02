<?php

session_start();

// Kalau belum login, redirect ke halaman login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Sekolah | SMA Insan Cendekia Mandiri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Header -->
<header class="bg-primary text-white p-3">
    <div class="container d-flex justify-content-between align-items-center">
        <h2 class="mb-0">Portal Sekolah</h2>
        <div>
            <span class="me-3">Halo, <strong><?php echo htmlspecialchars($_SESSION['user_nama']); ?></strong>!</span>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</header>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-body text-center py-5">
                    <h3 class="mb-3">🎉 Selamat datang!</h3>
                    <p class="text-muted fs-5">
                        Kamu berhasil login sebagai<br>
                        <strong><?php echo htmlspecialchars($_SESSION['user_nama']); ?></strong>
                        (<?php echo htmlspecialchars($_SESSION['user_email']); ?>)
                    </p>
                    <hr>
                    <a href="list-users.php" class="btn btn-success me-2">Kelola Akun Pengguna</a>
                    <a href="index.php" class="btn btn-primary me-2">Ke Beranda</a>
                    <a href="logout.php" class="btn btn-outline-danger">Logout</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white py-3 mt-5">
    <div class="container d-flex justify-content-between">
        <small>&copy; 2026 SMA Insan Cendekia Mandiri.</small>
        <div>
            <a href="#" class="text-white me-3">Privacy</a>
            <a href="#" class="text-white me-3">Terms</a>
            <a href="#" class="text-white">Support</a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
