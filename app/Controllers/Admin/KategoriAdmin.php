<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;

class KategoriAdmin extends BaseController
{
    protected $kategoriModel;

    public function __construct()
    {
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Manajemen Kategori',
            'kategori_list' => $this->kategoriModel->orderBy('nama_kategori', 'ASC')->findAll(),
        ];

        return view('admin/kategori/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Kategori',
        ];

        return view('admin/kategori/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama_kategori' => 'required|max_length[100]|is_unique[kategori.nama_kategori]',
            'kode_kategori' => 'permit_empty|max_length[20]|is_unique[kategori.kode_kategori]',
        ];

        $messages = [
            'nama_kategori' => [
                'is_unique' => 'Nama kategori sudah digunakan, silakan gunakan nama lain.'
            ],
            'kode_kategori' => [
                'is_unique' => 'Kode kategori sudah digunakan, silakan gunakan kode lain.'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Semua kategori otomatis aktif
        $status = 'aktif';

        $data = [
            'nama_kategori' => $this->request->getPost('nama_kategori'),
            'kode_kategori' => $this->request->getPost('kode_kategori'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'status' => $status,
        ];

        if ($this->kategoriModel->insert($data)) {
            return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil ditambahkan');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan kategori');
    }

    public function edit($id)
    {
        $kategori = $this->kategoriModel->find($id);

        if (!$kategori) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Edit Kategori',
            'kategori' => $kategori,
        ];

        return view('admin/kategori/edit', $data);
    }

    public function update($id)
    {
        if (!$this->kategoriModel->find($id)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'nama_kategori' => "required|max_length[100]|is_unique[kategori.nama_kategori,id,{$id}]",
            'kode_kategori' => "permit_empty|max_length[20]|is_unique[kategori.kode_kategori,id,{$id}]",
        ];

        $messages = [
            'nama_kategori' => [
                'is_unique' => 'Nama kategori sudah digunakan, silakan gunakan nama lain.'
            ],
            'kode_kategori' => [
                'is_unique' => 'Kode kategori sudah digunakan, silakan gunakan kode lain.'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Semua kategori otomatis aktif
        $status = 'aktif';

        $data = [
            'nama_kategori' => $this->request->getPost('nama_kategori'),
            'kode_kategori' => $this->request->getPost('kode_kategori'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'status' => $status,
        ];

        if ($this->kategoriModel->update($id, $data)) {
            return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil diupdate');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal mengupdate kategori');
    }

    public function delete($id)
    {
        $kategori = $this->kategoriModel->find($id);

        if (!$kategori) {
            return redirect()->back()->with('error', 'Kategori tidak ditemukan');
        }

        if ($this->kategoriModel->delete($id)) {
            return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil dihapus');
        }

        return redirect()->back()->with('error', 'Gagal menghapus kategori');
    }
}
