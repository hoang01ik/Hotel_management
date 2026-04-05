<?php

namespace App\Controllers;

use App\Repositories\IUtilityRepository;
use App\Repositories\SqlUtilityRepository;
use App\Models\Utility;

class UtilityController extends Controller
{
    private IUtilityRepository $utilityRepo;

    public function __construct()
    {
        $this->utilityRepo = new SqlUtilityRepository();
    }

    public function index(): void
    {
        $utilities = $this->utilityRepo->getAll();

        $data = [
            'title' => 'Quản lý tiện ích - LuxHome',
            'activePage' => 'utilities',
            'pageHeader' => 'Danh mục tiện ích phòng',
            'utilities' => $utilities
        ];

        $this->render('utilities.index', $data);
    }

    public function create(): void
    {
        $this->checkAccess(['admin']);
        $data = [
            'title' => 'Thêm tiện ích mới - LuxHome',
            'activePage' => 'utilities',
            'pageHeader' => 'Thêm tiện ích mới'
        ];

        $this->render('utilities.create', $data);
    }

    public function store(): void
    {
        $this->checkAccess(['admin']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $utility = new Utility(
                null,
                $_POST['name'],
                $_POST['icon']
            );
            $this->utilityRepo->create($utility);
        }
        header('Location: /index.php?controller=utility');
        exit;
    }

    public function edit(): void
    {
        $this->checkAccess(['admin']);
        $id = (int)($_GET['id'] ?? 0);
        $utility = $this->utilityRepo->getById($id);

        $data = [
            'title' => 'Sửa tiện ích - LuxHome',
            'activePage' => 'utilities',
            'pageHeader' => 'Chỉnh sửa tiện ích',
            'utility' => $utility
        ];

        $this->render('utilities.edit', $data);
    }

    public function update(): void
    {
        $this->checkAccess(['admin']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $utility = new Utility(
                (int)$_POST['id'],
                $_POST['name'],
                $_POST['icon']
            );
            $this->utilityRepo->update($utility);
        }
        header('Location: /index.php?controller=utility');
        exit;
    }

    public function delete(): void
    {
        $this->checkAccess(['admin']);
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->utilityRepo->delete($id);
        }
        header('Location: /index.php?controller=utility');
        exit;
    }
}
