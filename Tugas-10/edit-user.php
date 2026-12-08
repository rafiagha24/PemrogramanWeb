<?php

include("config.php");

// Cek apakah ada parameter id di URL
if (!isset($_GET['id'])) {
    header('Location: list-users.php');
    exit;
}

$id = (int)$_GET['id'];

// Ambil data user dari database
$sql   = "SELECT * FROM users WHERE id = $id";
$query = mysqli_query($db, $sql);
$user  = mysqli_fetch_assoc($query);

// Jika user tidak ditemukan
if (!$user) {
    die("User tidak ditemukan...");
}

// Tentukan foto profil saat ini
$punya_foto = !empty($user['foto_profil']) && file_exists('uploads/' . $user['foto_profil']);
$foto_saat_ini = $punya_foto ? 'uploads/' . htmlspecialchars($user['foto_profil']) : 'asset/default-avatar.svg';

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Akun | SMA Insan Cendekia Mandiri</title>
    <link rel="icon" href="asset/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .edit-page {
            min-height: 100vh;
        }

        .bg-image {
            background: linear-gradient(rgba(19, 43, 102, .35), rgba(19, 43, 102, .85)),
                        url('asset/perpustakaan.jpg') center/cover no-repeat;
            position: relative;
        }

        .bg-caption {
            position: absolute;
            bottom: 3rem;
            left: 3rem;
            right: 3rem;
            color: #fff;
        }

        .edit-heading {
            font-weight: 600;
            color: #1d3f91;
        }

        .avatar-edit {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #1d3f91;
        }

        .form-floating > .form-control:focus {
            border-color: #f28c28;
            box-shadow: 0 0 0 .25rem rgba(242, 140, 40, .25);
        }
    </style>
</head>
<body>

    <div class="container-fluid ps-md-0">
        <div class="row g-0">

            <!-- Kolom Kiri: Gambar Latar -->
            <div class="d-none d-md-flex col-md-4 col-lg-5 bg-image">
                <div class="bg-caption">
                    <h2 class="fw-bold">Perbarui Data Akun</h2>
                    <p class="mb-0 opacity-75">
                        Pastikan data akun dan foto profil pengguna Portal Sekolah selalu akurat.
                    </p>
                </div>
            </div>

            <!-- Kolom Kanan: Form Edit -->
            <div class="col-md-8 col-lg-7">
                <div class="edit-page d-flex align-items-center py-5">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-10 col-lg-9 mx-auto">

                                <!-- Tombol Kembali -->
                                <div class="mb-4">
                                    <a href="list-users.php" class="text-decoration-none text-muted small">
                                        <i class="bi bi-arrow-left"></i> Kembali ke Data Akun
                                    </a>
                                </div>

                                <img src="asset/logo.png" alt="Logo" width="70" class="mb-3">
                                <h3 class="edit-heading mb-1">
                                    <i class="bi bi-pencil-square"></i> Edit Akun Pengguna
                                </h3>
                                <p class="text-muted small mb-4">Perbarui informasi akun dan foto profil di bawah ini</p>

                                <!-- Notifikasi Error -->
                                <?php if (isset($_GET['error'])): ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                        <?php
                                            if ($_GET['error'] == 'email_exists') {
                                                echo "Email sudah digunakan oleh user lain!";
                                            } elseif ($_GET['error'] == 'invalid_type') {
                                                echo "Format foto tidak didukung! Gunakan JPG, JPEG, PNG, atau WEBP.";
                                            } elseif ($_GET['error'] == 'file_too_large') {
                                                echo "Ukuran foto terlalu besar! Maksimal 2 MB.";
                                            } elseif ($_GET['error'] == 'upload_failed') {
                                                echo "Gagal mengunggah foto profil. Silakan coba lagi.";
                                            } else {
                                                echo "Terjadi kesalahan saat menyimpan perubahan.";
                                            }
                                        ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php endif; ?>

                                <!-- Form Edit User (enctype multipart/form-data wajib untuk upload file) -->
                                <form action="proses-edit-user.php" method="POST" enctype="multipart/form-data">
                                    <input type="hidden" name="id" value="<?php echo $user['id']; ?>">

                                    <!-- Bagian Foto Profil -->
                                    <div class="mb-4 p-3 border rounded bg-light">
                                        <label for="inputFoto" class="form-label fw-semibold small mb-2">
                                            <i class="bi bi-person-bounding-box me-1"></i> Foto Profil Akun
                                        </label>
                                        <div class="d-flex align-items-center gap-3 flex-wrap">
                                            <img src="<?php echo $foto_saat_ini; ?>" alt="Foto Profil" id="previewFoto" class="avatar-edit">
                                            <div class="flex-grow-1">
                                                <input class="form-control form-control-sm" type="file" id="inputFoto" name="foto_profil" accept=".jpg,.jpeg,.png,.webp">
                                                <div class="form-text small">
                                                    Pilih gambar baru (JPG, PNG, WEBP, maks. 2 MB) untuk mengganti foto.
                                                </div>

                                                <?php if ($punya_foto): ?>
                                                    <div class="form-check mt-2">
                                                        <input class="form-check-input" type="checkbox" name="hapus_foto" value="1" id="hapusFotoCheck">
                                                        <label class="form-check-label small text-danger" for="hapusFotoCheck">
                                                            Hapus foto profil saat ini (kembali ke avatar standar)
                                                        </label>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-floating mb-3">
                                        <input type="text"
                                               class="form-control"
                                               id="floatingName"
                                               name="nama"
                                               placeholder="Full Name"
                                               value="<?php echo htmlspecialchars($user['nama']); ?>"
                                               required>
                                        <label for="floatingName">Nama Lengkap</label>
                                    </div>

                                    <div class="form-floating mb-3">
                                        <input type="email"
                                               class="form-control"
                                               id="floatingEmail"
                                               name="email"
                                               placeholder="name@example.com"
                                               value="<?php echo htmlspecialchars($user['email']); ?>"
                                               required>
                                        <label for="floatingEmail">Alamat Email</label>
                                    </div>

                                    <div class="form-floating mb-2">
                                        <input type="password"
                                               class="form-control"
                                               id="floatingPassword"
                                               name="password_baru"
                                               placeholder="Password Baru">
                                        <label for="floatingPassword">Password Baru (Opsional)</label>
                                    </div>
                                    <div class="form-text text-muted mb-4">
                                        *Biarkan kosong jika tidak ingin mengubah password lama.
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button class="btn btn-primary px-4 py-2 fw-semibold" type="submit" name="simpan">
                                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                                        </button>
                                        <a href="list-users.php" class="btn btn-outline-secondary px-4 py-2">
                                            Batal
                                        </a>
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
        // Pratinjau otomatis saat user memilih foto baru
        document.getElementById('inputFoto').addEventListener('change', function (event) {
            const file = event.target.files[0];
            if (file) {
                document.getElementById('previewFoto').src = URL.createObjectURL(file);
                const hapusCheck = document.getElementById('hapusFotoCheck');
                if (hapusCheck) {
                    hapusCheck.checked = false;
                }
            }
        });
    </script>
</body>
</html>
