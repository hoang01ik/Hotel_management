<?php

namespace App\Controllers;

class DashboardController extends Controller
{
    public function index(): void
    {
        $data = [
            'title' => 'Tổng quan - LuxHome',
            'activePage' => 'dashboard',
            'pageHeader' => 'Dashboard Tổng quan',
            'stats' => [
                'totalRooms' => 120,
                'occupiedRooms' => 85,
                'availableRooms' => 35,
                'dailyRevenue' => '5,250,500 ₫'
            ],
            'recentBookings' => [
                ['guest' => 'Nguyễn Văn A', 'room' => '101', 'checkIn' => '2026-04-05', 'status' => 'Checked In'],
                ['guest' => 'Trần Thị B', 'room' => '205', 'checkIn' => '2026-04-05', 'status' => 'Confirmed'],
                ['guest' => 'Lê Văn C', 'room' => '312', 'checkIn' => '2026-04-04', 'status' => 'Stayover'],
            ]
        ];

        $this->render('dashboard.index', $data);
    }
}
