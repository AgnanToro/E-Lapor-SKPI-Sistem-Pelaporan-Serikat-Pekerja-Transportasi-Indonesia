<?php
echo "Adding processed_at column to reports table...\n";

try {
    $pdo = new PDO('mysql:host=localhost;dbname=elapor_spti', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Add processed_at column
    $pdo->exec('ALTER TABLE reports ADD COLUMN processed_at TIMESTAMP NULL DEFAULT NULL AFTER admin_response');
    echo "✓ Column processed_at added successfully\n";
    
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "✓ Column processed_at already exists\n";
    } else {
        echo "❌ Error: " . $e->getMessage() . "\n";
    }
}
?>
