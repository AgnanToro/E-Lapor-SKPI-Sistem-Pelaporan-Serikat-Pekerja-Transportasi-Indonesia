<?php

namespace App\Models;

use CodeIgniter\Model;

class ReportModel extends Model
{
    protected $table            = 'reports';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'report_code',
        'user_id',
        'category',
        'title',
        'description',
        'location',
        'incident_date',
        'status',
        'admin_response',
        'processed_by',
        'processed_at'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'user_id'       => 'required|numeric',
        'category'      => 'required|in_list[pelanggaran_upah,phk_sepihak,tidak_ada_jaminan_kesehatan,tidak_ada_keselamatan_kerja,pelecehan_diskriminasi,kecelakaan_kerja]',
        'title'         => 'required|min_length[5]|max_length[255]',
        'description'   => 'required|min_length[10]',
        'location'      => 'required|min_length[5]|max_length[255]',
        'incident_date' => 'required|valid_date',
    ];

    protected $validationMessages = [
        'user_id' => [
            'required' => 'User ID harus diisi',
            'numeric' => 'User ID harus berupa angka'
        ],
        'category' => [
            'required' => 'Kategori harus dipilih',
            'in_list' => 'Kategori tidak valid'
        ],
        'title' => [
            'required' => 'Judul laporan harus diisi',
            'min_length' => 'Judul laporan minimal 5 karakter',
            'max_length' => 'Judul laporan maksimal 255 karakter'
        ],
        'description' => [
            'required' => 'Deskripsi laporan harus diisi',
            'min_length' => 'Deskripsi laporan minimal 10 karakter'
        ],
        'location' => [
            'required' => 'Lokasi kejadian harus diisi',
            'min_length' => 'Lokasi kejadian minimal 5 karakter',
            'max_length' => 'Lokasi kejadian maksimal 255 karakter'
        ],
        'incident_date' => [
            'required' => 'Tanggal kejadian harus diisi',
            'valid_date' => 'Format tanggal tidak valid'
        ]
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['generateReportCode'];

    protected function generateReportCode(array $data)
    {
        if (!isset($data['data']['report_code'])) {
            $data['data']['report_code'] = $this->createReportCode();
        }
        return $data;
    }

    private function createReportCode()
    {
        $prefix = 'LP';
        $year = date('Y');
        $month = date('m');
        
        // Get last report number for this month
        $lastReport = $this->like('report_code', $prefix . $year . $month, 'after')
                          ->orderBy('id', 'DESC')
                          ->first();
        
        if ($lastReport) {
            $lastNumber = (int) substr($lastReport['report_code'], -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return $prefix . $year . $month . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    public function getReportsWithUser($userId = null, $limit = null, $status = null)
    {
        $builder = $this->db->table('reports r')
                           ->select('r.id, r.report_code, r.user_id, r.category, r.title, r.description, r.location, r.incident_date, r.status, r.admin_response, r.processed_by, r.processed_at, r.created_at, r.updated_at, u.full_name as user_name, u.email as user_email')
                           ->join('users u', 'r.user_id = u.id');

        if ($userId) {
            $builder->where('r.user_id', $userId);
        }

        if ($status) {
            $builder->where('r.status', $status);
        }

        $builder->orderBy('r.created_at', 'DESC');

        if ($limit) {
            $builder->limit($limit);
        }

        return $builder->get()->getResultArray();
    }

    public function getReportStats($userId = null)
    {        
        if ($userId) {
            $pending = $this->where('user_id', $userId)->where('status', 'pending')->countAllResults();
            $processing = $this->where('user_id', $userId)->where('status', 'processing')->countAllResults();
            $completed = $this->where('user_id', $userId)->where('status', 'completed')->countAllResults();
            $rejected = $this->where('user_id', $userId)->where('status', 'rejected')->countAllResults();
        } else {
            $pending = $this->where('status', 'pending')->countAllResults();
            $processing = $this->where('status', 'processing')->countAllResults();
            $completed = $this->where('status', 'completed')->countAllResults();
            $rejected = $this->where('status', 'rejected')->countAllResults();
        }

        $stats = [
            'pending' => $pending,
            'processing' => $processing,
            'completed' => $completed,
            'rejected' => $rejected,
        ];

        $stats['total'] = array_sum($stats);
        
        return $stats;
    }

    public function getCategoryStats($userId = null)
    {
        $builder = $this->db->table('reports')
                           ->select('category, COUNT(*) as count')
                           ->groupBy('category');
        
        if ($userId) {
            $builder->where('user_id', $userId);
        }

        return $builder->get()->getResultArray();
    }

    public function getMonthlyStats($year = null)
    {
        if (!$year) {
            $year = date('Y');
        }

        return $this->db->table('reports')
                       ->select('MONTH(created_at) as month, COUNT(*) as count')
                       ->where('YEAR(created_at)', $year)
                       ->groupBy('MONTH(created_at)')
                       ->orderBy('month')
                       ->get()
                       ->getResultArray();
    }

    public function updateStatus($id, $status, $adminId = null, $response = null)
    {
        $data = [
            'status' => $status,
            'processed_by' => $adminId,
            'processed_at' => date('Y-m-d H:i:s')
        ];

        if ($response) {
            $data['admin_response'] = $response;
        }

        return $this->update($id, $data);
    }

    public function getReportDetail($id)
    {
        return $this->db->table('reports r')
                       ->select('r.*, u.full_name as user_name, u.email as user_email, u.phone as user_phone, a.full_name as admin_name')
                       ->join('users u', 'r.user_id = u.id')
                       ->join('users a', 'r.processed_by = a.id', 'left')
                       ->where('r.id', $id)
                       ->get()
                       ->getRowArray();
    }
}
