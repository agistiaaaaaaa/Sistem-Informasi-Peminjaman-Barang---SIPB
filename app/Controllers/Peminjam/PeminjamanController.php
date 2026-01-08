<?php
namespace App\Controllers\Peminjam;

use App\Core\BaseController;
use App\Models\Peminjaman;
use App\Models\Barang;

class PeminjamanController extends BaseController
{
    public function index(): void
    {
        $user = $this->request->user();
        $list = (new Peminjaman())->byUser($user['id']);
        $barang = (new Barang())->all();
        $this->view('peminjam/peminjaman/index', compact('list', 'barang'));
    }

    public function store(): void
    {
        $user = $this->request->user();
        $payload = [
            'peminjam_id' => $user['id'],
            'barang_kode' => $this->request->input('barang_kode'),
            'jumlah'      => (int) $this->request->input('jumlah'),
            'keperluan'   => trim((string) $this->request->input('keperluan')) ?: null,
        ];
        (new Peminjaman())->pinjam($payload);
        header('Location: /peminjam/peminjaman');
    }

    public function create(): void
    {
        $barang = (new Barang())->allWithKategori();
        $this->view('peminjam/peminjaman/create', compact('barang'));
    }
}

