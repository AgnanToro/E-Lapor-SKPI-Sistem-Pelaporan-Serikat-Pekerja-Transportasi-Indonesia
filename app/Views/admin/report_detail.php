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
                <p class="text-blue-200">Panel Admin</p>
            </div>
            <nav class="mt-6">
                <a href="/admin/dashboard" class="flex items-center px-6 py-3 text-blue-200 hover:bg-blue-700 hover:text-white">
                    <i class="ri-dashboard-line mr-3"></i> Dashboard
                </a>
                <a href="/admin/reports" class="flex items-center px-6 py-3 bg-blue-700 text-white">
                    <i class="ri-file-list-3-line mr-3"></i> Kelola Laporan
                </a>
                <a href="/admin/users" class="flex items-center px-6 py-3 text-blue-200 hover:bg-blue-700 hover:text-white">
                    <i class="ri-user-settings-line mr-3"></i> Kelola Pengguna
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
                    <p class="text-gray-600">Kelola dan respon laporan pengguna</p>
                </div>
                <a href="/admin/reports" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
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
                                <label class="block text-sm font-medium text-gray-600">Pelapor</label>
                                <p class="text-gray-900 font-medium"><?= esc($report['user_name'] ?? 'Tidak diketahui') ?></p>
                                <p class="text-sm text-gray-500"><?= esc($report['user_email'] ?? '-') ?></p>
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
                                    <p class="text-gray-900"><?= esc($report['location'] ?? 'Tidak disebutkan') ?></p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Tanggal Kejadian</label>
                                    <p class="text-gray-900"><?= isset($report['incident_date']) ? date('d F Y', strtotime($report['incident_date'])) : 'Tidak disebutkan' ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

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

                <!-- Actions & Timeline -->
                <div class="space-y-6">
                    <!-- Status Update -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Update Status</h3>
                        <form id="statusForm" class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Status</label>
                                <select name="status" id="statusSelect" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                    <option value="pending" <?= $report['status'] === 'pending' ? 'selected' : '' ?>>Menunggu</option>
                                    <option value="processing" <?= $report['status'] === 'processing' ? 'selected' : '' ?>>Diproses</option>
                                    <option value="completed" <?= $report['status'] === 'completed' ? 'selected' : '' ?>>Selesai</option>
                                    <option value="rejected" <?= $report['status'] === 'rejected' ? 'selected' : '' ?>>Ditolak</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggapan Admin</label>
                                <textarea name="response" id="responseText" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Berikan tanggapan atau keterangan..."><?= esc($report['admin_response'] ?? '') ?></textarea>
                            </div>
                            <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                                <i class="ri-save-line mr-2"></i> Update Status
                            </button>
                        </form>
                    </div>

                    <!-- Timeline -->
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
                            
                            <?php if ($report['processed_at'] ?? false): ?>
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

                    <!-- Quick Actions -->
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-yellow-800 mb-3">
                            <i class="ri-lightbulb-line mr-2"></i> Quick Actions
                        </h3>
                        <div class="space-y-2">
                            <button onclick="setQuickResponse('Laporan Anda telah kami terima dan sedang dalam proses verifikasi.')" class="w-full text-left text-sm text-yellow-700 hover:text-yellow-900 p-2 hover:bg-yellow-100 rounded">
                                Template: Sedang Verifikasi
                            </button>
                            <button onclick="setQuickResponse('Laporan telah selesai diproses. Terima kasih atas laporan Anda.')" class="w-full text-left text-sm text-yellow-700 hover:text-yellow-900 p-2 hover:bg-yellow-100 rounded">
                                Template: Selesai Diproses
                            </button>
                            <button onclick="setQuickResponse('Mohon maaf, laporan tidak dapat diproses karena data tidak lengkap.')" class="w-full text-left text-sm text-yellow-700 hover:text-yellow-900 p-2 hover:bg-yellow-100 rounded">
                                Template: Data Tidak Lengkap
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Handle status form submission
        document.getElementById('statusForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData();
            formData.append('id', '<?= $report['id'] ?>');
            formData.append('status', document.getElementById('statusSelect').value);
            formData.append('response', document.getElementById('responseText').value);
            formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
            
            fetch('/admin/update-report-status', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Status berhasil diperbarui!');
                    location.reload();
                } else {
                    alert('Gagal memperbarui status: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat memperbarui status');
            });
        });

        // Quick response function
        function setQuickResponse(text) {
            document.getElementById('responseText').value = text;
        }
    </script>
</body>
</html>
