<?php
namespace App\Controllers\Admin;

use App\Core\BaseController;
use App\Core\Session;
use App\Models\Peminjaman;

class LaporanController extends BaseController
{
    public function peminjaman(): void
    {
        $peminjamanModel = new Peminjaman();
        $perPage = 5;
        $currentPage = (int) ($this->request->input('page') ?: 1);
        $offset = ($currentPage - 1) * $perPage;
        
        // Filter parameters
        $filters = [
            'search' => trim($this->request->input('search') ?? ''),
            'status' => trim($this->request->input('status') ?? ''),
            'date_from' => trim($this->request->input('date_from') ?? ''),
            'date_to' => trim($this->request->input('date_to') ?? ''),
        ];
        
        $total = $peminjamanModel->countAllFiltered($filters);
        $list = $peminjamanModel->allWithBarangPaginatedFiltered($perPage, $offset, $filters);
        $totalPages = $total > 0 ? (int) ceil($total / $perPage) : 1;
        
        $this->view('admin/laporan/peminjaman', [
            'list' => $list,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'total' => $total,
        ]);
    }

    public function pengembalian(): void
    {
        $peminjamanModel = new Peminjaman();
        $perPage = 5;
        $currentPage = (int) ($this->request->input('page') ?: 1);
        $offset = ($currentPage - 1) * $perPage;
        
        // Filter parameters
        $filters = [
            'search' => trim($this->request->input('search') ?? ''),
            'date_from' => trim($this->request->input('date_from') ?? ''),
            'date_to' => trim($this->request->input('date_to') ?? ''),
        ];
        
        $total = $peminjamanModel->countReturnedFiltered($filters);
        $list = $peminjamanModel->getReturnedPeminjamanPaginatedFiltered($perPage, $offset, $filters);
        $totalPages = $total > 0 ? (int) ceil($total / $perPage) : 1;
        
        $this->view('admin/laporan/pengembalian', [
            'list' => $list,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'total' => $total,
        ]);
    }

    public function keterlambatan(): void
    {
        $peminjamanModel = new Peminjaman();
        $perPage = 5;
        $currentPage = (int) ($this->request->input('page') ?: 1);
        $offset = ($currentPage - 1) * $perPage;
        
        // Filter parameters
        $filters = [
            'search' => trim($this->request->input('search') ?? ''),
            'date_from' => trim($this->request->input('date_from') ?? ''),
            'date_to' => trim($this->request->input('date_to') ?? ''),
        ];
        
        $total = $peminjamanModel->countLateFiltered(7, $filters);
        $list = $peminjamanModel->getLatePeminjamanPaginatedFiltered(7, $perPage, $offset, $filters);
        $totalPages = $total > 0 ? (int) ceil($total / $perPage) : 1;
        
        $this->view('admin/laporan/keterlambatan', [
            'list' => $list,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'total' => $total,
        ]);
    }
    
    public function delete(): void
    {
        // Support both single 'id' and multiple 'ids' (comma-separated)
        $ids = $this->request->input('ids');
        $singleId = $this->request->input('id');
        $type = $this->request->input('type'); // peminjaman, pengembalian, keterlambatan
        
        // Parse IDs
        $idList = [];
        if (!empty($ids)) {
            $idList = array_map('intval', explode(',', $ids));
            $idList = array_filter($idList, fn($id) => $id > 0);
        } elseif (!empty($singleId)) {
            $idList = [(int) $singleId];
        }
        
        if (empty($idList)) {
            Session::set('error', 'ID tidak valid');
            $this->redirectBack($type);
            return;
        }
        
        try {
            $peminjamanModel = new Peminjaman();
            $deletedCount = 0;
            foreach ($idList as $id) {
                $peminjamanModel->delete($id);
                $deletedCount++;
            }
            Session::set('success', $deletedCount > 1 
                ? "$deletedCount data berhasil dihapus" 
                : 'Data berhasil dihapus'
            );
        } catch (\Exception $e) {
            Session::set('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
        
        $this->redirectBack($type);
    }
    
    private function redirectBack(string $type): void
    {
        $redirectUrl = match($type) {
            'pengembalian' => '/admin/laporan/pengembalian',
            'keterlambatan' => '/admin/laporan/keterlambatan',
            default => '/admin/laporan/peminjaman',
        };
        header('Location: ' . $redirectUrl);
    }
}

