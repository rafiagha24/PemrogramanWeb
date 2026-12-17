<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Portal Manajemen User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

    <main class="auth-wrapper">
        <section class="auth-brand">
            <div>
                <span class="brand-badge">Tugas 11 &bull; Pemrograman Web</span>
                <h1>Portal Manajemen User Multi-Role</h1>
                <p>Satu pintu masuk terpadu yang otomatis menyesuaikan halaman dashboard berdasarkan peran akun Anda.</p>

                <div class="role-pills">
                    <span class="role-pill">Admin</span>
                    <span class="role-pill">Pegawai</span>
                    <span class="role-pill">Pengurus</span>
                </div>
            </div>

            <div class="auth-footer-note">
                Implementasi Autentikasi PHP &amp; MySQLi
            </div>
        </section>

        <section class="auth-form-panel">
            <h2>Selamat Datang</h2>
            <p class="auth-subtitle">Silakan masukkan username dan password akun Anda.</p>

            <?php if (isset($_GET['pesan'])): ?>
                <?php if ($_GET['pesan'] === "gagal"): ?>
                    <div class="alert alert-danger">Username atau password tidak sesuai. Silakan coba lagi.</div>
                <?php elseif ($_GET['pesan'] === "belum_login"): ?>
                    <div class="alert alert-info">Sesi Anda belum aktif. Silakan login terlebih dahulu.</div>
                <?php elseif ($_GET['pesan'] === "logout"): ?>
                    <div class="alert alert-info">Anda berhasil keluar dari sistem.</div>
                <?php endif; ?>
            <?php endif; ?>

            <form action="cek_login.php" method="post">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-control"
                        placeholder="Masukkan username"
                        autocomplete="username"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >
                        <button type="button" class="toggle-pass" id="togglePass">Lihat</button>
                    </div>
                </div>

                <button type="submit" class="btn-primary">Masuk ke Dashboard</button>
            </form>
        </section>
    </main>

    <script>
        const toggleBtn = document.getElementById('togglePass');
        const passInput = document.getElementById('password');
        toggleBtn.addEventListener('click', () => {
            const isHidden = passInput.type === 'password';
            passInput.type = isHidden ? 'text' : 'password';
            toggleBtn.textContent = isHidden ? 'Sembunyi' : 'Lihat';
        });
    </script>

</body>
</html>
