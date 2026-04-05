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

    public function create(): void
    {
        $data = [
            'title' => 'Thêm phòng mới - LuxHome',
            'activePage' => 'rooms',
            'pageHeader' => 'Thêm phòng mới vào hệ thống'
        ];

        $this->render('rooms.create', $data);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $room = new \App\Models\Room(
                null,
                $_POST['name'],
                $_POST['type'],
                'Vacant',
                $_POST['price'],
                (float)$_POST['electricity_price'],
                array_map('trim', explode(',', $_POST['utilities']))
            );
            $this->roomRepo->create($room);
        }
        header('Location: index.php?controller=room');
        exit;
    }

    public function updateStatus(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $status = $_GET['status'] ?? 'Vacant';

        if ($id > 0) {
            $this->roomRepo->updateStatus($id, $status);
        }

        header('Location: index.php?controller=room');
        exit;
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $room = $this->roomRepo->getById($id);

        $data = [
            'title' => 'Chỉnh sửa phòng ' . $room?->name . ' - LuxHome',
            'activePage' => 'rooms',
            'pageHeader' => 'Chỉnh sửa thông tin phòng',
            'room' => $room
        ];

        $this->render('rooms.edit', $data);
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=room');
            exit;
        }

        $id = (int)$_POST['id'];
        $room = $this->roomRepo->getById($id);
        
        if ($room) {
            $room->name = $_POST['name'];
            $room->type = $_POST['type'];
            $room->price = $_POST['price'];
            $room->electricity_price = (float)$_POST['electricity_price'];
            $room->utilities = array_map('trim', explode(',', $_POST['utilities']));

            $this->roomRepo->update($room);
        }

        header('Location: index.php?controller=room');
        exit;
    }

    public function delete(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->roomRepo->delete($id);
        }
        header('Location: index.php?controller=room');
        exit;
    }
}
