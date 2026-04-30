<?php

namespace App\Models;

use CodeIgniter\Model;

class InstansiModel extends Model
{
    protected $table = 'instansi';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['nama_instansi', 'kode_instansi', 'alamat', 'telepon'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation
    protected $validationRules = [
        'nama_instansi' => 'required|max_length[150]',
        'kode_instansi' => 'permit_empty|max_length[20]',
    ];
    protected $validationMessages = [];
    protected $skipValidation = false;

    public function getAll()
    {
        return $this->orderBy('nama_instansi', 'ASC')->findAll();
    }
}
