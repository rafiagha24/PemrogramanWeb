<?php

include("config.php");

// Cek apakah tombol daftar sudah diklik
if (isset($_POST['daftar'])) {

    // Ambil data dari form
    $nama               = mysqli_real_escape_string($db, $_POST['nama']);
    $email              = mysqli_real_escape_string($db, $_POST['email']);
    $password           = $_POST['password'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    // Cek apakah password cocok
    if ($password !== $konfirmasi_password) {
        header('Location: register.php?error=password_mismatch');
        exit;
    }

    // Cek apakah email sudah terdaftar
    $cek = mysqli_query($db, "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        header('Location: register.php?error=email_exists');
        exit;
    }

    // Hash password sebelum disimpan
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Simpan ke database
    $sql   = "INSERT INTO users (nama, email, password) VALUES ('$nama', '$email', '$password_hash')";
    $query = mysqli_query($db, $sql);

    if ($query) {
        header('Location: index.php?status=register_sukses');
    } else {
        header('Location: index.php?status=register_gagal');
    }

} else {
    die("Akses dilarang...");
}

?>
