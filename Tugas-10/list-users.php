<?php

include("config.php");

// Ambil semua data user dari tabel users (termasuk foto_profil)
$sql         = "SELECT id, nama, email, foto_profil, created_at FROM users ORDER BY id ASC";
$query       = mysqli_query($db, $sql);
$total_users = mysqli_num_rows($query);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Akun | SMA Insan Cendekia Mandiri</title>
    <link rel="icon" href="asset/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .bg-biru {
            background-color: #1d3f91 !important;
        }

        .page-banner {
            background: linear-gradient(rgba(19, 43, 102, .85), rgba(19, 43, 102, .7)),
                        url('asset/perpustakaan.jpg') center/cover no-repeat;
        }

        .table thead th {
            background-color: #132b66;
            color: #fff;
        }

        .foto-tabel {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #dee2e6;
        }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <!-- Header -->
    <header class="bg-biru text-white p-3 shadow-sm">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <img src="asset/logo.png" alt="Logo" width="48" class="bg-white rounded-circle p-1 me-3 d-none d-sm-block">
                <div>
                    <h2 class="mb-0 h4">SMA Insan Cendekia Mandiri</h2>
                    <nav class="mt-2">
                        <a href="index.php" class="btn btn-outline-light btn-sm me-2">Beranda</a>
                        <a href="list-users.php" class="btn btn-light btn-sm me-2">Data Akun</a>
                        <a href="register.php" class="btn btn-outline-light btn-sm">Tambah Akun</a>
                    </nav>
                </div>
            </div>
            <div>
                <a href="dashboard.php" class="btn btn-warning btn-sm fw-semibold">Portal Sekolah</a>
            </div>
        </div>
    </header>

    <!-- Banner -->
    <section class="page-banner text-white py-4">
        <div class="container">
            <h3 class="fw-bold mb-1">
                <i class="bi bi-people-fill"></i> Manajemen Akun
            </h3>
            <p class="mb-0 opacity-75">Kelola data akun dan foto profil pengguna Portal Sekolah.</p>
        </div>
    </section>

    <!-- Konten Utama -->
    <div class="container mt-4">

        <!-- Notifikasi Alert -->
        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] == 'sukses_edit'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> Data user berhasil diperbarui!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif ($_GET['status'] == 'sukses_hapus'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> Data user berhasil dihapus!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif ($_GET['status'] == 'gagal'): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-x-circle-fill me-1"></i> Terjadi kesalahan dalam memproses data.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Tabel Daftar Akun -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0 fw-bold text-dark">Daftar Akun Pengguna</h4>
                    <small class="text-muted">
                        Total terdaftar: <span class="badge bg-primary"><?php echo $total_users; ?></span> pengguna
                    </small>
                </div>
                <a href="register.php" class="btn btn-success btn-sm">
                    <i class="bi bi-plus-lg"></i> Tambah Akun
                </a>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col" class="text-center" style="width: 65px;">No</th>
                                <th scope="col" class="text-center" style="width: 80px;">Foto</th>
                                <th scope="col">Nama Lengkap</th>
                                <th scope="col">Email</th>
                                <th scope="col">Tanggal Daftar</th>
                                <th scope="col" class="text-center" style="width: 180px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($total_users > 0): ?>
                                <?php
                                    $no = 1;
                                    while ($user = mysqli_fetch_assoc($query)):
                                        if (!empty($user['foto_profil']) && file_exists('uploads/' . $user['foto_profil'])) {
                                            $foto_user = 'uploads/' . htmlspecialchars($user['foto_profil']);
                                        } else {
                                            $foto_user = 'asset/default-avatar.svg';
                                        }
                                ?>
                                    <tr>
                                        <td class="text-center fw-semibold"><?php echo $no++; ?></td>
                                        <td class="text-center">
                                            <img src="<?php echo $foto_user; ?>" alt="Foto <?php echo htmlspecialchars($user['nama']); ?>" class="foto-tabel">
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($user['nama']); ?></div>
                                        </td>
                                        <td>
                                            <span class="text-muted">
                                                <i class="bi bi-envelope me-1"></i><?php echo htmlspecialchars($user['email']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-secondary">
                                                <i class="bi bi-calendar3 me-1"></i>
                                                <?php echo !empty($user['created_at']) ? date('d M Y, H:i', strtotime($user['created_at'])) : '-'; ?>
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="edit-user.php?id=<?php echo $user['id']; ?>" class="btn btn-primary">
                                                    <i class="bi bi-pencil-square"></i> Edit
                                                </a>
                                                <a href="hapus-user.php?id=<?php echo $user['id']; ?>"
                                                   class="btn btn-danger"
                                                   onclick="return confirm('Apakah kamu yakin ingin menghapus user: <?php echo htmlspecialchars(addslashes($user['nama'])); ?>?');">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Belum ada data user. Silakan <a href="register.php">tambah user baru</a>.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer bg-white d-flex justify-content-between align-items-center py-3">
                <span class="text-muted small">SMA Insan Cendekia Mandiri &middot; <?php echo $total_users; ?> akun</span>
                <a href="index.php" class="btn btn-outline-secondary btn-sm">&larr; Kembali ke Beranda</a>
            </div>
        </div>

    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-3 mt-auto">
        <div class="container d-flex justify-content-between">
            <div>
                <small>&copy; 2026 SMA Insan Cendekia Mandiri.</small>
            </div>
            <div>
                <a href="index.php#profil" class="text-white me-3 small">Profil</a>
                <a href="index.php#informasi" class="text-white small">Informasi</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
