<?php

namespace App\Repositories;

use App\Models\Booking;
use App\Core\Database;
use PDO;

class SqlBookingRepository implements IBookingRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(): array
    {
        // Join with guests and rooms to get names
        $stmt = $this->db->query("
            SELECT b.*, g.name as guest_name, r.name as room_name 
            FROM bookings b
            JOIN guests g ON b.guest_id = g.id
            JOIN rooms r ON b.room_id = r.id
            ORDER BY b.id DESC
        ");
        $results = $stmt->fetchAll();
        
        $bookings = [];
        foreach ($results as $row) {
            $bookings[] = new Booking(
                (int)$row['id'],
                (int)$row['guest_id'],
                (int)$row['room_id'],
                $row['check_in'],
                $row['check_out'],
                (float)$row['total_price'],
                $row['status'],
                $row['guest_name'],
                $row['room_name']
            );
        }
        return $bookings;
    }

    public function getById(int $id): ?Booking
    {
        $stmt = $this->db->prepare("
            SELECT b.*, g.name as guest_name, r.name as room_name 
            FROM bookings b
            JOIN guests g ON b.guest_id = g.id
            JOIN rooms r ON b.room_id = r.id
            WHERE b.id = ?
        ");
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if (!$row) return null;

        return new Booking(
            (int)$row['id'],
            (int)$row['guest_id'],
            (int)$row['room_id'],
            $row['check_in'],
            $row['check_out'],
            (float)$row['total_price'],
            $row['status'],
            $row['guest_name'],
            $row['room_name']
        );
    }

    public function create(Booking $booking): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO bookings (guest_id, room_id, check_in, check_out, total_price, status) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $booking->guest_id,
            $booking->room_id,
            $booking->check_in,
            $booking->check_out,
            $booking->total_price,
            $booking->status
        ]);
        
        $newId = (int)$this->db->lastInsertId();

        // Update room status
        $stmt = $this->db->prepare("UPDATE rooms SET status = 'Occupied' WHERE id = ?");
        $stmt->execute([$booking->room_id]);

        return $newId;
    }

    public function updateStatus(int $id, string $status): void
    {
        $stmt = $this->db->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        
        // If status is CheckedOut, update room to Cleaning
        if ($status === 'CheckedOut') {
            $stmt = $this->db->prepare("
                UPDATE rooms r 
                JOIN bookings b ON r.id = b.room_id 
                SET r.status = 'Cleaning' 
                WHERE b.id = ?
            ");
            $stmt->execute([$id]);
        }
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM bookings WHERE id = ?");
        $stmt->execute([$id]);
    }
}
