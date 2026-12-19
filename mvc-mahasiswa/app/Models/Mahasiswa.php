<?php
declare(strict_types=1);

class Mahasiswa
{
    public function __construct(private PDO $db) {}

    public function all(): array
    {
        return $this->db->query('SELECT * FROM mahasiswa ORDER BY id DESC')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM mahasiswa WHERE id = ?');
        $stmt->execute([$id]);
        $data = $stmt->fetch();
        return $data ?: null;
    }

    public function create(string $nim, string $nama, string $prodi, string $email): void
    {
        $stmt = $this->db->prepare('INSERT INTO mahasiswa (nim, nama, prodi, email) VALUES (?, ?, ?, ?)');
        $stmt->execute([$nim, $nama, $prodi, $email]);
    }

    public function update(int $id, string $nim, string $nama, string $prodi, string $email): void
    {
        $stmt = $this->db->prepare('UPDATE mahasiswa SET nim=?, nama=?, prodi=?, email=? WHERE id=?');
        $stmt->execute([$nim, $nama, $prodi, $email, $id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM mahasiswa WHERE id = ?');
        $stmt->execute([$id]);
    }
}
