-- Migrasi Praktikum 11: jalankan SEKALI pada database latihan_oop yang sudah ada
-- (jika database dibuat ulang dari database.sql terbaru, file ini tidak diperlukan).
-- password_hash dibuat NULL agar CRUD user lama (hanya nama + email) tetap berjalan;
-- akun tanpa hash tidak dapat login.
USE latihan_oop;

ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NULL AFTER email,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user' AFTER password_hash;

-- Pengayaan role: jadikan satu akun (yang SUDAH terdaftar lewat /auth/register) sebagai admin
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
