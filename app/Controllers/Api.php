<?php

namespace App\Controllers;

use App\Models\ArsipModel;
use CodeIgniter\RESTful\ResourceController;

class Api extends ResourceController
{
    protected $arsipModel;

    public function __construct()
    {
        $this->arsipModel = new ArsipModel();
    }

    public function suggestions()
    {
        $query = $this->request->getGet('q');
        
        if (empty($query) || strlen($query) < 2) {
            return $this->response->setJSON([]);
        }

        try {
            // Cari berdasarkan judul arsip
            $suggestions = $this->arsipModel
                ->select('judul, nomor_daftar_arsip, tahun, id')
                ->like('judul', $query)
                ->orLike('nomor_daftar_arsip', $query)
                ->orLike('kata_kunci', $query)
                ->where('status_daftar_arsip', 'aktif')
                ->orderBy('jumlah_akses', 'DESC')
                ->limit(8)
                ->findAll();

            $results = [];
            foreach ($suggestions as $item) {
                $subtitle = [];
                if (!empty($item['nomor_daftar_arsip'])) {
                    $subtitle[] = $item['nomor_daftar_arsip'];
                }
                $subtitle[] = 'Tahun ' . $item['tahun'];
                
                $results[] = [
                    'title' => $item['judul'],
                    'subtitle' => implode(' - ', $subtitle),
                    'value' => $item['judul'],
                    'id' => $item['id']
                ];
            }

            return $this->response->setJSON($results);
            
        } catch (\Exception $e) {
            log_message('error', 'Autocomplete error: ' . $e->getMessage());
            return $this->response->setJSON([]);
        }
    }

    public function quickSearch()
    {
        $type = $this->request->getGet('type');
        
        try {
            switch ($type) {
                case 'popular':
                    $results = $this->arsipModel
                        ->select('judul, id')
                        ->where('status_daftar_arsip', 'aktif')
                        ->orderBy('jumlah_akses', 'DESC')
                        ->limit(5)
                        ->findAll();
                    break;
                    
                case 'recent':
                    $results = $this->arsipModel
                        ->select('judul, id')
                        ->where('status_daftar_arsip', 'aktif')
                        ->orderBy('created_at', 'DESC')
                        ->limit(5)
                        ->findAll();
                    break;
                    
                default:
                    $results = [];
            }

            return $this->response->setJSON($results);
            
        } catch (\Exception $e) {
            return $this->response->setJSON([]);
        }
    }

    public function kategoriByJenis()
    {
        // Karena semua arsip sekarang statis, return semua kategori aktif
        try {
            $kategoriModel = new \App\Models\KategoriModel();
            
            $kategori = $kategoriModel
                ->where('status', 'aktif')
                ->orderBy('nama_kategori', 'ASC')
                ->findAll();

            return $this->response->setJSON($kategori);
            
        } catch (\Exception $e) {
            log_message('error', 'Kategori by jenis error: ' . $e->getMessage());
            return $this->response->setJSON([]);
        }
    }
}