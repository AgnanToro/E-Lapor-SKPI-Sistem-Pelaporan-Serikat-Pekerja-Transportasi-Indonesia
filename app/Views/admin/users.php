<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Kelola Pengguna - E-Lapor SPTI' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        /* Ensure sidebar background is always blue */
        .admin-sidebar {
            background-color: #1e40af !important;
            color: white !important;
        }
        .admin-sidebar a {
            color: #bfdbfe !important;
        }
        .admin-sidebar a.active,
        .admin-sidebar a:hover {
            background-color: #1d4ed8 !important;
            color: white !important;
        }
        .admin-sidebar a.active {
            border-right: 4px solid #93c5fd;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <div class="admin-sidebar bg-blue-800 text-white w-64 min-h-screen shadow-lg">
            <div class="p-6 border-b border-blue-700">
                <h1 class="text-xl font-bold text-white">E-Lapor SPTI</h1>
                <p class="text-blue-200 text-sm">Admin Panel</p>
            </div>
            <nav class="mt-6">
                <a href="<?= base_url('admin/dashboard') ?>" class="flex items-center px-6 py-3 text-blue-200 hover:bg-blue-700 hover:text-white transition-colors">
                    <i class="ri-dashboard-line mr-3"></i> Dashboard
                </a>
                <a href="<?= base_url('admin/reports') ?>" class="flex items-center px-6 py-3 text-blue-200 hover:bg-blue-700 hover:text-white transition-colors">
                    <i class="ri-file-list-3-line mr-3"></i> Kelola Laporan
                </a>
                <a href="<?= base_url('admin/users') ?>" class="active flex items-center px-6 py-3 bg-blue-700 text-white border-r-4 border-blue-300">
                    <i class="ri-user-line mr-3"></i> Kelola Pengguna
                </a>
                <a href="<?= base_url('auth/logout') ?>" class="flex items-center px-6 py-3 text-blue-200 hover:bg-blue-700 hover:text-white transition-colors">
                    <i class="ri-logout-box-line mr-3"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-6">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Kelola Pengguna</h2>
                <p class="text-gray-600">Monitor dan kelola akun pengguna</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                            <i class="ri-user-line text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Pengguna</p>
                            <p class="text-2xl font-semibold text-gray-900"><?= $stats['total'] ?? 0 ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-green-600">
                            <i class="ri-user-check-line text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Pengguna Aktif</p>
                            <p class="text-2xl font-semibold text-gray-900"><?= $stats['active'] ?? 0 ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-red-100 text-red-600">
                            <i class="ri-user-forbid-line text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Pengguna Inactive</p>
                            <p class="text-2xl font-semibold text-gray-900"><?= $stats['inactive'] ?? 0 ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="flex gap-4">
                    <select class="border rounded-lg px-3 py-2" id="roleFilter">
                        <option value="">Semua Role</option>
                        <option value="admin">Admin</option>
                        <option value="user">User</option>
                    </select>
                    <select class="border rounded-lg px-3 py-2" id="statusFilter">
                        <option value="">Semua Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                    <input type="text" placeholder="Cari pengguna..." class="border rounded-lg px-3 py-2 flex-1" id="searchInput">
                </div>
            </div>

            <!-- Users Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left p-4">Nama</th>
                            <th class="text-left p-4">Email</th>
                            <th class="text-left p-4">Username</th>
                            <th class="text-left p-4">Role</th>
                            <th class="text-left p-4">Status</th>
                            <th class="text-left p-4">Last Login</th>
                            <th class="text-left p-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($users)): ?>
                            <?php foreach ($users as $user): ?>
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="p-4">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white font-semibold">
                                                <?= strtoupper(substr($user['full_name'], 0, 1)) ?>
                                            </div>
                                            <div class="ml-3">
                                                <div class="font-medium"><?= esc($user['full_name']) ?></div>
                                                <div class="text-sm text-gray-500"><?= esc($user['phone'] ?? '-') ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-4"><?= esc($user['email']) ?></td>
                                    <td class="p-4"><?= esc($user['username']) ?></td>
                                    <td class="p-4">
                                        <span class="px-2 py-1 rounded-full text-xs <?= $user['role'] === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' ?>">
                                            <?= ucfirst($user['role']) ?>
                                        </span>
                                    </td>
                                    <td class="p-4">
                                        <span class="px-2 py-1 rounded-full text-xs <?= $user['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                            <?= ucfirst($user['status']) ?>
                                        </span>
                                    </td>
                                    <td class="p-4 text-sm text-gray-500">
                                        <?= $user['last_login'] ? date('d/m/Y H:i', strtotime($user['last_login'])) : 'Belum pernah' ?>
                                    </td>
                                    <td class="p-4">
                                        <div class="flex gap-2">
                                            <button onclick="viewUser(<?= $user['id'] ?>)" class="text-blue-600 hover:text-blue-800" title="Lihat Detail">
                                                <i class="ri-eye-line"></i>
                                            </button>
                                            <button onclick="editUser(<?= $user['id'] ?>)" class="text-green-600 hover:text-green-800" title="Edit">
                                                <i class="ri-edit-line"></i>
                                            </button>
                                            <?php if ($user['role'] !== 'admin'): ?>
                                                <button onclick="toggleStatus(<?= $user['id'] ?>, '<?= $user['status'] ?>')" class="text-orange-600 hover:text-orange-800" title="Toggle Status">
                                                    <i class="ri-toggle-line"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="p-8 text-center text-gray-500">
                                    <i class="ri-user-line text-4xl mb-2"></i>
                                    <p>Belum ada pengguna</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function viewUser(id) {
            // Redirect to user detail page
            window.location.href = '/admin/user/' + id;
        }

        function editUser(id) {
            // Redirect to edit user page
            window.location.href = '<?= base_url('admin/users/') ?>' + id + '/edit';
        }

        function toggleStatus(id, currentStatus) {
            const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
            if (confirm(`Apakah Anda yakin ingin mengubah status pengguna menjadi ${newStatus}?`)) {
                // Create form data
                const formData = new FormData();
                formData.append('user_id', id);
                
                fetch('/admin/toggle-user-status', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Status berhasil diubah');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat mengubah status');
                });
            }
        }

        // Filter functionality
        document.getElementById('roleFilter').addEventListener('change', filterUsers);
        document.getElementById('statusFilter').addEventListener('change', filterUsers);
        document.getElementById('searchInput').addEventListener('input', filterUsers);

        function filterUsers() {
            const role = document.getElementById('roleFilter').value;
            const status = document.getElementById('statusFilter').value;
            const search = document.getElementById('searchInput').value.toLowerCase();
            
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const userRole = row.querySelector('td:nth-child(4)').textContent.toLowerCase().trim();
                const userStatus = row.querySelector('td:nth-child(5)').textContent.toLowerCase().trim();
                const userName = row.querySelector('td:nth-child(1)').textContent.toLowerCase();
                const userEmail = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                
                const roleMatch = !role || userRole.includes(role);
                const statusMatch = !status || userStatus.includes(status);
                const searchMatch = !search || userName.includes(search) || userEmail.includes(search);
                
                if (roleMatch && statusMatch && searchMatch) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>
