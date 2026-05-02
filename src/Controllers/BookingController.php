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
        $roomId = isset($_GET['room_id']) ? (int)$_GET['room_id'] : null;
        $status = $_GET['status'] ?? null;
        
        $bookings = $this->bookingRepo->getAll($roomId, null, $status);
        $rooms = $this->roomRepo->getAll();

        $data = [
            'title' => 'Quản lý đặt phòng - LuxHome',
            'activePage' => 'bookings',
            'pageHeader' => 'Danh sách lưu trú',
            'bookings' => $bookings,
            'rooms' => $rooms,
            'selectedRoomId' => $roomId,
            'selectedStatus' => $status
        ];

        $this->render('bookings.index', $data);
    }

    public function create(): void
    {
        $roomId = (int)($_GET['room_id'] ?? 0);
        $date = $_GET['date'] ?? date('Y-m-d');
        
        $room = $this->roomRepo->getById($roomId);
        
        if (!$room) {
            // If room is not specified, we can either redirect to room list 
            // but keep the date in session or redirect with the date as query param
            header('Location: index.php?controller=room&date=' . urlencode($date));
            exit;
        }

        $guests = $this->guestRepo->getAll();

        $data = [
            'title' => 'Thêm đặt phòng mới - LuxHome',
            'activePage' => 'bookings',
            'pageHeader' => 'Lập phiếu Check-in',
            'room' => $room,
            'guests' => $guests,
            'preselectedDate' => $date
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
        $room = $this->roomRepo->getById($roomId);
        
        $priceNum = (float)str_replace(['.', '₫', ','], '', $room->price);
        $days = (strtotime($checkOut) - strtotime($checkIn)) / 86400;
        if ($days < 1) $days = 1;
        
        $totalPrice = $priceNum * $days;

        $booking = new Booking(0, $guestId, $roomId, $checkIn, $checkOut, $totalPrice, 'CheckedIn');
        $bookingId = $this->bookingRepo->create($booking);

        // Update room status to Occupied
        $this->roomRepo->updateStatus($roomId, 'Occupied');

        // Daily Projected Revenue (Accrual)
        for ($i = 0; $i < $days; $i++) {
            $accrualDate = date('Y-m-d', strtotime($checkIn . " + $i days"));
            $revenueItem = new Expense(
                null,
                $accrualDate,
                'Phòng',
                $priceNum,
                "Doanh thu dự tính ngày " . ($i + 1) . " - Booking #$bookingId",
                'Paid',
                'Income',
                $bookingId
            );
            $this->expenseRepo->create($revenueItem);
        }

        header('Location: index.php?controller=booking');
        exit;
    }

    public function checkout(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            header('Location: index.php?controller=booking');
            exit;
        }

        $booking = $this->bookingRepo->getById($id);
        if (!$booking || $booking->status === 'CheckedOut') {
            header('Location: index.php?controller=booking');
            exit;
        }

        $today = date('Y-m-d');
        $checkIn = $booking->check_in;
        $plannedCheckOut = $booking->check_out;
        
        // Calculate original parameters
        $plannedDays = (strtotime($plannedCheckOut) - strtotime($checkIn)) / 86400;
        if ($plannedDays < 1) $plannedDays = 1;
        $dailyPrice = $booking->total_price / $plannedDays;

        // Actual staying duration
        $actualDays = (strtotime($today) - strtotime($checkIn)) / 86400;
        if ($actualDays < 1) $actualDays = 1;

        $refundAmount = 0;
        $newTotalPrice = $booking->total_price;

        if ($today < $plannedCheckOut) {
            // Early checkout logic: Refund 40% of remaining days
            $remainingDays = $plannedDays - $actualDays;
            if ($remainingDays > 0) {
                $refundAmount = ($remainingDays * $dailyPrice) * 0.40;
                $newTotalPrice = $booking->total_price - $refundAmount;

                // Adjust future revenue records to 60% (since we keep 60% and refund 40%)
                $expenses = $this->expenseRepo->getByBookingId($id);
                foreach ($expenses as $exp) {
                    if ($exp->date > $today && $exp->type === 'Income') {
                        $exp->amount = $dailyPrice * 0.60;
                        $exp->description .= " (Trả phòng sớm - Thu 60%)";
                        $this->expenseRepo->update($exp);
                    }
                }

                // Record the Refund as an Expense to balance the cash books
                $refundRecord = new Expense(
                    null,
                    $today,
                    'Hoàn trả khách',
                    $refundAmount,
                    "Hoàn tiền 40% trả phòng sớm ({$remainingDays} ngày) - Booking #$id",
                    'Paid',
                    'Expense',
                    $id
                );
                $this->expenseRepo->create($refundRecord);
            }
        }

        // Update Booking Status and Final Price
        $this->bookingRepo->updateStatus($id, 'CheckedOut');
        $this->bookingRepo->updatePrice($id, $newTotalPrice);
        
        // IMPORTANT: Reset room status to Vacant
        $this->roomRepo->updateStatus($booking->room_id, 'Vacant');
        
        header('Location: index.php?controller=booking');
        exit;
    }
}
