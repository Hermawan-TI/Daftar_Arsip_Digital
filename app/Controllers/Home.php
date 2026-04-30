<?php

namespace App\Controllers;

use App\Models\ArsipModel;
use App\Models\KategoriModel;
use App\Models\InstansiModel;

class Home extends BaseController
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
        $page = $this->request->getGet('page') ?? 1;
        $perPage = 10;
        
        // Get arsip terbaru with pagination
        $arsipKategoriModel = new \App\Models\ArsipKategoriModel();
        
        $builder = $this->arsipModel
            ->select('daftar_arsip.*, instansi.nama_instansi, admin.nama_lengkap as uploader')
            ->join('instansi', 'instansi.id = daftar_arsip.instansi_id', 'left')
            ->join('admin', 'admin.id = daftar_arsip.uploaded_by', 'left')
            ->where('daftar_arsip.status_daftar_arsip', 'aktif')
            ->orderBy('daftar_arsip.created_at', 'DESC');
            
        $arsipTerbaru = $builder->paginate($perPage, 'default', $page);
        
        // Add kategori to each arsip
        foreach ($arsipTerbaru as &$arsip) {
            $kategoriList = $arsipKategoriModel->getKategoriByArsip($arsip['id']);
            $kategoriNames = array_column($kategoriList, 'nama_kategori');
            $arsip['nama_kategori'] = !empty($kategoriNames) ? implode(', ', $kategoriNames) : null;
        }
        
        // Get arsip populer (no pagination)
        $populer = $this->arsipModel
            ->select('daftar_arsip.*, instansi.nama_instansi, admin.nama_lengkap as uploader')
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
        
        $data = [
            'title' => 'Arsip Digital - Kantor Perpustakaan dan Kearsipan Kota Tanjungpinang',
            'total_arsip' => $this->arsipModel->where('status_daftar_arsip', 'aktif')->countAllResults(),
            'arsip_terbaru' => $arsipTerbaru,
            'arsip_populer' => $populer,
            'pager' => $this->arsipModel->pager,
            'kategori_list' => $this->kategoriModel->getAktif(),
            'instansi_list' => $this->instansiModel->getAll(),
            'tahun_list' => $this->arsipModel->getTahunList(),
        ];

        return view('public/home', $data);
    }

    public function search()
    {
        $keyword = $this->request->getGet('keyword');
        $tahun = $this->request->getGet('tahun');
        $kategori = $this->request->getGet('kategori');
        $instansi = $this->request->getGet('instansi');
        $sort = $this->request->getGet('sort') ?? 'terbaru';

        $filters = [
            'tahun' => $tahun,
            'kategori_id' => $kategori,
            'instansi_id' => $instansi,
        ];

        $query = $this->arsipModel->searchArsip($keyword, $filters);

        // Sorting
        switch ($sort) {
            case 'terlama':
                $query->orderBy('daftar_arsip.tahun', 'ASC');
                break;
            case 'judul':
                $query->orderBy('daftar_arsip.judul', 'ASC');
                break;
            default:
                $query->orderBy('daftar_arsip.created_at', 'DESC');
        }

        $arsipList = $query->paginate(12);
        
        // Get kategori for each arsip
        $arsipKategoriModel = new \App\Models\ArsipKategoriModel();
        foreach ($arsipList as &$arsip) {
            $kategoriList = $arsipKategoriModel->getKategoriByArsip($arsip['id']);
            $kategoriNames = array_column($kategoriList, 'nama_kategori');
            $arsip['nama_kategori'] = !empty($kategoriNames) ? implode(', ', $kategoriNames) : '-';
        }

        // Semua arsip sekarang statis, jadi tampilkan semua kategori aktif
        $kategori_list = $this->kategoriModel->getAktif();

        $data = [
            'title' => 'Pencarian Daftar Arsip',
            'arsip_list' => $arsipList,
            'pager' => $this->arsipModel->pager,
            'keyword' => $keyword,
            'filters' => $filters,
            'sort' => $sort,
            'kategori_list' => $kategori_list,
            'instansi_list' => $this->instansiModel->getAll(),
            'tahun_list' => $this->arsipModel->getTahunList(),
        ];

        return view('public/search', $data);
    }
}
