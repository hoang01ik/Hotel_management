<?php

namespace App\Controllers;

use App\Repositories\IStaffRepository;
use App\Repositories\SqlStaffRepository;
use App\Models\Staff;

class StaffController extends Controller
{
    private IStaffRepository $staffRepo;

    public function __construct()
    {
        $this->staffRepo = new SqlStaffRepository();
    }

    public function index(): void
    {
        $staffMembers = $this->staffRepo->getAll();

        $data = [
            'title' => 'Quản lý nhân viên - LuxHome',
            'activePage' => 'staff',
            'pageHeader' => 'Đội ngũ nhân sự',
            'staff' => $staffMembers
        ];

        $this->render('staff.index', $data);
    }

    public function create(): void
    {
        $data = [
            'title' => 'Thêm nhân viên mới - LuxHome',
            'activePage' => 'staff',
            'pageHeader' => 'Thêm nhân sự mới'
        ];

        $this->render('staff.create', $data);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $staff = new Staff(
                null,
                $_POST['name'],
                $_POST['position'],
                $_POST['phone'],
                $_POST['salary'],
                date('Y-m-d')
            );
            $this->staffRepo->create($staff);
        }
        header('Location: index.php?controller=staff');
        exit;
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $member = $this->staffRepo->getById($id);

        $data = [
            'title' => 'Cập nhật nhân viên - LuxHome',
            'activePage' => 'staff',
            'pageHeader' => 'Chỉnh sửa thông tin nhân viên',
            'member' => $member
        ];

        $this->render('staff.edit', $data);
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)$_POST['id'];
            $member = $this->staffRepo->getById($id);
            if ($member) {
                $member->name = $_POST['name'];
                $member->position = $_POST['position'];
                $member->phone = $_POST['phone'];
                $member->salary = $_POST['salary'];
                $this->staffRepo->update($member);
            }
        }
        header('Location: index.php?controller=staff');
        exit;
    }

    public function delete(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->staffRepo->delete($id);
        }
        header('Location: index.php?controller=staff');
        exit;
    }
}
