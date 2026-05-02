<?php

namespace App\Repositories;

use App\Models\Notification;

interface INotificationRepository
{
    public function getAllForUser(?int $userId): array;
    public function getUnreadCount(?int $userId): int;
    public function create(Notification $notification): int;
    public function markAsRead(int $id): void;
    public function markAllAsRead(?int $userId): void;
    public function deleteOldNotifications(int $days = 30): void;
}
