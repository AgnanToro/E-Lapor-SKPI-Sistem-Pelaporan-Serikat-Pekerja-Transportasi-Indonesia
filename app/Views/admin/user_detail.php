<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Detail Pengguna - E-Lapor SPTI' ?></title>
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
                <a href="<?= base_url('admin/dashboard') ?>" class="flex items-center px-6 py-3 text-blue-200 hover:bg-blue-700 hover:text-white">
                    <i class="ri-dashboard-line mr-3"></i> Dashboard
                </a>
                <a href="<?= base_url('admin/reports') ?>" class="flex items-center px-6 py-3 text-blue-200 hover:bg-blue-700 hover:text-white">
                    <i class="ri-file-list-3-line mr-3"></i> Kelola Laporan
                </a>
                <a href="<?= base_url('admin/users') ?>" class="flex items-center px-6 py-3 bg-blue-700 text-white">
                    <i class="ri-user-settings-line mr-3"></i> Kelola Pengguna
                </a>
                <a href="<?= base_url('auth/logout') ?>" class="flex items-center px-6 py-3 text-blue-200 hover:bg-blue-700 hover:text-white">
                    <i class="ri-logout-box-line mr-3"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-6">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Detail Pengguna</h2>
                    <p class="text-gray-600">Informasi lengkap pengguna</p>
                </div>
                <div class="flex space-x-3">
                    <a href="<?= base_url('admin/users/' . $user['id'] . '/edit') ?>" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        <i class="ri-edit-line mr-2"></i> Edit
                    </a>
                    <a href="<?= base_url('admin/users') ?>" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                        <i class="ri-arrow-left-line mr-2"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- User Info -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Basic Information -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Dasar</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Nama Lengkap</label>
                                <p class="text-lg font-medium text-gray-900"><?= esc($user['full_name']) ?></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Username</label>
                                <p class="text-lg text-gray-900"><?= esc($user['username']) ?></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Email</label>
                                <p class="text-lg text-gray-900"><?= esc($user['email']) ?></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Nomor Telepon</label>
                                <p class="text-lg text-gray-900"><?= esc($user['phone'] ?? 'Tidak ada') ?></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Role</label>
                                <span class="px-3 py-1 rounded-full text-sm font-medium
                                    <?= $user['role'] === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' ?>">
                                    <?= ucfirst($user['role']) ?>
                                </span>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Status</label>
                                <span class="px-3 py-1 rounded-full text-sm font-medium
                                    <?= $user['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                    <?= $user['status'] === 'active' ? 'Aktif' : 'Tidak Aktif' ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Activity Information -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Aktivitas</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Bergabung Pada</label>
                                <p class="text-lg text-gray-900"><?= date('d F Y H:i', strtotime($user['created_at'])) ?></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Terakhir Login</label>
                                <p class="text-lg text-gray-900">
                                    <?= $user['last_login'] ? date('d F Y H:i', strtotime($user['last_login'])) : 'Belum pernah login' ?>
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Total Laporan</label>
                                <p class="text-lg font-bold text-blue-600"><?= $userStats['total_reports'] ?? 0 ?></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Laporan Selesai</label>
                                <p class="text-lg font-bold text-green-600"><?= $userStats['completed_reports'] ?? 0 ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions & Quick Info -->
                <div class="space-y-6">
                    <!-- Quick Actions -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Tindakan Cepat</h3>
                        <div class="space-y-3">
                            <button onclick="toggleUserStatus(<?= $user['id'] ?>)" class="w-full text-left p-3 rounded-lg border border-gray-200 hover:bg-gray-50">
                                <i class="ri-toggle-line mr-2"></i> 
                                <?= $user['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?> Pengguna
                            </button>
                            <a href="<?= base_url('admin/users/' . $user['id'] . '/edit') ?>" class="w-full block text-left p-3 rounded-lg border border-gray-200 hover:bg-gray-50">
                                <i class="ri-edit-line mr-2"></i> Edit Informasi
                            </a>
                            <button onclick="resetPassword(<?= $user['id'] ?>)" class="w-full text-left p-3 rounded-lg border border-gray-200 hover:bg-gray-50">
                                <i class="ri-key-line mr-2"></i> Reset Password
                            </button>
                        </div>
                    </div>

                    <!-- User Statistics -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-blue-800 mb-4">Statistik Pengguna</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-blue-700">Total Laporan:</span>
                                <span class="font-bold text-blue-900"><?= $userStats['total_reports'] ?? 0 ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-blue-700">Menunggu:</span>
                                <span class="font-bold text-yellow-600"><?= $userStats['pending_reports'] ?? 0 ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-blue-700">Diproses:</span>
                                <span class="font-bold text-blue-600"><?= $userStats['processing_reports'] ?? 0 ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-blue-700">Selesai:</span>
                                <span class="font-bold text-green-600"><?= $userStats['completed_reports'] ?? 0 ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-blue-700">Ditolak:</span>
                                <span class="font-bold text-red-600"><?= $userStats['rejected_reports'] ?? 0 ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Info -->
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Kontak</h3>
                        <div class="space-y-2 text-sm">
                            <p class="text-gray-700">
                                <strong>Email:</strong><br>
                                <?= esc($user['email']) ?>
                            </p>
                            <?php if ($user['phone']): ?>
                                <p class="text-gray-700">
                                    <strong>Telepon:</strong><br>
                                    <?= esc($user['phone']) ?>
                                </p>
                            <?php endif; ?>
                            <p class="text-gray-700">
                                <strong>Role:</strong><br>
                                <?= ucfirst($user['role']) ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleUserStatus(userId) {
            if (confirm('Yakin ingin mengubah status pengguna ini?')) {
                const formData = new FormData();
                formData.append('id', userId);
                formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
                
                fetch('<?= base_url('admin/toggle-user-status') ?>', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Status pengguna berhasil diubah!');
                        location.reload();
                    } else {
                        alert('Gagal mengubah status: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat mengubah status');
                });
            }
        }

        function resetPassword(userId) {
            if (confirm('Yakin ingin mereset password pengguna ini? Password baru akan dikirim melalui email.')) {
                alert('Fitur reset password akan segera tersedia!');
            }
        }
    </script>
</body>
</html>
