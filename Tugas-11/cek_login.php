<?php
session_start();

include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

$stmt = mysqli_prepare($koneksi, "SELECT id, nama, username, level FROM user WHERE username = ? AND password = ?");
mysqli_stmt_bind_param($stmt, "ss", $username, $password);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($result && mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);

    $_SESSION['username'] = $data['username'];
    $_SESSION['nama']     = $data['nama'];
    $_SESSION['level']    = $data['level'];

    if ($data['level'] === "admin") {
        header("Location: halaman_admin.php");
        exit;
    } elseif ($data['level'] === "pegawai") {
        header("Location: halaman_pegawai.php");
        exit;
    } elseif ($data['level'] === "pengurus") {
        header("Location: halaman_pengurus.php");
        exit;
    } else {
        header("Location: index.php?pesan=gagal");
        exit;
    }
} else {
    header("Location: index.php?pesan=gagal");
    exit;
}
?>
