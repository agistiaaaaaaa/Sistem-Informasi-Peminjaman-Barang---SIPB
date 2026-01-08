-- Jalankan query ini untuk menambahkan kolom gambar ke tabel barang yang sudah ada
-- Run this query to add gambar column to existing barang table

ALTER TABLE barang ADD COLUMN gambar VARCHAR(255) NULL;
ALTER TABLE barang MODIFY kode_barang VARCHAR(30);

