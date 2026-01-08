<?php
namespace App\Controllers\Admin;

use App\Core\BaseController;
use App\Models\User;
use App\Models\Barang;
use App\Models\Peminjaman;

class DashboardController extends BaseController
{
    public function index(): void
    {
        $userModel = new User();
        $barangModel = new Barang();
        $peminjamanModel = new Peminjaman();
        
        $userCount   = $userModel->countAll();
        $barangCount = $barangModel->countAll();
        $pinjamAct   = $peminjamanModel->countActive();
        $late        = $peminjamanModel->countLate();
        
        // Data tambahan untuk dashboard yang lebih informatif
        $recentTransactions = $peminjamanModel->allWithBarang();
        $recentTransactions = array_slice($recentTransactions, 0, 5);
        
        // Barang paling sering dipinjam
        $topBarang = $peminjamanModel->getTopBorrowedItems(5);
        
        // Statistik tambahan
        $menungguVerifikasi = count($peminjamanModel->getMenungguVerifikasi());
        $totalPengembalian = $peminjamanModel->countReturned();

        $this->view('admin/dashboard', [
            'totalUser'   => $userCount,
            'totalBarang' => $barangCount,
            'pinjamAktif' => $pinjamAct,
            'keterlambatan' => $late,
            'recentTransactions' => $recentTransactions,
            'topBarang' => $topBarang,
            'menungguVerifikasi' => $menungguVerifikasi,
            'totalPengembalian' => $totalPengembalian,
        ]);
    }
}

