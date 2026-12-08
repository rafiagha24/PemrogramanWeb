<?php

include("config.php");

// Cek apakah tombol daftar sudah diklik
if (isset($_POST['daftar'])) {

    // Ambil data dari form
    $nama                = mysqli_real_escape_string($db, $_POST['nama']);
    $email               = mysqli_real_escape_string($db, $_POST['email']);
    $password            = $_POST['password'];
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

    // Proses upload foto profil (wajib)
    if (!isset($_FILES['foto_profil']) || $_FILES['foto_profil']['error'] === UPLOAD_ERR_NO_FILE) {
        header('Location: register.php?error=no_photo');
        exit;
    }

    // Jika ada error dari server saat upload
    if ($_FILES['foto_profil']['error'] !== UPLOAD_ERR_OK) {
        header('Location: register.php?error=upload_failed');
        exit;
    }

    $tmp_file  = $_FILES['foto_profil']['tmp_name'];
    $ukuran    = $_FILES['foto_profil']['size'];
    $nama_asli = $_FILES['foto_profil']['name'];
    $ekstensi  = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));
    $izin_tipe = ['jpg', 'jpeg', 'png', 'webp'];

    // Validasi format ekstensi & pastikan benar-benar file gambar
    if (!in_array($ekstensi, $izin_tipe) || @getimagesize($tmp_file) === false) {
        header('Location: register.php?error=invalid_type');
        exit;
    }

    // Validasi ukuran maksimal 2 MB (2 * 1024 * 1024 bytes)
    if ($ukuran > 2 * 1024 * 1024) {
        header('Location: register.php?error=file_too_large');
        exit;
    }

    // Pastikan folder uploads tersedia
    if (!is_dir('uploads')) {
        mkdir('uploads', 0755, true);
    }

    // Buat nama file unik agar tidak menimpa foto milik user lain
    $nama_foto = 'profil_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ekstensi;

    if (!move_uploaded_file($tmp_file, 'uploads/' . $nama_foto)) {
        header('Location: register.php?error=upload_failed');
        exit;
    }

    // Hash password sebelum disimpan
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Simpan ke database
    $foto_sql = "'" . mysqli_real_escape_string($db, $nama_foto) . "'";

    $sql   = "INSERT INTO users (nama, email, password, foto_profil) VALUES ('$nama', '$email', '$password_hash', $foto_sql)";
    $query = mysqli_query($db, $sql);

    if ($query) {
        header('Location: index.php?status=register_sukses');
        exit;
    } else {
        header('Location: index.php?status=register_gagal');
        exit;
    }

} else {
    die("Akses dilarang...");
}

?>
