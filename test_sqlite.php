<?php
// 设置环境变量
$_ENV['DB_DRIVER'] = 'sqlite';
$_ENV['DB_SQLITE_PATH'] = 'D:\项目开发\ocr\db\ocr.sqlite';

echo "DB_DRIVER: " . $_ENV['DB_DRIVER'] . "\n";
echo "DB_SQLITE_PATH: " . $_ENV['DB_SQLITE_PATH'] . "\n";

require_once 'D:/项目开发/ocr/config/db.php';

try {
    echo "Attempting to connect to database...\n";
    $pdo = getPDO();
    echo "Database connection successful\n";
    
    // Test a simple query
    echo "Testing simple query...\n";
    $stmt = $pdo->query('SELECT 1');
    $result = $stmt->fetch();
    echo "Query test: " . $result[0] . "\n";
    
    // Test schema creation
    echo "Testing schema creation...\n";
    ensureSchema();
    echo "Schema creation/verification successful\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
?>