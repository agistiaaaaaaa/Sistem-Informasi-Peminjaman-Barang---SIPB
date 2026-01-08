<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Models\Barang;
use App\Models\Kategori;

class BarangController extends BaseController
{
    public function index(): void
    {
        $barang = (new Barang())->withKategori();
        $kategori = (new Kategori())->all();
        $this->view('barang/index', ['barang' => $barang, 'kategori' => $kategori]);
    }

    public function store(): void
    {
        $data = [
            'kode_barang' => $this->request->input('kode_barang'),
            'nama_barang' => $this->request->input('nama_barang'),
            'kategori'    => (int) $this->request->input('kategori'),
            'stok'        => (int) $this->request->input('stok'),
            'kondisi'     => $this->request->input('kondisi'),
        ];

        (new Barang())->create($data);
        header('Location: /barang');
    }
}

