<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Kelola Laporan - E-Lapor SPTI' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css" rel="stylesheet">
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
                <a href="/admin/reports" class="flex items-center px-6 py-3 bg-blue-700 text-white">
                    <i class="ri-file-list-3-line mr-3"></i> Kelola Laporan
                </a>
                <a href="/admin/users" class="flex items-center px-6 py-3 text-blue-200 hover:bg-blue-700 hover:text-white">
                    <i class="ri-user-line mr-3"></i> Kelola Pengguna
                </a>
               
                <a href="/auth/logout" class="flex items-center px-6 py-3 text-blue-200 hover:bg-blue-700 hover:text-white">
                    <i class="ri-logout-box-line mr-3"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-6">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Kelola Laporan</h2>
                <p class="text-gray-600">Review dan kelola laporan dari pengguna</p>
            </div>

            <!-- Filter -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="flex gap-4">
                    <select class="border rounded-lg px-3 py-2" id="statusFilter">
                        <option value="">Semua Status</option>
                        <option value="pending">Menunggu</option>
                        <option value="processing">Diproses</option>
                        <option value="completed">Selesai</option>
                        <option value="rejected">Ditolak</option>
                    </select>
                    <select class="border rounded-lg px-3 py-2" id="categoryFilter">
                        <option value="">Semua Kategori</option>
                        <option value="pelanggaran_upah">Pelanggaran Upah</option>
                        <option value="phk_sepihak">PHK Sepihak</option>
                        <option value="tidak_ada_jaminan_kesehatan">Tidak Ada Jaminan Kesehatan</option>
                        <option value="tidak_ada_keselamatan_kerja">Tidak Ada Keselamatan Kerja</option>
                        <option value="pelecehan_diskriminasi">Pelecehan/Diskriminasi</option>
                        <option value="kecelakaan_kerja">Kecelakaan Kerja</option>
                    </select>
                    <input type="text" placeholder="Cari laporan..." class="border rounded-lg px-3 py-2 flex-1" id="searchInput">
                </div>
            </div>

            <!-- Reports Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left p-4">Kode</th>
                            <th class="text-left p-4">Judul</th>
                            <th class="text-left p-4">Pelapor</th>
                            <th class="text-left p-4">Kategori</th>
                            <th class="text-left p-4">Status</th>
                            <th class="text-left p-4">Tanggal</th>
                            <th class="text-left p-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($reports)): ?>
                            <?php foreach ($reports as $report): ?>
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="p-4 font-mono text-sm"><?= $report['report_code'] ?></td>
                                    <td class="p-4">
                                        <div class="font-medium"><?= esc($report['title']) ?></div>
                                        <div class="text-sm text-gray-500"><?= esc(substr($report['description'], 0, 100)) ?>...</div>
                                    </td>
                                    <td class="p-4"><?= esc($report['user_name'] ?? 'Unknown') ?></td>
                                    <td class="p-4">
                                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">
                                            <?php
                                            // Debug: tampilkan nilai asli category
                                            $categoryValue = $report['category'] ?? 'NULL';
                                            
                                            if (empty($report['category']) || is_null($report['category']) || trim($report['category']) === '') {
                                                echo 'Tidak Dikategorikan';
                                            } else {
                                                $categoryMap = [
                                                    'wage' => 'Pelanggaran Upah',
                                                    'pelanggaran_upah' => 'Pelanggaran Upah',
                                                    'termination' => 'PHK Sepihak',
                                                    'phk_sepihak' => 'PHK Sepihak',
                                                    'health' => 'Tidak Ada Jaminan Kesehatan',
                                                    'tidak_ada_jaminan_kesehatan' => 'Tidak Ada Jaminan Kesehatan',
                                                    'safety' => 'Tidak Ada Keselamatan Kerja',
                                                    'tidak_ada_keselamatan_kerja' => 'Tidak Ada Keselamatan Kerja',
                                                    'harassment' => 'Pelecehan/Diskriminasi',
                                                    'pelecehan_diskriminasi' => 'Pelecehan/Diskriminasi',
                                                    'accident' => 'Kecelakaan Kerja',
                                                    'kecelakaan_kerja' => 'Kecelakaan Kerja',
                                                    'other' => 'Lainnya'
                                                ];
                                                echo $categoryMap[$report['category']] ?? 'Tidak Dikategorikan';
                                            }
                                            ?>
                                        </span>
                                    </td>
                                    <td class="p-4">
                                        <?php 
                                        $statusColors = [
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'processing' => 'bg-blue-100 text-blue-800',
                                            'completed' => 'bg-green-100 text-green-800',
                                            'rejected' => 'bg-red-100 text-red-800'
                                        ];
                                        ?>
                                        <span class="px-2 py-1 rounded-full text-xs <?= $statusColors[$report['status']] ?? 'bg-gray-100 text-gray-800' ?>">
                                            <?php
                                            $statusLabels = [
                                                'pending' => 'Menunggu',
                                                'processing' => 'Diproses',
                                                'completed' => 'Selesai',
                                                'rejected' => 'Ditolak'
                                            ];
                                            echo $statusLabels[$report['status']] ?? ucfirst($report['status']);
                                            ?>
                                        </span>
                                    </td>
                                    <td class="p-4 text-sm text-gray-500"><?= date('d/m/Y', strtotime($report['created_at'])) ?></td>
                                    <td class="p-4">
                                        <div class="flex gap-2">
                                            <button onclick="viewReport(<?= $report['id'] ?>)" class="text-blue-600 hover:text-blue-800" title="Lihat Detail">
                                                <i class="ri-eye-line"></i>
                                            </button>
                                            <button onclick="updateStatus(<?= $report['id'] ?>, '<?= $report['status'] ?>')" class="text-green-600 hover:text-green-800" title="Update Status">
                                                <i class="ri-edit-line"></i>
                                            </button>
                                            <button onclick="quickApprove(<?= $report['id'] ?>)" class="text-purple-600 hover:text-purple-800" title="Setujui Cepat">
                                                <i class="ri-check-line"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="p-8 text-center text-gray-500">
                                    <i class="ri-file-list-line text-4xl mb-2"></i>
                                    <p>Belum ada laporan</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function viewReport(id) {
            window.location.href = `/admin/reports/${id}`;
        }

        function updateStatus(id, currentStatus) {
            // Create modal for status update
            const statuses = ['pending', 'processing', 'completed', 'rejected'];
            const statusLabels = {
                'pending': 'Menunggu',
                'processing': 'Diproses', 
                'completed': 'Selesai',
                'rejected': 'Ditolak'
            };

            let options = '';
            statuses.forEach(status => {
                const selected = status === currentStatus ? 'selected' : '';
                options += `<option value="${status}" ${selected}>${statusLabels[status]}</option>`;
            });

            const newStatus = prompt(`Pilih status baru untuk laporan:\n\n1 = Menunggu\n2 = Diproses\n3 = Selesai\n4 = Ditolak\n\nMasukkan nomor (1-4):`);
            
            if (newStatus) {
                const statusMap = {'1': 'pending', '2': 'processing', '3': 'completed', '4': 'rejected'};
                const selectedStatus = statusMap[newStatus];
                
                if (selectedStatus) {
                    const response = prompt('Tambahkan tanggapan admin (opsional):') || '';
                    
                    const formData = new FormData();
                    formData.append('id', id);
                    formData.append('status', selectedStatus);
                    formData.append('response', response);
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
                            alert('Gagal memperbarui status: ' + (data.message || 'Terjadi kesalahan'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat memperbarui status');
                    });
                }
            }
        }

        function quickApprove(id) {
            if (confirm('Apakah Anda yakin ingin menyetujui laporan ini?')) {
                const formData = new FormData();
                formData.append('id', id);
                formData.append('status', 'completed');
                formData.append('response', 'Laporan telah ditinjau dan disetujui.');
                formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
                
                fetch('/admin/update-report-status', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Laporan berhasil disetujui!');
                        location.reload();
                    } else {
                        alert('Gagal menyetujui laporan: ' + (data.message || 'Terjadi kesalahan'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menyetujui laporan');
                });
            }
        }

        // Filter functionality
        document.getElementById('statusFilter').addEventListener('change', filterReports);
        document.getElementById('categoryFilter').addEventListener('change', filterReports);
        document.getElementById('searchInput').addEventListener('input', filterReports);

        function filterReports() {
            const status = document.getElementById('statusFilter').value;
            const category = document.getElementById('categoryFilter').value;
            const search = document.getElementById('searchInput').value.toLowerCase();
            
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                // Skip jika baris kosong
                if (row.querySelector('td[colspan]')) {
                    row.style.display = rows.length === 1 ? '' : 'none';
                    return;
                }
                
                const reportStatus = row.querySelector('td:nth-child(5)').textContent.toLowerCase().trim();
                const reportCategory = row.querySelector('td:nth-child(4)').textContent.toLowerCase().trim();
                const reportTitle = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                const reportCode = row.querySelector('td:nth-child(1)').textContent.toLowerCase();
                const reportPelapor = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                
                // Mapping status untuk filter
                const statusMatch = !status || reportStatus.includes(status) ||
                    (status === 'pending' && reportStatus.includes('menunggu')) ||
                    (status === 'processing' && reportStatus.includes('diproses')) ||
                    (status === 'completed' && reportStatus.includes('selesai')) ||
                    (status === 'rejected' && reportStatus.includes('ditolak'));
                
                const categoryMatch = !category || reportCategory.includes(category.replace('_', ' '));
                const searchMatch = !search || reportTitle.includes(search) || reportCode.includes(search) || reportPelapor.includes(search);
                
                if (statusMatch && categoryMatch && searchMatch) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>
