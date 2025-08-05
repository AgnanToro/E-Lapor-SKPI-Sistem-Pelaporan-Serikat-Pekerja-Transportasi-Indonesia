<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\ReportModel;
use App\Models\ReportFileModel;

class UserController extends BaseController
{
    protected $userModel;
    protected $reportModel;
    protected $reportFileModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->reportModel = new ReportModel();
        $this->reportFileModel = new ReportFileModel();
        helper(['form', 'url', 'filesystem']);
    }

    public function dashboard()
    {
        $userId = session()->get('user_id');
        
        // Get user statistics
        $stats = $this->reportModel->getReportStats($userId);
        
        // Get recent reports
        $recentReports = $this->reportModel->getReportsWithUser($userId, 5);
        
        // Get category statistics
        $categoryStats = $this->reportModel->getCategoryStats($userId);
        
        $data = [
            'title' => 'Dashboard User - E-Lapor SPTI',
            'stats' => $stats,
            'recentReports' => $recentReports,
            'categoryStats' => $categoryStats
        ];

        return view('user/dashboard', $data);
    }

    public function createReport()
    {
        $data = [
            'title' => 'Buat Laporan Baru - E-Lapor SPTI'
        ];

        return view('user/create_report', $data);
    }

    public function storeReport()
    {
        $rules = [
            'category'      => 'required|in_list[pelanggaran_upah,phk_sepihak,tidak_ada_jaminan_kesehatan,tidak_ada_keselamatan_kerja,pelecehan_diskriminasi,kecelakaan_kerja]',
            'title'         => 'required|min_length[5]|max_length[255]',
            'description'   => 'required|min_length[10]',
            'location'      => 'required|min_length[5]|max_length[255]',
            'incident_date' => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'user_id'       => session()->get('user_id'),
            'category'      => $this->request->getPost('category'),
            'title'         => $this->request->getPost('title'),
            'description'   => $this->request->getPost('description'),
            'location'      => $this->request->getPost('location'),
            'incident_date' => $this->request->getPost('incident_date'),
            'status'        => 'pending'
        ];

        $reportId = $this->reportModel->insert($data);

        if (!$reportId) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan laporan');
        }

        // Handle file upload
        $files = $this->request->getFiles();
        if (isset($files['files'])) {
            $this->handleFileUpload($files['files'], $reportId);
        }

        $report = $this->reportModel->find($reportId);
        $reportCode = is_array($report) ? $report['report_code'] : 'Unknown';
        return redirect()->to('/user/reports')->with('success', 'Laporan berhasil dibuat dengan ID: ' . $reportCode);
    }

    private function handleFileUpload($files, $reportId)
    {
        $uploadPath = FCPATH . 'uploads/reports/';
        
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        foreach ($files as $file) {
            if ($file->isValid() && !$file->hasMoved()) {
                $allowedTypes = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'];
                $maxSize = 10 * 1024 * 1024; // 10MB

                if ($file->getSize() > $maxSize) {
                    continue;
                }

                $extension = $file->getClientExtension();
                if (!in_array(strtolower($extension), $allowedTypes)) {
                    continue;
                }

                $newName = date('YmdHis') . '_' . $reportId . '_' . $file->getRandomName();
                $file->move($uploadPath, $newName);

                // Save to database
                $this->reportFileModel->insert([
                    'report_id' => $reportId,
                    'file_name' => $file->getClientName(),
                    'file_path' => 'uploads/reports/' . $newName,
                    'file_size' => $file->getSize(),
                    'file_type' => $file->getClientMimeType(),
                    'created_at' => date('Y-m-d H:i:s')
                ]);
            }
        }
    }

    public function reports()
    {
        $userId = session()->get('user_id');
        
        // Get filter parameters
        $status = $this->request->getGet('status');
        $category = $this->request->getGet('category');
        $search = $this->request->getGet('search');
        
        // Build query
        $builder = $this->reportModel->builder();
        $builder->select('reports.*, users.full_name as user_name')
                ->join('users', 'reports.user_id = users.id')
                ->where('reports.user_id', $userId);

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
                    ->groupEnd();
        }

        $builder->orderBy('reports.created_at', 'DESC');
        
        $reports = $builder->get()->getResultArray();

        $data = [
            'title' => 'Riwayat Laporan - E-Lapor SPTI',
            'reports' => $reports,
            'currentStatus' => $status,
            'currentCategory' => $category,
            'currentSearch' => $search
        ];

        return view('user/reports', $data);
    }

    public function reportDetail($id)
    {
        $userId = session()->get('user_id');
        
        // Get report with files, only for current user
        $report = $this->reportModel->where('user_id', $userId)->find($id);
        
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

        return view('user/report_detail', $data);
    }

    public function profile()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        $data = [
            'title' => 'Profil Saya - E-Lapor SPTI',
            'user' => $user
        ];

        return view('user/profile', $data);
    }

    public function updateProfile()
    {
        $userId = session()->get('user_id');
        
        $rules = [
            'full_name' => 'required|min_length[3]',
            'username' => 'required|min_length[3]|is_unique[users.username,id,' . $userId . ']',
            'email' => 'required|valid_email|is_unique[users.email,id,' . $userId . ']',
            'phone' => 'permit_empty|min_length[10]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Data tidak valid. Silakan periksa kembali.');
        }

        $data = [
            'full_name' => $this->request->getPost('full_name'),
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone')
        ];

        if ($this->userModel->update($userId, $data)) {
            return redirect()->back()->with('success', 'Profil berhasil diperbarui');
        }

        return redirect()->back()->with('error', 'Gagal memperbarui profil');
    }

    public function changePassword()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        $rules = [
            'current_password' => 'required',
            'new_password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[new_password]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Data tidak valid. Silakan periksa kembali.');
        }

        // Verify current password
        if (!password_verify($this->request->getPost('current_password'), $user['password'])) {
            return redirect()->back()->with('error', 'Password lama tidak benar');
        }

        // Update password
        $data = [
            'password' => password_hash($this->request->getPost('new_password'), PASSWORD_DEFAULT)
        ];

        if ($this->userModel->update($userId, $data)) {
            return redirect()->back()->with('success', 'Password berhasil diubah');
        }

        return redirect()->back()->with('error', 'Gagal mengubah password');
    }
}
