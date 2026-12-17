<?php
session_start();

if (!isset($_SESSION['level']) || $_SESSION['level'] !== "pegawai") {
    header("Location: index.php?pesan=belum_login");
    exit;
}

$nama     = htmlspecialchars($_SESSION['nama'] ?? $_SESSION['username'], ENT_QUOTES, 'UTF-8');
$username = htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8');
$level    = htmlspecialchars($_SESSION['level'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pegawai — Portal Manajemen User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-page">

    <header class="topbar">
        <div class="topbar-brand">
            <span class="brand-dot" style="background: var(--pegawai-accent);"></span>
            <span>Portal Manajemen User</span>
        </div>
        <div class="topbar-right">
            <div class="user-chip">
                Login sebagai <strong><?php echo $username; ?></strong>
                <span class="badge badge-pegawai"><?php echo $level; ?></span>
            </div>
            <a href="logout.php" class="btn-logout">Keluar</a>
        </div>
    </header>

    <main class="dashboard-container">
        <section class="hero-card hero-pegawai">
            <div>
                <span class="role-badge-light">Area Pegawai</span>
                <h1>Halo, <?php echo $nama; ?>!</h1>
                <p>Selamat datang di dashboard operasional. Anda masuk sebagai <strong><?php echo $level; ?></strong>.</p>
            </div>
        </section>

        <section class="grid-cards">
            <div class="stat-card">
                <div class="stat-label">Status Sesi</div>
                <div class="stat-value">Aktif</div>
                <div class="stat-sub">Terautentikasi via session PHP</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Peran Akun</div>
                <div class="stat-value" style="text-transform: capitalize;"><?php echo $level; ?></div>
                <div class="stat-sub">Akses halaman operasional</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Akses Admin</div>
                <div class="stat-value">Dibatasi</div>
                <div class="stat-sub">Hanya untuk role admin</div>
            </div>
        </section>

        <section class="panel-card">
            <h2>Informasi Akun Anda</h2>
            <ul class="info-list">
                <li><span>Nama Lengkap</span><strong><?php echo $nama; ?></strong></li>
                <li><span>Username</span><strong><?php echo $username; ?></strong></li>
                <li><span>Level Akses</span><span class="badge badge-pegawai"><?php echo $level; ?></span></li>
            </ul>
        </section>
    </main>

    <footer class="dashboard-footer">
        Tugas 11 &bull; Implementasi Manajemen User Multi-Level dengan PHP &amp; MySQLi
    </footer>

</body>
</html>
