<?php

namespace App\Models;

use CodeIgniter\Model;

class ArsipModel extends Model
{
    protected $table = 'daftar_arsip';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'judul', 'nomor_daftar_arsip', 'tahun', 'kategori_id', 'instansi_id',
        'deskripsi', 'kata_kunci', 'nama_file', 'file_path', 'tipe_file',
        'ukuran_file', 'status_daftar_arsip', 'jumlah_akses',
        'uploaded_by'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation
    protected $validationRules = [
        'judul' => 'required|max_length[255]',
        'tahun' => 'required|max_length[50]',
        'kategori_id' => 'permit_empty|numeric',
        'instansi_id' => 'permit_empty|numeric',
    ];
    protected $validationMessages = [];
    protected $skipValidation = false;

    public function getArsipWithRelations($id = null)
    {
        $this->select('daftar_arsip.*, instansi.nama_instansi, admin.nama_lengkap as uploader');
        $this->join('instansi', 'instansi.id = daftar_arsip.instansi_id', 'left');
        $this->join('admin', 'admin.id = daftar_arsip.uploaded_by', 'left');
        
        if ($id !== null) {
            $arsip = $this->find($id);
            if ($arsip) {
                // Get categories for this arsip
                $arsipKategoriModel = new \App\Models\ArsipKategoriModel();
                $arsip['kategori_list'] = $arsipKategoriModel->getKategoriByArsip($id);
                
                // Create comma-separated kategori names for backward compatibility
                $kategoriNames = array_column($arsip['kategori_list'], 'nama_kategori');
                $arsip['nama_kategori'] = !empty($kategoriNames) ? implode(', ', $kategoriNames) : null;
            }
            return $arsip;
        }
        
        return $this;
    }

    public function searchArsip($keyword = '', $filters = [])
    {
        $this->select('daftar_arsip.*, instansi.nama_instansi, admin.nama_lengkap as uploader');
        $this->join('instansi', 'instansi.id = daftar_arsip.instansi_id', 'left');
        $this->join('admin', 'admin.id = daftar_arsip.uploaded_by', 'left');
        
        // Only show aktif archives on public website
        $this->where('daftar_arsip.status_daftar_arsip', 'aktif');

        if (!empty($keyword)) {
            $this->groupStart()
                ->like('daftar_arsip.judul', $keyword)
                ->orLike('daftar_arsip.nomor_daftar_arsip', $keyword)
                ->orLike('daftar_arsip.deskripsi', $keyword)
                ->orLike('daftar_arsip.kata_kunci', $keyword)
                ->groupEnd();
        }

        if (!empty($filters['tahun'])) {
            $this->where('daftar_arsip.tahun', $filters['tahun']);
        }

        if (!empty($filters['kategori_id'])) {
            // Join with arsip_kategori for filtering
            $this->join('arsip_kategori', 'arsip_kategori.daftar_arsip_id = daftar_arsip.id', 'inner');
            $this->where('arsip_kategori.kategori_id', $filters['kategori_id']);
            $this->groupBy('daftar_arsip.id');
        }

        if (!empty($filters['instansi_id'])) {
            $this->where('daftar_arsip.instansi_id', $filters['instansi_id']);
        }

        return $this;
    }

    public function incrementAkses($id)
    {
        $this->set('jumlah_akses', 'jumlah_akses+1', false)->where('id', $id)->update();
    }

    public function getStatistik()
    {
        $arsipKategoriModel = new \App\Models\ArsipKategoriModel();
        
        $terbaru = $this->select('daftar_arsip.*, instansi.nama_instansi, admin.nama_lengkap as uploader')
            ->join('instansi', 'instansi.id = daftar_arsip.instansi_id', 'left')
            ->join('admin', 'admin.id = daftar_arsip.uploaded_by', 'left')
            ->where('daftar_arsip.status_daftar_arsip', 'aktif')
            ->orderBy('daftar_arsip.created_at', 'DESC')
            ->limit(5)
            ->find();
            
        // Add kategori to terbaru
        foreach ($terbaru as &$arsip) {
            $kategoriList = $arsipKategoriModel->getKategoriByArsip($arsip['id']);
            $kategoriNames = array_column($kategoriList, 'nama_kategori');
            $arsip['nama_kategori'] = !empty($kategoriNames) ? implode(', ', $kategoriNames) : null;
        }
        
        $populer = $this->select('daftar_arsip.*, instansi.nama_instansi, admin.nama_lengkap as uploader')
            ->join('instansi', 'instansi.id = daftar_arsip.instansi_id', 'left')
            ->join('admin', 'admin.id = daftar_arsip.uploaded_by', 'left')
            ->where('daftar_arsip.status_daftar_arsip', 'aktif')
            ->orderBy('daftar_arsip.jumlah_akses', 'DESC')
            ->limit(5)
            ->find();
            
        // Add kategori to populer
        foreach ($populer as &$arsip) {
            $kategoriList = $arsipKategoriModel->getKategoriByArsip($arsip['id']);
            $kategoriNames = array_column($kategoriList, 'nama_kategori');
            $arsip['nama_kategori'] = !empty($kategoriNames) ? implode(', ', $kategoriNames) : null;
        }
        
        return [
            'total_arsip' => $this->where('status_daftar_arsip', 'aktif')->countAllResults(),
            'arsip_terbaru' => $terbaru,
            'arsip_populer' => $populer,
        ];
    }

    public function getTahunList()
    {
        return $this->select('tahun')
            ->groupBy('tahun')
            ->orderBy('tahun', 'DESC')
            ->findAll();
    }
}
