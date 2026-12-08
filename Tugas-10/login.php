<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | SMA Insan Cendekia Mandiri</title>
    <link rel="icon" href="asset/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .login {
            min-height: 100vh;
        }

        .bg-image {
            background: linear-gradient(rgba(19, 43, 102, .35), rgba(19, 43, 102, .85)),
                        url('asset/portal-siswa.jpg') center/cover no-repeat;
            position: relative;
        }

        .bg-caption {
            position: absolute;
            bottom: 3rem;
            left: 3rem;
            right: 3rem;
            color: #fff;
        }

        .login-heading {
            font-weight: 600;
            color: #1d3f91;
        }

        .logo-form {
            width: 70px;
        }

        .form-floating > .form-control:focus {
            border-color: #f28c28;
            box-shadow: 0 0 0 .25rem rgba(242, 140, 40, .25);
        }

        .btn-login {
            font-size: 0.95rem;
            letter-spacing: 0.05rem;
            padding: 0.75rem 1rem;
            background-color: #1d3f91;
            border-color: #1d3f91;
        }

        .btn-login:hover {
            background-color: #132b66;
            border-color: #132b66;
        }
    </style>
</head>
<body>

    <div class="container-fluid ps-md-0">
        <div class="row g-0">

            <!-- Kolom Kiri: Gambar Latar -->
            <div class="d-none d-md-flex col-md-4 col-lg-6 bg-image">
                <div class="bg-caption">
                    <h2 class="fw-bold">Belajar Lebih Mudah</h2>
                    <p class="mb-0 opacity-75">
                        Akses informasi akademik, pengumuman, dan layanan sekolah dalam satu portal.
                    </p>
                </div>
            </div>

            <!-- Kolom Kanan: Form Login -->
            <div class="col-md-8 col-lg-6">
                <div class="login d-flex align-items-center py-5">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-9 col-lg-8 mx-auto">

                                <!-- Tombol Kembali -->
                                <div class="mb-4">
                                    <a href="index.php" class="text-decoration-none text-muted small">
                                        <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                                    </a>
                                </div>

                                <img src="asset/logo.png" alt="Logo" class="logo-form mb-3">
                                <h3 class="login-heading mb-1">Portal SMA Insan Cendekia Mandiri</h3>
                                <p class="text-muted mb-4">Silakan masuk menggunakan akun Anda.</p>

                                <!-- Notifikasi Error -->
                                <?php if (isset($_GET['error'])): ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Email atau password salah.
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php endif; ?>

                                <!-- Form Masuk -->
                                <form action="proses-login.php" method="POST">
                                    <div class="form-floating mb-3">
                                        <input type="email" class="form-control" id="floatingInput" name="email" placeholder="name@example.com" required>
                                        <label for="floatingInput">
                                            <i class="bi bi-envelope me-1"></i> Alamat email
                                        </label>
                                    </div>

                                    <div class="form-floating mb-3">
                                        <input type="password" class="form-control" id="floatingPassword" name="password" placeholder="Password" required>
                                        <label for="floatingPassword">
                                            <i class="bi bi-lock me-1"></i> Kata sandi
                                        </label>
                                    </div>

                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" value="" id="rememberPasswordCheck">
                                        <label class="form-check-label" for="rememberPasswordCheck">
                                            Ingat saya
                                        </label>
                                    </div>

                                    <div class="d-grid gap-2">
                                        <button class="btn btn-lg btn-primary btn-login fw-bold mb-2" type="submit" name="login">
                                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                                        </button>

                                        <div class="text-center">
                                            <a class="small text-decoration-none" href="register.php">
                                                Belum punya akun? <strong>Daftar</strong>
                                            </a>
                                        </div>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
