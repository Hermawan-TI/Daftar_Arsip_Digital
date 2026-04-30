<?php

namespace App\Models;

use CodeIgniter\Model;

class LogAksesModel extends Model
{
    protected $table = 'log_akses';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['arsip_id', 'tipe_akses', 'ip_address', 'user_agent'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = '';

    public function logAccess($arsipId, $tipeAkses = 'view')
    {
        $request = \Config\Services::request();
        
        $data = [
            'arsip_id' => $arsipId,
            'tipe_akses' => $tipeAkses,
            'ip_address' => $request->getIPAddress(),
            'user_agent' => $request->getUserAgent()->getAgentString(),
        ];

        return $this->insert($data);
    }
}
