<?php

namespace App\Controllers;

use App\Repositories\SqlBookingRepository;
use App\Repositories\SqlRoomRepository;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->checkAccess(['admin']);
    }

    public function index(): void
    {
        $bookingRepo = new SqlBookingRepository();
        $roomRepo = new SqlRoomRepository();
        $expenseRepo = new \App\Repositories\SqlExpenseRepository();
        
        $bookings = $bookingRepo->getAll();
        $rooms = $roomRepo->getAll();
        $currentMonth = date('Y-m');
        $currentYear = date('Y');

        $dailyStats = $expenseRepo->getDailyStats($currentMonth);
        $weeklyStats = $expenseRepo->getWeeklyStats($currentMonth);
        $monthlyStats = $expenseRepo->getMonthlyStats($currentYear);
        $yearlyStats = $expenseRepo->getYearlyStats();
        
        // Prepare data for monthly chart
        $labels = [];
        $values = [];
        foreach ($monthlyStats as $ms) {
            if ($ms['month'] > 0) {
                $labels[] = "Tháng " . $ms['month'];
                $values[] = $ms['total'] / 1000000; // In Millions
            }
        }

        // Simple calculation
        $totalRevenue = 0;
        foreach ($bookings as $b) {
            $totalRevenue += $b->total_price;
        }
        
        $data = [
            'title' => 'Báo cáo doanh thu - LuxHome',
            'activePage' => 'reports',
            'pageHeader' => 'Thống kê & Báo cáo Tài chính',
            'totalBookings' => count($bookings),
            'totalRooms' => count($rooms),
            'totalRevenue' => number_format($totalRevenue) . " ₫",
            'labels' => $labels,
            'values' => $values,
            'dailyStats' => $dailyStats,
            'weeklyStats' => $weeklyStats,
            'yearlyStats' => $yearlyStats,
            'vatRate' => 8 // current 2026 rate
        ];

        $this->render('reports.index', $data);
    }
}
