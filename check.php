<?php
require_once 'dbconnect.php';

try {
    // Get all tables
    $stmt = $conn->query("
        SELECT table_name 
        FROM information_schema.tables 
        WHERE table_schema = 'public'
        ORDER BY table_name
    ");
    
    $tables = $stmt->fetchAll();
    $table_count = count($tables);
    
    echo "<h3>Database Tables Report</h3>";
    echo "Total tables created: <strong>{$table_count}</strong><br><br>";
    
    if ($table_count > 0) {
        echo "Table names:<br>";
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>" . $table['table_name'] . "</li>";
        }
        echo "</ul>";
    } else {
        echo "No tables found in the database. ❌";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>