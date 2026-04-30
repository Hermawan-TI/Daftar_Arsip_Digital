<?php

namespace App\Models;

use CodeIgniter\Model;

class ArsipKategoriModel extends Model
{
    protected $table = 'arsip_kategori';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['daftar_arsip_id', 'kategori_id', 'created_at'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';

    public function getKategoriByArsip($arsipId)
    {
        return $this->select('kategori.*')
            ->join('kategori', 'kategori.id = arsip_kategori.kategori_id')
            ->where('arsip_kategori.daftar_arsip_id', $arsipId)
            ->findAll();
    }

    public function deleteByArsip($arsipId)
    {
        return $this->where('daftar_arsip_id', $arsipId)->delete();
    }

    public function saveKategoriForArsip($arsipId, $kategoriIds)
    {
        // Delete existing
        $this->deleteByArsip($arsipId);

        // Insert new
        if (!empty($kategoriIds)) {
            $data = [];
            foreach ($kategoriIds as $kategoriId) {
                $data[] = [
                    'daftar_arsip_id' => $arsipId,
                    'kategori_id' => $kategoriId,
                    'created_at' => date('Y-m-d H:i:s'),
                ];
            }
            return $this->insertBatch($data);
        }

        return true;
    }
}
