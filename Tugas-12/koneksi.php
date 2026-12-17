<?php
$host     = "localhost";
$user     = "root";
$password = "";
$database = "tutorial";

// Koneksi ke server MySQL terlebih dahulu agar database otomatis dibuat jika belum ada
$connect = mysqli_connect($host, $user, $password);

if (!$connect) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_query($connect, "CREATE DATABASE IF NOT EXISTS `$database`");
mysqli_select_db($connect, $database);

// Buat tabel mahasiswa jika belum ada
mysqli_query($connect, "CREATE TABLE IF NOT EXISTS mahasiswa (
    nim           VARCHAR(10) NOT NULL PRIMARY KEY,
    nama_lengkap  VARCHAR(50) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    no_hp         VARCHAR(13) NOT NULL
)");

// Isi data contoh otomatis jika tabel mahasiswa masih kosong
$cek = mysqli_query($connect, "SELECT COUNT(*) AS total FROM mahasiswa");
if ($cek) {
    $row = mysqli_fetch_assoc($cek);
    if ((int)$row['total'] === 0) {
        mysqli_query($connect, "INSERT INTO mahasiswa (nim, nama_lengkap, tanggal_lahir, no_hp) VALUES
            ('TI102132', 'Nuris Akbar', '2017-09-02', '089699935552'),
            ('TI102133', 'M Hafidz Muzaki', '2017-09-02', '089699935553'),
            ('TI102134', 'Wahyu Safrizal', '2017-09-03', '089699935554'),
            ('TI102135', 'Irma Muliana', '2017-09-03', '089699935555')");
    }
}
?>
