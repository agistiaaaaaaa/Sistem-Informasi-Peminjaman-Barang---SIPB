<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Models\Peminjaman;
use App\Models\Barang;

class PeminjamanController extends BaseController
{
    public function index(): void
    {
        $model = new Peminjaman();
        $data['list'] = $model->allWithBarang();
        $this->view('peminjaman/index', $data);
    }

    public function create(): void
    {
        $barang = (new Barang())->all();
        $this->view('peminjaman/create', ['barang' => $barang]);
    }

    public function store(): void
    {
        $data = [
            'peminjam_id' => $this->request->user()['id'] ?? 0,
            'barang_kode' => $this->request->input('barang_kode'),
            'jumlah'      => (int) $this->request->input('jumlah'),
        ];

        if ($data['jumlah'] <= 0) {
            header('Location: /peminjaman/create');
            return;
        }

        (new Peminjaman())->pinjam($data);
        header('Location: /peminjaman');
    }

    public function return(): void
    {
        $payload = [
            'id' => (int) $this->request->input('id'),
            'kondisi_kembali' => $this->request->input('kondisi_kembali'),
        ];

        (new Peminjaman())->kembalikan($payload);
        header('Location: /peminjaman');
    }
}

