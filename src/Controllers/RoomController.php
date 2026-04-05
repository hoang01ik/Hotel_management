<?php

namespace App\Controllers;

use App\Repositories\IRoomRepository;
use App\Repositories\MockRoomRepository;

class RoomController extends Controller
{
    private IRoomRepository $roomRepo;

    public function __construct(?IRoomRepository $roomRepo = null)
    {
        // For simple demo, using default but allows injection
        $this->roomRepo = $roomRepo ?? new MockRoomRepository();
    }

    public function index(): void
    {
        $rooms = $this->roomRepo->getAll();

        $data = [
            'title' => 'Quản lý phòng - LuxHome',
            'activePage' => 'rooms',
            'pageHeader' => 'Sơ đồ & Danh sách phòng',
            'rooms' => $rooms
        ];

        $this->render('rooms.index', $data);
    }
}
