<?php
require_once 'src/bootstrap.php';

$expenseRepo = new App\Repositories\SqlExpenseRepository();

// Add some manual income
$expenseRepo->create(new App\Models\Expense(
    null, 
    date('Y-m-d'), 
    'Dịch vụ thêm', 
    500000, 
    'Bán nước và đồ ăn', 
    'Paid', 
    'Income'
));

// Add some expenses
$expenseRepo->create(new App\Models\Expense(
    null, 
    date('Y-m-d'), 
    'Điện nước', 
    2000000, 
    'Tiền điện tháng này', 
    'Paid', 
    'Expense'
));

echo "Demo financial data created successfully.\n";
