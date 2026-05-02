<?php

namespace App\Controllers;

use App\Repositories\SqlNotificationRepository;

class NotificationController extends Controller
{
    private SqlNotificationRepository $notificationRepo;

    public function __construct()
    {
        $this->notificationRepo = new SqlNotificationRepository();
    }

    public function index(): void
    {
        $userId = $_SESSION['user']['id'] ?? null;
        $notifications = $this->notificationRepo->getAllForUser($userId);
        
        $data = [
            'title' => 'Thông báo - LuxHome',
            'activePage' => 'notifications',
            'notifications' => $notifications
        ];

        $this->render('notifications.index', $data);
    }

    public function markRead(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->notificationRepo->markAsRead($id);
        }
        header('Location: ' . $_SERVER['HTTP_REFERER']);
    }

    public function markAllRead(): void
    {
        $userId = $_SESSION['user']['id'] ?? null;
        $this->notificationRepo->markAllAsRead($userId);
        header('Location: ' . $_SERVER['HTTP_REFERER']);
    }

    // API method for AJAX polling
    public function getUnread(): void
    {
        $userId = $_SESSION['user']['id'] ?? null;
        $count = $this->notificationRepo->getUnreadCount($userId);
        header('Content-Type: application/json');
        echo json_encode(['unread_count' => $count]);
    }
}
