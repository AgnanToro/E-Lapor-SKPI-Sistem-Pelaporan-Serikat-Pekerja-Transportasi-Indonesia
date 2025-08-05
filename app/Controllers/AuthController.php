<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class AuthController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form', 'url']);
    }

    public function login()
    {
        // Jika sudah login, redirect ke dashboard sesuai role
        if (session()->get('isLoggedIn')) {
            $role = session()->get('role');
            return redirect()->to($role === 'admin' ? '/admin/dashboard' : '/user/dashboard');
        }

        return view('auth/login');
    }

    public function attemptLogin()
    {
        $rules = [
            'login'    => 'required',
            'password' => 'required|min_length[6]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $login = $this->request->getPost('login');
        $password = $this->request->getPost('password');

        // Cari user berdasarkan email atau username
        $user = $this->userModel->getUserByEmailOrUsername($login);

        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'Email/Username tidak ditemukan');
        }

        // Verifikasi password
        if (!password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Password salah');
        }

        // Cek status user
        if ($user['status'] !== 'active') {
            return redirect()->back()->withInput()->with('error', 'Akun Anda tidak aktif');
        }

        // Update last login
        $this->userModel->updateLastLogin($user['id']);

        // Set session
        $sessionData = [
            'user_id'    => $user['id'],
            'username'   => $user['username'],
            'email'      => $user['email'],
            'full_name'  => $user['full_name'],
            'role'       => $user['role'],
            'isLoggedIn' => true
        ];

        session()->set($sessionData);

        // Redirect berdasarkan role
        if ($user['role'] === 'admin') {
            return redirect()->to('/admin/dashboard')->with('success', 'Selamat datang, ' . $user['full_name']);
        } else {
            return redirect()->to('/user/dashboard')->with('success', 'Selamat datang, ' . $user['full_name']);
        }
    }

    public function register()
    {
        return view('auth/register');
    }

    public function attemptRegister()
    {
        $rules = [
            'username'  => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'email'     => 'required|valid_email|is_unique[users.email]',
            'password'  => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
            'full_name' => 'required|min_length[3]|max_length[100]',
            'phone'     => 'permit_empty|min_length[10]|max_length[15]'
        ];

        $messages = [
            'username' => [
                'required' => 'Username harus diisi',
                'min_length' => 'Username minimal 3 karakter',
                'max_length' => 'Username maksimal 50 karakter',
                'is_unique' => 'Username sudah digunakan'
            ],
            'email' => [
                'required' => 'Email harus diisi',
                'valid_email' => 'Format email tidak valid',
                'is_unique' => 'Email sudah terdaftar'
            ],
            'password' => [
                'required' => 'Password harus diisi',
                'min_length' => 'Password minimal 6 karakter'
            ],
            'confirm_password' => [
                'required' => 'Konfirmasi password harus diisi',
                'matches' => 'Konfirmasi password tidak sama'
            ],
            'full_name' => [
                'required' => 'Nama lengkap harus diisi',
                'min_length' => 'Nama lengkap minimal 3 karakter',
                'max_length' => 'Nama lengkap maksimal 100 karakter'
            ],
            'phone' => [
                'min_length' => 'Nomor telepon minimal 10 karakter',
                'max_length' => 'Nomor telepon maksimal 15 karakter'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'username'  => $this->request->getPost('username'),
            'email'     => $this->request->getPost('email'),
            'password'  => $this->request->getPost('password'),
            'full_name' => $this->request->getPost('full_name'),
            'phone'     => $this->request->getPost('phone'),
            'role'      => 'user',
            'status'    => 'active'
        ];

        if ($this->userModel->insert($data)) {
            return redirect()->to('/auth/login')->with('success', 'Registrasi berhasil! Silakan login.');
        } else {
            return redirect()->back()->withInput()->with('error', 'Registrasi gagal. Silakan coba lagi.');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth/login')->with('success', 'Anda telah logout');
    }

    public function forgotPassword()
    {
        return view('auth/forgot_password');
    }

    public function changePassword()
    {
        $email = $this->request->getPost('email');
        $newPassword = $this->request->getPost('new_password');
        $confirmPassword = $this->request->getPost('confirm_password');
        
        // Validasi input
        if (!$email || !$newPassword || !$confirmPassword) {
            return redirect()->back()->with('error', 'Semua field harus diisi');
        }

        // Cek password konfirmasi
        if ($newPassword !== $confirmPassword) {
            return redirect()->back()->with('error', 'Password dan konfirmasi password tidak sama');
        }

        // Cek panjang password
        if (strlen($newPassword) < 6) {
            return redirect()->back()->with('error', 'Password minimal 6 karakter');
        }

        try {
            // Gunakan database connection langsung untuk memastikan update berhasil
            $db = \Config\Database::connect();
            
            // Cek apakah email ada di database
            $user = $db->query("SELECT * FROM users WHERE email = ?", [$email])->getRow();

            if (!$user) {
                return redirect()->back()->with('error', 'Email tidak ditemukan di sistem');
            }

            // Hash password baru
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

            // Update password di database
            $result = $db->query("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?", [$hashedPassword, $user->id]);

            if ($result) {
                return redirect()->to('/auth/login')->with('success', 'Password berhasil diubah! Silakan login dengan password baru: ' . $newPassword);
            } else {
                return redirect()->back()->with('error', 'Gagal mengubah password. Silakan coba lagi.');
            }
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function sendResetLink()
    {
        $email = $this->request->getPost('email');
        
        if (!$email) {
            return redirect()->back()->with('error', 'Email harus diisi');
        }

        // Cek apakah email ada di database
        $userModel = new \App\Models\UserModel();
        $user = $userModel->where('email', $email)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Email tidak ditemukan di sistem');
        }

        // Generate reset token (untuk demo)
        $resetToken = bin2hex(random_bytes(32));
        
        // Simpan token ke database (untuk implementasi sesungguhnya)
        // $userModel->update($user['id'], ['reset_token' => $resetToken, 'reset_expires' => date('Y-m-d H:i:s', strtotime('+1 hour'))]);

        // DEMO MODE: Tampilkan token reset langsung di flash message
        $resetLink = base_url('auth/reset-password?token=' . $resetToken);
        
        return redirect()->back()->with('info', 
            'DEMO MODE: Fitur email belum aktif. Link reset password Anda adalah: <br><br>' .
            '<strong><a href="' . $resetLink . '" class="text-blue-600 hover:text-blue-800">' . $resetLink . '</a></strong><br><br>' .
            'Salin dan paste link ini ke browser baru untuk reset password.'
        );
    }

    public function showResetForm()
    {
        $token = $this->request->getGet('token');
        
        if (!$token) {
            return redirect()->to('/auth/forgot-password')->with('error', 'Token reset password tidak valid');
        }

        return view('auth/reset_password', ['token' => $token]);
    }

    public function resetPassword()
    {
        // Implementasi reset password bisa ditambahkan nanti
        return redirect()->to('/auth/login')->with('info', 'Fitur reset password akan segera tersedia');
    }
}
