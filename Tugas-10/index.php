<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SMA Insan Cendekia Mandiri</title>
    <link rel="icon" href="asset/logo.png">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .bg-biru {
            background-color: #1d3f91 !important;
        }

        .text-oranye {
            color: #f28c28 !important;
        }

        .btn-oranye {
            background-color: #f28c28;
            border-color: #f28c28;
            color: #fff;
        }

        .btn-oranye:hover {
            background-color: #d97818;
            border-color: #d97818;
            color: #fff;
        }

        /* Banner */
        .hero {
            background: linear-gradient(rgba(19, 43, 102, .75), rgba(19, 43, 102, .75)),
                        url('asset/background-sekolah.jpg') center/cover no-repeat;
        }

        /* Gambar kartu */
        .card-img-top {
            height: 190px;
            object-fit: cover;
        }

        .foto-fasilitas {
            height: 220px;
            object-fit: cover;
        }

        .foto-profil {
            width: 100%;
            height: 100%;
            min-height: 280px;
            object-fit: cover;
        }
    </style>
</head>
<body class="bg-light">

    <!-- Header -->
    <header class="bg-biru text-white p-3">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <img src="asset/logo.png" alt="Logo" width="55" class="me-3 d-none d-sm-block">
                <div>
                    <h2 class="mb-0 h3">SMA Insan Cendekia Mandiri</h2>
                    <nav class="mt-2">
                        <a href="index.php" class="btn btn-light btn-sm me-2">Beranda</a>
                        <a href="#profil" class="btn btn-outline-light btn-sm me-2">Profil</a>
                        <a href="#fasilitas" class="btn btn-outline-light btn-sm me-2">Fasilitas</a>
                        <a href="#informasi" class="btn btn-outline-light btn-sm">Informasi</a>
                    </nav>
                </div>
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

    <!-- Banner -->
    <section class="hero text-white text-center py-5">
        <div class="container py-4">
            <h1 class="fw-bold mb-3">
                Selamat Datang di <span class="text-oranye">SMA Insan Cendekia Mandiri</span>
            </h1>
            <p class="lead mb-4">Mendukung tumbuhnya generasi yang berilmu, berkarakter, dan mandiri.</p>
            <a href="register.php" class="btn btn-oranye btn-lg me-2">Daftar Sekarang</a>
            <a href="#profil" class="btn btn-outline-light btn-lg">Kenali Sekolah</a>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container my-4">
        <div class="row">
            <main class="col-12">

                <!-- Layanan Sekolah -->
                <h3 class="fw-bold mb-2">Layanan Sekolah</h3>
                <p class="text-muted mb-4">Akses layanan Portal Sekolah dengan mudah.</p>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="card shadow-sm h-100">
                            <img src="asset/portal-siswa.jpg" class="card-img-top" alt="Portal Sekolah">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="bi bi-box-arrow-in-right text-primary"></i> Portal Sekolah
                                </h5>
                                <p class="card-text">Masuk ke akun Anda untuk melanjutkan.</p>
                                <a href="login.php" class="btn btn-primary">Masuk</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <div class="card shadow-sm h-100">
                            <img src="asset/kelas.jpg" class="card-img-top" alt="Buat Akun">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="bi bi-person-plus text-success"></i> Buat Akun
                                </h5>
                                <p class="card-text">Buat akun untuk mengakses layanan portal sekolah.</p>
                                <a href="register.php" class="btn btn-success">Daftar</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <div class="card shadow-sm h-100">
                            <img src="asset/perpustakaan.jpg" class="card-img-top" alt="Lingkungan Belajar">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="bi bi-book text-warning"></i> Lingkungan Belajar
                                </h5>
                                <p class="card-text">Kami percaya pendidikan berkembang melalui ilmu, karakter, dan kemandirian.</p>
                                <a href="#profil" class="btn btn-outline-primary">Kenali Sekolah</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profil Sekolah -->
                <div class="card shadow-sm mt-3 overflow-hidden" id="profil">
                    <div class="row g-0">
                        <div class="col-md-5">
                            <img src="asset/kelas.jpg" class="foto-profil" alt="Kegiatan belajar di kelas">
                        </div>
                        <div class="col-md-7">
                            <div class="card-body p-4">
                                <h5 class="card-title fw-bold">Profil Sekolah</h5>
                                <p class="card-text">
                                    Selamat datang di SMA Insan Cendekia Mandiri. Kami berkomitmen menghadirkan pendidikan yang mendorong siswa untuk terus belajar, mengembangkan potensi, dan membangun karakter positif.
                                </p>
                                <h6 class="fw-semibold mt-3">Visi</h6>
                                <p class="text-muted">
                                    Menjadi sekolah berasrama yang melahirkan generasi berkarakter, visioner, dan mandiri.
                                </p>
                                <h6 class="fw-semibold">Misi</h6>
                                <ul class="text-muted mb-0">
                                    <li>Menyelenggarakan pembelajaran yang aktif dan kreatif.</li>
                                    <li>Membentuk karakter disiplin melalui pendidikan berasrama.</li>
                                    <li>Mengembangkan minat dan bakat siswa melalui kegiatan ekstrakurikuler.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fasilitas -->
                <div class="mt-4" id="fasilitas">
                    <h3 class="fw-bold mb-3">Fasilitas Sekolah</h3>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="card shadow-sm h-100">
                                <img src="asset/perpustakaan.jpg" class="foto-fasilitas card-img-top" alt="Perpustakaan">
                                <div class="card-body">
                                    <h6 class="fw-semibold mb-1">Perpustakaan</h6>
                                    <small class="text-muted">Ruang baca nyaman dengan beragam koleksi buku.</small>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="card shadow-sm h-100">
                                <img src="asset/laboratorium.jpg" class="foto-fasilitas card-img-top" alt="Gedung Asrama">
                                <div class="card-body">
                                    <h6 class="fw-semibold mb-1">Gedung Asrama</h6>
                                    <small class="text-muted">Fasilitas asrama yang nyaman untuk para siswa.</small>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="card shadow-sm h-100">
                                <img src="asset/olahraga.jpg" class="foto-fasilitas card-img-top" alt="Lapangan Olahraga">
                                <div class="card-body">
                                    <h6 class="fw-semibold mb-1">Lapangan Olahraga</h6>
                                    <small class="text-muted">Lapangan luas untuk sepak bola dan kegiatan olahraga siswa.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informasi Sekolah -->
                <div class="card shadow-sm mt-3" id="informasi">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-7">
                                <h5 class="card-title fw-bold">Informasi Sekolah</h5>
                                <p class="card-text">
                                    Untuk informasi lebih lanjut, silakan hubungi pihak sekolah atau gunakan Portal Sekolah.
                                </p>
                                <ul class="list-group list-group-flush mb-3">
                                    <li class="list-group-item px-0">
                                        <i class="bi bi-trophy-fill text-warning me-2"></i>
                                        <strong>Juara 3 EUREKA! ITB 2024</strong><br>
                                        <small class="text-muted">Scientific Writing Competition tingkat SMA/Sederajat.</small>
                                    </li>
                                    <li class="list-group-item px-0">
                                        <i class="bi bi-megaphone-fill text-primary me-2"></i>
                                        <strong>Penerimaan Peserta Didik Baru</strong><br>
                                        <small class="text-muted">Informasi pendaftaran dapat diakses melalui Portal Sekolah.</small>
                                    </li>
                                </ul>
                                <p class="small text-muted mb-1">
                                    <i class="bi bi-globe me-1"></i> www.sekolahicm.sch.id
                                </p>
                                <p class="small text-muted mb-0">
                                    <i class="bi bi-instagram me-1"></i> @icmbs_official
                                </p>
                            </div>
                            <div class="col-md-5 mt-3 mt-md-0 text-center">
                                <img src="asset/prestasi.jpg" class="img-fluid rounded shadow-sm" style="max-height: 420px;" alt="Prestasi EUREKA ITB 2024">
                            </div>
                        </div>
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
