<?php

namespace App\Controllers;

use App\Repositories\IBookingRepository;
use App\Repositories\SqlBookingRepository;
use App\Repositories\SqlRoomRepository;
use App\Repositories\SqlGuestRepository;
use App\Models\Booking;
use App\Models\Guest;
use App\Models\Expense;
use App\Repositories\SqlExpenseRepository;

class BookingController extends Controller
{
    private IBookingRepository $bookingRepo;
    private SqlRoomRepository $roomRepo;
    private SqlGuestRepository $guestRepo;
    private SqlExpenseRepository $expenseRepo;

    public function __construct()
    {
        $this->bookingRepo = new SqlBookingRepository();
        $this->roomRepo = new SqlRoomRepository();
        $this->guestRepo = new SqlGuestRepository();
        $this->expenseRepo = new SqlExpenseRepository();
    }

    public function index(): void
    {
        $bookings = $this->bookingRepo->getAll();

        $data = [
            'title' => 'Quản lý đặt phòng - LuxHome',
            'activePage' => 'bookings',
            'pageHeader' => 'Danh sách lưu trú',
            'bookings' => $bookings
        ];

        $this->render('bookings.index', $data);
    }

    public function create(): void
    {
        $roomId = (int)($_GET['room_id'] ?? 0);
        $room = $this->roomRepo->getById($roomId);
        $guests = $this->guestRepo->getAll();

        $data = [
            'title' => 'Thêm đặt phòng mới - LuxHome',
            'activePage' => 'bookings',
            'pageHeader' => 'Lập phiếu Check-in',
            'room' => $room,
            'guests' => $guests
        ];

        $this->render('bookings.create', $data);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=booking');
            exit;
        }

        $guestId = $_POST['guest_id'];
        $roomId = (int)$_POST['room_id'];
        $checkIn = $_POST['check_in'];
        $checkOut = $_POST['check_out'];
        $today = date('Y-m-d');

        // Validation
        if ($checkIn < $today) {
            die("<div style='font-family:sans-serif; text-align:center; margin-top:50px;'><h1>Lỗi: Ngày nhận phòng không hợp lệ</h1><p>Bạn không thể nhận khách vào một ngày trong quá khứ ($checkIn). Hôm nay là $today.</p><a href='javascript:history.back()'>Quay lại</a></div>");
        }

        if ($checkOut < $checkIn) {
            die("<div style='font-family:sans-serif; text-align:center; margin-top:50px;'><h1>Lỗi: Ngày trả phòng không hợp lệ</h1><p>Ngày trả phòng phải sau hoặc bằng ngày nhận phòng.</p><a href='javascript:history.back()'>Quay lại</a></div>");
        }

        // Handle New Guest
        if ($guestId === 'new') {
            $name = $_POST['new_guest_name'];
            $phone = $_POST['new_guest_phone'];
            $idCard = $_POST['new_guest_id_card'];
            $idImagePath = null;

            // Handle ID Image Upload
            if (isset($_FILES['new_guest_id_image']) && $_FILES['new_guest_id_image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'uploads/ids/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $filename = time() . '_' . basename($_FILES['new_guest_id_image']['name']);
                $targetPath = $uploadDir . $filename;
                if (move_uploaded_file($_FILES['new_guest_id_image']['tmp_name'], $targetPath)) {
                    $idImagePath = $targetPath;
                }
            }

            $newGuest = new Guest(null, $name, $phone, null, $idCard, $idImagePath);
            $guestId = $this->guestRepo->create($newGuest);
        }

        $guestId = (int)$guestId;
        
        // Calculate initial price (estimated)
        $room = $this->roomRepo->getById($roomId);
        $days = (strtotime($checkOut) - strtotime($checkIn)) / (60 * 60 * 24);
        if ($days < 1) $days = 1;
        
        $priceNum = (float)str_replace(['.', '₫', ','], '', $room->price);
        $totalPrice = $priceNum * $days;

        $booking = new Booking(0, $guestId, $roomId, $checkIn, $checkOut, $totalPrice, 'CheckedIn');
        $this->bookingRepo->create($booking);

        header('Location: index.php?controller=booking');
        exit;
    }

    public function checkout(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $booking = $this->bookingRepo->getById($id);
            if ($booking && $booking->status !== 'CheckedOut') {
                $this->bookingRepo->updateStatus($id, 'CheckedOut');
                
                // Auto record to Expense (Income)
                $expense = new Expense(
                    null,
                    date('Y-m-d'),
                    'Thanh toán phòng',
                    $booking->total_price,
                    "Thanh toán cho booking #$id - Khách: {$booking->guest_name}",
                    'Paid',
                    'Income'
                );
                $this->expenseRepo->create($expense);
            }
        }
        header('Location: index.php?controller=booking');
        exit;
    }
}
