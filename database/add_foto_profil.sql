-- Jalankan query ini untuk menambahkan kolom foto_profil ke tabel users yang sudah ada
-- Run this query to add foto_profil column to existing users table

ALTER TABLE users ADD COLUMN foto_profil VARCHAR(255) NULL;

