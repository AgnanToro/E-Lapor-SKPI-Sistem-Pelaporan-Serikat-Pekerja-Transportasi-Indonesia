<?php

// Script simple untuk test ubah password
include_once 'vendor/autoload.php';

// Load CodeIgniter
$app = \Config\Services::codeigniter();
$app->initialize();

try {
    // Connect to database
    $db = \Config\Database::connect();
    
    echo "<h2>Test Password Change</h2>";
    
    // Ambil data admin saat ini
    $admin = $db->query("SELECT * FROM users WHERE email = 'admin@elapor.com'")->getRow();
    
    if ($admin) {
        echo "<h3>Current Admin Data:</h3>";
        echo "ID: " . $admin->id . "<br>";
        echo "Email: " . $admin->email . "<br>";
        echo "Current Password Hash: " . substr($admin->password, 0, 50) . "...<br>";
        echo "Updated: " . $admin->updated_at . "<br><br>";
        
        // Test password lama
        $testOld = password_verify('admin123', $admin->password);
        echo "Password 'admin123' valid: " . ($testOld ? 'YES' : 'NO') . "<br>";
        
        // Buat password baru
        $newPassword = 'newpass123';
        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        
        // Update password
        $result = $db->query("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?", [$newHash, $admin->id]);
        
        if ($result) {
            echo "<br>✅ Password berhasil diubah!<br>";
            
            // Verifikasi
            $updatedAdmin = $db->query("SELECT * FROM users WHERE id = ?", [$admin->id])->getRow();
            $testNew = password_verify($newPassword, $updatedAdmin->password);
            
            echo "New Password Hash: " . substr($updatedAdmin->password, 0, 50) . "...<br>";
            echo "Password '$newPassword' valid: " . ($testNew ? 'YES' : 'NO') . "<br>";
            echo "Updated: " . $updatedAdmin->updated_at . "<br>";
            
        } else {
            echo "<br>❌ Gagal mengubah password<br>";
        }
        
    } else {
        echo "❌ Admin user tidak ditemukan!<br>";
    }
    
    echo "<br><a href='/auth/login'>Test Login</a> | <a href='/debug-db'>Check Database</a>";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
