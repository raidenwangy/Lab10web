-- Jalankan SEKALI pada database latihan_oop yang sudah dibuat di Praktikum 10
-- (phpMyAdmin -> pilih latihan_oop -> tab SQL).
-- Jika tabel users sudah berisi baris, akun lama diberi password_hash kosong
-- sehingga tidak bisa login; daftar ulang melalui /auth/register.
USE latihan_oop;

ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NOT NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- Pengayaan role: jadikan akun tertentu admin SETELAH akun itu diregistrasi
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
