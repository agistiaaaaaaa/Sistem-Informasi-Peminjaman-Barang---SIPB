<?php
namespace App\Models;

use App\Core\BaseModel;
use PDO;

class User extends BaseModel
{
    protected string $table = 'users';

    public function attempt(string $username, string $password): array|null
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE username = :u LIMIT 1");
        $stmt->execute([':u' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']);
            return $user;
        }

        return null;
    }

    public function all(): array
    {
        $stmt = $this->db->query("SELECT id, nama, username, role, foto_profil FROM {$this->table} ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll(): int
    {
        return (int)$this->db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
    }

    public function create(array $data): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} (nama, username, password, role)
             VALUES (:n, :u, :p, :r)"
        );
        $stmt->execute([
            ':n' => $data['nama'],
            ':u' => $data['username'],
            ':p' => password_hash($data['password'], PASSWORD_BCRYPT),
            ':r' => $data['role'],
        ]);
    }

    public function updateUser(array $data): void
    {
        $fields = [];
        $params = [':id' => $data['id']];

        // Update nama jika disediakan
        if (isset($data['nama'])) {
            $fields[] = 'nama = :n';
            $params[':n'] = $data['nama'];
        }

        // Update username jika disediakan
        if (isset($data['username'])) {
            $fields[] = 'username = :u';
            $params[':u'] = $data['username'];
        }

        // Update role jika disediakan
        if (isset($data['role'])) {
            $fields[] = 'role = :r';
            $params[':r'] = $data['role'];
        }

        // Update foto_profil jika disediakan
        if (isset($data['foto_profil'])) {
            $fields[] = 'foto_profil = :foto';
            $params[':foto'] = $data['foto_profil'];
        }

        // Update password jika disediakan
        if (!empty($data['password'])) {
            $fields[] = 'password = :p';
            $params[':p'] = password_hash($data['password'], PASSWORD_BCRYPT);
        }

        // Pastikan ada field yang diupdate
        if (empty($fields)) {
            return; // Tidak ada yang diupdate
        }

        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
    }

    public function deleteUser(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    public function findByUsername(string $username): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE username = :u LIMIT 1");
        $stmt->execute([':u' => $username]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT id, nama, username, role, foto_profil FROM {$this->table} WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }
    
    /**
     * Get recent users
     */
    public function getRecentUsers(int $limit = 5): array
    {
        $stmt = $this->db->prepare("SELECT id, nama, username, role, foto_profil FROM {$this->table} ORDER BY id DESC LIMIT :limit");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Count users by role
     */
    public function countByRole(string $role): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} WHERE role = :role");
        $stmt->execute([':role' => $role]);
        return (int) $stmt->fetchColumn();
    }
}

