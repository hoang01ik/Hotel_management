<?php

namespace App\Controllers;

use App\Repositories\IRoomRepository;
use App\Repositories\SqlRoomRepository;

class RoomController extends Controller
{
    private IRoomRepository $roomRepo;

    public function __construct(?IRoomRepository $roomRepo = null)
    {
        // Now using SqlRoomRepository as default
        $this->roomRepo = $roomRepo ?? new SqlRoomRepository();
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
