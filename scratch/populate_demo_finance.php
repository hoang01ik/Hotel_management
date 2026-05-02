<?php
require_once 'src/Core/Database.php';
use App\Core\Database;

$db = Database::getConnection();

// Add demo staff
$staffData = [
    ['Nguyễn Văn A', 'Lễ tân', '0901234567', 8000000, 'staff_reception', '123456', 'staff'],
    ['Trần Thị B', 'Buồng phòng', '0907654321', 6500000, 'staff_housekeeping', '123456', 'staff'],
    ['Lê Văn C', 'Bảo vệ', '0901122334', 7000000, 'staff_security', '123456', 'staff'],
    ['Phạm Thị D', 'Kế toán', '0909988776', 12000000, 'staff_accounting', '123456', 'staff']
];

foreach ($staffData as $s) {
    $stmt = $db->prepare("SELECT id FROM staff WHERE username = ?");
    $stmt->execute([$s[4]]);
    if (!$stmt->fetch()) {
        $stmt = $db->prepare("INSERT INTO staff (name, position, phone, salary, username, password, role) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $s[0], $s[1], $s[2], $s[3], $s[4], password_hash($s[5], PASSWORD_DEFAULT), $s[6]
        ]);
    }
}

// Add demo expenses for current month
$month = date('Y-m');
$expensesData = [
    [date('Y-m-05'), 'Tiền điện', 4500000, 'Hóa đơn tiền điện tháng ' . date('m'), 'Paid', 'Expense'],
    [date('Y-m-06'), 'Tiền nước', 1200000, 'Hóa đơn tiền nước tháng ' . date('m'), 'Paid', 'Expense'],
    [date('Y-m-10'), 'Vật tư & Hóa phẩm', 3000000, 'Mua ga trải giường và khăn tắm mới', 'Paid', 'Expense'],
    [date('Y-m-12'), 'Marketing', 5000000, 'Chạy quảng cáo Facebook Ads', 'Paid', 'Expense'],
    [date('Y-m-02'), 'Khác', 1500000, 'Thu từ dịch vụ giặt là khách hàng', 'Paid', 'Income']
];

foreach ($expensesData as $e) {
    $stmt = $db->prepare("SELECT id FROM expenses WHERE description = ? AND expense_date = ?");
    $stmt->execute([$e[3], $e[0]]);
    if (!$stmt->fetch()) {
        $stmt = $db->prepare("INSERT INTO expenses (expense_date, category, amount, description, status, type) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute($e);
    }
}

echo "Demo financial data populated successfully.\n";
