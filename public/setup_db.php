<?php

require_once __DIR__ . '/../src/Core/Database.php';

use App\Core\Database;

try {
    $db = Database::getConnection();
    $sql = file_get_contents(__DIR__ . '/../database_setup.sql');
    
    // Execute the SQL
    $db->exec($sql);
    
    echo "<h1>Database Setup Successful!</h1>";
    echo "<p>All tables and sample data have been initialized.</p>";
    echo "<a href='index.php'>Go to Dashboard</a>";
} catch (Exception $e) {
    echo "<h1>Setup Failed</h1>";
    echo "<pre>" . $e->getMessage() . "</pre>";
}
