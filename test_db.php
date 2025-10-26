<?php
require_once 'D:/项目开发/ocr/config/db.php';

try {
    $pdo = getPDO();
    echo "Database connection successful\n";
    
    // Test a simple query
    $stmt = $pdo->query('SELECT 1');
    $result = $stmt->fetch();
    echo "Query test: " . $result[0] . "\n";
    
    // Test schema creation
    ensureSchema();
    echo "Schema creation/verification successful\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>