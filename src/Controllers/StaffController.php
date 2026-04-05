<?php

namespace App\Controllers;

use App\Repositories\IStaffRepository;
use App\Repositories\SqlStaffRepository;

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
}
