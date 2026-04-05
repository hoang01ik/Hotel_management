<?php
require_once __DIR__ . '/../src/Core/Database.php';
use App\Core\Database;

$db = Database::getConnection();

// Check if columns exist before adding them (MariaDB/MySQL 8+ supports IF NOT EXISTS for columns in some versions, but safer to check)
$columns_to_add = [
    'username' => "VARCHAR(50) UNIQUE DEFAULT NULL",
    'password' => "VARCHAR(255) DEFAULT NULL",
    'role' => "ENUM('admin', 'receptionist', 'maintenance') NOT NULL DEFAULT 'receptionist'"
];

foreach ($columns_to_add as $col => $definition) {
    try {
        $db->exec("ALTER TABLE staff ADD COLUMN $col $definition");
        echo "Added column: $col\n";
    } catch (PDOException $e) {
        // If it already exists, it might throw an error code 42S21
        if ($e->getCode() == '42S21') {
            echo "Column $col already exists.\n";
        } else {
            echo "Error adding $col: " . $e->getMessage() . "\n";
        }
    }
}

try {
    // Seed an admin user if none exists
    $stmt = $db->prepare("SELECT COUNT(*) FROM staff WHERE username = ?");
    $stmt->execute(['admin']);
    if ($stmt->fetchColumn() == 0) {
        $password = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO staff (name, position, phone, salary, join_date, username, password, role) 
                   VALUES (?, ?, ?, ?, CURDATE(), ?, ?, ?)");
        $stmt->execute(['Admin', 'Quản lý', '0123456789', '20,000,000 ₫', 'admin', $password, 'admin']);
        echo "Admin user created: admin / admin123\n";
    } else {
        echo "Admin user already exists.\n";
    }
} catch (Exception $e) {
    echo "Seeding failed: " . $e->getMessage() . "\n";
}
