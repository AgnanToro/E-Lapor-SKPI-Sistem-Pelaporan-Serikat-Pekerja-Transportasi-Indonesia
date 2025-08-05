<?php
// Cek struktur tabel reports
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'elapor_spti';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Struktur tabel reports:\n";
    echo "=======================\n";
    
    $stmt = $pdo->query("DESCRIBE reports");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($columns as $column) {
        echo "Field: {$column['Field']}\n";
        echo "Type: {$column['Type']}\n";
        echo "Null: {$column['Null']}\n";
        echo "Key: {$column['Key']}\n";
        echo "Default: {$column['Default']}\n";
        echo "Extra: {$column['Extra']}\n";
        echo "------------------------\n";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
