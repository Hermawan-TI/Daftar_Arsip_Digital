<?php

namespace App\Models;

use CodeIgniter\Model;

class LogAktivitasModel extends Model
{
    protected $table = 'log_aktivitas';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['admin_id', 'aktivitas', 'deskripsi', 'arsip_id', 'ip_address', 'user_agent'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = '';

    public function logActivity($adminId, $aktivitas, $deskripsi = '', $arsipId = null)
    {
        $request = \Config\Services::request();
        
        $data = [
            'admin_id' => $adminId,
            'aktivitas' => $aktivitas,
            'deskripsi' => $deskripsi,
            'arsip_id' => $arsipId,
            'ip_address' => $request->getIPAddress(),
            'user_agent' => $request->getUserAgent()->getAgentString(),
        ];

        return $this->insert($data);
    }

    public function getLogWithAdmin($limit = 50)
    {
        return $this->select('log_aktivitas.*, admin.nama_lengkap, admin.username')
            ->join('admin', 'admin.id = log_aktivitas.admin_id', 'left')
            ->orderBy('log_aktivitas.created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}
