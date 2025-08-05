<?php

namespace App\Controllers;

class DebugController extends BaseController
{
    public function testDatabase()
    {
        try {
            // Test koneksi database
            $db = \Config\Database::connect();
            echo "<h2>Database Debug Information</h2>";
            echo "Connected to database: " . $db->getDatabase() . "<br><br>";
            
            // Test query
            $result = $db->query("SELECT COUNT(*) as count FROM users")->getRow();
            echo "Users count: " . $result->count . "<br><br>";
            
            // Show users dengan password info
            $users = $db->query("SELECT id, username, email, role, password, updated_at FROM users")->getResult();
            echo "<h3>Users with Password Info:</h3>";
            echo "<table border='1' style='border-collapse: collapse;'>";
            echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Password Hash</th><th>Updated</th></tr>";
            
            foreach ($users as $user) {
                echo "<tr>";
                echo "<td>" . $user->id . "</td>";
                echo "<td>" . $user->username . "</td>";
                echo "<td>" . $user->email . "</td>";
                echo "<td>" . $user->role . "</td>";
                echo "<td style='font-size: 10px; max-width: 200px; word-break: break-all;'>" . substr($user->password, 0, 40) . "...</td>";
                echo "<td>" . $user->updated_at . "</td>";
                echo "</tr>";
            }
            echo "</table><br>";
            
            // Test password verification untuk admin
            echo "<h3>Password Test for admin@elapor.com:</h3>";
            $adminUser = $db->query("SELECT * FROM users WHERE email = 'admin@elapor.com'")->getRow();
            if ($adminUser) {
                $test1 = password_verify('admin123', $adminUser->password);
                $test2 = password_verify('admin12345', $adminUser->password);
                $test3 = password_verify('newpassword123', $adminUser->password);
                
                echo "Password 'admin123': " . ($test1 ? '✅ VALID' : '❌ INVALID') . "<br>";
                echo "Password 'admin12345': " . ($test2 ? '✅ VALID' : '❌ INVALID') . "<br>";
                echo "Password 'newpassword123': " . ($test3 ? '✅ VALID' : '❌ INVALID') . "<br>";
                echo "Current hash: " . $adminUser->password . "<br><br>";
            }
            
        } catch (\Exception $e) {
            echo "<h2>Error!</h2>";
            echo "Error: " . $e->getMessage() . "<br><br>";
            echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "<br><br>";
            echo "Trace: <pre>" . $e->getTraceAsString() . "</pre>";
        }
    }
    
    public function testForm()
    {
        return view('test_form');
    }
    
    public function resetPassword()
    {
        try {
            $userModel = new \App\Models\UserModel();
            
            // Reset admin password
            $newPassword = password_hash('admin123', PASSWORD_DEFAULT);
            $updated = $userModel->where('email', 'admin@elapor.com')->set(['password' => $newPassword])->update();
            
            if ($updated) {
                echo "<p>✅ Password admin@elapor.com berhasil direset ke 'admin123'</p>";
            } else {
                echo "<p>❌ Gagal reset password</p>";
            }
            
            echo "<p><a href='" . base_url('debug-db') . "'>Cek Database</a> | <a href='" . base_url('auth/login') . "'>Login</a></p>";
            
        } catch (\Exception $e) {
            echo "<p>Error: " . $e->getMessage() . "</p>";
        }
    }
}
