<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\InstansiModel;

class InstansiAdmin extends BaseController
{
    protected $instansiModel;

    public function __construct()
    {
        $this->instansiModel = new InstansiModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Manajemen Instansi/OPD',
            'instansi_list' => $this->instansiModel->orderBy('nama_instansi', 'ASC')->findAll(),
        ];

        return view('admin/instansi/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Instansi/OPD',
        ];

        return view('admin/instansi/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama_instansi' => 'required|max_length[150]|is_unique[instansi.nama_instansi]',
            'kode_instansi' => 'permit_empty|max_length[20]|is_unique[instansi.kode_instansi]',
        ];

        $messages = [
            'nama_instansi' => [
                'is_unique' => 'Nama instansi sudah digunakan, silakan gunakan nama lain.'
            ],
            'kode_instansi' => [
                'is_unique' => 'Kode instansi sudah digunakan, silakan gunakan kode lain.'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama_instansi' => $this->request->getPost('nama_instansi'),
            'kode_instansi' => $this->request->getPost('kode_instansi'),
            'alamat' => $this->request->getPost('alamat'),
            'telepon' => $this->request->getPost('telepon'),
        ];

        if ($this->instansiModel->insert($data)) {
            return redirect()->to('/admin/instansi')->with('success', 'Instansi berhasil ditambahkan');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan instansi');
    }

    public function edit($id)
    {
        $instansi = $this->instansiModel->find($id);

        if (!$instansi) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Edit Instansi/OPD',
            'instansi' => $instansi,
        ];

        return view('admin/instansi/edit', $data);
    }

    public function update($id)
    {
        if (!$this->instansiModel->find($id)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'nama_instansi' => "required|max_length[150]|is_unique[instansi.nama_instansi,id,{$id}]",
            'kode_instansi' => "permit_empty|max_length[20]|is_unique[instansi.kode_instansi,id,{$id}]",
        ];

        $messages = [
            'nama_instansi' => [
                'is_unique' => 'Nama instansi sudah digunakan, silakan gunakan nama lain.'
            ],
            'kode_instansi' => [
                'is_unique' => 'Kode instansi sudah digunakan, silakan gunakan kode lain.'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama_instansi' => $this->request->getPost('nama_instansi'),
            'kode_instansi' => $this->request->getPost('kode_instansi'),
            'alamat' => $this->request->getPost('alamat'),
            'telepon' => $this->request->getPost('telepon'),
        ];

        if ($this->instansiModel->update($id, $data)) {
            return redirect()->to('/admin/instansi')->with('success', 'Instansi berhasil diupdate');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal mengupdate instansi');
    }

    public function delete($id)
    {
        $instansi = $this->instansiModel->find($id);

        if (!$instansi) {
            return redirect()->back()->with('error', 'Instansi tidak ditemukan');
        }

        if ($this->instansiModel->delete($id)) {
            return redirect()->to('/admin/instansi')->with('success', 'Instansi berhasil dihapus');
        }

        return redirect()->back()->with('error', 'Gagal menghapus instansi');
    }
}
