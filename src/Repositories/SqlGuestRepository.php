<?php

namespace App\Repositories;

use App\Models\Guest;
use App\Core\Database;
use PDO;

class SqlGuestRepository implements IGuestRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM guests ORDER BY id DESC");
        $results = $stmt->fetchAll();
        
        $guests = [];
        foreach ($results as $row) {
            $guests[] = new Guest(
                (int)$row['id'],
                $row['name'],
                $row['phone'],
                $row['email'],
                $row['id_card'],
                $row['id_image_path'],
                $row['address'],
                $row['last_visit']
            );
        }
        return $guests;
    }

    public function getById(int $id): ?Guest
    {
        $stmt = $this->db->prepare("SELECT * FROM guests WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if (!$row) return null;

        return new Guest(
            (int)$row['id'],
            $row['name'],
            $row['phone'],
            $row['email'],
            $row['id_card'],
            $row['id_image_path'],
            $row['address'],
            $row['last_visit']
        );
    }

    public function create(Guest $guest): int
    {
        $stmt = $this->db->prepare("INSERT INTO guests (name, phone, email, id_card, id_image_path, address) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $guest->name, 
            $guest->phone, 
            $guest->email, 
            $guest->id_card, 
            $guest->id_image_path,
            $guest->address
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(Guest $guest): void
    {
        $stmt = $this->db->prepare("UPDATE guests SET name = ?, phone = ?, email = ?, id_card = ?, id_image_path = ?, address = ? WHERE id = ?");
        $stmt->execute([
            $guest->name, 
            $guest->phone, 
            $guest->email, 
            $guest->id_card, 
            $guest->id_image_path,
            $guest->address,
            $guest->id
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM guests WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function search(string $query): array
    {
        $stmt = $this->db->prepare("SELECT * FROM guests WHERE name LIKE ? OR phone LIKE ? OR id_card LIKE ?");
        $stmt->execute(["%$query%", "%$query%", "%$query%"]);
        $results = $stmt->fetchAll();

        $guests = [];
        foreach ($results as $row) {
            $guests[] = new Guest(
                (int)$row['id'],
                $row['name'],
                $row['phone'],
                $row['email'],
                $row['id_card'],
                $row['id_image_path'],
                $row['address'],
                $row['last_visit']
            );
        }
        return $guests;
    }
}
