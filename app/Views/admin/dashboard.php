<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard Admin - E-Lapor SPTI' ?></title>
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
                        <span class="text-xs text-gray-500 font-medium">Admin Panel</span>
                    </div>
                    <nav class="hidden md:ml-12 md:flex md:space-x-8">
                        <a href="<?= base_url('admin/dashboard') ?>" class="text-primary px-3 py-2 text-sm font-medium">Dashboard</a>
                        <a href="<?= base_url('admin/reports') ?>" class="text-gray-500 hover:text-primary px-3 py-2 text-sm font-medium">Laporan</a>
                        <a href="<?= base_url('admin/users') ?>" class="text-gray-500 hover:text-primary px-3 py-2 text-sm font-medium">Pengguna</a>
                       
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
                                <span class="text-white text-sm font-medium"><?= strtoupper(substr(session()->get('full_name') ?? 'Admin', 0, 2)) ?></span>
                            </div>
                            <span class="text-sm font-medium text-gray-900"><?= session()->get('full_name') ?? 'Admin' ?></span>
                            <i class="ri-arrow-down-s-line"></i>
                        </button>
                        <div id="dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10">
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

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Dashboard Admin</h2>
            <p class="text-gray-600">Kelola laporan dan monitor aktivitas sistem E-Lapor SPTI.</p>
        </div>

        <!-- Overview Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="ri-time-line text-yellow-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Menunggu</p>
                        <p class="text-2xl font-bold text-gray-900" id="pending-count"><?= $stats['pending'] ?? 0 ?></p>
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
                        <p class="text-2xl font-bold text-gray-900" id="processing-count"><?= $stats['processing'] ?? 0 ?></p>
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
                        <p class="text-2xl font-bold text-gray-900" id="completed-count"><?= $stats['completed'] ?? 0 ?></p>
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
                        <p class="text-2xl font-bold text-gray-900" id="rejected-count"><?= $stats['rejected'] ?? 0 ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Overview -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="ri-file-list-line text-purple-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Laporan</p>
                        <p class="text-2xl font-bold text-gray-900"><?= $stats['total'] ?? 0 ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                        <i class="ri-user-line text-indigo-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Pengguna</p>
                        <p class="text-2xl font-bold text-gray-900"><?= $totalUsers ?? 0 ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="ri-user-check-line text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Pengguna Aktif</p>
                        <p class="text-2xl font-bold text-gray-900"><?= $activeUsers ?? 0 ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Monthly Reports Chart -->
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Laporan Bulanan</h3>
                <canvas id="monthlyChart" width="400" height="200"></canvas>
            </div>

            <!-- Category Distribution Chart -->
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Distribusi Kategori</h3>
                <canvas id="categoryChart" width="400" height="200"></canvas>
            </div>
        </div>

        <!-- Recent Reports -->
        <div class="bg-white rounded-lg shadow-sm border">
            <div class="p-6 border-b flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-900">Laporan Terbaru</h3>
                <a href="<?= base_url('admin/reports') ?>" class="text-primary hover:text-blue-700 text-sm font-medium">
                    Lihat Semua
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelapor</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if (!empty($recentReports)): ?>
                            <?php foreach ($recentReports as $report): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        <?= esc($report['report_code']) ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?= esc($report['user_name']) ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?= getCategoryName($report['category']) ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900 max-w-xs truncate">
                                        <?= esc($report['title']) ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-<?= getStatusColor($report['status']) ?>-100 text-<?= getStatusColor($report['status']) ?>-800">
                                            <?= getStatusName($report['status']) ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?= date('d M Y', strtotime($report['created_at'])) ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <a href="<?= base_url('admin/reports/' . $report['id']) ?>" class="text-primary hover:text-blue-700">
                                            Lihat Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                    Belum ada laporan
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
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

        // Monthly Reports Chart
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        const monthlyData = <?= json_encode($monthlyStats ?? []) ?>;
        const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        
        // Prepare monthly chart data
        const monthlyLabels = [];
        const monthlyValues = [];
        for (let i = 1; i <= 12; i++) {
            monthlyLabels.push(monthNames[i-1]);
            const found = monthlyData.find(item => item.month == i);
            monthlyValues.push(found ? found.count : 0);
        }

        new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: monthlyLabels,
                datasets: [{
                    label: 'Jumlah Laporan',
                    data: monthlyValues,
                    borderColor: '#1e40af',
                    backgroundColor: 'rgba(30, 64, 175, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Category Chart
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        const categoryData = <?= json_encode($categoryStats ?? []) ?>;
        
        const categoryLabels = categoryData.map(item => {
            const categories = {
                'wage': 'Pelanggaran Upah',
                'pelanggaran_upah': 'Pelanggaran Upah',
                'termination': 'PHK Sepihak',
                'phk_sepihak': 'PHK Sepihak',
                'health': 'Tidak Ada Jaminan Kesehatan',
                'tidak_ada_jaminan_kesehatan': 'Tidak Ada Jaminan Kesehatan',
                'safety': 'Tidak Ada Keselamatan Kerja',
                'tidak_ada_keselamatan_kerja': 'Tidak Ada Keselamatan Kerja',
                'harassment': 'Pelecehan/Diskriminasi',
                'pelecehan_diskriminasi': 'Pelecehan/Diskriminasi',
                'accident': 'Kecelakaan Kerja',
                'kecelakaan_kerja': 'Kecelakaan Kerja'
            };
            return categories[item.category] || item.category.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
        });
        const categoryValues = categoryData.map(item => item.count);
        const categoryColors = [
            '#dc2626', '#ea580c', '#d97706', '#ca8a04', '#65a30d', '#16a34a',
            '#059669', '#0891b2', '#0284c7', '#2563eb', '#4f46e5', '#7c3aed'
        ];

        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: categoryLabels,
                datasets: [{
                    data: categoryValues,
                    backgroundColor: categoryColors,
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20
                        }
                    }
                }
            }
        });

        // Function to refresh dashboard statistics
        function refreshStats() {
            fetch('<?= base_url('admin/stats') ?>')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('pending-count').textContent = data.pending;
                    document.getElementById('processing-count').textContent = data.processing;
                    document.getElementById('completed-count').textContent = data.completed;
                    document.getElementById('rejected-count').textContent = data.rejected;
                })
                .catch(error => console.error('Error refreshing stats:', error));
        }

        // Auto refresh every 30 seconds
        setInterval(refreshStats, 30000);

        // Function to manually refresh stats when needed
        window.refreshDashboardStats = refreshStats;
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

function getCategoryName($category) {
    // Handle empty/null category
    if (empty($category) || $category === null || trim($category) === '') {
        return 'Tidak Dikategorikan';
    }
    
    switch ($category) {
        case 'wage':
        case 'pelanggaran_upah': 
            return 'Pelanggaran Upah';
        case 'termination':
        case 'phk_sepihak': 
            return 'PHK Sepihak';
        case 'health':
        case 'tidak_ada_jaminan_kesehatan': 
            return 'Tidak Ada Jaminan Kesehatan';
        case 'safety':
        case 'tidak_ada_keselamatan_kerja': 
            return 'Tidak Ada Keselamatan Kerja';
        case 'harassment':
        case 'pelecehan_diskriminasi': 
            return 'Pelecehan/Diskriminasi';
        case 'accident':
        case 'kecelakaan_kerja': 
            return 'Kecelakaan Kerja';
        case 'other':
            return 'Lainnya';
        default: 
            // If category is not recognized, return formatted version or default
            return 'Tidak Dikategorikan';
    }
}
?>
