<?php

namespace App\Controllers;

use App\Repositories\IBookingRepository;
use App\Repositories\SqlBookingRepository;

class BookingController extends Controller
{
    private IBookingRepository $bookingRepo;

    public function __construct()
    {
        $this->bookingRepo = new SqlBookingRepository();
    }

    public function index(): void
    {
        $bookings = $this->bookingRepo->getAll();

        $data = [
            'title' => 'Quản lý đặt phòng - LuxHome',
            'activePage' => 'bookings',
            'pageHeader' => 'Danh sách đặt phòng',
            'bookings' => $bookings
        ];

        $this->render('bookings.index', $data);
    }

    public function checkout(): void
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->bookingRepo->updateStatus((int)$id, 'CheckedOut');
        }
        header('Location: index.php?controller=booking');
        exit;
    }
}
