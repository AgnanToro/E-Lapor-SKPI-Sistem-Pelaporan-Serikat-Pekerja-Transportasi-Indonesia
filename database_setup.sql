-- Script untuk membuat database E-Lapor SPTI
-- Jalankan script ini di phpMyAdmin atau MySQL command line

CREATE DATABASE IF NOT EXISTS elapor_spti;
USE elapor_spti;

-- Tabel users
CREATE TABLE users (
    id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    last_login DATETIME NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    PRIMARY KEY (id)
);

-- Tabel reports
CREATE TABLE reports (
    id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    report_code VARCHAR(20) NOT NULL UNIQUE,
    user_id INT(11) UNSIGNED NOT NULL,
    category ENUM('wage', 'termination', 'health', 'safety', 'harassment', 'accident') NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    location VARCHAR(255) NOT NULL,
    incident_date DATE NOT NULL,
    status ENUM('pending', 'processing', 'completed', 'rejected') NOT NULL DEFAULT 'pending',
    admin_response TEXT NULL,
    processed_by INT(11) UNSIGNED NULL,
    processed_at DATETIME NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (processed_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
);

-- Tabel report_files
CREATE TABLE report_files (
    id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    report_id INT(11) UNSIGNED NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size INT(11) NOT NULL,
    file_type VARCHAR(50) NOT NULL,
    created_at DATETIME NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE ON UPDATE CASCADE
);

-- Insert data admin dan user demo
INSERT INTO users (username, email, password, role, full_name, phone, status, created_at, updated_at) VALUES
('admin', 'admin@spti.or.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Administrator SPTI', '08123456789', 'active', NOW(), NOW()),
('user_demo', 'user@spti.or.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'Ahmad Sutrisno', '08987654321', 'active', NOW(), NOW());

-- Password untuk kedua akun adalah: password

-- Insert beberapa data demo laporan
INSERT INTO reports (report_code, user_id, category, title, description, location, incident_date, status, created_at, updated_at) VALUES
('LP202501001', 2, 'wage', 'Keterlambatan Pembayaran Gaji', 'Gaji bulan Desember 2024 belum dibayarkan hingga tanggal 15 Januari 2025. Sudah menunggu lebih dari 2 minggu setelah jadwal pembayaran normal.', 'PT Transport Jaya, Jakarta Timur', '2025-01-01', 'pending', NOW(), NOW()),
('LP202501002', 2, 'safety', 'Kurangnya Peralatan Safety', 'Di area loading dock tidak tersedia helm pengaman dan sepatu safety untuk pekerja. Hal ini sangat membahayakan keselamatan pekerja.', 'Terminal Cargo Tanjung Priok', '2025-01-10', 'processing', NOW(), NOW()),
('LP202501003', 2, 'health', 'Tidak Ada BPJS Kesehatan', 'Sudah bekerja selama 6 bulan namun belum didaftarkan BPJS Kesehatan oleh perusahaan. Ketika sakit harus bayar sendiri.', 'PT Logistik Nusantara, Bekasi', '2025-01-05', 'completed', NOW(), NOW());

-- Update beberapa laporan yang sudah diproses
UPDATE reports SET 
    processed_by = 1, 
    processed_at = NOW(), 
    admin_response = 'Laporan telah kami terima dan sedang dalam proses investigasi. Tim akan menghubungi Anda dalam 2x24 jam.' 
WHERE id = 2;

UPDATE reports SET 
    processed_by = 1, 
    processed_at = NOW(), 
    admin_response = 'Laporan telah diselesaikan. Kami telah menghubungi pihak perusahaan dan mereka berkomitmen untuk mendaftarkan BPJS dalam 1 minggu.' 
WHERE id = 3;
