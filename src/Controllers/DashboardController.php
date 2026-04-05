<?php

namespace App\Controllers;

class DashboardController extends Controller
{
    public function index(): void
    {
        $roomRepo = new \App\Repositories\SqlRoomRepository();
        $bookingRepo = new \App\Repositories\SqlBookingRepository();
        
        $rooms = $roomRepo->getAll();
        $bookings = $bookingRepo->getAll();
        
        $occupiedCount = 0;
        foreach ($rooms as $r) {
            if ($r->status === 'Occupied') $occupiedCount++;
        }
        
        $totalRevenue = 0;
        foreach ($bookings as $b) {
            $totalRevenue += $b->total_price;
        }

        $data = [
            'title' => 'Tổng quan - LuxHome',
            'activePage' => 'dashboard',
            'pageHeader' => 'Dashboard Tổng quan',
            'stats' => [
                'totalRooms' => count($rooms),
                'occupiedRooms' => $occupiedCount,
                'availableRooms' => count($rooms) - $occupiedCount,
                'dailyRevenue' => number_format($totalRevenue) . " ₫"
            ],
            'recentBookings' => array_slice($bookings, 0, 5) // Last 5
        ];

        $this->render('dashboard.index', $data);
    }
}
