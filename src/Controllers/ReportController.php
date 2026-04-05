<?php

namespace App\Controllers;

use App\Repositories\SqlBookingRepository;
use App\Repositories\SqlRoomRepository;

class ReportController extends Controller
{
    public function index(): void
    {
        $bookingRepo = new SqlBookingRepository();
        $roomRepo = new SqlRoomRepository();
        
        $bookings = $bookingRepo->getAll();
        $rooms = $roomRepo->getAll();
        
        // Simple calculation
        $totalRevenue = 0;
        foreach ($bookings as $b) {
            $totalRevenue += $b->total_price;
        }
        
        $data = [
            'title' => 'Báo cáo doanh thu - LuxHome',
            'activePage' => 'reports',
            'pageHeader' => 'Thống kê & Báo cáo',
            'totalBookings' => count($bookings),
            'totalRooms' => count($rooms),
            'totalRevenue' => number_format($totalRevenue) . " ₫"
        ];

        $this->render('reports.index', $data);
    }
}
