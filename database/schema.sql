CREATE DATABASE IF NOT EXISTS sipb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sipb;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','petugas','peminjam') NOT NULL,
  foto_profil VARCHAR(255) NULL
);

-- Jika tabel sudah ada, jalankan ALTER ini:
-- ALTER TABLE users ADD COLUMN foto_profil VARCHAR(255) NULL;

CREATE TABLE kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL
);

CREATE TABLE barang (
  kode_barang VARCHAR(30) PRIMARY KEY,
  nama_barang VARCHAR(120) NOT NULL,
  kategori INT NULL,
  stok INT NOT NULL DEFAULT 0,
  kondisi VARCHAR(50) NOT NULL DEFAULT 'baik',
  gambar VARCHAR(255) NULL,
  CONSTRAINT fk_barang_kategori FOREIGN KEY (kategori) REFERENCES kategori(id)
);

-- Jika tabel sudah ada, jalankan ALTER ini:
-- ALTER TABLE barang ADD COLUMN gambar VARCHAR(255) NULL;
-- ALTER TABLE barang MODIFY kode_barang VARCHAR(30);

CREATE TABLE peminjaman (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tanggal_pinjam DATETIME NOT NULL,
  tanggal_kembali DATETIME NULL,
  peminjam_id INT NOT NULL,
  barang_kode VARCHAR(20) NOT NULL,
  jumlah INT NOT NULL,
  keperluan VARCHAR(150) NULL,
  status ENUM('menunggu_verifikasi','dipinjam','dikembalikan') NOT NULL DEFAULT 'menunggu_verifikasi',
  kondisi_kembali VARCHAR(100) NULL,
  denda DECIMAL(10,2) NULL,
  CONSTRAINT fk_peminjam_user FOREIGN KEY (peminjam_id) REFERENCES users(id),
  CONSTRAINT fk_peminjam_barang FOREIGN KEY (barang_kode) REFERENCES barang(kode_barang)
);

-- Seed admin user (ganti hash sesuai password yang diinginkan)
INSERT INTO users (nama, username, password, role)
VALUES ('Admin', 'admin', 'admin123', 'admin');

-- Seed kategori barang
INSERT INTO kategori (nama) VALUES 
('Peralatan IT'),
('Multimedia'),
('Peralatan Laboratorium'),
('Sarana dan Prasarana'),
('Peralatan UKM');

