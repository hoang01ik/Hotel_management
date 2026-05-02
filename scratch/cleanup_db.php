<?php

require_once __DIR__ . '/../src/bootstrap.php';

use App\Core\Database;

try {
    $db = Database::getConnection();
    
    // Disable foreign key checks to truncate all tables
    $db->exec("SET FOREIGN_KEY_CHECKS = 0");
    
    $tables = ['bookings', 'expenses', 'guests', 'inventory', 'messages', 'notifications', 'rooms', 'staff', 'utilities'];
    
    foreach ($tables as $table) {
        $db->exec("TRUNCATE TABLE $table");
        echo "Truncated table: $table\n";
    }
    
    // Create default admin
    $adminUser = 'admin';
    $adminPass = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $db->prepare("INSERT INTO staff (name, position, phone, salary, join_date, username, password, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute(['Administrator', 'General Manager', '0123456789', 50000000, date('Y-m-d'), $adminUser, $adminPass, 'admin']);
    
    echo "Default admin created: admin / admin123\n";
    
    // Add some rooms
    $roomTypes = ['Single', 'Double', 'Suite', 'Deluxe'];
    for ($i = 1; $i <= 12; $i++) {
        $type = $roomTypes[array_rand($roomTypes)];
        $price = match($type) {
            'Single' => 500000,
            'Double' => 800000,
            'Suite' => 2000000,
            'Deluxe' => 1200000,
        };
        $stmt = $db->prepare("INSERT INTO rooms (room_number, type, price, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([100 + $i, $type, $price, 'Vacant']);
    }
    echo "12 rooms created.\n";

    $db->exec("SET FOREIGN_KEY_CHECKS = 1");
    echo "Database cleaned and initialized successfully.\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
