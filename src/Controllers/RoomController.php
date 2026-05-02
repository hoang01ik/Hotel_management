<?php

namespace App\Controllers;

use App\Repositories\IRoomRepository;
use App\Repositories\SqlRoomRepository;
use App\Repositories\SqlUtilityRepository;

class RoomController extends Controller
{
    private IRoomRepository $roomRepo;
    private SqlUtilityRepository $utilityRepo;

    public function __construct(?IRoomRepository $roomRepo = null)
    {
        $this->roomRepo = $roomRepo ?? new SqlRoomRepository();
        $this->utilityRepo = new SqlUtilityRepository();
    }

    public function index(): void
    {
        $type = $_GET['type'] ?? null;
        $status = $_GET['status'] ?? null;
        $date = $_GET['date'] ?? null;
        $rooms = $this->roomRepo->getAll($type, $status);

        $data = [
            'title' => 'Quản lý phòng - LuxHome',
            'activePage' => 'rooms',
            'pageHeader' => 'Sơ đồ & Danh sách phòng',
            'rooms' => $rooms,
            'preselectedDate' => $date
        ];

        $this->render('rooms.index', $data);
    }

    public function details(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $room = $this->roomRepo->getById($id);
        
        if (!$room) {
            header('Location: index.php?controller=room');
            exit;
        }

        $bookingRepo = new \App\Repositories\SqlBookingRepository();
        $history = $bookingRepo->getAll($id); // Filter by room_id
        $inventory = $this->roomRepo->getRoomInventory($id);

        $data = [
            'title' => 'Chi tiết phòng ' . $room->name . ' - LuxHome',
            'activePage' => 'rooms',
            'pageHeader' => 'Thông tin chi tiết: Phòng ' . $room->name,
            'room' => $room,
            'history' => $history,
            'inventory' => $inventory
        ];

        $this->render('rooms.details', $data);
    }

    public function create(): void
    {
        $this->checkAccess(['admin']);
        $utilities = $this->utilityRepo->getAll();

        $data = [
            'title' => 'Thêm phòng mới - LuxHome',
            'activePage' => 'rooms',
            'pageHeader' => 'Thêm phòng mới vào hệ thống',
            'utilities' => $utilities
        ];

        $this->render('rooms.create', $data);
    }

    public function store(): void
    {
        $this->checkAccess(['admin']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $room = new \App\Models\Room(
                null,
                $_POST['name'],
                $_POST['type'],
                $_POST['price'],
                'Vacant',
                (int)($_POST['floor'] ?? 1),
                (int)($_POST['capacity'] ?? 2),
                (float)($_POST['area'] ?? 0),
                $_POST['description'] ?? '',
                $_POST['image_url'] ?? '',
                $_POST['utilities'] ?? []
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
        $this->checkAccess(['admin']);
        $id = (int)($_GET['id'] ?? 0);
        $room = $this->roomRepo->getById($id);
        $utilities = $this->utilityRepo->getAll();

        $data = [
            'title' => 'Chỉnh sửa phòng ' . $room?->name . ' - LuxHome',
            'activePage' => 'rooms',
            'pageHeader' => 'Chỉnh sửa thông tin phòng',
            'room' => $room,
            'utilities' => $utilities
        ];

        $this->render('rooms.edit', $data);
    }

    public function update(): void
    {
        $this->checkAccess(['admin']);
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
            $room->floor = (int)($_POST['floor'] ?? 1);
            $room->capacity = (int)($_POST['capacity'] ?? 2);
            $room->area = (float)($_POST['area'] ?? 0);
            $room->description = $_POST['description'] ?? '';
            $room->image_url = $_POST['image_url'] ?? '';
            $room->utilities = $_POST['utilities'] ?? [];

            $this->roomRepo->update($room);
        }

        header('Location: index.php?controller=room');
        exit;
    }

    public function delete(): void
    {
        $this->checkAccess(['admin']);
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->roomRepo->delete($id);
        }
        header('Location: index.php?controller=room');
        exit;
    }
}
