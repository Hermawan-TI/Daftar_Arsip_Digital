<?= $this->include('layout/admin_header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-plus-circle"></i> Tambah Daftar Arsip</h2>
    <a href="<?= base_url('admin/arsip') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle"></i>
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle"></i>
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-2">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <form action="<?= base_url('admin/arsip/store') ?>" method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Judul Daftar Arsip <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" required value="<?= old('judul') ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Nomor Daftar Arsip</label>
                        <input type="text" name="nomor_daftar_arsip" class="form-control" value="<?= old('nomor_daftar_arsip') ?>">
                        <small class="text-muted">Nomor harus unik (tidak boleh sama dengan arsip lain)</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Tahun <span class="text-danger">*</span></label>
                        <input type="text" name="tahun" class="form-control" required value="<?= old('tahun') ?? date('Y') ?>" placeholder="Contoh: 2024 atau 2009 s.d 2017">
                        <small class="text-muted">Format: 2024 atau 2009 s.d 2017</small>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="mb-3">
                        <label class="form-label">Kategori (bisa pilih lebih dari 1)</label>
                        <div id="kategori-container" class="border rounded p-3" style="max-height: 200px; overflow-y: auto; background-color: #f8f9fa;">
                        </div>
                        <div class="form-text">
                            <br><small class="text-warning"><i class="bi bi-exclamation-triangle"></i> <strong>Perhatian:</strong> Kombinasi Judul + Tahun + Kategori tidak boleh sama persis dengan arsip yang sudah ada.</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Instansi/OPD</label>
                        <select name="instansi_id" class="form-select">
                            <option value="">-- Pilih Instansi --</option>
                            <?php foreach ($instansi_list as $instansi): ?>
                                <option value="<?= $instansi['id'] ?>" <?= old('instansi_id') == $instansi['id'] ? 'selected' : '' ?>>
                                    <?= esc($instansi['nama_instansi']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <!-- Placeholder for future field -->
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4"><?= old('deskripsi') ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Kata Kunci</label>
                <input type="text" name="kata_kunci" class="form-control" placeholder="Pisahkan dengan koma" value="<?= old('kata_kunci') ?>">
                <small class="text-muted">Contoh: surat, keputusan, walikota</small>
            </div>

            <div class="row" id="file-upload-row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">File <span class="text-danger" id="file-required">*</span></label>
                        <input type="file" name="file" id="file-input" class="form-control" required accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">
                        <small class="text-muted" id="file-help-text">Max 10MB. Format: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <!-- Placeholder for future field -->
                </div>
            </div>

            <div class="row" id="status-arsip-row" style="display: none;">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Status Daftar Arsip</label>
                        <select name="status_daftar_arsip" class="form-select" id="status-arsip-select">
                            <option value="aktif" <?= old('status_daftar_arsip') == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                            <option value="inaktif" <?= old('status_daftar_arsip') == 'inaktif' ? 'selected' : '' ?>>Inaktif</option>
                        </select>
                        <div class="form-text">
                            <small id="status-help-text">Status daftar arsip dapat diubah antara aktif dan inaktif. Hanya daftar arsip aktif yang ditampilkan di website publik.</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <!-- Placeholder for future field -->
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
                <a href="<?= base_url('admin/arsip') ?>" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const kategoriContainer = document.getElementById('kategori-container');
    
    // Load all active categories since all archives are now static
    if (kategoriContainer) {
        console.log('Loading all active categories');
        kategoriContainer.innerHTML = '<div class="text-muted"><small>Memuat kategori...</small></div>';
        
        // Fetch all active categories
        fetch('<?= base_url('api/kategori-by-jenis') ?>')
            .then(response => response.json())
            .then(data => {
                console.log('Kategori data received:', data);
                kategoriContainer.innerHTML = '';
                
                if (!data || data.length === 0) {
                    kategoriContainer.innerHTML = '<div class="text-muted"><small>Tidak ada kategori tersedia</small></div>';
                } else {
                    console.log('Creating checkboxes for', data.length, 'categories');
                    data.forEach(kategori => {
                        const checkboxDiv = document.createElement('div');
                        checkboxDiv.className = 'form-check mb-2';
                        
                        const checkbox = document.createElement('input');
                        checkbox.type = 'checkbox';
                        checkbox.className = 'form-check-input';
                        checkbox.name = 'kategori_id[]';
                        checkbox.value = kategori.id;
                        checkbox.id = 'kategori_' + kategori.id;
                        
                        const label = document.createElement('label');
                        label.className = 'form-check-label';
                        label.htmlFor = 'kategori_' + kategori.id;
                        label.textContent = kategori.nama_kategori;
                        
                        checkboxDiv.appendChild(checkbox);
                        checkboxDiv.appendChild(label);
                        kategoriContainer.appendChild(checkboxDiv);
                    });
                    console.log('Checkboxes created successfully');
                }
            })
            .catch(error => {
                console.error('Error fetching kategori:', error);
                kategoriContainer.innerHTML = '<div class="text-danger"><small>Gagal memuat kategori: ' + error.message + '</small></div>';
            });
    }
});
</script>

<?= $this->include('layout/admin_footer') ?>
