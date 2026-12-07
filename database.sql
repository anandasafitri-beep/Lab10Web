CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    kategori_id INT NOT NULL,
    status ENUM('draft','terbit') NOT NULL DEFAULT 'draft',
    tag VARCHAR(200) NOT NULL DEFAULT '',
    isi TEXT NOT NULL,
    dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id)
);

-- Data contoh
INSERT IGNORE INTO kategori (id, nama) VALUES (1, 'Pemrograman'), (2, 'Basis Data'), (3, 'Jaringan');
INSERT IGNORE INTO artikel (id, judul, kategori_id, status, tag, isi) VALUES
 (1, 'Mengenal OOP pada PHP', 1, 'terbit', 'PHP,OOP', 'Class adalah cetak biru, sedangkan object adalah instance dari class.'),
 (2, 'Dasar Prepared Statement', 2, 'draft', 'MySQL,Keamanan', 'Prepared statement memisahkan perintah SQL dari data input.');
INSERT IGNORE INTO users (id, nama, email) VALUES
 (1, 'Andi Pratama', 'andi@example.com'),
 (2, 'Budi Santoso', 'budi@example.com');
