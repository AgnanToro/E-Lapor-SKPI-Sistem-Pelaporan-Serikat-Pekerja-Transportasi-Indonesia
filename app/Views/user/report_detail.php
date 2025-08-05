<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Detail Laporan - E-Lapor SPTI' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <div class="bg-blue-800 text-white w-64 min-h-screen">
            <div class="p-6">
                <h1 class="text-xl font-bold">E-Lapor SPTI</h1>
                <p class="text-blue-200">Panel Pengguna</p>
            </div>
            <nav class="mt-6">
                <a href="/user/dashboard" class="flex items-center px-6 py-3 text-blue-200 hover:bg-blue-700 hover:text-white">
                    <i class="ri-dashboard-line mr-3"></i> Dashboard
                </a>
                <a href="/user/create-report" class="flex items-center px-6 py-3 text-blue-200 hover:bg-blue-700 hover:text-white">
                    <i class="ri-add-line mr-3"></i> Buat Laporan
                </a>
                <a href="/user/reports" class="flex items-center px-6 py-3 bg-blue-700 text-white">
                    <i class="ri-file-list-3-line mr-3"></i> Riwayat Laporan
                </a>
                <a href="/user/profile" class="flex items-center px-6 py-3 text-blue-200 hover:bg-blue-700 hover:text-white">
                    <i class="ri-user-line mr-3"></i> Profil
                </a>
                <a href="/auth/logout" class="flex items-center px-6 py-3 text-blue-200 hover:bg-blue-700 hover:text-white">
                    <i class="ri-logout-box-line mr-3"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-6">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Detail Laporan</h2>
                    <p class="text-gray-600">Informasi lengkap laporan Anda</p>
                </div>
                <a href="/user/reports" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                    <i class="ri-arrow-left-line mr-2"></i> Kembali
                </a>
            </div>

            <!-- Report Info -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Report Details -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Basic Info -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-800">Informasi Laporan</h3>
                            <span class="px-3 py-1 rounded-full text-sm font-medium
                                <?php 
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'processing' => 'bg-blue-100 text-blue-800',
                                    'completed' => 'bg-green-100 text-green-800',
                                    'rejected' => 'bg-red-100 text-red-800'
                                ];
                                echo $statusColors[$report['status']] ?? 'bg-gray-100 text-gray-800';
                                ?>">
                                <?php
                                $statusLabels = [
                                    'pending' => 'Menunggu',
                                    'processing' => 'Diproses',
                                    'completed' => 'Selesai',
                                    'rejected' => 'Ditolak'
                                ];
                                echo $statusLabels[$report['status']] ?? 'Unknown';
                                ?>
                            </span>
                        </div>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Kode Laporan</label>
                                <p class="text-lg font-mono text-gray-900"><?= esc($report['report_code']) ?></p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Kategori</label>
                                <p class="text-gray-900">
                                    <?php
                                    $categories = [
                                        'pelanggaran_upah' => 'Pelanggaran Upah Minimum',
                                        'phk_sepihak' => 'PHK Sepihak',
                                        'tidak_ada_jaminan_kesehatan' => 'Tidak Ada Jaminan Kesehatan',
                                        'tidak_ada_keselamatan_kerja' => 'Tidak Ada Keselamatan Kerja',
                                        'pelecehan_diskriminasi' => 'Pelecehan atau Diskriminasi',
                                        'kecelakaan_kerja' => 'Kecelakaan di Tempat Kerja'
                                    ];
                                    echo $categories[$report['category']] ?? ucwords(str_replace('_', ' ', $report['category']));
                                    ?>
                                </p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Judul Laporan</label>
                                <p class="text-gray-900 font-medium"><?= esc($report['title']) ?></p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Deskripsi</label>
                                <p class="text-gray-900 whitespace-pre-wrap"><?= esc($report['description']) ?></p>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Lokasi Kejadian</label>
                                    <p class="text-gray-900"><?= esc($report['location']) ?></p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Tanggal Kejadian</label>
                                    <p class="text-gray-900"><?= date('d F Y', strtotime($report['incident_date'])) ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Admin Response -->
                    <?php if (!empty($report['admin_response'])): ?>
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-blue-800 mb-3">
                                <i class="ri-message-line mr-2"></i> Tanggapan Admin
                            </h3>
                            <p class="text-blue-900 whitespace-pre-wrap"><?= esc($report['admin_response']) ?></p>
                            <?php if ($report['processed_at']): ?>
                                <p class="text-blue-600 text-sm mt-3">
                                    Diproses pada: <?= date('d F Y H:i', strtotime($report['processed_at'])) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Files -->
                    <?php if (!empty($files)): ?>
                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                                <i class="ri-attachment-line mr-2"></i> Bukti Pendukung
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <?php foreach ($files as $file): ?>
                                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0">
                                                <?php if (in_array(pathinfo($file['file_name'], PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png'])): ?>
                                                    <i class="ri-image-line text-2xl text-green-600"></i>
                                                <?php elseif (pathinfo($file['file_name'], PATHINFO_EXTENSION) === 'pdf'): ?>
                                                    <i class="ri-file-pdf-line text-2xl text-red-600"></i>
                                                <?php else: ?>
                                                    <i class="ri-file-text-line text-2xl text-blue-600"></i>
                                                <?php endif; ?>
                                            </div>
                                            <div class="ml-3 flex-1">
                                                <p class="text-sm font-medium text-gray-900"><?= esc($file['file_name']) ?></p>
                                                <p class="text-xs text-gray-500"><?= number_format($file['file_size'] / 1024, 1) ?> KB</p>
                                            </div>
                                            <a href="/admin/download-file/<?= $file['id'] ?>" class="text-blue-600 hover:text-blue-800">
                                                <i class="ri-download-line"></i>
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Timeline/Status -->
                <div class="space-y-6">
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Timeline</h3>
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="ri-add-line text-blue-600"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900">Laporan Dibuat</p>
                                    <p class="text-xs text-gray-500"><?= date('d F Y H:i', strtotime($report['created_at'])) ?></p>
                                </div>
                            </div>
                            
                            <?php if ($report['status'] !== 'pending'): ?>
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                                        <i class="ri-time-line text-yellow-600"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">Status: <?= ucfirst($report['status']) ?></p>
                                        <p class="text-xs text-gray-500"><?= date('d F Y H:i', strtotime($report['updated_at'])) ?></p>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($report['processed_at']): ?>
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                        <i class="ri-check-line text-green-600"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">Diproses Admin</p>
                                        <p class="text-xs text-gray-500"><?= date('d F Y H:i', strtotime($report['processed_at'])) ?></p>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Contact Info -->
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-yellow-800 mb-3">
                            <i class="ri-phone-line mr-2"></i> Kontak Darurat
                        </h3>
                        <div class="space-y-2 text-sm">
                            <p class="text-yellow-700">
                                <strong>Hotline SPTI:</strong><br>
                                0800-1234-SPTI (7784)
                            </p>
                            <p class="text-yellow-700">
                                <strong>Email:</strong><br>
                                pengaduan@spti.or.id
                            </p>
                            <p class="text-yellow-700">
                                <strong>WhatsApp:</strong><br>
                                +62 812-3456-7890
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
