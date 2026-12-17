-- Jalankan query ini di phpMyAdmin atau MySQL CLI
-- untuk membuat database tutorial dan tabel mahasiswa

CREATE DATABASE IF NOT EXISTS tutorial;

USE tutorial;

CREATE TABLE IF NOT EXISTS mahasiswa (
    nim           VARCHAR(10) NOT NULL PRIMARY KEY,
    nama_lengkap  VARCHAR(50) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    no_hp         VARCHAR(13) NOT NULL
);

INSERT INTO mahasiswa (nim, nama_lengkap, tanggal_lahir, no_hp) VALUES
('TI102132', 'Nuris Akbar', '2017-09-02', '089699935552'),
('TI102133', 'M Hafidz Muzaki', '2017-09-02', '089699935553'),
('TI102134', 'Wahyu Safrizal', '2017-09-03', '089699935554'),
('TI102135', 'Irma Muliana', '2017-09-03', '089699935555')
ON DUPLICATE KEY UPDATE
    nama_lengkap  = VALUES(nama_lengkap),
    tanggal_lahir = VALUES(tanggal_lahir),
    no_hp         = VALUES(no_hp);
