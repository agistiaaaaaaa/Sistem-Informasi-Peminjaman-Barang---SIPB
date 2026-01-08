<?php
namespace App\Controllers\Admin;

use App\Core\BaseController;
use App\Models\Barang;
use App\Models\Kategori;

class BarangController extends BaseController
{
    private string $uploadDir = __DIR__ . '/../../../public/uploads/barang/';

    public function index(): void
    {
        $barang = (new Barang())->withKategori();
        $kategori = (new Kategori())->all();
        $this->view('admin/barang/index', compact('barang', 'kategori'));
    }

    public function store(): void
    {
        $barangModel = new Barang();
        
        // Auto-generate kode barang
        $kode = $barangModel->generateKode();
        
        // Handle image upload
        $gambar = $this->handleImageUpload();
        
        $data = [
            'kode_barang' => $kode,
            'nama_barang' => trim($this->request->input('nama_barang')),
            'kategori'    => (int) $this->request->input('kategori') ?: null,
            'stok'        => (int) $this->request->input('stok'),
            'kondisi'     => trim($this->request->input('kondisi')) ?: 'baik',
            'gambar'      => $gambar,
        ];
        
        $barangModel->create($data);
        header('Location: /admin/barang');
    }

    public function update(): void
    {
        $kode = $this->request->input('kode_barang');
        
        // Handle image upload (if new image)
        $gambar = $this->handleImageUpload();
        
        $data = [
            'kode_barang' => $kode,
            'nama_barang' => trim($this->request->input('nama_barang')),
            'kategori'    => (int) $this->request->input('kategori') ?: null,
            'stok'        => (int) $this->request->input('stok'),
            'kondisi'     => trim($this->request->input('kondisi')) ?: 'baik',
        ];
        
        // Only update gambar if new file uploaded
        if ($gambar) {
            $data['gambar'] = $gambar;
        }
        
        (new Barang())->updateItem($data);
        header('Location: /admin/barang');
    }

    public function delete(): void
    {
        $kode = $this->request->input('kode_barang');
        
        // Get barang to delete image file
        $barang = (new Barang())->findByKode($kode);
        if ($barang && !empty($barang['gambar'])) {
            $imagePath = $this->uploadDir . $barang['gambar'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        
        (new Barang())->deleteByKode($kode);
        header('Location: /admin/barang');
    }

    private function handleImageUpload(): ?string
    {
        if (!isset($_FILES['gambar']) || $_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $file = $_FILES['gambar'];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        if (!in_array($file['type'], $allowedTypes)) {
            return null;
        }

        // Max 2MB
        if ($file['size'] > 2 * 1024 * 1024) {
            return null;
        }

        // Create upload directory if not exists
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }

        // Generate unique filename
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'BRG_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;

        $destination = $this->uploadDir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return $filename;
        }

        return null;
    }
}
