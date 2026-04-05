<?php

namespace App\Controllers;

use App\Repositories\IExpenseRepository;
use App\Repositories\SqlExpenseRepository;
use App\Models\Expense;

class ExpenseController extends Controller
{
    private IExpenseRepository $expenseRepo;

    public function __construct()
    {
        $this->checkAccess(['admin']);
        $this->expenseRepo = new SqlExpenseRepository();
    }

    public function index(): void
    {
        $type = $_GET['type'] ?? null;
        $category = $_GET['category'] ?? null;
        $month = $_GET['month'] ?? null;

        $expenses = $this->expenseRepo->getAll($type, $category, $month);
        $stats = $this->expenseRepo->getStats();

        $data = [
            'title' => 'Quản lý chi tiêu - LuxHome',
            'activePage' => 'expenses',
            'pageHeader' => 'Quản lý các khoản chi phí',
            'expenses' => $expenses,
            'stats' => $stats
        ];

        $this->render('expenses.index', $data);
    }

    public function create(): void
    {
        $data = [
            'title' => 'Thêm khoản chi mới - LuxHome',
            'activePage' => 'expenses',
            'pageHeader' => 'Lập phiếu chi mới'
        ];

        $this->render('expenses.create', $data);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $expense = new Expense(
                null,
                $_POST['expense_date'],
                $_POST['category'],
                (float)$_POST['amount'],
                $_POST['description'],
                $_POST['status'],
                $_POST['type'] ?? 'Expense'
            );
            $this->expenseRepo->create($expense);
        }
        header('Location: /index.php?controller=expense');
        exit;
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $expense = $this->expenseRepo->getById($id);

        $data = [
            'title' => 'Sửa khoản chi - LuxHome',
            'activePage' => 'expenses',
            'pageHeader' => 'Chỉnh sửa khoản chi',
            'expense' => $expense
        ];

        $this->render('expenses.edit', $data);
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $expense = new Expense(
                (int)$_POST['id'],
                $_POST['expense_date'],
                $_POST['category'],
                (float)$_POST['amount'],
                $_POST['description'],
                $_POST['status'],
                $_POST['type'] ?? 'Expense'
            );
            $this->expenseRepo->update($expense);
        }
        header('Location: /index.php?controller=expense');
        exit;
    }

    public function delete(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->expenseRepo->delete($id);
        }
        header('Location: /index.php?controller=expense');
        exit;
    }

    public function stats(): void
    {
        $currentMonth = date('Y-m');
        $currentYear = date('Y');
        
        $dailyStats = $this->expenseRepo->getDailyStats($currentMonth);
        $monthlyStats = $this->expenseRepo->getMonthlyStats($currentYear);

        $data = [
            'title' => 'Thống kê chi tiêu - LuxHome',
            'activePage' => 'expenses',
            'pageHeader' => 'Phân tích chi tiêu',
            'dailyStats' => $dailyStats,
            'monthlyStats' => $monthlyStats,
            'currentMonth' => $currentMonth,
            'currentYear' => $currentYear
        ];

        $this->render('expenses.stats', $data);
    }

    public function export(): void
    {
        $expenses = $this->expenseRepo->getAll();
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=expenses_' . date('Y-m-d') . '.csv');
        
        $output = fopen('php://output', 'w');
        fputs($output, $bom = (chr(0xEF) . chr(0xBB) . chr(0xBF)));
        
        fputcsv($output, ['ID', 'Ngày chi', 'Phân loại', 'Số tiền', 'Mô tả', 'Trạng thái', 'Loại']);
        
        foreach ($expenses as $e) {
            fputcsv($output, [
                $e->id,
                $e->date,
                $e->category,
                $e->amount,
                $e->description,
                $e->status,
                $e->type
            ]);
        }
        
        fclose($output);
        exit();
    }
}
