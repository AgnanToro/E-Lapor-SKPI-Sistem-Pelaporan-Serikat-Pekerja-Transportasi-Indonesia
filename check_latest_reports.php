<?php
// Script untuk cek laporan terbaru
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'elapor_spti';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Mengecek laporan terbaru...\n";
    echo "============================\n";
    
    // Cek 5 laporan terbaru
    $stmt = $pdo->query("SELECT id, report_code, category, title, status, created_at FROM reports ORDER BY created_at DESC LIMIT 5");
    $reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($reports as $report) {
        $category = $report['category'] ?? 'NULL';
        $categoryIsEmpty = empty($report['category']) ? 'YES' : 'NO';
        $categoryIsNull = is_null($report['category']) ? 'YES' : 'NO';
        
        echo "ID: {$report['id']}\n";
        echo "Code: {$report['report_code']}\n";
        echo "Category: '{$category}' (Empty: {$categoryIsEmpty}, Null: {$categoryIsNull})\n";
        echo "Title: {$report['title']}\n";
        echo "Status: {$report['status']}\n";
        echo "Created: {$report['created_at']}\n";
        echo "------------------------\n";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
