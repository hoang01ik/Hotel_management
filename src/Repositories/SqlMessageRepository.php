<?php

namespace App\Repositories;

use App\Models\Message;
use App\Core\Database;
use PDO;

class SqlMessageRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getRecentMessages(int $limit = 50): array
    {
        $sql = "SELECT m.*, s.name as sender_name 
                FROM messages m
                JOIN staff s ON m.sender_id = s.id
                ORDER BY m.created_at ASC 
                LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        $results = $stmt->fetchAll();

        $messages = [];
        foreach ($results as $row) {
            $messages[] = new Message(
                (int)$row['id'],
                (int)$row['sender_id'],
                $row['receiver_id'] ? (int)$row['receiver_id'] : null,
                $row['content'],
                (bool)$row['is_read'],
                $row['created_at'],
                $row['sender_name']
            );
        }
        return $messages;
    }

    public function create(Message $message): int
    {
        $sql = "INSERT INTO messages (sender_id, receiver_id, content) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $message->sender_id,
            $message->receiver_id,
            $message->content
        ]);
        return (int)$this->db->lastInsertId();
    }
}
