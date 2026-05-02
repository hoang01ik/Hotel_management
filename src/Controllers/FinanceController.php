<?php
 
namespace App\Controllers;

use App\Repositories\SqlBookingRepository;
use App\Repositories\SqlExpenseRepository;
use App\Repositories\SqlPayrollRepository;
use App\Models\Expense;

class FinanceController extends Controller
{
    private SqlBookingRepository $bookingRepo;
    private SqlExpenseRepository $expenseRepo;
    private SqlPayrollRepository $payrollRepo;

    public function __construct()
    {
        $this->checkAccess(['admin']);
        $this->bookingRepo = new SqlBookingRepository();
        $this->expenseRepo = new SqlExpenseRepository();
        $this->payrollRepo = new SqlPayrollRepository();
    }

    public function index(): void
    {
        $currentMonth = date('Y-m');
        $currentYear = date('Y');

        $bookingRevenue = $this->bookingRepo->getTotalRevenueStats($currentMonth);
        $expenses = $this->expenseRepo->getAll(null, null, $currentMonth);
        
        $totalExpense = 0;
        $manualIncome = 0;
        
        foreach ($expenses as $e) {
            if ($e->type === 'Income') {
                $manualIncome += $e->amount;
            } else {
                $totalExpense += $e->amount;
            }
        }

        $totalIncome = $bookingRevenue + $manualIncome;
        $balance = $totalIncome - $totalExpense;

        $categoryStats = $this->expenseRepo->getCategoryStats($currentMonth);
        
        // Calculate pending payroll
        $this->payrollRepo->generateForMonth($currentMonth);
        $payrolls = $this->payrollRepo->getByMonth($currentMonth);
        $pendingPayroll = 0;
        foreach ($payrolls as $p) {
            if ($p->status === 'Pending') {
                $pendingPayroll += $p->amount;
            }
        }
        
        $data = [
            'title' => 'Báo cáo tài chính - LuxHome',
            'activePage' => 'finance',
            'pageHeader' => 'Tổng quan tài chính',
            'revenue' => $bookingRevenue,
            'manualIncome' => $manualIncome,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'balance' => $balance,
            'pendingPayroll' => $pendingPayroll,
            'currentMonth' => date('m/Y'),
            'expenses' => $expenses,
            'categoryStats' => $categoryStats
        ];

        $this->render('finance.index', $data);
    }

    public function payroll(): void
    {
        $currentMonth = date('Y-m');
        $this->payrollRepo->generateForMonth($currentMonth);
        $payrolls = $this->payrollRepo->getByMonth($currentMonth);

        $this->render('finance.payroll', [
            'title' => 'Quản lý lương - LuxHome',
            'activePage' => 'finance',
            'currentMonth' => date('m/Y'),
            'payrolls' => $payrolls
        ]);
    }

    public function paySalary(): void
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $this->redirect('/Finance/payroll');
        }

        $payroll = $this->payrollRepo->getById((int)$id);
        if ($payroll && $payroll->status === 'Pending') {
            if ($this->payrollRepo->markAsPaid($payroll->id)) {
                // Record in Expenses
                $netAmount = $payroll->getNetAmount();
                $reasonDetails = "";
                if ($payroll->bonus > 0) {
                    $bonusClean = str_replace(["\r\n", "\r", "\n"], "; ", trim($payroll->bonus_reason));
                    $reasonDetails .= "Thưởng: {$payroll->bonus} ({$bonusClean}). ";
                }
                if ($payroll->penalty > 0) {
                    $penaltyClean = str_replace(["\r\n", "\r", "\n"], "; ", trim($payroll->penalty_reason));
                    $reasonDetails .= "Phạt: {$payroll->penalty} ({$penaltyClean}). ";
                }

                $expense = new Expense(
                    null,
                    date('Y-m-d'),
                    "Trả lương nhân viên: {$payroll->staff_name} ({$payroll->month}). " . trim($reasonDetails),
                    $netAmount,
                    'Salary',
                    'Expense'
                );
                $this->expenseRepo->create($expense);
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Đã thanh toán lương thành công!'];
            }
        }
        $this->redirect('/Finance/payroll');
    }

    public function updatePayroll(): void
    {
        $id = $_POST['id'] ?? null;
        $bonus = $_POST['bonus'] ?? 0;
        $penalty = $_POST['penalty'] ?? 0;
        $bonus_reason = $_POST['bonus_reason'] ?? '';
        $penalty_reason = $_POST['penalty_reason'] ?? '';

        if ($id) {
            $payroll = $this->payrollRepo->getById((int)$id);
            if ($payroll && $payroll->status === 'Pending') {
                $payroll->bonus = (float)$bonus;
                $payroll->penalty = (float)$penalty;
                $payroll->bonus_reason = $bonus_reason;
                $payroll->penalty_reason = $penalty_reason;
                $this->payrollRepo->update($payroll);
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Đã cập nhật thưởng/phạt và lý do!'];
            }
        }
        $this->redirect('/Finance/payroll');
    }

    public function export(): void
    {
        $currentMonth = date('Y-m');
        $expenses = $this->expenseRepo->getAll(null, null, $currentMonth);
        $bookingRevenue = $this->bookingRepo->getTotalRevenueStats($currentMonth);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=finance_report_' . date('Y-m') . '.csv');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM

        fputcsv($output, ['BÁO CÁO TÀI CHÍNH THÁNG ' . date('m/Y')]);
        fputcsv($output, []);
        fputcsv($output, ['Loại', 'Doanh thu phòng', number_format($bookingRevenue, 0, '', '') . ' VNĐ']);
        fputcsv($output, []);
        fputcsv($output, ['CHI TIẾT GIAO DỊCH THU/CHI']);
        fputcsv($output, ['Ngày', 'Nội dung', 'Phân loại', 'Loại', 'Số tiền (VNĐ)']);

        foreach ($expenses as $e) {
            fputcsv($output, [
                date('d/m/Y', strtotime($e->date)),
                $e->description,
                $e->category,
                $e->type === 'Income' ? 'Thu' : 'Chi',
                number_format($e->amount, 0, '', '')
            ]);
        }

        fclose($output);
        exit;
    }
}
