<?php
echo "Setting up E-Lapor SPTI Database...\n";

// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'elapor_spti';

try {
    // Connect to MySQL without database first
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✓ Connected to MySQL server\n";
    
    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    echo "✓ Database '$database' created/verified\n";
    
    // Connect to the specific database
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✓ Connected to database '$database'\n";
    
    // Check if tables exist
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (empty($tables)) {
        echo "No tables found. Creating tables...\n";
        
        // Create users table
        $sql = "CREATE TABLE `users` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `username` varchar(50) NOT NULL,
            `email` varchar(100) NOT NULL,
            `password` varchar(255) NOT NULL,
            `role` enum('admin','user') NOT NULL DEFAULT 'user',
            `full_name` varchar(100) NOT NULL,
            `phone` varchar(20) DEFAULT NULL,
            `status` enum('active','inactive') NOT NULL DEFAULT 'active',
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            `last_login` timestamp NULL DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `username` (`username`),
            UNIQUE KEY `email` (`email`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
        
        $pdo->exec($sql);
        echo "✓ Users table created\n";
        
        // Create reports table
        $sql = "CREATE TABLE `reports` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `report_code` varchar(20) NOT NULL,
            `user_id` int(11) NOT NULL,
            `category` enum('pelanggaran_upah','phk_sepihak','tidak_ada_jaminan_kesehatan','tidak_ada_keselamatan_kerja','pelecehan_diskriminasi','kecelakaan_kerja') NOT NULL,
            `title` varchar(200) NOT NULL,
            `description` text NOT NULL,
            `location` varchar(200) NOT NULL,
            `incident_date` date NOT NULL,
            `status` enum('pending','processing','completed','rejected') NOT NULL DEFAULT 'pending',
            `admin_response` text DEFAULT NULL,
            `processed_by` int(11) DEFAULT NULL,
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `report_code` (`report_code`),
            KEY `user_id` (`user_id`),
            KEY `processed_by` (`processed_by`),
            CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
            CONSTRAINT `reports_ibfk_2` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
        
        $pdo->exec($sql);
        echo "✓ Reports table created\n";
        
        // Create report_files table
        $sql = "CREATE TABLE `report_files` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `report_id` int(11) NOT NULL,
            `file_name` varchar(255) NOT NULL,
            `file_path` varchar(500) NOT NULL,
            `file_size` int(11) NOT NULL,
            `file_type` varchar(100) NOT NULL,
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `report_id` (`report_id`),
            CONSTRAINT `report_files_ibfk_1` FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
        
        $pdo->exec($sql);
        echo "✓ Report files table created\n";
        
        // Insert sample data
        // Admin user
        $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role, full_name, phone) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['admin', 'admin@elapor.com', $admin_password, 'admin', 'Administrator', '081234567890']);
        echo "✓ Admin user created (admin@elapor.com / admin123)\n";
        
        // Regular user
        $user_password = password_hash('user123', PASSWORD_DEFAULT);
        $stmt->execute(['user', 'user@elapor.com', $user_password, 'user', 'John Doe', '081234567891']);
        echo "✓ Regular user created (user@elapor.com / user123)\n";
        
        // Sample reports
        $reports = [
            ['REP001', 2, 'pelanggaran_upah', 'Upah di bawah UMR', 'Perusahaan memberikan gaji di bawah standar UMR yang berlaku', 'Jakarta Utara', '2025-07-10'],
            ['REP002', 2, 'tidak_ada_jaminan_kesehatan', 'Tidak ada BPJS Kesehatan', 'Perusahaan tidak mendaftarkan karyawan ke BPJS Kesehatan', 'Jakarta Selatan', '2025-07-11'],
            ['REP003', 2, 'kecelakaan_kerja', 'Kecelakaan di tempat kerja', 'Terjadi kecelakaan kerja karena kurangnya safety equipment', 'Bandung', '2025-07-12']
        ];
        
        $stmt = $pdo->prepare("INSERT INTO reports (report_code, user_id, category, title, description, location, incident_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
        foreach ($reports as $report) {
            $stmt->execute($report);
        }
        echo "✓ Sample reports created\n";
        
    } else {
        echo "✓ Tables already exist: " . implode(', ', $tables) . "\n";
    }
    
    echo "\n🎉 Database setup completed successfully!\n";
    echo "You can now use the application with:\n";
    echo "- Admin: admin@elapor.com / admin123\n";
    echo "- User: user@elapor.com / user123\n";
    
} catch (PDOException $e) {
    echo "❌ Database error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
