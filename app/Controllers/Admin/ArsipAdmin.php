<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArsipModel;
use App\Models\KategoriModel;
use App\Models\InstansiModel;
use App\Models\ArsipKategoriModel;

class ArsipAdmin extends BaseController
{
    protected $arsipModel;
    protected $kategoriModel;
    protected $instansiModel;
    protected $arsipKategoriModel;

    public function __construct()
    {
        $this->arsipModel = new ArsipModel();
        $this->kategoriModel = new KategoriModel();
        $this->instansiModel = new InstansiModel();
        $this->arsipKategoriModel = new ArsipKategoriModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        $status = $this->request->getGet('status');

        $builder = $this->arsipModel
            ->select('daftar_arsip.*, instansi.nama_instansi, admin.nama_lengkap as uploader')
            ->join('instansi', 'instansi.id = daftar_arsip.instansi_id', 'left')
            ->join('admin', 'admin.id = daftar_arsip.uploaded_by', 'left');

        if ($keyword) {
            $builder->groupStart()
                ->like('daftar_arsip.judul', $keyword)
                ->orLike('daftar_arsip.nomor_daftar_arsip', $keyword)
                ->groupEnd();
        }

        if ($status) {
            $builder->where('daftar_arsip.status_daftar_arsip', $status);
        }

        $arsipList = $builder->orderBy('daftar_arsip.created_at', 'DESC')->paginate(20);
        
        // Get kategori for each arsip
        foreach ($arsipList as &$arsip) {
            $kategoriList = $this->arsipKategoriModel->getKategoriByArsip($arsip['id']);
            $kategoriNames = array_column($kategoriList, 'nama_kategori');
            $arsip['nama_kategori'] = !empty($kategoriNames) ? implode(', ', $kategoriNames) : '-';
        }

        $data = [
            'title' => 'Manajemen Daftar Arsip',
            'arsip_list' => $arsipList,
            'pager' => $this->arsipModel->pager,
            'keyword' => $keyword,
            'status' => $status,
        ];

        return view('admin/arsip/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Daftar Arsip',
            'kategori_list' => $this->kategoriModel->getAktif(),
            'instansi_list' => $this->instansiModel->getAll(),
        ];

        return view('admin/arsip/create', $data);
    }

    public function store()
    {
        // Validation rules - file is required for all static archives
        $rules = [
            'judul' => 'required|max_length[255]',
            'tahun' => 'required|max_length[50]',
            'file' => 'uploaded[file]|max_size[file,10240]|ext_in[file,pdf,doc,docx,xls,xlsx,jpg,jpeg,png]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Custom validation for duplicates
        $judul = $this->request->getPost('judul');
        $nomorArsip = $this->request->getPost('nomor_daftar_arsip');
        $tahun = $this->request->getPost('tahun');
        $kategoriIds = $this->request->getPost('kategori_id');
        
        // Check if nomor_daftar_arsip already exists (if not empty)
        if (!empty($nomorArsip)) {
            $existingNomor = $this->arsipModel->where('nomor_daftar_arsip', $nomorArsip)->first();
            if ($existingNomor) {
                return redirect()->back()->withInput()->with('error', 'Nomor Daftar Arsip sudah digunakan. Silakan gunakan nomor yang berbeda.');
            }
        }
        
        // Check if combination of judul + tahun + kategori already exists
        if (!empty($kategoriIds) && is_array($kategoriIds)) {
            $duplicateFound = $this->checkDuplicateJudulTahunKategori($judul, $tahun, $kategoriIds);
            if ($duplicateFound) {
                return redirect()->back()->withInput()->with('error', 'Kombinasi Judul, Tahun, dan Kategori yang sama sudah ada. Silakan ubah salah satu dari ketiga data tersebut.');
            }
        }

        $data = [
            'judul' => $judul,
            'nomor_daftar_arsip' => $nomorArsip,
            'tahun' => $tahun,
            'instansi_id' => $this->request->getPost('instansi_id') ?: null,
            'deskripsi' => $this->request->getPost('deskripsi'),
            'kata_kunci' => $this->request->getPost('kata_kunci'),
            'status_daftar_arsip' => $this->request->getPost('status_daftar_arsip') ?: 'aktif',
            'uploaded_by' => session()->get('admin_id'),
        ];
        
        // Handle file upload - required for all static archives
        $file = $this->request->getFile('file');
        
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads', $newName);

            $data['nama_file'] = $file->getClientName();
            $data['file_path'] = $newName;
            $data['tipe_file'] = $file->getClientMimeType();
            $data['ukuran_file'] = $file->getSize();
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupload file');
        }

        $arsipId = $this->arsipModel->insert($data);

        if ($arsipId) {
            // Save kategori relationships
            $kategoriIds = $this->request->getPost('kategori_id');
            if (!empty($kategoriIds) && is_array($kategoriIds)) {
                $this->arsipKategoriModel->saveKategoriForArsip($arsipId, $kategoriIds);
            }
            
            return redirect()->to('/admin/arsip')->with('success', 'Arsip berhasil ditambahkan');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data arsip');
    }

    public function edit($id)
    {
        $arsip = $this->arsipModel->getArsipWithRelations($id);

        if (!$arsip) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Get selected kategori IDs
        $selectedKategori = array_column($arsip['kategori_list'] ?? [], 'id');

        $data = [
            'title' => 'Edit Daftar Arsip',
            'arsip' => $arsip,
            'selected_kategori_ids' => $selectedKategori,
            'kategori_list' => $this->kategoriModel->getAktif(),
            'instansi_list' => $this->instansiModel->getAll(),
        ];

        return view('admin/arsip/edit', $data);
    }

    public function update($id)
    {
        $arsip = $this->arsipModel->find($id);

        if (!$arsip) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'judul' => 'required|max_length[255]',
            'tahun' => 'required|max_length[50]',
        ];

        // Check if file is uploaded and valid
        $file = $this->request->getFile('file');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $rules['file'] = 'max_size[file,10240]|ext_in[file,pdf,doc,docx,xls,xlsx,jpg,jpeg,png]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Custom validation for duplicates
        $judul = $this->request->getPost('judul');
        $nomorArsip = $this->request->getPost('nomor_daftar_arsip');
        $tahun = $this->request->getPost('tahun');
        $kategoriIds = $this->request->getPost('kategori_id');
        
        // Check if nomor_daftar_arsip already exists (if not empty and different from current)
        if (!empty($nomorArsip) && $nomorArsip !== $arsip['nomor_daftar_arsip']) {
            $existingNomor = $this->arsipModel->where('nomor_daftar_arsip', $nomorArsip)->where('id !=', $id)->first();
            if ($existingNomor) {
                return redirect()->back()->withInput()->with('error', 'Nomor Daftar Arsip sudah digunakan. Silakan gunakan nomor yang berbeda.');
            }
        }
        
        // Check if combination of judul + tahun + kategori already exists (excluding current record)
        if (!empty($kategoriIds) && is_array($kategoriIds)) {
            $duplicateFound = $this->checkDuplicateJudulTahunKategori($judul, $tahun, $kategoriIds, $id);
            if ($duplicateFound) {
                return redirect()->back()->withInput()->with('error', 'Kombinasi Judul, Tahun, dan Kategori yang sama sudah ada. Silakan ubah salah satu dari ketiga data tersebut.');
            }
        }

        $data = [
            'judul' => $this->request->getPost('judul'),
            'nomor_daftar_arsip' => $this->request->getPost('nomor_daftar_arsip'),
            'tahun' => $this->request->getPost('tahun'),
            'instansi_id' => $this->request->getPost('instansi_id') ?: null,
            'deskripsi' => $this->request->getPost('deskripsi'),
            'kata_kunci' => $this->request->getPost('kata_kunci'),
            'status_daftar_arsip' => $this->request->getPost('status_daftar_arsip') ?: 'aktif',
        ];

        $file = $this->request->getFile('file');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Hapus file lama jika ada
            if (!empty($arsip['file_path'])) {
                $oldFile = WRITEPATH . 'uploads/' . $arsip['file_path'];
                if (file_exists($oldFile) && is_file($oldFile)) {
                    unlink($oldFile);
                }
            }

            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads', $newName);

            $data['nama_file'] = $file->getClientName();
            $data['file_path'] = $newName;
            $data['tipe_file'] = $file->getClientMimeType();
            $data['ukuran_file'] = $file->getSize();
        }

        if ($this->arsipModel->update($id, $data)) {
            // Save kategori relationships
            $kategoriIds = $this->request->getPost('kategori_id');
            if (is_array($kategoriIds)) {
                $this->arsipKategoriModel->saveKategoriForArsip($id, $kategoriIds);
            }
            
            return redirect()->to('/admin/arsip')->with('success', 'Arsip berhasil diupdate');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal mengupdate arsip');
    }

    public function delete($id)
    {
        $arsip = $this->arsipModel->find($id);

        if (!$arsip) {
            return redirect()->back()->with('error', 'Arsip tidak ditemukan');
        }

        // Hapus file jika ada
        if (!empty($arsip['file_path'])) {
            $filePath = WRITEPATH . 'uploads/' . $arsip['file_path'];
            if (file_exists($filePath) && is_file($filePath)) {
                unlink($filePath);
            }
        }

        if ($this->arsipModel->delete($id)) {
            return redirect()->to('/admin/arsip')->with('success', 'Arsip berhasil dihapus');
        }

        return redirect()->back()->with('error', 'Gagal menghapus arsip');
    }

    public function arsipkan($id)
    {
        $arsip = $this->arsipModel->find($id);

        if (!$arsip) {
            return redirect()->back()->with('error', 'Arsip tidak ditemukan');
        }

        // Toggle between aktif/inaktif for all static archives
        $newStatus = $arsip['status_daftar_arsip'] === 'aktif' ? 'inaktif' : 'aktif';

        if ($this->arsipModel->update($id, ['status_daftar_arsip' => $newStatus])) {
            return redirect()->back()->with('success', 'Status arsip berhasil diubah');
        }

        return redirect()->back()->with('error', 'Gagal mengubah status arsip');
    }

    /**
     * Check if combination of judul + tahun + kategori already exists
     */
    private function checkDuplicateJudulTahunKategori($judul, $tahun, $kategoriIds, $excludeId = null)
    {
        // Get all arsip with same judul and tahun
        $builder = $this->arsipModel->where('judul', $judul)->where('tahun', $tahun);
        
        // Exclude current record if updating
        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }
        
        $existingArsip = $builder->findAll();
        
        if (empty($existingArsip)) {
            return false; // No duplicate found
        }
        
        // Check if any existing arsip has the same categories
        foreach ($existingArsip as $arsip) {
            $existingKategoriIds = $this->arsipKategoriModel
                ->where('daftar_arsip_id', $arsip['id'])
                ->findColumn('kategori_id');
            
            // Sort both arrays to compare
            sort($kategoriIds);
            sort($existingKategoriIds);
            
            // If categories are exactly the same, it's a duplicate
            if ($kategoriIds === $existingKategoriIds) {
                return true;
            }
        }
        
        return false;
    }
}
