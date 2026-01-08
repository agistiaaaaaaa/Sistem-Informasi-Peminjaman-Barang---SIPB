<?php
namespace App\Controllers\Petugas;

use App\Core\BaseController;
use App\Core\Session;
use App\Models\Peminjaman;

class VerifikasiController extends BaseController
{
    public function index(): void
    {
        $peminjamanModel = new Peminjaman();
        $list = $peminjamanModel->getMenungguVerifikasi();
        $this->view('petugas/verifikasi/index', compact('list'));
    }

    public function approve(): void
    {
        $id = (int) $this->request->input('id');
        
        try {
            (new Peminjaman())->verifikasi($id);
            Session::set('toast_success', 'Peminjaman berhasil diverifikasi.');
        } catch (\Exception $e) {
            Session::set('error', 'Gagal memverifikasi: ' . $e->getMessage());
        }
        
        header('Location: /petugas/verifikasi');
    }

    public function reject(): void
    {
        $id = (int) $this->request->input('id');
        
        try {
            (new Peminjaman())->tolak($id);
            // Toast notification akan ditampilkan via JavaScript setelah redirect
            Session::set('toast_reject', 'Peminjaman berhasil ditolak');
        } catch (\Exception $e) {
            Session::set('error', 'Gagal menolak peminjaman: ' . $e->getMessage());
        }
        
        header('Location: /petugas/verifikasi');
    }
}

