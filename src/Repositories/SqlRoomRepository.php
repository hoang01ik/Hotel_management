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
        $sql = "SELECT r.*, b.id as active_booking_id 
                FROM rooms r 
                LEFT JOIN bookings b ON r.id = b.room_id AND b.status = 'CheckedIn'
                WHERE 1=1";
        $params = [];
        
        if ($type) {
            $sql .= " AND r.type = ?";
            $params[] = $type;
        }
        
        if ($status) {
            $sql .= " AND r.status = ?";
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
                $row['price'],
                $row['status'],
                (int)$row['floor'],
                (int)$row['capacity'],
                (float)$row['area'],
                $row['description'],
                $row['image_url'],
                json_decode($row['utilities'] ?? '[]', true),
                $row['active_booking_id'] ? (int)$row['active_booking_id'] : null
            );
        }
        return $rooms;
    }

    public function getById(int $id): ?Room
    {
        $stmt = $this->db->prepare("
            SELECT r.*, b.id as active_booking_id 
            FROM rooms r 
            LEFT JOIN bookings b ON r.id = b.room_id AND b.status = 'CheckedIn'
            WHERE r.id = ?
        ");
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if (!$row) return null;

        return new Room(
            (int)$row['id'],
            $row['name'],
            $row['type'],
            $row['price'],
            $row['status'],
            (int)$row['floor'],
            (int)$row['capacity'],
            (float)$row['area'],
            $row['description'],
            $row['image_url'],
            json_decode($row['utilities'] ?? '[]', true),
            $row['active_booking_id'] ? (int)$row['active_booking_id'] : null
        );
    }

    public function create(Room $room): int
    {
        $stmt = $this->db->prepare("INSERT INTO rooms (name, type, status, price, floor, capacity, area, description, image_url, utilities) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $room->name,
            $room->type,
            $room->status,
            $room->price,
            $room->floor,
            $room->capacity,
            $room->area,
            $room->description,
            $room->image_url,
            json_encode($room->utilities)
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(Room $room): void
    {
        $stmt = $this->db->prepare("UPDATE rooms SET name = ?, type = ?, status = ?, price = ?, floor = ?, capacity = ?, area = ?, description = ?, image_url = ?, utilities = ? WHERE id = ?");
        $stmt->execute([
            $room->name, 
            $room->type, 
            $room->status, 
            $room->price, 
            $room->floor,
            $room->capacity,
            $room->area,
            $room->description,
            $room->image_url,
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

    public function getRoomInventory(int $roomId): array
    {
        $stmt = $this->db->prepare("
            SELECT ri.qty, i.name, i.unit, i.status
            FROM room_inventory ri
            JOIN inventory i ON ri.inventory_id = i.id
            WHERE ri.room_id = ?
        ");
        $stmt->execute([$roomId]);
        return $stmt->fetchAll();
    }
}
