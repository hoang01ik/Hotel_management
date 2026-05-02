<?php

namespace App\Controllers;

class DashboardController extends Controller
{
    public function index(): void
    {
        $roomRepo = new \App\Repositories\SqlRoomRepository();
        $bookingRepo = new \App\Repositories\SqlBookingRepository();
        $notiRepo = new \App\Repositories\SqlNotificationRepository();
        
        $userId = $_SESSION['user']['id'] ?? null;
        $rooms = $roomRepo->getAll();
        $bookings = $bookingRepo->getAll();
        $unreadNotis = $notiRepo->getAllForUser($userId);
        $unreadNotis = array_filter($unreadNotis, fn($n) => !$n->is_read);

        // Auto-checkout expired bookings
        $bookingRepo->autoCheckoutExpired();
        
        $occupiedCount = 0;
        foreach ($rooms as $r) {
            if ($r->status === 'Occupied') $occupiedCount++;
        }
        
        $totalRevenue = 0;
        foreach ($bookings as $b) {
            $totalRevenue += $b->total_price;
        }

        $inventoryRepo = new \App\Repositories\SqlInventoryRepository();
        $inventoryItems = $inventoryRepo->getAll();
        $lowStockItems = array_filter($inventoryItems, fn($item) => $item->qty <= 50);

        $data = [
            'title' => 'Tổng quan - LuxHome',
            'activePage' => 'dashboard',
            'pageHeader' => 'Dashboard Tổng quan',
            'stats' => [
                'totalRooms' => count($rooms),
                'occupiedRooms' => $occupiedCount,
                'availableRooms' => count($rooms) - $occupiedCount,
                'dailyRevenue' => number_format($totalRevenue) . " ₫",
                'lowStockCount' => count($lowStockItems)
            ],
            'recentBookings' => array_slice($bookings, 0, 5),
            'unreadNotis' => array_slice($unreadNotis, 0, 3),
            'lowStockItems' => array_slice($lowStockItems, 0, 3)
        ];

        $this->render('dashboard.index', $data);
    }
}
