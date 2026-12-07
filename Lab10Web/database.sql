-- Setup lengkap (database baru)
CREATE DATABASE IF NOT EXISTS lab10web CHARACTER SET utf8mb4;
USE lab10web;

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    UNIQUE KEY uq_users_email (email)
);

-- ------------------------------------------------------------
-- JIKA tabel users dari Praktikum 10 SUDAH ADA (kolom id, nama, email):
-- ALTER TABLE users
--   ADD COLUMN password_hash VARCHAR(255) NOT NULL,
--   ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
-- ALTER TABLE users ADD UNIQUE KEY uq_users_email (email);
--
-- Jika tabel sudah berisi baris: tambahkan password_hash sebagai NULL dulu,
-- isi hash (bukan teks biasa), baru ubah menjadi NOT NULL.
-- ------------------------------------------------------------

-- Menjadikan akun uji sebagai admin (setelah registrasi):
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
