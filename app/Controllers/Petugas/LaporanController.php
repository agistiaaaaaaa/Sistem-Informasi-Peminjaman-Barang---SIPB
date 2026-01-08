<?php
namespace App\Controllers\Petugas;

use App\Core\BaseController;
use App\Models\Peminjaman;

class LaporanController extends BaseController
{
    public function index(): void
    {
        $peminjamanModel = new Peminjaman();
        
        // Ambil parameter filter tanggal dan status
        $tanggalDari = trim((string) ($this->request->input('tanggal_dari') ?? ''));
        $tanggalSampai = trim((string) ($this->request->input('tanggal_sampai') ?? ''));
        $status = trim((string) ($this->request->input('status') ?? ''));
        
        // Pagination
        $perPage = 5;
        $currentPage = (int) ($this->request->input('page') ?: 1);
        $offset = ($currentPage - 1) * $perPage;
        
        // Filter untuk query grouped
        $filters = [
            'search' => '',
            'status' => $status,
            'date_from' => $tanggalDari,
            'date_to' => $tanggalSampai,
        ];
        
        $totalPeminjaman = $peminjamanModel->countAllFiltered($filters);
        $list = $peminjamanModel->allWithBarangPaginatedFiltered($perPage, $offset, $filters);
        
        // Statistik pengembalian
        $returnedFilters = $filters;
        $returnedFilters['status'] = 'dikembalikan';
        $totalPengembalian = $peminjamanModel->countAllFiltered($returnedFilters);
        
        // Statistik keterlambatan (hanya untuk status dipinjam)
        if ($status && $status !== 'dipinjam') {
            $totalKeterlambatan = 0;
        } else {
            $lateFilters = [
                'search' => '',
                'date_from' => $tanggalDari,
                'date_to' => $tanggalSampai,
            ];
            $totalKeterlambatan = $peminjamanModel->countLateFiltered(7, $lateFilters);
        }
        
        // Hitung total halaman
        $totalPages = $totalPeminjaman > 0 ? (int) ceil($totalPeminjaman / $perPage) : 1;
        
        $this->view('petugas/laporan/index', [
            'list' => $list,
            'totalPeminjaman' => $totalPeminjaman,
            'totalPengembalian' => $totalPengembalian,
            'totalKeterlambatan' => $totalKeterlambatan,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'perPage' => $perPage,
            'totalData' => $totalPeminjaman,
        ]);
    }
}

