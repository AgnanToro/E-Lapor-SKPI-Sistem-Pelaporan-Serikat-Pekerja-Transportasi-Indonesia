<?php

namespace App\Models;

use CodeIgniter\Model;

class ReportFileModel extends Model
{
    protected $table            = 'report_files';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'report_id',
        'file_name',
        'file_path',
        'file_size',
        'file_type'
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';

    // Validation
    protected $validationRules = [
        'report_id'  => 'required|numeric',
        'file_name'  => 'required|max_length[255]',
        'file_path'  => 'required|max_length[500]',
        'file_size'  => 'required|numeric',
        'file_type'  => 'required|max_length[50]',
    ];

    protected $validationMessages = [
        'report_id' => [
            'required' => 'Report ID harus diisi',
            'numeric' => 'Report ID harus berupa angka'
        ],
        'file_name' => [
            'required' => 'Nama file harus diisi',
            'max_length' => 'Nama file maksimal 255 karakter'
        ],
        'file_path' => [
            'required' => 'Path file harus diisi',
            'max_length' => 'Path file maksimal 500 karakter'
        ],
        'file_size' => [
            'required' => 'Ukuran file harus diisi',
            'numeric' => 'Ukuran file harus berupa angka'
        ],
        'file_type' => [
            'required' => 'Tipe file harus diisi',
            'max_length' => 'Tipe file maksimal 50 karakter'
        ]
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    public function getFilesByReportId($reportId)
    {
        return $this->where('report_id', $reportId)->findAll();
    }

    public function deleteFilesByReportId($reportId)
    {
        return $this->where('report_id', $reportId)->delete();
    }

    public function getTotalFileSize($reportId)
    {
        $result = $this->selectSum('file_size', 'total_size')
                      ->where('report_id', $reportId)
                      ->first();
        
        return $result['total_size'] ?? 0;
    }
}
