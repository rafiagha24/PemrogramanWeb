<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | SMA Insan Cendekia Mandiri</title>
    <link rel="icon" href="asset/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .register {
            min-height: 100vh;
        }

        .bg-image {
            background: linear-gradient(rgba(19, 43, 102, .35), rgba(19, 43, 102, .85)),
                        url('asset/kelas.jpg') center/cover no-repeat;
            position: relative;
        }

        .bg-caption {
            position: absolute;
            bottom: 3rem;
            left: 3rem;
            right: 3rem;
            color: #fff;
        }

        .register-heading {
            font-weight: 600;
            color: #1d3f91;
        }

        .logo-form {
            width: 70px;
        }

        .avatar-preview {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #dee2e6;
        }

        .form-floating > .form-control:focus {
            border-color: #f28c28;
            box-shadow: 0 0 0 .25rem rgba(242, 140, 40, .25);
        }

        .btn-register {
            font-size: 0.95rem;
            letter-spacing: 0.05rem;
            padding: 0.75rem 1rem;
            background-color: #f28c28;
            border-color: #f28c28;
        }

        .btn-register:hover {
            background-color: #d97818;
            border-color: #d97818;
        }
    </style>
</head>
<body>

    <div class="container-fluid ps-md-0">
        <div class="row g-0">

            <!-- Kolom Kiri: Gambar Latar -->
            <div class="d-none d-md-flex col-md-4 col-lg-6 bg-image">
                <div class="bg-caption">
                    <h2 class="fw-bold">Bergabung Bersama Kami</h2>
                    <p class="mb-0 opacity-75">
                        Buat akun portal untuk mengakses seluruh layanan SMA Insan Cendekia Mandiri.
                    </p>
                </div>
            </div>

            <!-- Kolom Kanan: Form Pendaftaran -->
            <div class="col-md-8 col-lg-6">
                <div class="register d-flex align-items-center py-5">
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
                                <h3 class="register-heading mb-1">Buat Akun Portal Sekolah</h3>
                                <p class="text-muted mb-4">Isi data di bawah ini dengan benar.</p>

                                <!-- Notifikasi Error -->
                                <?php if (isset($_GET['error'])): ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                        <?php
                                            if ($_GET['error'] == 'email_exists') {
                                                echo "Email sudah terdaftar, gunakan email lain.";
                                            } elseif ($_GET['error'] == 'password_mismatch') {
                                                echo "Password dan konfirmasi password tidak cocok.";
                                            } elseif ($_GET['error'] == 'no_photo') {
                                                echo "Foto profil wajib diunggah!";
                                            } elseif ($_GET['error'] == 'invalid_type') {
                                                echo "Format foto tidak didukung! Gunakan JPG, JPEG, PNG, atau WEBP.";
                                            } elseif ($_GET['error'] == 'file_too_large') {
                                                echo "Ukuran foto terlalu besar! Maksimal 2 MB.";
                                            } elseif ($_GET['error'] == 'upload_failed') {
                                                echo "Gagal mengunggah foto profil. Silakan coba lagi.";
                                            } else {
                                                echo "Registrasi gagal, silakan coba lagi.";
                                            }
                                        ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php endif; ?>

                                <!-- Form Daftar (enctype multipart/form-data wajib untuk upload file) -->
                                <form action="proses-register.php" method="POST" enctype="multipart/form-data">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" id="floatingName" name="nama" placeholder="Nama Lengkap" required>
                                        <label for="floatingName">
                                            <i class="bi bi-person me-1"></i> Nama Lengkap
                                        </label>
                                    </div>

                                    <div class="form-floating mb-3">
                                        <input type="email" class="form-control" id="floatingInput" name="email" placeholder="nama@email.com" required>
                                        <label for="floatingInput">
                                            <i class="bi bi-envelope me-1"></i> Alamat email
                                        </label>
                                    </div>

                                    <div class="row g-2">
                                        <div class="col-sm-6">
                                            <div class="form-floating mb-3">
                                                <input type="password" class="form-control" id="floatingPassword" name="password" placeholder="Kata Sandi" required>
                                                <label for="floatingPassword">
                                                    <i class="bi bi-lock me-1"></i> Kata sandi
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-floating mb-3">
                                                <input type="password" class="form-control" id="floatingConfirmPassword" name="konfirmasi_password" placeholder="Konfirmasi Kata Sandi" required>
                                                <label for="floatingConfirmPassword">
                                                    <i class="bi bi-lock-fill me-1"></i> Konfirmasi
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Upload Foto Profil -->
                                    <div class="mb-3 p-3 border rounded bg-light">
                                        <label for="inputFoto" class="form-label fw-semibold small mb-2">
                                            <i class="bi bi-camera me-1"></i> Foto Profil <span class="text-danger">*</span>
                                        </label>
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="asset/default-avatar.svg" alt="Preview Foto" id="previewFoto" class="avatar-preview">
                                            <div class="flex-grow-1">
                                                <input class="form-control form-control-sm" type="file" id="inputFoto" name="foto_profil" accept=".jpg,.jpeg,.png,.webp" required>
                                                <div class="form-text small mb-0">
                                                    Wajib diisi. Format: JPG, PNG, atau WEBP (Maks. 2 MB)
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" value="" id="termsCheck" required>
                                        <label class="form-check-label" for="termsCheck">
                                            Saya menyetujui <a href="#" class="text-decoration-none">Syarat &amp; Ketentuan</a>
                                        </label>
                                    </div>

                                    <div class="d-grid gap-2">
                                        <button class="btn btn-lg btn-primary btn-register fw-bold mb-2" type="submit" name="daftar">
                                            <i class="bi bi-person-plus-fill me-1"></i> Daftar
                                        </button>

                                        <div class="text-center">
                                            <a class="small text-decoration-none" href="login.php">
                                                Sudah punya akun? <strong>Masuk</strong>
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
    <script>
        // Tampilkan pratinjau gambar saat pengguna memilih file foto
        document.getElementById('inputFoto').addEventListener('change', function (event) {
            const file = event.target.files[0];
            if (file) {
                document.getElementById('previewFoto').src = URL.createObjectURL(file);
            }
        });
    </script>
</body>
</html>
