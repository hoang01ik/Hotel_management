<?php

namespace App\Repositories;

use App\Models\Inventory;
use App\Core\Database;
use PDO;

class SqlInventoryRepository implements IInventoryRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM inventory ORDER BY name ASC");
        $results = $stmt->fetchAll();
        
        $items = [];
        foreach ($results as $row) {
            $items[] = new Inventory(
                (int)$row['id'],
                $row['name'],
                (int)$row['qty'],
                $row['unit'],
                $row['status']
            );
        }
        return $items;
    }

    public function getById(int $id): ?Inventory
    {
        $stmt = $this->db->prepare("SELECT * FROM inventory WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if (!$row) return null;

        return new Inventory(
            (int)$row['id'],
            $row['name'],
            (int)$row['qty'],
            $row['unit'],
            $row['status']
        );
    }

    public function create(Inventory $item): int
    {
        $stmt = $this->db->prepare("INSERT INTO inventory (name, qty, unit, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([$item->name, $item->qty, $item->unit, $item->status]);
        return (int)$this->db->lastInsertId();
    }

    public function update(Inventory $item): void
    {
        $stmt = $this->db->prepare("UPDATE inventory SET name = ?, qty = ?, unit = ?, status = ? WHERE id = ?");
        $stmt->execute([$item->name, $item->qty, $item->unit, $item->status, $item->id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM inventory WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function getLowStockItems(int $threshold): array
    {
        $stmt = $this->db->prepare("SELECT * FROM inventory WHERE qty <= ? ORDER BY qty ASC");
        $stmt->execute([$threshold]);
        $results = $stmt->fetchAll();
        
        $items = [];
        foreach ($results as $row) {
            $items[] = new Inventory(
                (int)$row['id'],
                $row['name'],
                (int)$row['qty'],
                $row['unit'],
                $row['status']
            );
        }
        return $items;
    }
}
