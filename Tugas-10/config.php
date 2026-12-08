<?php

$server        = "localhost";
$user          = "root";
$password      = "";
$nama_database = "tugas7_db";

$db = mysqli_connect($server, $user, $password, $nama_database);

if (!$db) {
    die("Gagal terhubung dengan database: " . mysqli_connect_error());
}

// Otomatis tambahkan kolom foto_profil jika tabel users dari tugas sebelumnya belum memilikinya
$cek_kolom = mysqli_query($db, "SHOW COLUMNS FROM users LIKE 'foto_profil'");
if ($cek_kolom && mysqli_num_rows($cek_kolom) == 0) {
    mysqli_query($db, "ALTER TABLE users ADD COLUMN foto_profil VARCHAR(255) DEFAULT NULL AFTER password");
}

?>
