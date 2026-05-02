<?php

// Manual file includes (instead of autoloader.php)
require_once __DIR__ . '/Utils/Logger.php';
use App\Utils\Logger;

// Register Global Error/Exception Handlers
set_exception_handler([Logger::class, 'handleException']);
set_error_handler([Logger::class, 'handleError']);

// Core
require_once __DIR__ . '/Core/Database.php';

// Models
require_once __DIR__ . '/Models/Room.php';
require_once __DIR__ . '/Models/Guest.php';
require_once __DIR__ . '/Models/Booking.php';
require_once __DIR__ . '/Models/Staff.php';
require_once __DIR__ . '/Models/Inventory.php';
require_once __DIR__ . '/Models/Utility.php';
require_once __DIR__ . '/Models/Expense.php';
require_once __DIR__ . '/Models/Notification.php';
require_once __DIR__ . '/Models/Message.php';
require_once __DIR__ . '/Models/Payroll.php';


// Repositories (Interfaces)
require_once __DIR__ . '/Repositories/IRoomRepository.php';
require_once __DIR__ . '/Repositories/IGuestRepository.php';
require_once __DIR__ . '/Repositories/IBookingRepository.php';
require_once __DIR__ . '/Repositories/IStaffRepository.php';
require_once __DIR__ . '/Repositories/IInventoryRepository.php';
require_once __DIR__ . '/Repositories/IUtilityRepository.php';
require_once __DIR__ . '/Repositories/IExpenseRepository.php';
require_once __DIR__ . '/Repositories/INotificationRepository.php';

// SQL Repositories
require_once __DIR__ . '/Repositories/SqlRoomRepository.php';
require_once __DIR__ . '/Repositories/SqlGuestRepository.php';
require_once __DIR__ . '/Repositories/SqlBookingRepository.php';
require_once __DIR__ . '/Repositories/SqlStaffRepository.php';
require_once __DIR__ . '/Repositories/SqlInventoryRepository.php';
require_once __DIR__ . '/Repositories/SqlUtilityRepository.php';
require_once __DIR__ . '/Repositories/SqlExpenseRepository.php';
require_once __DIR__ . '/Repositories/SqlNotificationRepository.php';
require_once __DIR__ . '/Repositories/SqlMessageRepository.php';
require_once __DIR__ . '/Repositories/SqlPayrollRepository.php';


// Controllers (Base then concrete)
require_once __DIR__ . '/Controllers/Controller.php';
require_once __DIR__ . '/Controllers/AuthController.php';
require_once __DIR__ . '/Controllers/DashboardController.php';
require_once __DIR__ . '/Controllers/RoomController.php';
require_once __DIR__ . '/Controllers/GuestController.php';
require_once __DIR__ . '/Controllers/BookingController.php';
require_once __DIR__ . '/Controllers/StaffController.php';
require_once __DIR__ . '/Controllers/ReportController.php';
require_once __DIR__ . '/Controllers/InventoryController.php';
require_once __DIR__ . '/Controllers/UtilityController.php';
require_once __DIR__ . '/Controllers/ExpenseController.php';
require_once __DIR__ . '/Controllers/CalendarController.php';
require_once __DIR__ . '/Controllers/GuideController.php';
require_once __DIR__ . '/Controllers/NotificationController.php';
require_once __DIR__ . '/Controllers/ChatController.php';
require_once __DIR__ . '/Controllers/FinanceController.php';



// Optional: Add staff/report controllers if needed later.

// Auto-create default admin account if no admin exists
try {
    $db = \App\Core\Database::getConnection();
    $stmt = $db->query("SELECT COUNT(*) FROM staff WHERE role = 'admin'");
    $adminCount = $stmt->fetchColumn();

    if ($adminCount == 0) {
        $defaultPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $sql = "INSERT INTO staff (name, position, phone, salary, join_date, username, password, role) 
                VALUES ('Administrator', 'Quản lý', '0123456789', 0, CURDATE(), 'admin', ?, 'admin')";
        $stmt = $db->prepare($sql);
        $stmt->execute([$defaultPassword]);
    }
} catch (\Exception $e) {
    // Log error but don't stop the application
    \App\Utils\Logger::logError("Failed to initialize default admin: " . $e->getMessage());
}
