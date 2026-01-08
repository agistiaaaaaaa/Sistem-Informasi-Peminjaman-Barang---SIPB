<?php
namespace App\Controllers\Petugas;

use App\Core\BaseController;
use App\Models\Peminjaman;
use App\Models\Barang;
use App\Models\User;

class PeminjamanController extends BaseController
{
    public function index(): void
    {
        $list = (new Peminjaman())->allWithBarang();
        $this->view('petugas/peminjaman/index', compact('list'));
    }

    public function create(): void
    {
        $barang = (new Barang())->allWithKategori();
        $users = (new User())->all();
        // Filter hanya user dengan role peminjam
        $peminjam = array_filter($users, fn($u) => $u['role'] === 'peminjam');
        $this->view('petugas/peminjaman/create', ['barang' => $barang, 'peminjam' => $peminjam]);
    }

    public function store(): void
    {
        $payload = [
            'peminjam_id' => (int) $this->request->input('peminjam_id'),
            'barang_kode' => $this->request->input('barang_kode'),
            'jumlah'      => (int) $this->request->input('jumlah'),
            'keperluan'   => trim((string) $this->request->input('keperluan')) ?: null,
        ];
        (new Peminjaman())->pinjam($payload);
        header('Location: /petugas/peminjaman');
    }

    public function return(): void
    {
        $payload = [
            'id' => (int) $this->request->input('id'),
            'kondisi_kembali' => $this->request->input('kondisi_kembali'),
        ];
        (new Peminjaman())->kembalikan($payload);
        header('Location: /petugas/peminjaman');
    }
}

