# Laporan Project SIPB (Sistem Informasi Peminjaman Barang)

**Nama Project:** Sistem Informasi Peminjaman Barang (SIPB)  
**Diajukan Untuk:** Memenuhi Tugas Mata Kuliah Pemrograman Web / Tugas Akhir  

---

## 📝 Deskripsi Singkat
Aplikasi ini adalah sistem berbasis web yang saya bangun untuk menangani sirkulasi peminjaman barang inventaris. Idenya berangkat dari masalah pencatatan manual yang sering bikin stok selisih dan barang hilang tanpa jejak. Dengan SIPB, semua tercatat digital: siapa yang pinjam, kapan harus balik, dan kondisi barangnya gimana.

## 🚀 Fitur Unggulan (Yang Sudah Jalan)
Berikut adalah fitur-fitur yang sudah saya implementasikan di project ini:

1.  **Multi-Role User**
    *   **Admin**: Bisa kelola data user, data barang, dan lihat laporan global.
    *   **Petugas**: Fokus di operasional, verifikasi pinjaman masuk, dan proses pengembalian.
    *   **Peminjam**: User biasa (mahasiswa/karyawan) yang bisa booking barang lewat HP.

2.  **Sistem Stok Otomatis**
    *   Stok barang otomatis berkurang pas dipinjam (setelah disetujui petugas).
    *   Stok balik lagi otomatis pas barang dikembalikan. Jadi nggak perlu hitung manual lagi.

3.  **Logika Denda Cerdas (New Feature! 🔥)**
    *   **Denda Keterlambatan**: Kalau telat balikin > 7 hari, kena denda Rp 5.000/hari. Sistem hitung sendiri selisih harinya.
    *   **Denda Kerusakan**: Pas balikin, petugas cek kondisi. Kalau "Rusak Ringan" kena charge Rp 50.000, kalau "Rusak Berat" Rp 100.000. Semua transparan dan muncul di riwayat peminjam.

4.  **Mobile-Friendly Interface**
    *   Tampilan khusus untuk Petugas dan Peminjam didesain biar enak dibuka di HP. Tombol-tombolnya gede dan navigasinya simpel.

## 🛠️ Teknologi yang Dipakai
*   **Bahasa Pemrograman**: PHP (Native, konsep MVC sederhana biar rapi).
*   **Database**: MySQL.
*   **Frontend**: HTML, CSS (Custom + sedikit sentuhan modern UI), JavaScript (buat interaksi form denda).
*   **Tools**: VS Code, XAMPP/Laragon.

## 📸 Cara Jalanin Project Ini
1.  Pastikan XAMPP/Laragon sudah nyala (Apache & MySQL).
2.  Import database `sipb_db.sql` ke phpMyAdmin.
3.  Copy folder project ke `htdocs`.
4.  Buka browser, akses `localhost/SIPB-Sistem Informasi Peminjaman Barang`.
5.  Login pakai akun default:
    *   **Admin**: `admin` / `password`
    *   **Petugas**: `petugas` / `password`

---
*Project ini dikerjakan dengan penuh semangat dan kopi. Mohon koreksinya Pak/Bu Dosen kalau masih ada bug kecil. Terima kasih!* 🙏
