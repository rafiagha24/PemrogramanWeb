<?php

session_start();
include("config.php");

// Cek apakah tombol login sudah diklik
if (isset($_POST['login'])) {

    // Ambil data dari form
    $email    = mysqli_real_escape_string($db, $_POST['email']);
    $password = $_POST['password'];

    // Cari user berdasarkan email
    $sql   = "SELECT * FROM users WHERE email='$email'";
    $query = mysqli_query($db, $sql);

    if (mysqli_num_rows($query) == 1) {
        $user = mysqli_fetch_assoc($query);

        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            // Simpan data user ke session
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_nama']  = $user['nama'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_foto']  = $user['foto_profil'];

            // Alihkan ke dashboard
            header('Location: dashboard.php');
            exit;
        }
    }

    // Jika email/password salah
    header('Location: login.php?error=gagal');
    exit;

} else {
    die("Akses dilarang...");
}

?>
