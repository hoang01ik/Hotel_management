<?php
require_once __DIR__ . '/../src/bootstrap.php';

use App\Core\Database;

try {
    $db = Database::getConnection();
    
    $sql = "CREATE TABLE IF NOT EXISTS payrolls (
        id INT AUTO_INCREMENT PRIMARY KEY,
        staff_id INT NOT NULL,
        month VARCHAR(7) NOT NULL,
        amount DECIMAL(15, 2) NOT NULL,
        status ENUM('Pending', 'Paid') DEFAULT 'Pending',
        paid_at DATETIME NULL,
        FOREIGN KEY (staff_id) REFERENCES staff(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    
    $db->exec($sql);
    echo "Table 'payrolls' created successfully.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
