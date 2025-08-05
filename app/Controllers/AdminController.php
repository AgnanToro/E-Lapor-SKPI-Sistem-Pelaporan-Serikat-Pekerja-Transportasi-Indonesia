<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\ReportModel;
use App\Models\ReportFileModel;

class AdminController extends BaseController
{
    protected $userModel;
    protected $reportModel;
    protected $reportFileModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->reportModel = new ReportModel();
        $this->reportFileModel = new ReportFileModel();
        helper(['form', 'url', 'session']);
    }

    public function dashboard()
    {
        // Get all statistics with simple query
        $pending = $this->reportModel->where('status', 'pending')->countAllResults();
        $processing = $this->reportModel->where('status', 'processing')->countAllResults();
        $completed = $this->reportModel->where('status', 'completed')->countAllResults();
        $rejected = $this->reportModel->where('status', 'rejected')->countAllResults();
        
        $stats = [
            'pending' => $pending,
            'processing' => $processing,
            'completed' => $completed,
            'rejected' => $rejected,
            'total' => $pending + $processing + $completed + $rejected
        ];
        
        // Get recent reports
        $recentReports = $this->reportModel->getReportsWithUser(null, 10);
        
        // Get category statistics
        $categoryStats = $this->reportModel->getCategoryStats();
        
        // Get monthly statistics for chart
        $monthlyStats = $this->reportModel->getMonthlyStats();
        
        // Get user statistics
        $totalUsers = $this->userModel->where('role', 'user')->countAllResults();
        $activeUsers = $this->userModel->where('role', 'user')
                                      ->groupStart()
                                          ->where('status', 'active')
                                          ->orWhere('status IS NULL')
                                      ->groupEnd()
                                      ->countAllResults();

        $data = [
            'title' => 'Dashboard Admin - E-Lapor SPTI',
            'stats' => $stats,
            'recentReports' => $recentReports,
            'categoryStats' => $categoryStats,
            'monthlyStats' => $monthlyStats,
            'totalUsers' => $totalUsers,
            'activeUsers' => $activeUsers
        ];

        return view('admin/dashboard', $data);
    }

    public function reports()
    {
        // Get filter parameters
        $status = $this->request->getGet('status');
        $category = $this->request->getGet('category');
        $search = $this->request->getGet('search');
        
        // Build query
        $builder = $this->reportModel->builder();
        $builder->select('reports.id, reports.report_code, reports.user_id, reports.category, reports.title, reports.description, reports.location, reports.incident_date, reports.status, reports.admin_response, reports.processed_by, reports.processed_at, reports.created_at, reports.updated_at, users.full_name as user_name, users.email as user_email')
                ->join('users', 'reports.user_id = users.id');

        if ($status) {
            $builder->where('reports.status', $status);
        }

        if ($category) {
            $builder->where('reports.category', $category);
        }

        if ($search) {
            $builder->groupStart()
                    ->like('reports.title', $search)
                    ->orLike('reports.description', $search)
                    ->orLike('reports.location', $search)
                    ->orLike('users.full_name', $search)
                    ->groupEnd();
        }

        $builder->orderBy('reports.created_at', 'DESC');
        
        $reports = $builder->get()->getResultArray();

        $data = [
            'title' => 'Kelola Laporan - E-Lapor SPTI',
            'reports' => $reports,
            'currentStatus' => $status,
            'currentCategory' => $category,
            'currentSearch' => $search
        ];

        return view('admin/reports', $data);
    }

    public function reportDetail($id)
    {
        // Get report detail with user info
        $report = $this->reportModel->select('reports.*, users.full_name as user_name, users.email as user_email')
                                   ->join('users', 'users.id = reports.user_id')
                                   ->find($id);

        if (!$report) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Laporan tidak ditemukan');
        }

        // Get report files
        $files = $this->reportFileModel->where('report_id', $id)->findAll();

        $data = [
            'title' => 'Detail Laporan - E-Lapor SPTI',
            'report' => $report,
            'files' => $files
        ];

        return view('admin/report_detail', $data);
    }

    public function editReport($id)
    {
        $report = $this->reportModel->find($id);

        if (!$report) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Laporan tidak ditemukan');
        }

        $data = [
            'title' => 'Edit Laporan - E-Lapor SPTI',
            'report' => $report
        ];

        return view('admin/edit_report', $data);
    }

    public function updateReport($id)
    {
        $report = $this->reportModel->find($id);
        
        if (!$report) {
            return redirect()->back()->with('error', 'Laporan tidak ditemukan');
        }

        $data = [
            'status' => $this->request->getPost('status'),
            'admin_response' => $this->request->getPost('admin_response'),
            'processed_by' => session()->get('user_id'),
            'processed_at' => date('Y-m-d H:i:s')
        ];

        if ($this->reportModel->update($id, $data)) {
            return redirect()->to('/admin/reports')->with('success', 'Laporan berhasil diupdate');
        }

        return redirect()->back()->with('error', 'Gagal mengupdate laporan');
    }

    public function updateReportStatus()
    {
        $id = $this->request->getPost('id');
        $status = $this->request->getPost('status');
        $response = $this->request->getPost('response');

        $updateData = ['status' => $status];
        
        if (!empty($response)) {
            $updateData['admin_response'] = $response;
        }
        
        if ($status !== 'pending') {
            $updateData['processed_at'] = date('Y-m-d H:i:s');
        }

        if ($this->reportModel->update($id, $updateData)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Status berhasil diperbarui']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal memperbarui status']);
    }

    public function getReportStats()
    {
        $stats = [
            'pending' => $this->reportModel->where('status', 'pending')->countAllResults(),
            'processing' => $this->reportModel->where('status', 'processing')->countAllResults(),
            'completed' => $this->reportModel->where('status', 'completed')->countAllResults(),
            'rejected' => $this->reportModel->where('status', 'rejected')->countAllResults()
        ];
        
        return $this->response->setJSON($stats);
    }

    public function users()
    {
        $search = $this->request->getGet('search');
        $status = $this->request->getGet('status');
        
        $builder = $this->userModel->builder();
        $builder->where('role', 'user');

        if ($status) {
            $builder->where('status', $status);
        }

        if ($search) {
            $builder->groupStart()
                    ->like('full_name', $search)
                    ->orLike('email', $search)
                    ->orLike('username', $search)
                    ->groupEnd();
        }

        $builder->orderBy('created_at', 'DESC');
        $users = $builder->get()->getResultArray();

        // Get user stats
        $stats = [
            'total' => $this->userModel->where('role', 'user')->countAllResults(),
            'active' => $this->userModel->where('role', 'user')->where('status', 'active')->countAllResults(),
            'inactive' => $this->userModel->where('role', 'user')->where('status', 'inactive')->countAllResults()
        ];

        $data = [
            'title' => 'Kelola Pengguna - E-Lapor SPTI',
            'users' => $users,
            'stats' => $stats,
            'currentSearch' => $search,
            'currentStatus' => $status
        ];

        return view('admin/users', $data);
    }

    public function userDetail($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('User not found');
        }

        // Get user statistics
        $userStats = [
            'total_reports' => $this->reportModel->where('user_id', $id)->countAllResults(),
            'pending_reports' => $this->reportModel->where('user_id', $id)->where('status', 'pending')->countAllResults(),
            'processing_reports' => $this->reportModel->where('user_id', $id)->where('status', 'processing')->countAllResults(),
            'completed_reports' => $this->reportModel->where('user_id', $id)->where('status', 'completed')->countAllResults(),
            'rejected_reports' => $this->reportModel->where('user_id', $id)->where('status', 'rejected')->countAllResults()
        ];

        // Get recent reports
        $recentReports = $this->reportModel->where('user_id', $id)->orderBy('created_at', 'DESC')->limit(5)->findAll();

        $data = [
            'title' => 'Detail Pengguna - ' . $user['full_name'],
            'user' => $user,
            'userStats' => $userStats,
            'recentReports' => $recentReports
        ];

        return view('admin/user_detail', $data);
    }

    public function editUser($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('User not found');
        }

        $data = [
            'title' => 'Edit Pengguna - ' . $user['full_name'],
            'user' => $user
        ];

        return view('admin/user_edit', $data);
    }

    public function updateUser($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->back()->with('error', 'User tidak ditemukan');
        }

        $rules = [
            'username' => "required|min_length[3]|max_length[50]|is_unique[users.username,id,$id]",
            'email' => "required|valid_email|is_unique[users.email,id,$id]",
            'full_name' => 'required|min_length[3]|max_length[100]',
            'phone' => 'permit_empty|min_length[10]|max_length[15]',
            'role' => 'required|in_list[admin,user]',
            'status' => 'required|in_list[active,inactive]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'full_name' => $this->request->getPost('full_name'),
            'phone' => $this->request->getPost('phone'),
            'role' => $this->request->getPost('role'),
            'status' => $this->request->getPost('status')
        ];

        // Update password if provided
        $newPassword = $this->request->getPost('password');
        if (!empty($newPassword)) {
            if (strlen($newPassword) < 6) {
                return redirect()->back()->withInput()->with('error', 'Password minimal 6 karakter');
            }
            $updateData['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        if ($this->userModel->update($id, $updateData)) {
            return redirect()->to(base_url('admin/users/' . $id))->with('success', 'Data pengguna berhasil diperbarui');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data pengguna');
        }
    }

    public function toggleUserStatus()
    {
        $userId = $this->request->getPost('user_id');
        $user = $this->userModel->find($userId);

        if (!$user || $user['role'] === 'admin') {
            return $this->response->setJSON(['success' => false, 'message' => 'User tidak valid']);
        }

        $newStatus = $user['status'] === 'active' ? 'inactive' : 'active';
        
        if ($this->userModel->update($userId, ['status' => $newStatus])) {
            return $this->response->setJSON([
                'success' => true, 
                'message' => 'Status user berhasil diubah',
                'new_status' => $newStatus
            ]);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal mengubah status']);
    }

    public function downloadFile($fileId)
    {
        $file = $this->reportFileModel->find($fileId);
        
        if (!$file || !file_exists($file['file_path'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('File tidak ditemukan');
        }

        return $this->response->download($file['file_path'], null)->setFileName($file['file_name']);
    }

    public function exportReports()
    {
        $format = $this->request->getGet('format') ?? 'csv';
        $status = $this->request->getGet('status');
        $category = $this->request->getGet('category');
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');

        // Build query
        $builder = $this->reportModel->builder();
        $builder->select('reports.*, users.full_name as user_name, users.email as user_email')
                ->join('users', 'reports.user_id = users.id');

        if ($status) {
            $builder->where('reports.status', $status);
        }

        if ($category) {
            $builder->where('reports.category', $category);
        }

        if ($startDate && $endDate) {
            $builder->where('reports.created_at >=', $startDate)
                   ->where('reports.created_at <=', $endDate . ' 23:59:59');
        }

        $builder->orderBy('reports.created_at', 'DESC');
        $reports = $builder->get()->getResultArray();

        if ($format === 'csv') {
            return $this->exportToCsv($reports);
        } else {
            // For now, default to CSV. Excel export can be implemented later
            return $this->exportToCsv($reports);
        }
    }

    private function exportToCsv($reports)
    {
        $filename = 'laporan_spti_' . date('Y-m-d_H-i-s') . '.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // Header
        fputcsv($output, [
            'Kode Laporan',
            'Nama Pelapor',
            'Email',
            'Kategori',
            'Judul',
            'Lokasi',
            'Tanggal Kejadian',
            'Status',
            'Tanggal Dibuat'
        ]);
        
        // Data
        foreach ($reports as $report) {
            fputcsv($output, [
                $report['report_code'],
                $report['user_name'],
                $report['user_email'],
                $this->getCategoryName($report['category']),
                $report['title'],
                $report['location'],
                $report['incident_date'],
                $this->getStatusName($report['status']),
                $report['created_at']
            ]);
        }
        
        fclose($output);
        exit;
    }

    private function getCategoryName($category)
    {
        $categories = [
            'wage' => 'Pelanggaran Upah Minimum',
            'termination' => 'PHK Sepihak',
            'health' => 'Tidak Ada Jaminan Kesehatan',
            'safety' => 'Tidak Ada Keselamatan Kerja',
            'harassment' => 'Pelecehan atau Diskriminasi',
            'accident' => 'Kecelakaan di Tempat Kerja'
        ];
        
        return $categories[$category] ?? $category;
    }

    private function getStatusName($status)
    {
        $statuses = [
            'pending' => 'Menunggu',
            'processing' => 'Diproses',
            'completed' => 'Selesai',
            'rejected' => 'Ditolak'
        ];
        
        return $statuses[$status] ?? $status;
    }
}
