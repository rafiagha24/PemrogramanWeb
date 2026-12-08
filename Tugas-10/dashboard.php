<?php

session_start();
include("config.php");

// Kalau belum login, redirect ke halaman login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Ambil data terbaru user yang sedang login (termasuk foto_profil)
$id_login = (int)$_SESSION['user_id'];
$q_login  = mysqli_query($db, "SELECT nama, email, foto_profil FROM users WHERE id = $id_login");
$u_login  = mysqli_fetch_assoc($q_login);

if ($u_login) {
    $_SESSION['user_nama']  = $u_login['nama'];
    $_SESSION['user_email'] = $u_login['email'];
    $_SESSION['user_foto']  = $u_login['foto_profil'];
}

// Tentukan path foto profil (gunakan default jika belum upload)
if (!empty($_SESSION['user_foto']) && file_exists('uploads/' . $_SESSION['user_foto'])) {
    $foto_aktif = 'uploads/' . htmlspecialchars($_SESSION['user_foto']);
} else {
    $foto_aktif = 'asset/default-avatar.svg';
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Sekolah | SMA Insan Cendekia Mandiri</title>
    <link rel="icon" href="asset/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .bg-biru {
            background-color: #1d3f91 !important;
        }

        .text-oranye {
            color: #f28c28 !important;
        }

        .welcome {
            background: linear-gradient(rgba(19, 43, 102, .85), rgba(19, 43, 102, .65)),
                        url('asset/background-sekolah.jpg') center/cover no-repeat;
        }

        .avatar-header {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #fff;
        }

        .avatar-dashboard {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .25);
        }

        .menu-card img {
            height: 160px;
            object-fit: cover;
        }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <!-- Header -->
    <header class="bg-biru text-white p-3 shadow-sm">
        <div class="container d-flex justify-content-between align-items-center">
            <h2 class="mb-0 h4 d-flex align-items-center">
                <img src="asset/logo.png" alt="Logo" width="42" class="bg-white rounded-circle p-1 me-2">
                Portal Sekolah
            </h2>
            <div class="d-flex align-items-center">
                <img src="<?php echo $foto_aktif; ?>" alt="Foto Profil" class="avatar-header me-2">
                <span class="me-3 d-none d-sm-inline">
                    Halo, <strong><?php echo htmlspecialchars($_SESSION['user_nama']); ?></strong>!
                </span>
                <a href="logout.php" class="btn btn-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </header>

    <!-- Sambutan -->
    <section class="welcome text-white py-5">
        <div class="container text-center py-3">
            <img src="<?php echo $foto_aktif; ?>" alt="Foto Profil" class="avatar-dashboard mb-3">
            <h3 class="mb-2 fw-bold">🎉 Selamat datang!</h3>
            <p class="fs-5 mb-3">
                Kamu berhasil login sebagai<br>
                <strong class="text-oranye"><?php echo htmlspecialchars($_SESSION['user_nama']); ?></strong>
                (<?php echo htmlspecialchars($_SESSION['user_email']); ?>)
            </p>
            <a href="edit-user.php?id=<?php echo $id_login; ?>" class="btn btn-warning btn-sm fw-semibold">
                <i class="bi bi-camera-fill me-1"></i> Ubah Foto &amp; Profil Saya
            </a>
        </div>
    </section>

    <!-- Menu Portal -->
    <div class="container my-5">
        <div class="row justify-content-center g-4">

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 menu-card overflow-hidden">
                    <img src="asset/kelas.jpg" class="card-img-top" alt="Kelola Akun">
                    <div class="card-body text-center p-4">
                        <h5 class="fw-semibold">
                            <i class="bi bi-people-fill text-success"></i> Kelola Akun
                        </h5>
                        <p class="text-muted small">Lihat, ubah, dan hapus data akun pengguna portal.</p>
                        <a href="list-users.php" class="btn btn-success">Kelola Akun Pengguna</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 menu-card overflow-hidden">
                    <img src="asset/perpustakaan.jpg" class="card-img-top" alt="Beranda">
                    <div class="card-body text-center p-4">
                        <h5 class="fw-semibold">
                            <i class="bi bi-house-door-fill text-primary"></i> Beranda
                        </h5>
                        <p class="text-muted small">Kembali ke halaman utama website sekolah.</p>
                        <a href="index.php" class="btn btn-primary">Ke Beranda</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 menu-card overflow-hidden">
                    <img src="asset/olahraga.jpg" class="card-img-top" alt="Logout">
                    <div class="card-body text-center p-4">
                        <h5 class="fw-semibold">
                            <i class="bi bi-box-arrow-right text-danger"></i> Keluar
                        </h5>
                        <p class="text-muted small">Akhiri sesi dan keluar dari portal sekolah.</p>
                        <a href="logout.php" class="btn btn-outline-danger">Logout</a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-3 mt-auto">
        <div class="container d-flex justify-content-between flex-wrap">
            <small>&copy; 2026 SMA Insan Cendekia Mandiri.</small>
            <div>
                <a href="#" class="text-white me-3 small">Privacy</a>
                <a href="#" class="text-white me-3 small">Terms</a>
                <a href="#" class="text-white small">Support</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
