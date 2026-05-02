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

    public function getAll(?int $roomId = null, ?int $guestId = null, ?string $status = null): array
    {
        $sql = "
            SELECT b.*, g.name as guest_name, r.name as room_name 
            FROM bookings b
            JOIN guests g ON b.guest_id = g.id
            JOIN rooms r ON b.room_id = r.id
            WHERE 1=1
        ";
        $params = [];

        if ($roomId) {
            $sql .= " AND b.room_id = ?";
            $params[] = $roomId;
        }

        if ($guestId) {
            $sql .= " AND b.guest_id = ?";
            $params[] = $guestId;
        }

        if ($status) {
            $sql .= " AND b.status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY b.id DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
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

    public function updatePrice(int $id, float $totalPrice): void
    {
        $stmt = $this->db->prepare("UPDATE bookings SET total_price = ? WHERE id = ?");
        $stmt->execute([$totalPrice, $id]);
    }

    public function autoCheckoutExpired(): int
    {
        $today = date('Y-m-d');
        // Find bookings that are CheckedIn but check_out date is before today
        $stmt = $this->db->prepare("
            SELECT b.id, b.room_id, r.name as room_name 
            FROM bookings b
            JOIN rooms r ON b.room_id = r.id
            WHERE b.status = 'CheckedIn' AND b.check_out < ?
        ");
        $stmt->execute([$today]);
        $expired = $stmt->fetchAll();

        foreach ($expired as $b) {
            $this->updateStatus((int)$b['id'], 'CheckedOut');
            
            // Create a system notification
            $notiStmt = $this->db->prepare("
                INSERT INTO notifications (title, message, type) 
                VALUES (?, ?, ?)
            ");
            $notiStmt->execute([
                'Tự động trả phòng',
                "Phòng {$b['room_name']} (Booking #{$b['id']}) đã hết hạn lưu trú và được hệ thống tự động Checkout. Vui lòng kiểm tra và dọn dẹp.",
                'info'
            ]);
        }

        return count($expired);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM bookings WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function getTotalRevenueStats(?string $month = null): float
    {
        $sql = "SELECT SUM(total_price) as total FROM bookings WHERE status IN ('CheckedOut', 'CheckedIn')";
        $params = [];
        if ($month) {
            $sql .= " AND (check_in LIKE ? OR check_out LIKE ?)";
            $params[] = $month . "%";
            $params[] = $month . "%";
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return (float)($row['total'] ?? 0);
    }
}
