<?php
// Test insert laporan manual
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'elapor_spti';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Testing manual insert...\n";
    echo "========================\n";
    
    // Test insert dengan kategori
    $data = [
        'report_code' => 'LP2025070999',
        'user_id' => 2, // user biasa
        'category' => 'harassment',
        'title' => 'Test Laporan Kategori',
        'description' => 'Test deskripsi untuk memastikan kategori tersimpan',
        'location' => 'Jakarta',
        'incident_date' => '2025-07-13',
        'status' => 'pending'
    ];
    
    $sql = "INSERT INTO reports (report_code, user_id, category, title, description, location, incident_date, status, created_at) 
            VALUES (:report_code, :user_id, :category, :title, :description, :location, :incident_date, :status, NOW())";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($data);
    
    echo "✓ Manual insert berhasil\n";
    
    // Cek hasil
    $lastId = $pdo->lastInsertId();
    $stmt = $pdo->prepare("SELECT id, report_code, category, title FROM reports WHERE id = ?");
    $stmt->execute([$lastId]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "Hasil insert:\n";
    echo "ID: {$result['id']}\n";
    echo "Code: {$result['report_code']}\n";
    echo "Category: '{$result['category']}'\n";
    echo "Title: {$result['title']}\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
