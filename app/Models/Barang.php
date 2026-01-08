<?php
namespace App\Models;

use App\Core\BaseModel;
use PDO;

class Barang extends BaseModel
{
    protected string $table = 'barang';

    public function __construct($conn = null)
    {
        parent::__construct($conn);
    }

    public function all(): array
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY nama_barang ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function withKategori(): array
    {
        $sql = "SELECT b.*, k.nama AS nama_kategori
                FROM {$this->table} b
                LEFT JOIN kategori k ON k.id = b.kategori
                ORDER BY b.nama_barang";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function allWithKategori(): array
    {
        $sql = "SELECT b.*, k.nama AS nama_kategori
                FROM {$this->table} b
                LEFT JOIN kategori k ON k.id = b.kategori
                ORDER BY b.nama_barang ASC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByKode(string $kode): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE kode_barang = :kode");
        $stmt->execute([':kode' => $kode]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    public function generateKode(): string
    {
        // Format: BRG-YYYYMMDD-XXXX
        $prefix = 'BRG-' . date('Ymd') . '-';
        
        // Get last kode for today
        $stmt = $this->db->prepare(
            "SELECT kode_barang FROM {$this->table} 
             WHERE kode_barang LIKE :prefix 
             ORDER BY kode_barang DESC LIMIT 1"
        );
        $stmt->execute([':prefix' => $prefix . '%']);
        $last = $stmt->fetchColumn();
        
        if ($last) {
            $lastNum = (int) substr($last, -4);
            $newNum = $lastNum + 1;
        } else {
            $newNum = 1;
        }
        
        return $prefix . str_pad($newNum, 4, '0', STR_PAD_LEFT);
    }

    public function create(array $data): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} (kode_barang, nama_barang, kategori, stok, kondisi, gambar)
             VALUES (:kode, :nama, :kategori, :stok, :kondisi, :gambar)"
        );
        $stmt->execute([
            ':kode'     => $data['kode_barang'],
            ':nama'     => $data['nama_barang'],
            ':kategori' => $data['kategori'] ?: null,
            ':stok'     => $data['stok'],
            ':kondisi'  => $data['kondisi'] ?? 'baik',
            ':gambar'   => $data['gambar'] ?? null,
        ]);
    }

    public function updateItem(array $data): void
    {
        $sql = "UPDATE {$this->table} SET 
                nama_barang = :nama, 
                kategori = :kategori, 
                stok = :stok, 
                kondisi = :kondisi";
        
        $params = [
            ':nama'     => $data['nama_barang'],
            ':kategori' => $data['kategori'] ?: null,
            ':stok'     => $data['stok'],
            ':kondisi'  => $data['kondisi'],
            ':kode'     => $data['kode_barang'],
        ];
        
        if (isset($data['gambar'])) {
            $sql .= ", gambar = :gambar";
            $params[':gambar'] = $data['gambar'];
        }
        
        $sql .= " WHERE kode_barang = :kode";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
    }

    public function deleteByKode(string $kode): void
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE kode_barang = :kode");
        $stmt->execute([':kode' => $kode]);
    }

    public function reduceStock(string $kode, int $qty): void
    {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET stok = stok - :qty WHERE kode_barang = :kode");
        $stmt->execute([':qty' => $qty, ':kode' => $kode]);
    }

    public function increaseStock(string $kode, int $qty): void
    {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET stok = stok + :qty WHERE kode_barang = :kode");
        $stmt->execute([':qty' => $qty, ':kode' => $kode]);
    }

    public function countAll(): int
    {
        return (int)$this->db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
    }
}
