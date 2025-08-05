<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Profil - E-Lapor SPTI' ?></title>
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
                <a href="/user/reports" class="flex items-center px-6 py-3 text-blue-200 hover:bg-blue-700 hover:text-white">
                    <i class="ri-file-list-3-line mr-3"></i> Riwayat Laporan
                </a>
                <a href="/user/profile" class="flex items-center px-6 py-3 bg-blue-700 text-white">
                    <i class="ri-user-line mr-3"></i> Profil
                </a>
                <a href="/auth/logout" class="flex items-center px-6 py-3 text-blue-200 hover:bg-blue-700 hover:text-white">
                    <i class="ri-logout-box-line mr-3"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-6">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Profil Saya</h2>
                <p class="text-gray-600">Kelola informasi pribadi Anda</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Profile Card -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-center">
                        <div class="w-24 h-24 bg-blue-500 rounded-full flex items-center justify-center text-white text-3xl font-bold mx-auto mb-4">
                            <?= strtoupper(substr($user['full_name'], 0, 1)) ?>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800"><?= esc($user['full_name']) ?></h3>
                        <p class="text-gray-600"><?= esc($user['email']) ?></p>
                        <span class="inline-block mt-2 px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                            <?= ucfirst($user['role']) ?>
                        </span>
                    </div>
                    
                    <div class="mt-6 space-y-3">
                        <div class="flex items-center text-gray-600">
                            <i class="ri-user-line w-5 h-5 mr-3"></i>
                            <span><?= esc($user['username']) ?></span>
                        </div>
                        <div class="flex items-center text-gray-600">
                            <i class="ri-phone-line w-5 h-5 mr-3"></i>
                            <span><?= esc($user['phone'] ?? 'Belum diisi') ?></span>
                        </div>
                        <div class="flex items-center text-gray-600">
                            <i class="ri-calendar-line w-5 h-5 mr-3"></i>
                            <span>Bergabung <?= date('d F Y', strtotime($user['created_at'])) ?></span>
                        </div>
                        <div class="flex items-center text-gray-600">
                            <i class="ri-time-line w-5 h-5 mr-3"></i>
                            <span>Login terakhir: <?= $user['last_login'] ? date('d F Y H:i', strtotime($user['last_login'])) : 'Belum pernah' ?></span>
                        </div>
                    </div>
                </div>

                <!-- Edit Form -->
                <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-6">Edit Profil</h3>
                    
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            <?= session()->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>

                    <form action="/user/update-profile" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                                <input type="text" id="full_name" name="full_name" value="<?= esc($user['full_name']) ?>" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>

                            <div>
                                <label for="username" class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                                <input type="text" id="username" name="username" value="<?= esc($user['username']) ?>" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                <input type="email" id="email" name="email" value="<?= esc($user['email']) ?>" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon</label>
                                <input type="text" id="phone" name="phone" value="<?= esc($user['phone'] ?? '') ?>" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                        </div>

                        <div class="mt-6">
                            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                <i class="ri-save-line mr-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Change Password -->
            <div class="mt-6 bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-6">Ubah Password</h3>
                
                <form action="/user/change-password" method="POST" class="max-w-md">
                    <?= csrf_field() ?>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">Password Saat Ini</label>
                            <input type="password" id="current_password" name="current_password" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                        </div>

                        <div>
                            <label for="new_password" class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                            <input type="password" id="new_password" name="new_password" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                        </div>

                        <div>
                            <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru</label>
                            <input type="password" id="confirm_password" name="confirm_password" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                        </div>

                        <div>
                            <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                                <i class="ri-lock-password-line mr-2"></i> Ubah Password
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
