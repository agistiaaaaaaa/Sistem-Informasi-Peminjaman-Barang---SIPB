-- Jalankan query ini untuk menambahkan status 'menunggu_verifikasi' ke tabel peminjaman yang sudah ada
-- Run this query to add 'menunggu_verifikasi' status to existing peminjaman table

ALTER TABLE peminjaman MODIFY status ENUM('menunggu_verifikasi','dipinjam','dikembalikan') NOT NULL DEFAULT 'menunggu_verifikasi';

-- Update semua peminjaman yang sudah ada menjadi 'dipinjam' (kecuali yang sudah dikembalikan)
UPDATE peminjaman SET status = 'dipinjam' WHERE status = 'dipinjam' OR (status IS NULL OR status = '');

