<?php

include("config.php");

// Ambil semua data user dari tabel users
$sql = "SELECT id, nama, email, created_at FROM users ORDER BY id ASC";
$query = mysqli_query($db, $sql);
$total_users = mysqli_num_rows($query);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Akun | SMA Insan Cendekia Mandiri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<!-- Header -->
<header class="bg-primary text-white p-3 shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">SMA Insan Cendekia Mandiri</h2>
            <nav class="mt-2">
                <a href="index.php" class="btn btn-outline-light btn-sm me-2">Beranda</a>
                <a href="list-users.php" class="btn btn-light btn-sm me-2">Data Akun</a>
                <a href="register.php" class="btn btn-outline-light btn-sm">Tambah Akun</a>
            </nav>
        </div>
        <div>
            <a href="login.php" class="btn btn-warning btn-sm fw-semibold">Masuk</a>
        </div>
    </div>
</header>

<!-- Notifikasi Alert -->
<div class="container mt-4">
    <?php if (isset($_GET['status'])): ?>
        <?php if ($_GET['status'] == 'sukses_edit'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Data user berhasil diperbarui!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php elseif ($_GET['status'] == 'sukses_hapus'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Data user berhasil dihapus!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php elseif ($_GET['status'] == 'gagal'): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                Terjadi kesalahan dalam memproses data.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Main Content: Preview Tabel -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0 fw-bold text-dark">Daftar Akun Pengguna</h4>
                <small class="text-muted">Total terdaftar: <strong><?php echo $total_users; ?></strong> pengguna</small>
            </div>
            <a href="register.php" class="btn btn-success btn-sm">
                + Tambah Akun
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col" class="text-center" style="width: 70px;">No</th>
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
                            ?>
                                <tr>
                                    <td class="text-center fw-semibold"><?php echo $no++; ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?php echo htmlspecialchars($user['nama']); ?></div>
                                    </td>
                                    <td>
                                        <span class="text-muted"><?php echo htmlspecialchars($user['email']); ?></span>
                                    </td>
                                    <td>
                                        <small class="text-secondary">
                                            <?php echo !empty($user['created_at']) ? date('d M Y, H:i', strtotime($user['created_at'])) : '-'; ?>
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="edit-user.php?id=<?php echo $user['id']; ?>" class="btn btn-primary">
                                                Edit
                                            </a>
                                            <a href="hapus-user.php?id=<?php echo $user['id']; ?>" 
                                               class="btn btn-danger" 
                                               onclick="return confirm('Apakah kamu yakin ingin menghapus user: <?php echo htmlspecialchars(addslashes($user['nama'])); ?>?');">
                                                Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Belum ada data user. Silakan <a href="register.php">tambah user baru</a>.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white d-flex justify-content-between align-items-center py-3">
            <span class="text-muted small">SMA Insan Cendekia Mandiri · <?php echo $total_users; ?> akun</span>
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
            <a href="index.php#profil" class="text-white me-3">Profil</a>
            <a href="index.php#informasi" class="text-white">Informasi</a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
