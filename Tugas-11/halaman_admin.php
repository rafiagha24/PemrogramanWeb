<?php
session_start();

if (!isset($_SESSION['level']) || $_SESSION['level'] !== "admin") {
    header("Location: index.php?pesan=belum_login");
    exit;
}

include 'koneksi.php';

$users = [];
$counts = ['admin' => 0, 'pegawai' => 0, 'pengurus' => 0];
$query = mysqli_query($koneksi, "SELECT id, nama, username, level FROM user ORDER BY id ASC");
if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        $users[] = $row;
        if (isset($counts[$row['level']])) {
            $counts[$row['level']]++;
        }
    }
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
    <title>Dashboard Admin — Portal Manajemen User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-page">

    <header class="topbar">
        <div class="topbar-brand">
            <span class="brand-dot" style="background: var(--admin-accent);"></span>
            <span>Portal Manajemen User</span>
        </div>
        <div class="topbar-right">
            <div class="user-chip">
                Login sebagai <strong><?php echo $username; ?></strong>
                <span class="badge badge-admin"><?php echo $level; ?></span>
            </div>
            <a href="logout.php" class="btn-logout">Keluar</a>
        </div>
    </header>

    <main class="dashboard-container">
        <section class="hero-card hero-admin">
            <div>
                <span class="role-badge-light">Panel Administrator</span>
                <h1>Halo, <?php echo $nama; ?>!</h1>
                <p>Anda masuk dengan hak akses <strong><?php echo $level; ?></strong>. Anda dapat memantau seluruh akun terdaftar di sistem.</p>
            </div>
        </section>

        <section class="grid-cards">
            <div class="stat-card">
                <div class="stat-label">Total Akun</div>
                <div class="stat-value"><?php echo count($users); ?></div>
                <div class="stat-sub">Seluruh user terdaftar</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Admin</div>
                <div class="stat-value"><?php echo $counts['admin']; ?></div>
                <div class="stat-sub">Akses penuh sistem</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Pegawai</div>
                <div class="stat-value"><?php echo $counts['pegawai']; ?></div>
                <div class="stat-sub">Akses operasional</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Pengurus</div>
                <div class="stat-value"><?php echo $counts['pengurus']; ?></div>
                <div class="stat-sub">Akses koordinasi</div>
            </div>
        </section>

        <section class="panel-card">
            <h2>Daftar User Terdaftar</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Lengkap</th>
                            <th>Username</th>
                            <th>Level</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <?php
                            $lvl = htmlspecialchars($u['level'], ENT_QUOTES, 'UTF-8');
                            $badgeClass = in_array($u['level'], ['admin', 'pegawai', 'pengurus'], true) ? 'badge-' . $u['level'] : '';
                            ?>
                            <tr>
                                <td>#<?php echo (int)$u['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($u['nama'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                <td><?php echo htmlspecialchars($u['username'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><span class="badge <?php echo $badgeClass; ?>"><?php echo $lvl; ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer class="dashboard-footer">
        Tugas 11 &bull; Implementasi Manajemen User Multi-Level dengan PHP &amp; MySQLi
    </footer>

</body>
</html>
