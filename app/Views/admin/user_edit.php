<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Edit Pengguna - E-Lapor SPTI' ?></title>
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
                    <h2 class="text-2xl font-bold text-gray-800">Edit Pengguna</h2>
                    <p class="text-gray-600">Ubah informasi pengguna sistem</p>
                </div>
                <a href="<?= base_url('admin/users/' . $user['id']) ?>" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                    <i class="ri-arrow-left-line mr-2"></i> Kembali
                </a>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-lg shadow p-6">
                <form action="<?= base_url('admin/users/' . $user['id'] . '/update') ?>" method="POST">
                    <?= csrf_field() ?>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Username -->
                        <div>
                            <label for="username" class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                            <input type="text" id="username" name="username" value="<?= old('username', $user['username']) ?>" 
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            <?php if (isset($errors['username'])): ?>
                                <p class="text-red-500 text-sm mt-1"><?= $errors['username'] ?></p>
                            <?php endif; ?>
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" id="email" name="email" value="<?= old('email', $user['email']) ?>" 
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            <?php if (isset($errors['email'])): ?>
                                <p class="text-red-500 text-sm mt-1"><?= $errors['email'] ?></p>
                            <?php endif; ?>
                        </div>

                        <!-- Full Name -->
                        <div>
                            <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text" id="full_name" name="full_name" value="<?= old('full_name', $user['full_name']) ?>" 
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            <?php if (isset($errors['full_name'])): ?>
                                <p class="text-red-500 text-sm mt-1"><?= $errors['full_name'] ?></p>
                            <?php endif; ?>
                        </div>

                        <!-- Phone -->
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon</label>
                            <input type="text" id="phone" name="phone" value="<?= old('phone', $user['phone']) ?>" 
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <?php if (isset($errors['phone'])): ?>
                                <p class="text-red-500 text-sm mt-1"><?= $errors['phone'] ?></p>
                            <?php endif; ?>
                        </div>

                        <!-- Role -->
                        <div>
                            <label for="role" class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                            <select id="role" name="role" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                <option value="user" <?= old('role', $user['role']) === 'user' ? 'selected' : '' ?>>User</option>
                                <option value="admin" <?= old('role', $user['role']) === 'admin' ? 'selected' : '' ?>>Admin</option>
                            </select>
                            <?php if (isset($errors['role'])): ?>
                                <p class="text-red-500 text-sm mt-1"><?= $errors['role'] ?></p>
                            <?php endif; ?>
                        </div>

                        <!-- Status -->
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select id="status" name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                <option value="active" <?= old('status', $user['status']) === 'active' ? 'selected' : '' ?>>Aktif</option>
                                <option value="inactive" <?= old('status', $user['status']) === 'inactive' ? 'selected' : '' ?>>Tidak Aktif</option>
                            </select>
                            <?php if (isset($errors['status'])): ?>
                                <p class="text-red-500 text-sm mt-1"><?= $errors['status'] ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Password (Optional) -->
                    <div class="mt-6">
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password Baru (Opsional)</label>
                        <input type="password" id="password" name="password" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Kosongkan jika tidak ingin mengubah password">
                        <p class="text-sm text-gray-500 mt-1">Minimal 6 karakter. Kosongkan jika tidak ingin mengubah password.</p>
                        <?php if (isset($errors['password'])): ?>
                            <p class="text-red-500 text-sm mt-1"><?= $errors['password'] ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="mt-8 flex space-x-4">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <i class="ri-save-line mr-2"></i> Simpan Perubahan
                        </button>
                        <a href="<?= base_url('admin/users/' . $user['id']) ?>" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500">
                            <i class="ri-close-line mr-2"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
