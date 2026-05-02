<?php

namespace App\Controllers;

use App\Repositories\SqlMessageRepository;
use App\Models\Message;

class ChatController extends Controller
{
    private SqlMessageRepository $messageRepo;

    public function __construct()
    {
        $this->messageRepo = new SqlMessageRepository();
    }

    public function index(): void
    {
        $messages = $this->messageRepo->getRecentMessages();
        
        $data = [
            'title' => 'Thảo luận nội bộ - LuxHome',
            'activePage' => 'chat',
            'messages' => $messages
        ];

        $this->render('chat.index', $data);
    }

    public function send(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $content = trim($_POST['content'] ?? '');
            $senderId = $_SESSION['user']['id'] ?? 0;

            if ($content !== '' && $senderId > 0) {
                $message = new Message(null, $senderId, null, $content);
                $this->messageRepo->create($message);
            }
        }
        header('Location: index.php?controller=Chat');
    }

    // API for polling
    public function getMessages(): void
    {
        $messages = $this->messageRepo->getRecentMessages();
        header('Content-Type: application/json');
        echo json_encode($messages);
    }
}
