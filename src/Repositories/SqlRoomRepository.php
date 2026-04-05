<?php

namespace App\Repositories;

use App\Models\Room;
use App\Core\Database;
use PDO;

class SqlRoomRepository implements IRoomRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM rooms");
        $results = $stmt->fetchAll();
        
        $rooms = [];
        foreach ($results as $row) {
            $rooms[] = new Room(
                (int)$row['id'],
                $row['name'],
                $row['type'],
                $row['status'],
                $row['price'],
                (float)($row['electricity_price'] ?? 0.0),
                json_decode($row['utilities'] ?? '[]', true)
            );
        }
        return $rooms;
    }

    public function getById(int $id): ?Room
    {
        $stmt = $this->db->prepare("SELECT * FROM rooms WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if (!$row) return null;

        return new Room(
            (int)$row['id'],
            $row['name'],
            $row['type'],
            $row['status'],
            $row['price'],
            (float)($row['electricity_price'] ?? 0.0),
            json_decode($row['utilities'] ?? '[]', true)
        );
    }

    public function create(Room $room): void
    {
        $stmt = $this->db->prepare("INSERT INTO rooms (name, type, status, price, electricity_price, utilities) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $room->name,
            $room->type,
            $room->status,
            $room->price,
            $room->electricity_price,
            json_encode($room->utilities)
        ]);
    }

    public function update(Room $room): void
    {
        $stmt = $this->db->prepare("UPDATE rooms SET name = ?, type = ?, status = ?, price = ?, electricity_price = ?, utilities = ? WHERE id = ?");
        $stmt->execute([
            $room->name, 
            $room->type, 
            $room->status, 
            $room->price, 
            $room->electricity_price, 
            json_encode($room->utilities), 
            $room->id
        ]);
    }

    public function updateStatus(int $id, string $status): void
    {
        $stmt = $this->db->prepare("UPDATE rooms SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM rooms WHERE id = ?");
        $stmt->execute([$id]);
    }
}
