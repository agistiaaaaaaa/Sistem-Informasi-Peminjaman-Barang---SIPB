<?php
namespace App\Models;

use App\Core\BaseModel;
use PDO;

class Kategori extends BaseModel
{
    protected string $table = 'kategori';

    public function all(): array
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY nama ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

