-- Jalankan query ini di phpMyAdmin atau MySQL CLI
-- untuk membuat database dan tabel user untuk Login Multi Level

CREATE DATABASE IF NOT EXISTS multi_user;

USE multi_user;

CREATE TABLE IF NOT EXISTS user (
    id       INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nama     VARCHAR(255) NOT NULL,
    username VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    level    VARCHAR(20) NOT NULL
);

INSERT INTO user (nama, username, password, level) VALUES
('Malas Ngoding', 'malasngoding', 'malasngoding123', 'admin'),
('Diki Alfarabi Hadi', 'diki', 'diki123', 'pegawai'),
('Hihuhihu', 'hihu', 'hihu123', 'pengurus')
ON DUPLICATE KEY UPDATE
    nama = VALUES(nama),
    password = VALUES(password),
    level = VALUES(level);
