<?php

include("config.php");

// Cek apakah ada parameter id di URL
if (!isset($_GET['id'])) {
    header('Location: list-users.php');
    exit;
}

$id = (int)$_GET['id'];

// Ambil data user dari database
$sql = "SELECT * FROM users WHERE id = $id";
$query = mysqli_query($db, $sql);
$user = mysqli_fetch_assoc($query);

// Jika user tidak ditemukan
if (!$user) {
    die("User tidak ditemukan...");
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Akun | SMA Insan Cendekia Mandiri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .edit-page {
            min-height: 100vh;
        }

        .bg-image {
            background-image: url('mount.jpg');
            background-size: cover;
            background-position: center;
        }

        .edit-heading {
            font-weight: 400;
        }
    </style>
</head>
<body>
    <div class="container-fluid ps-md-0">
        <div class="row g-0">
            <div class="d-none d-md-flex col-md-4 col-lg-5 bg-image"></div>
            <div class="col-md-8 col-lg-7">
                <div class="edit-page d-flex align-items-center py-5">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-10 col-lg-9 mx-auto">

                                <!-- Tombol Kembali -->
                                <div class="mb-4">
                                    <a href="list-users.php" class="text-decoration-none text-muted small">
                                        &larr; Kembali ke Data Akun
                                    </a>
                                </div>

                                <h3 class="edit-heading mb-1">Edit Akun Pengguna</h3>
                                <p class="text-muted small mb-4">Perbarui informasi akun di bawah ini</p>

                                <?php if (isset($_GET['error']) && $_GET['error'] == 'email_exists'): ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        Email sudah digunakan oleh user lain!
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php endif; ?>

                                <!-- Form Edit User -->
                                <form action="proses-edit-user.php" method="POST">
                                    <input type="hidden" name="id" value="<?php echo $user['id']; ?>">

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
                                            Simpan Perubahan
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
</body>
</html>
