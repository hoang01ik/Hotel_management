<?php

namespace App\Repositories;

use App\Models\Staff;
use App\Core\Database;
use PDO;

class SqlStaffRepository implements IStaffRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM staff ORDER BY id DESC");
        $results = $stmt->fetchAll();
        
        $staff = [];
        foreach ($results as $row) {
            $staff[] = new Staff(
                (int)$row['id'],
                $row['name'],
                $row['position'],
                $row['phone'],
                $row['salary'],
                $row['join_date']
            );
        }
        return $staff;
    }

    public function getById(int $id): ?Staff
    {
        $stmt = $this->db->prepare("SELECT * FROM staff WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if (!$row) return null;

        return new Staff(
            (int)$row['id'],
            $row['name'],
            $row['position'],
            $row['phone'],
            $row['salary'],
            $row['join_date']
        );
    }

    public function create(Staff $staff): void
    {
        $stmt = $this->db->prepare("INSERT INTO staff (name, position, phone, salary, join_date) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $staff->name, 
            $staff->position, 
            $staff->phone, 
            $staff->salary,
            $staff->join_date
        ]);
    }

    public function update(Staff $staff): void
    {
        $stmt = $this->db->prepare("UPDATE staff SET name = ?, position = ?, phone = ?, salary = ?, join_date = ? WHERE id = ?");
        $stmt->execute([
            $staff->name,
            $staff->position,
            $staff->phone,
            $staff->salary,
            $staff->join_date,
            $staff->id
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM staff WHERE id = ?");
        $stmt->execute([$id]);
    }
}
