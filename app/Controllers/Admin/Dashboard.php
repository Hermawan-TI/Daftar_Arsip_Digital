<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArsipModel;
use App\Models\KategoriModel;
use App\Models\InstansiModel;

class Dashboard extends BaseController
{
    protected $arsipModel;
    protected $kategoriModel;
    protected $instansiModel;

    public function __construct()
    {
        $this->arsipModel = new ArsipModel();
        $this->kategoriModel = new KategoriModel();
        $this->instansiModel = new InstansiModel();
    }

    public function index()
    {
        $arsipTerbaru = $this->arsipModel->getArsipWithRelations()
            ->orderBy('daftar_arsip.created_at', 'DESC')
            ->limit(10)
            ->find();
        
        // Add kategori to each arsip
        $arsipKategoriModel = new \App\Models\ArsipKategoriModel();
        foreach ($arsipTerbaru as &$arsip) {
            $kategoriList = $arsipKategoriModel->getKategoriByArsip($arsip['id']);
            $kategoriNames = array_column($kategoriList, 'nama_kategori');
            $arsip['nama_kategori'] = !empty($kategoriNames) ? implode(', ', $kategoriNames) : 'Tanpa Kategori';
        }
        
        $data = [
            'title' => 'Dashboard Admin',
            'total_arsip' => $this->arsipModel->where('status_daftar_arsip', 'aktif')->countAllResults(),
            'total_kategori' => $this->kategoriModel->where('status', 'aktif')->countAllResults(),
            'total_instansi' => $this->instansiModel->countAllResults(),
            'arsip_terbaru' => $arsipTerbaru,
        ];

        return view('admin/dashboard', $data);
    }
}
