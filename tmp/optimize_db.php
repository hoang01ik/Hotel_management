<?php
require_once __DIR__ . '/../src/Core/Database.php';

use App\Core\Database;

try {
    $db = Database::getConnection();
    
    echo "Starting migration...\n";

    // 1. Update rooms table
    echo "Optimizing rooms table...\n";
    $db->exec("ALTER TABLE rooms MODIFY price DECIMAL(15,2) NOT NULL");

    // 2. Update staff table
    echo "Optimizing staff table...\n";
    $db->exec("ALTER TABLE staff MODIFY salary DECIMAL(15,2) NOT NULL");

    echo "Migration completed successfully!\n";

} catch (PDOException $e) {
    die("Migration failed: " . $e->getMessage() . "\n");
}
