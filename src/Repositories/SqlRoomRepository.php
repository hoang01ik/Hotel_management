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

    public function getAll(?string $type = null, ?string $status = null): array
    {
        $sql = "SELECT * FROM rooms WHERE 1=1";
        $params = [];
        
        if ($type) {
            $sql .= " AND type = ?";
            $params[] = $type;
        }
        
        if ($status) {
            $sql .= " AND status = ?";
            $params[] = $status;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $results = $stmt->fetchAll();
        
        $rooms = [];
        foreach ($results as $row) {
            $rooms[] = new Room(
                (int)$row['id'],
                $row['name'],
                $row['type'],
                $row['status'],
                $row['price'],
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
            json_decode($row['utilities'] ?? '[]', true)
        );
    }

    public function create(Room $room): int
    {
        $stmt = $this->db->prepare("INSERT INTO rooms (name, type, status, price, utilities) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $room->name,
            $room->type,
            $room->status,
            $room->price,
            json_encode($room->utilities)
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(Room $room): void
    {
        $stmt = $this->db->prepare("UPDATE rooms SET name = ?, type = ?, status = ?, price = ?, utilities = ? WHERE id = ?");
        $stmt->execute([
            $room->name, 
            $room->type, 
            $room->status, 
            $room->price, 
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
