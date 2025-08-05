<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard User - E-Lapor SPTI' ?></title>
    <script src="https://cdn.tailwindcss.com/3.4.16"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#1e40af",
                        secondary: "#dc2626",
                    },
                    borderRadius: {
                        none: "0px",
                        sm: "4px",
                        DEFAULT: "8px",
                        md: "12px",
                        lg: "16px",
                        xl: "20px",
                        "2xl": "24px",
                        "3xl": "32px",
                        full: "9999px",
                        button: "8px",
                    },
                },
            },
        };
    </script>
</head>
<body class="bg-gray-50 min-h-screen">
    <header class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <h1 class="text-2xl font-['Pacifico'] text-primary">E-Lapor SPTI</h1>
                    </div>
                    <nav class="hidden md:ml-12 md:flex md:space-x-8">
                        <a href="<?= base_url('user/dashboard') ?>" class="<?= uri_string() == 'user/dashboard' ? 'text-primary' : 'text-gray-500 hover:text-primary' ?> px-3 py-2 text-sm font-medium">Dashboard</a>
                        <a href="<?= base_url('user/create-report') ?>" class="<?= uri_string() == 'user/create-report' ? 'text-primary' : 'text-gray-500 hover:text-primary' ?> px-3 py-2 text-sm font-medium">Buat Laporan</a>
                        <a href="<?= base_url('user/reports') ?>" class="<?= uri_string() == 'user/reports' ? 'text-primary' : 'text-gray-500 hover:text-primary' ?> px-3 py-2 text-sm font-medium">Riwayat</a>
                        <a href="<?= base_url('user/profile') ?>" class="<?= uri_string() == 'user/profile' ? 'text-primary' : 'text-gray-500 hover:text-primary' ?> px-3 py-2 text-sm font-medium">Profil</a>
                    </nav>
                </div>
                <div class="flex items-center space-x-4">
                    <button class="text-gray-500 hover:text-primary p-2">
                        <div class="w-6 h-6 flex items-center justify-center">
                            <i class="ri-notification-line"></i>
                        </div>
                    </button>
                    <div class="relative">
                        <button class="flex items-center space-x-3 text-sm focus:outline-none" onclick="toggleDropdown()">
                            <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center">
                                <span class="text-white text-sm font-medium"><?= strtoupper(substr(session()->get('full_name'), 0, 2)) ?></span>
                            </div>
                            <span class="text-sm font-medium text-gray-900"><?= session()->get('full_name') ?></span>
                            <i class="ri-arrow-down-s-line"></i>
                        </button>
                        <div id="dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10">
                            <a href="<?= base_url('user/profile') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="ri-user-line mr-2"></i>Profil
                            </a>
                            <a href="<?= base_url('auth/logout') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="ri-logout-box-line mr-2"></i>Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?= session()->getFlashdata('success') ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?= session()->getFlashdata('error') ?>
            </div>
        </div>
    <?php endif; ?>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Dashboard</h2>
            <p class="text-gray-600">Selamat datang di E-Lapor SPTI. Kelola laporan dan aspirasi Anda dengan mudah.</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="ri-time-line text-yellow-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Menunggu</p>
                        <p class="text-2xl font-bold text-gray-900"><?= $stats['pending'] ?? 0 ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="ri-settings-line text-blue-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Diproses</p>
                        <p class="text-2xl font-bold text-gray-900"><?= $stats['processing'] ?? 0 ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="ri-check-line text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Selesai</p>
                        <p class="text-2xl font-bold text-gray-900"><?= $stats['completed'] ?? 0 ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                        <i class="ri-close-line text-red-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Ditolak</p>
                        <p class="text-2xl font-bold text-gray-900"><?= $stats['rejected'] ?? 0 ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-sm border">
                    <div class="p-6 border-b">
                        <h3 class="text-lg font-semibold text-gray-900">Laporan Terbaru</h3>
                    </div>
                    <div class="p-6">
                        <?php if (!empty($recentReports)): ?>
                            <div class="space-y-4">
                                <?php foreach ($recentReports as $report): ?>
                                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                        <div class="flex items-center space-x-4">
                                            <div class="w-10 h-10 bg-<?= getStatusColor($report['status']) ?>-100 rounded-lg flex items-center justify-center">
                                                <i class="<?= getCategoryIcon($report['category']) ?> text-<?= getStatusColor($report['status']) ?>-600"></i>
                                            </div>
                                            <div>
                                                <h4 class="font-medium text-gray-900"><?= esc($report['title']) ?></h4>
                                                <p class="text-sm text-gray-600">
                                                    <?= $report['report_code'] ?> • <?= date('d M Y', strtotime($report['created_at'])) ?>
                                                </p>
                                            </div>
                                        </div>
                                        <span class="px-3 py-1 bg-<?= getStatusColor($report['status']) ?>-100 text-<?= getStatusColor($report['status']) ?>-800 text-xs font-medium rounded-full">
                                            <?= getStatusName($report['status']) ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-8">
                                <i class="ri-file-list-line text-4xl text-gray-400 mb-4"></i>
                                <p class="text-gray-500">Belum ada laporan</p>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mt-6">
                            <a href="<?= base_url('user/reports') ?>" class="w-full bg-primary text-white py-2 px-4 rounded-button font-medium hover:bg-blue-700 transition-colors whitespace-nowrap block text-center">
                                Lihat Semua Laporan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="space-y-6">
                <div class="bg-white rounded-lg shadow-sm border p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Buat Laporan Baru</h3>
                    <p class="text-gray-600 mb-6">Laporkan pelanggaran hak pekerja atau keluhan kondisi kerja Anda.</p>
                    <a href="<?= base_url('user/create-report') ?>" class="w-full bg-secondary text-white py-3 px-4 rounded-button font-medium hover:bg-red-700 transition-colors whitespace-nowrap flex items-center justify-center space-x-2">
                        <div class="w-5 h-5 flex items-center justify-center">
                            <i class="ri-add-line"></i>
                        </div>
                        <span>Buat Laporan</span>
                    </a>
                </div>

                <?php if (!empty($categoryStats)): ?>
                    <div class="bg-white rounded-lg shadow-sm border p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Kategori Laporan Saya</h3>
                        <div class="space-y-3">
                            <?php foreach ($categoryStats as $category): ?>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600"><?= getCategoryName($category['category']) ?></span>
                                    <span class="text-sm font-medium text-gray-900"><?= $category['count'] ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="bg-white rounded-lg shadow-sm border p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Kontak Darurat</h3>
                    <div class="space-y-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                                <i class="ri-phone-line text-green-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Hotline SPTI</p>
                                <p class="text-sm text-gray-600">0800-1234-5678</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                <i class="ri-mail-line text-blue-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Email Support</p>
                                <p class="text-sm text-gray-600">support@spti.or.id</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function toggleDropdown() {
            document.getElementById('dropdown').classList.toggle('hidden');
        }

        // Close dropdown when clicking outside
        window.addEventListener('click', function(e) {
            if (!e.target.closest('button')) {
                document.getElementById('dropdown').classList.add('hidden');
            }
        });
    </script>
</body>
</html>

<?php
function getStatusColor($status) {
    switch ($status) {
        case 'pending': return 'yellow';
        case 'processing': return 'blue';
        case 'completed': return 'green';
        case 'rejected': return 'red';
        default: return 'gray';
    }
}

function getStatusName($status) {
    switch ($status) {
        case 'pending': return 'Menunggu';
        case 'processing': return 'Diproses';
        case 'completed': return 'Selesai';
        case 'rejected': return 'Ditolak';
        default: return $status;
    }
}

function getCategoryIcon($category) {
    switch ($category) {
        case 'wage': return 'ri-money-dollar-circle-line';
        case 'termination': return 'ri-user-line';
        case 'health': return 'ri-heart-pulse-line';
        case 'safety': return 'ri-shield-line';
        case 'harassment': return 'ri-alert-line';
        case 'accident': return 'ri-emergency-line';
        default: return 'ri-file-line';
    }
}

function getCategoryName($category) {
    switch ($category) {
        case 'wage': return 'Pelanggaran Upah';
        case 'termination': return 'PHK Sepihak';
        case 'health': return 'Jaminan Kesehatan';
        case 'safety': return 'Keselamatan Kerja';
        case 'harassment': return 'Pelecehan/Diskriminasi';
        case 'accident': return 'Kecelakaan Kerja';
        default: return $category;
    }
}
?>
