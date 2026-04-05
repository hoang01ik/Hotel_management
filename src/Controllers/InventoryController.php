<?php

namespace App\Controllers;

use App\Repositories\IInventoryRepository;
use App\Repositories\SqlInventoryRepository;
use App\Models\Inventory;

class InventoryController extends Controller
{
    private IInventoryRepository $inventoryRepo;

    public function __construct()
    {
        $this->inventoryRepo = new SqlInventoryRepository();
    }

    public function index(): void
    {
        $items = $this->inventoryRepo->getAll();

        $data = [
            'title' => 'Quản lý kho & Vật tư - LuxHome',
            'activePage' => 'inventory',
            'pageHeader' => 'Quản lý Kho & Tài sản',
            'items' => $items
        ];

        $this->render('inventory.index', $data);
    }

    public function create(): void
    {
        $data = [
            'title' => 'Thêm vật tư mới - LuxHome',
            'activePage' => 'inventory',
            'pageHeader' => 'Thêm vật tư mới vào kho'
        ];

        $this->render('inventory.create', $data);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $item = new Inventory(
                null,
                $_POST['name'],
                (int)$_POST['qty'],
                $_POST['unit'],
                $_POST['status']
            );
            $this->inventoryRepo->create($item);
        }
        header('Location: index.php?controller=inventory');
        exit;
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $item = $this->inventoryRepo->getById($id);

        $data = [
            'title' => 'Cập nhật vật tư - LuxHome',
            'activePage' => 'inventory',
            'pageHeader' => 'Chỉnh sửa thông tin vật tư',
            'item' => $item
        ];

        $this->render('inventory.edit', $data);
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $item = new Inventory(
                (int)$_POST['id'],
                $_POST['name'],
                (int)$_POST['qty'],
                $_POST['unit'],
                $_POST['status']
            );
            $this->inventoryRepo->update($item);
        }
        header('Location: index.php?controller=inventory');
        exit;
    }

    public function delete(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->inventoryRepo->delete($id);
        }
        header('Location: index.php?controller=inventory');
        exit;
    }
}
