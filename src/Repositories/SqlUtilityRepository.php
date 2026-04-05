<?php

namespace App\Repositories;

use App\Models\Utility;
use App\Core\Database;
use PDO;

class SqlUtilityRepository implements IUtilityRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM utilities ORDER BY name ASC");
        $results = $stmt->fetchAll();
        
        $utilities = [];
        foreach ($results as $row) {
            $utilities[] = new Utility(
                (int)$row['id'],
                $row['name'],
                $row['icon']
            );
        }
        return $utilities;
    }

    public function getById(int $id): ?Utility
    {
        $stmt = $this->db->prepare("SELECT * FROM utilities WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if (!$row) return null;

        return new Utility(
            (int)$row['id'],
            $row['name'],
            $row['icon']
        );
    }

    public function create(Utility $utility): int
    {
        $stmt = $this->db->prepare("INSERT INTO utilities (name, icon) VALUES (?, ?)");
        $stmt->execute([$utility->name, $utility->icon]);
        return (int)$this->db->lastInsertId();
    }

    public function update(Utility $utility): void
    {
        $stmt = $this->db->prepare("UPDATE utilities SET name = ?, icon = ? WHERE id = ?");
        $stmt->execute([$utility->name, $utility->icon, $utility->id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM utilities WHERE id = ?");
        $stmt->execute([$id]);
    }
}
