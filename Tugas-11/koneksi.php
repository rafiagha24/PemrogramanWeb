<?php
$server   = "localhost";
$user     = "root";
$password = "";
$database = "multi_user";

// Koneksi ke server MySQL terlebih dahulu agar bisa otomatis membuat database jika belum ada
$koneksi = mysqli_connect($server, $user, $password);

if (!$koneksi) {
    die("Koneksi ke server MySQL gagal : " . mysqli_connect_error());
}

// Buat database jika belum ada, lalu pilih database tersebut
mysqli_query($koneksi, "CREATE DATABASE IF NOT EXISTS `$database`");
mysqli_select_db($koneksi, $database);

// Buat tabel user jika belum ada
mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS user (
    id       INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nama     VARCHAR(255) NOT NULL,
    username VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    level    VARCHAR(20) NOT NULL
)");

// Isi data contoh otomatis jika tabel user masih kosong
$cek_data = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM user");
if ($cek_data) {
    $row = mysqli_fetch_assoc($cek_data);
    if ((int)$row['total'] === 0) {
        mysqli_query($koneksi, "INSERT INTO user (nama, username, password, level) VALUES
            ('Malas Ngoding', 'malasngoding', 'malasngoding123', 'admin'),
            ('Diki Alfarabi Hadi', 'diki', 'diki123', 'pegawai'),
            ('Hihuhihu', 'hihu', 'hihu123', 'pengurus')");
    }
}
?>
