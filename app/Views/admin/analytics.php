<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Analitik - E-Lapor SPTI' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <div class="bg-blue-800 text-white w-64 min-h-screen">
            <div class="p-6">
                <h1 class="text-xl font-bold">E-Lapor SPTI</h1>
                <p class="text-blue-200">Admin Panel</p>
            </div>
            <nav class="mt-6">
                <a href="/admin/dashboard" class="flex items-center px-6 py-3 text-blue-200 hover:bg-blue-700 hover:text-white">
                    <i class="ri-dashboard-line mr-3"></i> Dashboard
                </a>
                <a href="/admin/reports" class="flex items-center px-6 py-3 text-blue-200 hover:bg-blue-700 hover:text-white">
                    <i class="ri-file-list-3-line mr-3"></i> Kelola Laporan
                </a>
                <a href="/admin/users" class="flex items-center px-6 py-3 text-blue-200 hover:bg-blue-700 hover:text-white">
                    <i class="ri-user-line mr-3"></i> Kelola Pengguna
                </a>
                <a href="/admin/analytics" class="flex items-center px-6 py-3 bg-blue-700 text-white">
                    <i class="ri-bar-chart-line mr-3"></i> Analitik
                </a>
                <a href="/auth/logout" class="flex items-center px-6 py-3 text-blue-200 hover:bg-blue-700 hover:text-white">
                    <i class="ri-logout-box-line mr-3"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-6">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Analitik Sistem</h2>
                <p class="text-gray-600">Laporan dan analisa data E-Lapor SPTI</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                            <i class="ri-file-list-3-line text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Laporan</p>
                            <p class="text-2xl font-semibold text-gray-900"><?= $stats['total'] ?? 0 ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                            <i class="ri-time-line text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Pending</p>
                            <p class="text-2xl font-semibold text-gray-900"><?= $stats['pending'] ?? 0 ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-green-600">
                            <i class="ri-check-line text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Completed</p>
                            <p class="text-2xl font-semibold text-gray-900"><?= $stats['completed'] ?? 0 ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                            <i class="ri-user-line text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Users</p>
                            <p class="text-2xl font-semibold text-gray-900"><?= $userStats['total'] ?? 0 ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Monthly Reports Chart -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Laporan Bulanan</h3>
                    <canvas id="monthlyChart" height="300"></canvas>
                </div>

                <!-- Category Distribution Chart -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Distribusi Kategori</h3>
                    <canvas id="categoryChart" height="300"></canvas>
                </div>
            </div>

            <!-- Processing Time Stats -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-indigo-100 text-indigo-600">
                            <i class="ri-timer-line text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Rata-rata Proses</p>
                            <p class="text-2xl font-semibold text-gray-900"><?= round($processingTimeStats['avg_processing_days'] ?? 0, 1) ?> hari</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-green-600">
                            <i class="ri-speed-up-line text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Tercepat</p>
                            <p class="text-2xl font-semibold text-gray-900"><?= $processingTimeStats['min_processing_days'] ?? 0 ?> hari</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-red-100 text-red-600">
                            <i class="ri-speed-down-line text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Terlama</p>
                            <p class="text-2xl font-semibold text-gray-900"><?= $processingTimeStats['max_processing_days'] ?? 0 ?> hari</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Export Section -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Export Data</h3>
                <div class="flex gap-4">
                    <button onclick="exportReports('csv')" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                        <i class="ri-file-excel-line mr-2"></i> Export CSV
                    </button>
                    <button onclick="exportReports('pdf')" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                        <i class="ri-file-pdf-line mr-2"></i> Export PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Monthly Reports Chart
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        const monthlyChart = new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: <?= json_encode(array_column($monthlyStats ?? [], 'month')) ?>,
                datasets: [{
                    label: 'Laporan',
                    data: <?= json_encode(array_column($monthlyStats ?? [], 'count')) ?>,
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                },
                elements: {
                    point: {
                        radius: 4,
                        hoverRadius: 6
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                }
            }
        });

        // Category Distribution Chart
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        const categoryChart = new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode(array_map(function($item) { return str_replace('_', ' ', ucwords($item['category'])); }, $categoryStats ?? [])) ?>,
                datasets: [{
                    data: <?= json_encode(array_column($categoryStats ?? [], 'count')) ?>,
                    backgroundColor: [
                        '#3b82f6', '#ef4444', '#10b981', '#f59e0b', '#8b5cf6', '#06b6d4'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                elements: {
                    arc: {
                        borderWidth: 2
                    }
                },
                interaction: {
                    intersect: false
                }
            }
        });

        function exportReports(format) {
            window.location.href = `/admin/export?format=${format}`;
        }
    </script>
</body>
</html>
