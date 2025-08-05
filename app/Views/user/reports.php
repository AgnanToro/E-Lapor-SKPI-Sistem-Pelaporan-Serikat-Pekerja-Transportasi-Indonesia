<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Riwayat Laporan - E-Lapor SPTI' ?></title>
    <script src="https://cdn.tailwindcss.com/3.4.16"></script>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#1e40af",
                        secondary: "#dc2626",
                    },
                    borderRadius: {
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
                        <a href="<?= base_url('user/dashboard') ?>" class="text-gray-500 hover:text-primary px-3 py-2 text-sm font-medium">Dashboard</a>
                        <a href="<?= base_url('user/create-report') ?>" class="text-gray-500 hover:text-primary px-3 py-2 text-sm font-medium">Buat Laporan</a>
                        <a href="<?= base_url('user/reports') ?>" class="text-primary px-3 py-2 text-sm font-medium">Riwayat</a>
                        <a href="<?= base_url('user/profile') ?>" class="text-gray-500 hover:text-primary px-3 py-2 text-sm font-medium">Profil</a>
                    </nav>
                </div>
                <div class="flex items-center space-x-4">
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

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Riwayat Laporan</h2>
            <p class="text-gray-600">Lihat dan pantau status laporan Anda.</p>
        </div>

        <div class="bg-white rounded-lg shadow-sm border">
            <!-- Filter Section -->
            <div class="p-6 border-b">
                <form method="GET" class="flex flex-wrap gap-4">
                    <div class="relative">
                        <input type="text" name="search" value="<?= $currentSearch ?? '' ?>" 
                               placeholder="Cari laporan..." 
                               class="w-64 pl-10 pr-4 py-2 border border-gray-300 rounded-button text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
                        <div class="absolute left-3 top-2.5 text-gray-400 w-4 h-4 flex items-center justify-center">
                            <i class="ri-search-line"></i>
                        </div>
                    </div>
                    
                    <select name="status" class="border border-gray-300 rounded-button py-2 pl-3 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
                        <option value="">Semua Status</option>
                        <option value="pending" <?= ($currentStatus ?? '') == 'pending' ? 'selected' : '' ?>>Menunggu</option>
                        <option value="processing" <?= ($currentStatus ?? '') == 'processing' ? 'selected' : '' ?>>Diproses</option>
                        <option value="completed" <?= ($currentStatus ?? '') == 'completed' ? 'selected' : '' ?>>Selesai</option>
                        <option value="rejected" <?= ($currentStatus ?? '') == 'rejected' ? 'selected' : '' ?>>Ditolak</option>
                    </select>
                    
                    <select name="category" class="border border-gray-300 rounded-button py-2 pl-3 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
                        <option value="">Semua Kategori</option>
                        <option value="wage" <?= ($currentCategory ?? '') == 'wage' ? 'selected' : '' ?>>Pelanggaran Upah</option>
                        <option value="termination" <?= ($currentCategory ?? '') == 'termination' ? 'selected' : '' ?>>PHK Sepihak</option>
                        <option value="health" <?= ($currentCategory ?? '') == 'health' ? 'selected' : '' ?>>Jaminan Kesehatan</option>
                        <option value="safety" <?= ($currentCategory ?? '') == 'safety' ? 'selected' : '' ?>>Keselamatan Kerja</option>
                        <option value="harassment" <?= ($currentCategory ?? '') == 'harassment' ? 'selected' : '' ?>>Pelecehan/Diskriminasi</option>
                        <option value="accident" <?= ($currentCategory ?? '') == 'accident' ? 'selected' : '' ?>>Kecelakaan Kerja</option>
                    </select>
                    
                    <button type="submit" class="bg-primary text-white px-4 py-2 rounded-button text-sm hover:bg-blue-700">
                        <i class="ri-search-line mr-1"></i>Filter
                    </button>
                    
                    <a href="<?= base_url('user/reports') ?>" class="bg-gray-500 text-white px-4 py-2 rounded-button text-sm hover:bg-gray-600">
                        <i class="ri-refresh-line mr-1"></i>Reset
                    </a>
                </form>
            </div>

            <!-- Reports Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Laporan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if (!empty($reports)): ?>
                            <?php foreach ($reports as $report): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        <?= esc($report['report_code']) ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?= date('d M Y', strtotime($report['created_at'])) ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?= getCategoryName($report['category']) ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900 max-w-xs">
                                        <div class="truncate" title="<?= esc($report['title']) ?>">
                                            <?= esc($report['title']) ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-<?= getStatusColor($report['status']) ?>-100 text-<?= getStatusColor($report['status']) ?>-800">
                                            <?= getStatusName($report['status']) ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <a href="<?= base_url('user/report/' . $report['id']) ?>" 
                                           class="text-primary hover:text-blue-700 font-medium">
                                            Lihat Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <i class="ri-file-list-line text-4xl text-gray-400 mb-4"></i>
                                        <p class="text-gray-500 text-lg">Belum ada laporan</p>
                                        <p class="text-gray-400 text-sm mt-2">
                                            <?php if (!empty($currentSearch) || !empty($currentStatus) || !empty($currentCategory)): ?>
                                                Tidak ada laporan yang sesuai dengan filter Anda
                                            <?php else: ?>
                                                Mulai buat laporan pertama Anda
                                            <?php endif; ?>
                                        </p>
                                        <a href="<?= base_url('user/create-report') ?>" 
                                           class="mt-4 bg-primary text-white px-4 py-2 rounded-button text-sm hover:bg-blue-700">
                                            <i class="ri-add-line mr-1"></i>Buat Laporan
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination (if needed) -->
            <?php if (!empty($reports)): ?>
                <div class="px-6 py-4 border-t bg-gray-50">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Menampilkan <?= count($reports) ?> laporan
                        </div>
                        <div class="text-sm text-gray-500">
                            <a href="<?= base_url('user/create-report') ?>" 
                               class="bg-secondary text-white px-4 py-2 rounded-button hover:bg-red-700">
                                <i class="ri-add-line mr-1"></i>Buat Laporan Baru
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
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
