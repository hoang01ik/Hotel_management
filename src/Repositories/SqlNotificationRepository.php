<?php

namespace App\Repositories;

use App\Models\Notification;
use App\Core\Database;
use PDO;

class SqlNotificationRepository implements INotificationRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAllForUser(?int $userId): array
    {
        $sql = "SELECT * FROM notifications WHERE user_id = ? OR user_id IS NULL ORDER BY created_at DESC LIMIT 50";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        $results = $stmt->fetchAll();

        $notifications = [];
        foreach ($results as $row) {
            $notifications[] = new Notification(
                (int)$row['id'],
                $row['user_id'] ? (int)$row['user_id'] : null,
                $row['title'],
                $row['message'],
                $row['type'],
                (bool)$row['is_read'],
                $row['created_at']
            );
        }
        return $notifications;
    }

    public function getUnreadCount(?int $userId): int
    {
        $sql = "SELECT COUNT(*) FROM notifications WHERE (user_id = ? OR user_id IS NULL) AND is_read = 0";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return (int)$stmt->fetchColumn();
    }

    public function create(Notification $notification): int
    {
        $sql = "INSERT INTO notifications (user_id, title, message, type, is_read) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $notification->user_id,
            $notification->title,
            $notification->message,
            $notification->type,
            $notification->is_read ? 1 : 0
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function markAsRead(int $id): void
    {
        $stmt = $this->db->prepare("UPDATE notifications SET is_read = 1 WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function markAllAsRead(?int $userId): void
    {
        $stmt = $this->db->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ? OR user_id IS NULL");
        $stmt->execute([$userId]);
    }

    public function deleteOldNotifications(int $days = 30): void
    {
        $stmt = $this->db->prepare("DELETE FROM notifications WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY)");
        $stmt->execute([$days]);
    }
}
