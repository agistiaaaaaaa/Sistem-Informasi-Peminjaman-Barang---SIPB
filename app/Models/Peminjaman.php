<?php
namespace App\Models;

use App\Core\BaseModel;
use PDO;
use PDOException;

class Peminjaman extends BaseModel
{
    protected string $table = 'peminjaman';

    public function allWithBarang(): array
    {
        $sql = "SELECT p.*, b.nama_barang, b.kategori, b.gambar, u.nama AS nama_peminjam, u.foto_profil AS foto_profil_peminjam
                FROM {$this->table} p 
                JOIN barang b ON b.kode_barang = p.barang_kode
                LEFT JOIN users u ON u.id = p.peminjam_id
                WHERE p.status != 'menunggu_verifikasi'
                ORDER BY p.tanggal_pinjam DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function countAll(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM {$this->table} WHERE status != 'menunggu_verifikasi'");
        return (int) $stmt->fetchColumn();
    }
    
    public function countReturned(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM {$this->table} WHERE status = 'dikembalikan'");
        return (int) $stmt->fetchColumn();
    }
    
    public function countReturnedFiltered(array $filters): int
    {
        $sql = "SELECT COUNT(*) FROM (
                    SELECT p.barang_kode, p.peminjam_id
                    FROM {$this->table} p
                    JOIN barang b ON b.kode_barang = p.barang_kode
                    LEFT JOIN users u ON u.id = p.peminjam_id
                    WHERE p.status = 'dikembalikan'";
        
        $params = [];
        
        if (!empty($filters['search'])) {
            $sql .= " AND (u.nama LIKE :search OR b.nama_barang LIKE :search2)";
            $params[':search'] = '%' . $filters['search'] . '%';
            $params[':search2'] = '%' . $filters['search'] . '%';
        }
        
        if (!empty($filters['date_from'])) {
            $sql .= " AND DATE(p.tanggal_kembali) >= :date_from";
            $params[':date_from'] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $sql .= " AND DATE(p.tanggal_kembali) <= :date_to";
            $params[':date_to'] = $filters['date_to'];
        }
        
        $sql .= " GROUP BY p.barang_kode, p.peminjam_id
                ) AS grouped";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }
    
    public function getReturnedPeminjamanPaginated(int $limit, int $offset): array
    {
        $sql = "SELECT p.*, b.nama_barang, b.kategori, b.gambar, u.nama AS nama_peminjam, u.foto_profil AS foto_profil_peminjam
                FROM {$this->table} p 
                JOIN barang b ON b.kode_barang = p.barang_kode
                LEFT JOIN users u ON u.id = p.peminjam_id
                WHERE p.status = 'dikembalikan'
                ORDER BY p.tanggal_kembali DESC
                LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getReturnedPeminjamanPaginatedFiltered(int $limit, int $offset, array $filters): array
    {
        $sql = "SELECT 
                    GROUP_CONCAT(DISTINCT p.id) AS ids,
                    MIN(p.id) AS id,
                    p.barang_kode,
                    p.peminjam_id,
                    p.status,
                    MIN(p.tanggal_pinjam) AS tanggal_pinjam,
                    MAX(p.tanggal_kembali) AS tanggal_kembali,
                    SUM(p.jumlah) AS jumlah,
                    GROUP_CONCAT(DISTINCT p.keperluan SEPARATOR ', ') AS keperluan,
                    MAX(p.kondisi_kembali) AS kondisi_kembali,
                    SUM(p.denda) AS denda,
                    COUNT(*) AS transaksi_count,
                    b.nama_barang, 
                    b.kategori, 
                    b.gambar, 
                    u.nama AS nama_peminjam, 
                    u.foto_profil AS foto_profil_peminjam
                FROM {$this->table} p 
                JOIN barang b ON b.kode_barang = p.barang_kode
                LEFT JOIN users u ON u.id = p.peminjam_id
                WHERE p.status = 'dikembalikan'";
        
        $params = [];
        
        if (!empty($filters['search'])) {
            $sql .= " AND (u.nama LIKE :search OR b.nama_barang LIKE :search2)";
            $params[':search'] = '%' . $filters['search'] . '%';
            $params[':search2'] = '%' . $filters['search'] . '%';
        }
        
        if (!empty($filters['date_from'])) {
            $sql .= " AND DATE(p.tanggal_kembali) >= :date_from";
            $params[':date_from'] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $sql .= " AND DATE(p.tanggal_kembali) <= :date_to";
            $params[':date_to'] = $filters['date_to'];
        }
        
        $sql .= " GROUP BY p.barang_kode, p.peminjam_id, p.status, b.nama_barang, b.kategori, b.gambar, u.nama, u.foto_profil
                  ORDER BY MAX(p.tanggal_kembali) DESC 
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getLatePeminjamanPaginated(int $days, int $limit, int $offset): array
    {
        $sql = "SELECT p.*, b.nama_barang, b.kategori, b.gambar, u.nama AS nama_peminjam, u.foto_profil AS foto_profil_peminjam,
                DATEDIFF(NOW(), p.tanggal_pinjam) AS total_hari
                FROM {$this->table} p 
                JOIN barang b ON b.kode_barang = p.barang_kode
                LEFT JOIN users u ON u.id = p.peminjam_id
                WHERE p.status = 'dipinjam' 
                AND DATEDIFF(NOW(), p.tanggal_pinjam) > :days
                ORDER BY total_hari DESC, p.tanggal_pinjam ASC
                LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':days', $days, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Hitung hari terlambat dan denda untuk setiap row
        foreach ($results as &$row) {
            $totalHari = (int) $row['total_hari'];
            $row['hari_terlambat'] = max(0, $totalHari - $days);
            $row['denda_perkiraan'] = $row['hari_terlambat'] * 5000;
        }
        unset($row);
        
        return $results;
    }
    
    public function countLate(int $days = 7): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM {$this->table}
             WHERE status = 'dipinjam' AND DATEDIFF(NOW(), tanggal_pinjam) > :days"
        );
        $stmt->execute([':days' => $days]);
        return (int) $stmt->fetchColumn();
    }
    
    public function countLateFiltered(int $days, array $filters): int
    {
        $sql = "SELECT COUNT(*) FROM (
                    SELECT p.barang_kode, p.peminjam_id
                    FROM {$this->table} p
                    JOIN barang b ON b.kode_barang = p.barang_kode
                    LEFT JOIN users u ON u.id = p.peminjam_id
                    WHERE p.status = 'dipinjam' AND DATEDIFF(NOW(), p.tanggal_pinjam) > :days";
        
        $params = [':days' => $days];
        
        if (!empty($filters['search'])) {
            $sql .= " AND (u.nama LIKE :search OR b.nama_barang LIKE :search2)";
            $params[':search'] = '%' . $filters['search'] . '%';
            $params[':search2'] = '%' . $filters['search'] . '%';
        }
        
        if (!empty($filters['date_from'])) {
            $sql .= " AND DATE(p.tanggal_pinjam) >= :date_from";
            $params[':date_from'] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $sql .= " AND DATE(p.tanggal_pinjam) <= :date_to";
            $params[':date_to'] = $filters['date_to'];
        }
        
        $sql .= " GROUP BY p.barang_kode, p.peminjam_id
                ) AS grouped";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }
    
    public function getLatePeminjamanPaginatedFiltered(int $days, int $limit, int $offset, array $filters): array
    {
        $sql = "SELECT 
                    GROUP_CONCAT(DISTINCT p.id) AS ids,
                    MIN(p.id) AS id,
                    p.barang_kode,
                    p.peminjam_id,
                    p.status,
                    MIN(p.tanggal_pinjam) AS tanggal_pinjam,
                    SUM(p.jumlah) AS jumlah,
                    GROUP_CONCAT(DISTINCT p.keperluan SEPARATOR ', ') AS keperluan,
                    COUNT(*) AS transaksi_count,
                    b.nama_barang, 
                    b.kategori, 
                    b.gambar, 
                    u.nama AS nama_peminjam, 
                    u.foto_profil AS foto_profil_peminjam,
                    DATEDIFF(NOW(), MIN(p.tanggal_pinjam)) AS total_hari
                FROM {$this->table} p 
                JOIN barang b ON b.kode_barang = p.barang_kode
                LEFT JOIN users u ON u.id = p.peminjam_id
                WHERE p.status = 'dipinjam' 
                AND DATEDIFF(NOW(), p.tanggal_pinjam) > :days";
        
        $params = [':days' => $days];
        
        if (!empty($filters['search'])) {
            $sql .= " AND (u.nama LIKE :search OR b.nama_barang LIKE :search2)";
            $params[':search'] = '%' . $filters['search'] . '%';
            $params[':search2'] = '%' . $filters['search'] . '%';
        }
        
        if (!empty($filters['date_from'])) {
            $sql .= " AND DATE(p.tanggal_pinjam) >= :date_from";
            $params[':date_from'] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $sql .= " AND DATE(p.tanggal_pinjam) <= :date_to";
            $params[':date_to'] = $filters['date_to'];
        }
        
        $sql .= " GROUP BY p.barang_kode, p.peminjam_id, p.status, b.nama_barang, b.kategori, b.gambar, u.nama, u.foto_profil
                  ORDER BY total_hari DESC, MIN(p.tanggal_pinjam) ASC 
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Hitung hari terlambat dan denda untuk setiap row
        foreach ($results as &$row) {
            $totalHari = (int) $row['total_hari'];
            $row['hari_terlambat'] = max(0, $totalHari - $days);
            $row['denda_perkiraan'] = $row['hari_terlambat'] * 5000;
        }
        unset($row);
        
        return $results;
    }

    public function allWithBarangByDate(?string $tanggalDari = null, ?string $tanggalSampai = null, ?int $limit = null, ?int $offset = null, ?string $status = null): array
    {
        $sql = "SELECT p.*, b.nama_barang, b.kategori, b.gambar, u.nama AS nama_peminjam, u.foto_profil AS foto_profil_peminjam
                FROM {$this->table} p 
                JOIN barang b ON b.kode_barang = p.barang_kode
                LEFT JOIN users u ON u.id = p.peminjam_id
                WHERE 1=1";
        
        $params = [];
        
        if ($tanggalDari) {
            $sql .= " AND DATE(p.tanggal_pinjam) >= :tanggal_dari";
            $params[':tanggal_dari'] = $tanggalDari;
        }
        
        if ($tanggalSampai) {
            $sql .= " AND DATE(p.tanggal_pinjam) <= :tanggal_sampai";
            $params[':tanggal_sampai'] = $tanggalSampai;
        }
        
        if ($status) {
            $sql .= " AND p.status = :status";
            $params[':status'] = $status;
        }
        
        $sql .= " ORDER BY p.tanggal_pinjam DESC";
        
        // Tambahkan limit dan offset jika ada
        if ($limit !== null) {
            $sql .= " LIMIT :limit";
            $params[':limit'] = $limit;
        }
        
        if ($offset !== null && $limit !== null) {
            $sql .= " OFFSET :offset";
            $params[':offset'] = $offset;
        }
        
        $stmt = $this->db->prepare($sql);
        
        // Bind parameters dengan tipe yang benar
        foreach ($params as $key => $value) {
            if ($key === ':limit' || $key === ':offset') {
                $stmt->bindValue($key, $value, PDO::PARAM_INT);
            } else {
                $stmt->bindValue($key, $value);
            }
        }
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function allWithBarangPaginated(int $limit, int $offset): array
    {
        $sql = "SELECT p.*, b.nama_barang, b.kategori, b.gambar, u.nama AS nama_peminjam, u.foto_profil AS foto_profil_peminjam
                FROM {$this->table} p 
                JOIN barang b ON b.kode_barang = p.barang_kode
                LEFT JOIN users u ON u.id = p.peminjam_id
                ORDER BY p.tanggal_pinjam DESC
                LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Count all peminjaman with filters (grouped by barang + peminjam + status)
     */
    public function countAllFiltered(array $filters): int
    {
        $sql = "SELECT COUNT(*) FROM (
                    SELECT p.barang_kode, p.peminjam_id, p.status
                    FROM {$this->table} p
                    JOIN barang b ON b.kode_barang = p.barang_kode
                    LEFT JOIN users u ON u.id = p.peminjam_id
                    WHERE 1=1";
        
        $params = [];
        
        if (!empty($filters['search'])) {
            $sql .= " AND (u.nama LIKE :search OR b.nama_barang LIKE :search2)";
            $params[':search'] = '%' . $filters['search'] . '%';
            $params[':search2'] = '%' . $filters['search'] . '%';
        }
        
        if (!empty($filters['status'])) {
            $sql .= " AND p.status = :status";
            $params[':status'] = $filters['status'];
        }
        
        if (!empty($filters['date_from'])) {
            $sql .= " AND DATE(p.tanggal_pinjam) >= :date_from";
            $params[':date_from'] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $sql .= " AND DATE(p.tanggal_pinjam) <= :date_to";
            $params[':date_to'] = $filters['date_to'];
        }
        
        $sql .= " GROUP BY p.barang_kode, p.peminjam_id, p.status
                ) AS grouped";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }
    
    /**
     * Get paginated peminjaman with filters (grouped by barang + peminjam + status)
     * Peminjaman dengan barang sama, peminjam sama, dan status sama akan digabung
     */
    public function allWithBarangPaginatedFiltered(int $limit, int $offset, array $filters): array
    {
        $sql = "SELECT 
                    GROUP_CONCAT(DISTINCT p.id) AS ids,
                    MIN(p.id) AS id,
                    p.barang_kode,
                    p.peminjam_id,
                    p.status,
                    MIN(p.tanggal_pinjam) AS tanggal_pinjam,
                    MAX(p.tanggal_kembali) AS tanggal_kembali,
                    SUM(p.jumlah) AS jumlah,
                    GROUP_CONCAT(DISTINCT p.keperluan SEPARATOR ', ') AS keperluan,
                    MAX(p.kondisi_kembali) AS kondisi_kembali,
                    SUM(p.denda) AS denda,
                    COUNT(*) AS transaksi_count,
                    b.nama_barang, 
                    b.kategori, 
                    b.gambar, 
                    u.nama AS nama_peminjam, 
                    u.foto_profil AS foto_profil_peminjam
                FROM {$this->table} p 
                JOIN barang b ON b.kode_barang = p.barang_kode
                LEFT JOIN users u ON u.id = p.peminjam_id
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($filters['search'])) {
            $sql .= " AND (u.nama LIKE :search OR b.nama_barang LIKE :search2)";
            $params[':search'] = '%' . $filters['search'] . '%';
            $params[':search2'] = '%' . $filters['search'] . '%';
        }
        
        if (!empty($filters['status'])) {
            $sql .= " AND p.status = :status";
            $params[':status'] = $filters['status'];
        }
        
        if (!empty($filters['date_from'])) {
            $sql .= " AND DATE(p.tanggal_pinjam) >= :date_from";
            $params[':date_from'] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $sql .= " AND DATE(p.tanggal_pinjam) <= :date_to";
            $params[':date_to'] = $filters['date_to'];
        }
        
        $sql .= " GROUP BY p.barang_kode, p.peminjam_id, p.status, b.nama_barang, b.kategori, b.gambar, u.nama, u.foto_profil
                  ORDER BY MIN(p.tanggal_pinjam) DESC 
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    public function byUser(int $userId): array
    {
        $sql = "SELECT p.*, b.nama_barang, b.kategori, b.gambar 
                FROM {$this->table} p
                JOIN barang b ON b.kode_barang = p.barang_kode
                WHERE p.peminjam_id = :uid
                ORDER BY p.tanggal_pinjam DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countActive(): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} WHERE status = 'dipinjam'");
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function getLatePeminjaman(int $days = 7): array
    {
        $sql = "SELECT p.*, b.nama_barang, b.kategori, b.gambar, u.nama AS nama_peminjam, u.foto_profil AS foto_profil_peminjam,
                DATEDIFF(NOW(), p.tanggal_pinjam) AS total_hari
                FROM {$this->table} p 
                JOIN barang b ON b.kode_barang = p.barang_kode
                LEFT JOIN users u ON u.id = p.peminjam_id
                WHERE p.status = 'dipinjam' 
                AND DATEDIFF(NOW(), p.tanggal_pinjam) > :days
                ORDER BY total_hari DESC, p.tanggal_pinjam ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':days' => $days]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Hitung hari terlambat dan denda untuk setiap row
        foreach ($results as &$row) {
            $totalHari = (int) $row['total_hari'];
            $row['hari_terlambat'] = max(0, $totalHari - $days);
            $row['denda_perkiraan'] = $row['hari_terlambat'] * 5000;
        }
        unset($row); // Hapus reference
        
        return $results;
    }

    public function pinjam(array $data): void
    {
        // Peminjam mengajukan peminjaman dengan status menunggu_verifikasi
        // Stok tidak dikurangi sampai petugas verifikasi
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} (tanggal_pinjam, peminjam_id, barang_kode, jumlah, keperluan, status)
             VALUES (NOW(), :peminjam_id, :barang_kode, :jumlah, :keperluan, 'menunggu_verifikasi')"
        );
        $stmt->execute([
            ':peminjam_id' => $data['peminjam_id'],
            ':barang_kode' => $data['barang_kode'],
            ':jumlah'      => $data['jumlah'],
            ':keperluan'   => $data['keperluan'] ?? null,
        ]);
    }

    public function verifikasi(int $id): void
    {
        try {
            $this->db->beginTransaction();

            // Ambil data peminjaman
            $peminjaman = $this->find($id);
            if (!$peminjaman || $peminjaman['status'] !== 'menunggu_verifikasi') {
                throw new \Exception('Peminjaman tidak ditemukan atau sudah diverifikasi');
            }

            // Cek stok tersedia
            $barangModel = new Barang($this->db);
            $barang = $barangModel->findByKode($peminjaman['barang_kode']);
            if (!$barang || $barang['stok'] < $peminjaman['jumlah']) {
                throw new \Exception('Stok tidak mencukupi');
            }

            // Update status menjadi dipinjam
            $stmt = $this->db->prepare(
                "UPDATE {$this->table} SET status = 'dipinjam' WHERE id = :id"
            );
            $stmt->execute([':id' => $id]);

            // Kurangi stok barang
            $barangModel->reduceStock($peminjaman['barang_kode'], (int) $peminjaman['jumlah']);

            $this->db->commit();
        } catch (PDOException $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function tolak(int $id): void
    {
        // Tolak peminjaman dengan menghapus record
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id AND status = 'menunggu_verifikasi'");
        $stmt->execute([':id' => $id]);
    }

    public function getMenungguVerifikasi(): array
    {
        $sql = "SELECT p.*, b.nama_barang, b.gambar, b.stok, u.nama as nama_peminjam, u.foto_profil AS foto_profil_peminjam
                FROM {$this->table} p
                JOIN barang b ON b.kode_barang = p.barang_kode
                JOIN users u ON u.id = p.peminjam_id
                WHERE p.status = 'menunggu_verifikasi'
                ORDER BY p.tanggal_pinjam ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function kembalikan(array $data): void
    {
        try {
            $this->db->beginTransaction();

            $sql = "UPDATE {$this->table} 
                    SET status = 'dikembalikan', tanggal_kembali = NOW(), kondisi_kembali = :kondisi";
            $params = [
                ':kondisi' => $data['kondisi_kembali'],
                ':id'      => $data['id'],
            ];
            
            // Tambahkan denda jika ada
            if (isset($data['denda']) && $data['denda'] > 0) {
                $sql .= ", denda = :denda";
                $params[':denda'] = $data['denda'];
            }
            
            $sql .= " WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);

            $pmj = $this->find($data['id']);
            if ($pmj) {
                (new Barang($this->db))->increaseStock($pmj['barang_kode'], (int) $pmj['jumlah']);
            }

            $this->db->commit();
        } catch (PDOException $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    
    public function delete(int $id): void
    {
        try {
            $this->db->beginTransaction();
            
            // Ambil data peminjaman untuk mengembalikan stok jika status dipinjam
            $peminjaman = $this->find($id);
            if ($peminjaman && $peminjaman['status'] === 'dipinjam') {
                // Kembalikan stok barang
                (new Barang($this->db))->increaseStock($peminjaman['barang_kode'], (int) $peminjaman['jumlah']);
            }
            
            // Hapus peminjaman
            $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
            $stmt->execute([':id' => $id]);
            
            $this->db->commit();
        } catch (PDOException $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    
    /**
     * Get top borrowed items
     */
    public function getTopBorrowedItems(int $limit = 5): array
    {
        $sql = "SELECT b.kode_barang, b.nama_barang, b.gambar, b.kategori,
                       COUNT(*) as total_pinjam, SUM(p.jumlah) as total_unit
                FROM {$this->table} p
                JOIN barang b ON b.kode_barang = p.barang_kode
                GROUP BY b.kode_barang, b.nama_barang, b.gambar, b.kategori
                ORDER BY total_pinjam DESC, total_unit DESC
                LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get monthly statistics for chart
     */
    public function getMonthlyStats(int $months = 6): array
    {
        $sql = "SELECT 
                    DATE_FORMAT(tanggal_pinjam, '%Y-%m') as bulan,
                    COUNT(*) as total_peminjaman,
                    SUM(CASE WHEN status = 'dikembalikan' THEN 1 ELSE 0 END) as total_pengembalian
                FROM {$this->table}
                WHERE tanggal_pinjam >= DATE_SUB(NOW(), INTERVAL :months MONTH)
                GROUP BY DATE_FORMAT(tanggal_pinjam, '%Y-%m')
                ORDER BY bulan ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':months', $months, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

