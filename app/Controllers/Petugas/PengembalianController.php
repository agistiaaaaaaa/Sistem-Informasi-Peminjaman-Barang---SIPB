<?php
namespace App\Controllers\Petugas;

use App\Core\BaseController;
use App\Core\Session;
use App\Models\Peminjaman;
use App\Models\Barang;

class PengembalianController extends BaseController
{
    public function index(): void
    {
        $id = $this->request->input('id');
        
        if ($id) {
            // Tampilkan form pengembalian untuk peminjaman tertentu
            $peminjamanModel = new Peminjaman();
            $peminjaman = $peminjamanModel->find((int)$id);
            
            if (!$peminjaman || $peminjaman['status'] !== 'dipinjam') {
                Session::set('error', 'Peminjaman tidak ditemukan atau sudah dikembalikan');
                header('Location: /petugas/peminjaman');
                return;
            }
            
            // Ambil detail barang dan peminjam
            $barangModel = new Barang();
            $barang = $barangModel->findByKode($peminjaman['barang_kode']);
            
            $this->view('petugas/pengembalian/form', [
                'peminjaman' => $peminjaman,
                'barang' => $barang,
            ]);
        } else {
            // Tampilkan daftar peminjaman yang belum dikembalikan
            $peminjamanModel = new Peminjaman();
            $list = $peminjamanModel->allWithBarang();
            $listDipinjam = array_filter($list, fn($row) => $row['status'] === 'dipinjam');
            
            $this->view('petugas/pengembalian/index', ['list' => $listDipinjam]);
        }
    }

    public function store(): void
    {
        $id = (int)$this->request->input('id');
        $kondisiKembali = trim($this->request->input('kondisi_kembali'));
        
        if (empty($kondisiKembali)) {
            Session::set('error', 'Kondisi barang wajib diisi');
            header('Location: /petugas/pengembalian?id=' . $id);
            return;
        }
        
        // Hitung denda jika terlambat (lebih dari 7 hari)
        $peminjamanModel = new Peminjaman();
        $peminjaman = $peminjamanModel->find($id);
        
        if (!$peminjaman || $peminjaman['status'] !== 'dipinjam') {
            Session::set('error', 'Peminjaman tidak ditemukan atau sudah dikembalikan');
            header('Location: /petugas/peminjaman');
            return;
        }
        
        $tanggalPinjam = new \DateTime($peminjaman['tanggal_pinjam']);
        $tanggalSekarang = new \DateTime();
        $selisihHari = $tanggalSekarang->diff($tanggalPinjam)->days;
        
        $denda = 0;
        
        // 1. Hitung Denda Keterlambatan
        if ($selisihHari > 7) {
            // Denda Rp 5.000 per hari keterlambatan (setelah 7 hari)
            $hariTerlambat = $selisihHari - 7;
            $denda += $hariTerlambat * 5000;
        }

        // 2. Hitung Denda Kerusakan Barang
        $dendaKerusakan = 0;
        if ($kondisiKembali === 'rusak ringan') {
            $dendaKerusakan = 50000; // Denda Rusak Ringan
            $denda += $dendaKerusakan;
        } elseif ($kondisiKembali === 'rusak berat') {
            $dendaKerusakan = 100000; // Denda Rusak Berat
            $denda += $dendaKerusakan;
        }
        
        $payload = [
            'id' => $id,
            'kondisi_kembali' => $kondisiKembali,
            'denda' => $denda,
        ];
        
        $peminjamanModel->kembalikan($payload);
        
        Session::set('success', 'Pengembalian berhasil dicatat' . ($denda > 0 ? '. Denda: Rp ' . number_format($denda, 0, ',', '.') : ''));
        header('Location: /petugas/peminjaman');
    }
}

