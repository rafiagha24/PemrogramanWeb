<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | SMA Insan Cendekia Mandiri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .register {
            min-height: 100vh;
        }

        .bg-image {
            background-image: url('mount.jpg');
            background-size: cover;
            background-position: center;
        }

        .register-heading {
            font-weight: 300;
        }

        .btn-register {
            font-size: 0.9rem;
            letter-spacing: 0.05rem;
            padding: 0.75rem 1rem;
        }
    </style>
</head>
<body>
    <div class="container-fluid ps-md-0">
        <div class="row g-0">
            <div class="d-none d-md-flex col-md-4 col-lg-6 bg-image"></div>
            <div class="col-md-8 col-lg-6">
                <div class="register d-flex align-items-center py-5">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-9 col-lg-8 mx-auto">

                                <!-- Tombol Kembali -->
                                <div class="mb-4">
                                    <a href="index.php" class="text-decoration-none text-muted small">
                                        &larr; Kembali ke Beranda
                                    </a>
                                </div>

                                <h3 class="register-heading mb-4">Buat Akun Portal Sekolah</h3>

                                <!-- Notifikasi error -->
                                <?php if (isset($_GET['error'])): ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <?php
                                        if ($_GET['error'] == 'email_exists') echo "Email sudah terdaftar, gunakan email lain.";
                                        elseif ($_GET['error'] == 'password_mismatch') echo "Password dan konfirmasi password tidak cocok.";
                                        else echo "Registrasi gagal, silakan coba lagi.";
                                        ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php endif; ?>

                                <!-- Sign Up Form -->
                                <form action="proses-register.php" method="POST">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" id="floatingName" name="nama" placeholder="Nama Lengkap" required>
                                        <label for="floatingName">Nama Lengkap</label>
                                    </div>

                                    <div class="form-floating mb-3">
                                        <input type="email" class="form-control" id="floatingInput" name="email" placeholder="nama@email.com" required>
                                        <label for="floatingInput">Alamat email</label>
                                    </div>

                                    <div class="form-floating mb-3">
                                        <input type="password" class="form-control" id="floatingPassword" name="password" placeholder="Kata Sandi" required>
                                        <label for="floatingPassword">Kata sandi</label>
                                    </div>

                                    <div class="form-floating mb-3">
                                        <input type="password" class="form-control" id="floatingConfirmPassword" name="konfirmasi_password" placeholder="Konfirmasi Kata Sandi" required>
                                        <label for="floatingConfirmPassword">Konfirmasi kata sandi</label>
                                    </div>

                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" value="" id="termsCheck" required>
                                        <label class="form-check-label" for="termsCheck">
                                            Saya menyetujui <a href="#" class="text-decoration-none">Syarat &amp; Ketentuan</a>
                                        </label>
                                    </div>

                                    <div class="d-grid gap-2">
                                        <button class="btn btn-lg btn-primary btn-register fw-bold mb-2" type="submit" name="daftar">Daftar</button>

                                        <div class="text-center">
                                            <a class="small" href="login.php">Sudah punya akun? Masuk</a>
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
