<?php
namespace App\Controllers\Petugas;

use App\Core\BaseController;
use App\Models\Peminjaman;

class DashboardController extends BaseController
{
    public function index(): void
    {
        $peminjamanModel = new Peminjaman();
        $pinjamAktif = $peminjamanModel->countActive();
        $late = $peminjamanModel->countLate();
        $menungguVerifikasi = count($peminjamanModel->getMenungguVerifikasi());
        
        // Ambil 5 transaksi terakhir untuk ditampilkan di dashboard
        $allTransactions = $peminjamanModel->allWithBarang();
        $recentTransactions = array_slice($allTransactions, 0, 5);
        
        $this->view('petugas/dashboard', [
            'pinjamAktif' => $pinjamAktif,
            'keterlambatan' => $late,
            'menungguVerifikasi' => $menungguVerifikasi,
            'recentTransactions' => $recentTransactions,
        ]);
    }
}

