<?php

namespace App\Controllers;

use App\Repositories\IStaffRepository;
use App\Repositories\SqlStaffRepository;
use App\Repositories\SqlExpenseRepository;
use App\Models\Staff;
use App\Models\Expense;

class StaffController extends Controller
{
    private IStaffRepository $staffRepo;

    public function __construct()
    {
        $this->checkAccess(['admin']);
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
            $hashedPassword = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;
            $staff = new Staff(
                null,
                $_POST['name'],
                $_POST['position'],
                $_POST['phone'],
                $_POST['salary'],
                date('Y-m-d'),
                $_POST['username'] ?? null,
                $hashedPassword,
                $_POST['role'] ?? 'receptionist'
            );
            $this->staffRepo->create($staff);
        }
        header('Location: index.php?controller=staff');
        exit;
    }

    public function edit($id = null): void
    {
        $id = (int)($id ?? $_GET['id'] ?? 0);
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
                $member->username = $_POST['username'] ?? $member->username;
                $member->role = $_POST['role'] ?? $member->role;
                
                if (!empty($_POST['password'])) {
                    $member->password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                }
                
                $this->staffRepo->update($member);
            }
        }
        header('Location: /Staff');
        exit;
    }

    public function delete($id = null): void
    {
        $id = (int)($id ?? $_GET['id'] ?? 0);
        if ($id > 0) {
            $this->staffRepo->delete($id);
        }
        header('Location: /Staff');
        exit;
    }

    public function pay($id = null): void
    {
        $id = (int)($id ?? $_GET['id'] ?? 0);
        $member = $this->staffRepo->getById($id);

        if (!$member) {
            header('Location: index.php?controller=staff');
            exit;
        }

        $data = [
            'title' => 'Trả lương nhân viên - LuxHome',
            'activePage' => 'staff',
            'pageHeader' => 'Lập phiếu chi lương',
            'member' => $member,
            'currentMonth' => date('m/Y')
        ];

        $this->render('staff.pay', $data);
    }

    public function processPayment(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)$_POST['staff_id'];
            $member = $this->staffRepo->getById($id);
            
            if ($member) {
                $expenseRepo = new SqlExpenseRepository();
                $reason = $_POST['adjustment_reason'] ?? '';
                $description = "Trả lương cho {$member->name} - Tháng {$_POST['month']}";
                if (!empty($reason)) {
                    $description .= "\nChi tiết điều chỉnh:\n" . $reason;
                }
                
                $expense = new Expense(
                    null,
                    $_POST['payment_date'],
                    'Lương nhân viên',
                    (float)$_POST['amount'],
                    $description,
                    'Paid',
                    'Expense'
                );
                $expenseRepo->create($expense);
            }
        }
        header('Location: index.php?controller=staff');
        exit;
    }
}
