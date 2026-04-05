<?php

namespace App\Controllers;

class InventoryController extends Controller
{
    public function index(): void
    {
        $data = [
            'title' => 'Quản lý kho & Vật tư - LuxHome',
            'activePage' => 'inventory',
            'pageHeader' => 'Quản lý Kho & Tài sản',
            'items' => [
                ['name' => 'Khăn tắm cao cấp', 'qty' => 120, 'unit' => 'Cái', 'status' => 'Ổn định'],
                ['name' => 'Dầu gội 30ml', 'qty' => 450, 'unit' => 'Chai', 'status' => 'Ổn định'],
                ['name' => 'Bàn chải cá nhân', 'qty' => 30, 'unit' => 'Cái', 'status' => 'Sắp hết'],
                ['name' => 'Dép đi trong phòng', 'qty' => 80, 'unit' => 'Đôi', 'status' => 'Ổn định']
            ]
        ];

        $this->render('inventory.index', $data);
    }
}
