<?php

namespace App\Controllers;

use App\Repositories\IGuestRepository;
use App\Repositories\SqlGuestRepository;
use App\Models\Guest;

class GuestController extends Controller
{
    private IGuestRepository $guestRepo;

    public function __construct()
    {
        $this->guestRepo = new SqlGuestRepository();
    }

    public function index(): void
    {
        $guests = $this->guestRepo->getAll();

        $data = [
            'title' => 'Quản lý khách hàng - LuxHome',
            'activePage' => 'guests',
            'pageHeader' => 'Danh sách khách hàng',
            'guests' => $guests
        ];

        $this->render('guests.index', $data);
    }

    public function search(): void
    {
        $query = $_GET['q'] ?? '';
        $guests = $this->guestRepo->search($query);

        $data = [
            'title' => 'Tìm kiếm khách hàng - LuxHome',
            'activePage' => 'guests',
            'pageHeader' => "Kết quả tìm kiếm cho: '$query'",
            'guests' => $guests
        ];

        $this->render('guests.index', $data);
    }

    public function show(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $guest = $this->guestRepo->getById($id);

        $data = [
            'title' => 'Thông tin khách hàng: ' . $guest?->name . ' - LuxHome',
            'activePage' => 'guests',
            'pageHeader' => 'Hồ sơ lưu trú',
            'guest' => $guest
        ];

        $this->render('guests.show', $data);
    }

    public function create(): void
    {
        $data = [
            'title' => 'Thêm khách hàng mới - LuxHome',
            'activePage' => 'guests',
            'pageHeader' => 'Hồ sơ khách hàng mới'
        ];

        $this->render('guests.create', $data);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $guest = new Guest(
                null,
                $_POST['name'],
                $_POST['phone'],
                $_POST['email'],
                $_POST['id_card'],
                $_POST['address'],
                date('Y-m-d')
            );
            $this->guestRepo->create($guest);
        }
        header('Location: index.php?controller=guest');
        exit;
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $guest = $this->guestRepo->getById($id);

        $data = [
            'title' => 'Chỉnh sửa khách hàng - LuxHome',
            'activePage' => 'guests',
            'pageHeader' => 'Cập nhật thông tin khách hàng',
            'guest' => $guest
        ];

        $this->render('guests.edit', $data);
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)$_POST['id'];
            $guest = $this->guestRepo->getById($id);
            if ($guest) {
                $guest->name = $_POST['name'];
                $guest->phone = $_POST['phone'];
                $guest->email = $_POST['email'];
                $guest->id_card = $_POST['id_card'];
                $guest->address = $_POST['address'];
                $this->guestRepo->update($guest);
            }
        }
        header('Location: index.php?controller=guest');
        exit;
    }

    public function delete(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->guestRepo->delete($id);
        }
        header('Location: index.php?controller=guest');
        exit;
    }
}
