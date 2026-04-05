<?php

namespace App\Controllers;

use App\Repositories\SqlBookingRepository;

class CalendarController extends Controller
{
    private SqlBookingRepository $bookingRepo;

    public function __construct()
    {
        $this->bookingRepo = new SqlBookingRepository();
    }

    public function index(): void
    {
        $bookings = $this->bookingRepo->getAll();
        
        $events = [];
        foreach ($bookings as $b) {
            $events[] = [
                'title' => '#' . $b->id . ' - Room ' . $b->room_name . ' (' . $b->guest_name . ')',
                'start' => $b->check_in,
                'end' => date('Y-m-d', strtotime($b->check_out . ' +1 day')), // FullCalendar end is exclusive
                'color' => $b->status === 'CheckedIn' ? 'var(--primary)' : 'var(--success)',
                'url' => 'index.php?controller=booking&id=' . $b->id
            ];
        }

        $data = [
            'title' => 'Lịch đặt phòng - LuxHome',
            'activePage' => 'calendar',
            'pageHeader' => 'Lịch công tác & Đặt phòng',
            'eventsJson' => json_encode($events)
        ];

        $this->render('calendar.index', $data);
    }
}
