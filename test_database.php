<?php

// Direct test tanpa framework
echo "=== DIRECT DATABASE TEST ===\n";

try {
    $pdo = new PDO("mysql:host=localhost;dbname=elapor_spti", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✓ Direct connection successful\n";
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    echo "✓ Users table exists with " . $result['count'] . " records\n";
    
} catch (Exception $e) {
    echo "❌ Direct connection failed: " . $e->getMessage() . "\n";
}

echo "\n=== CODEIGNITER DATABASE TEST ===\n";

// Test CodeIgniter database
require_once __DIR__ . '/vendor/autoload.php';

// Set environment
defined('SYSTEMPATH') || define('SYSTEMPATH', realpath(dirname(__FILE__)) . '/vendor/codeigniter4/framework/system/');
defined('APPPATH') || define('APPPATH', realpath(dirname(__FILE__)) . '/app/');
defined('FCPATH') || define('FCPATH', realpath(dirname(__FILE__)) . '/public/');
defined('WRITEPATH') || define('WRITEPATH', realpath(dirname(__FILE__)) . '/writable/');
defined('ROOTPATH') || define('ROOTPATH', realpath(dirname(__FILE__)) . '/');
defined('CI_DEBUG') || define('CI_DEBUG', true);

if (! defined('ENVIRONMENT')) {
    define('ENVIRONMENT', 'development');
}

try {
    // Initialize CodeIgniter services
    $config = new \Config\Services();
    $db = \Config\Database::connect();
    
    echo "✓ CodeIgniter database service initialized\n";
    echo "Database name: " . $db->getDatabase() . "\n";
    
    $result = $db->query("SELECT COUNT(*) as count FROM users")->getRow();
    echo "✓ CodeIgniter can access users table with " . $result->count . " records\n";
    
} catch (Exception $e) {
    echo "❌ CodeIgniter database failed: " . $e->getMessage() . "\n";
    echo "Error details: " . $e->getTraceAsString() . "\n";
}
?>
