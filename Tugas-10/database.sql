-- Jalankan query ini di phpMyAdmin atau MySQL CLI
-- untuk membuat database dan tabel yang dibutuhkan

CREATE DATABASE IF NOT EXISTS tugas7_db;

USE tugas7_db;

CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nama        VARCHAR(100) NOT NULL,
    email       VARCHAR(100) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    foto_profil VARCHAR(255) DEFAULT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Jika tabel users sudah dibuat sebelumnya (dari Tugas 7-9),
-- cukup jalankan perintah ALTER di bawah ini di phpMyAdmin:
-- ALTER TABLE users ADD COLUMN foto_profil VARCHAR(255) DEFAULT NULL AFTER password;
