<?php

namespace App\Controllers;

use App\Repositories\IGuestRepository;
use App\Repositories\SqlGuestRepository;

class GuestController extends Controller
{
    private IGuestRepository $guestRepo;

    public function __construct()
    {
        // Defaulting to SQL repository for customer management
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
}
