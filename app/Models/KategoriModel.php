<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriModel extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['nama_kategori', 'kode_kategori', 'deskripsi', 'status'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation
    protected $validationRules = [
        'nama_kategori' => 'required|max_length[100]',
        'kode_kategori' => 'permit_empty|max_length[20]',
    ];
    protected $validationMessages = [];
    protected $skipValidation = false;

    public function getAktif()
    {
        return $this->where('status', 'aktif')->orderBy('nama_kategori', 'ASC')->findAll();
    }
}
