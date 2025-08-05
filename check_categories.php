<?php
// Simple database connection using CI4 bootstrap
require_once 'vendor/autoload.php';

// Bootstrap CodeIgniter
$pathsPath = realpath(FCPATH . '../app/Config/Paths.php');
$paths = new \Config\Paths();
require realpath($paths->systemDirectory . '/bootstrap.php');

// Get database connection
$db = \Config\Database::connect();

echo "Memeriksa data kategori di database:\n";
echo "=====================================\n";

$query = $db->query("SELECT id, report_code, category, title, status FROM reports ORDER BY created_at DESC LIMIT 10");
$reports = $query->getResultArray();

foreach ($reports as $report) {
    $category = $report['category'];
    $categoryType = gettype($category);
    $categoryEmpty = empty($category) ? 'YES' : 'NO';
    $categoryNull = is_null($category) ? 'YES' : 'NO';
    
    echo "ID: {$report['id']}\n";
    echo "Code: {$report['report_code']}\n";
    echo "Category: '{$category}' (Type: {$categoryType}, Empty: {$categoryEmpty}, Null: {$categoryNull})\n";
    echo "Title: {$report['title']}\n";
    echo "Status: {$report['status']}\n";
    echo "------------------------\n";
}
?>
