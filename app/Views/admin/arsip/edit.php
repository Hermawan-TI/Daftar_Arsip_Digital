<?= $this->include('layout/admin_header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-pencil"></i> Edit Daftar Arsip</h2>
    <a href="<?= base_url('admin/arsip') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= base_url('admin/arsip/update/' . $arsip['id']) ?>" method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Judul Daftar Arsip <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" required value="<?= old('judul') ?? $arsip['judul'] ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Nomor Daftar Arsip</label>
                        <input type="text" name="nomor_daftar_arsip" class="form-control" value="<?= old('nomor_daftar_arsip') ?? $arsip['nomor_daftar_arsip'] ?>">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Tahun <span class="text-danger">*</span></label>
                        <input type="text" name="tahun" class="form-control" required value="<?= old('tahun') ?? $arsip['tahun'] ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Instansi</label>
                        <select name="instansi_id" class="form-select">
                            <option value="">Pilih Instansi</option>
                            <?php foreach ($instansi_list as $instansi): ?>
                                <option value="<?= $instansi['id'] ?>" <?= (old('instansi_id') ?? $arsip['instansi_id']) == $instansi['id'] ? 'selected' : '' ?>>
                                    <?= esc($instansi['nama_instansi']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="mb-3">
                        <label class="form-label">Kategori (bisa pilih lebih dari 1)</label>
                        <div id="kategori-container" class="border rounded p-3" style="max-height: 200px; overflow-y: auto; background-color: #f8f9fa;">
                            <?php if (!empty($kategori_list)): ?>
                                <?php foreach ($kategori_list as $kategori): ?>
                                    <div class="form-check mb-2">
                                        <input type="checkbox" name="kategori_id[]" value="<?= $kategori['id'] ?>" 
                                               id="kategori_<?= $kategori['id'] ?>" class="form-check-input"
                                               <?= in_array($kategori['id'], $selected_kategori_ids ?? []) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="kategori_<?= $kategori['id'] ?>">
                                            <?= esc($kategori['nama_kategori']) ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-muted"><small>Tidak ada kategori tersedia</small></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3"><?= old('deskripsi') ?? $arsip['deskripsi'] ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Kata Kunci</label>
                <input type="text" name="kata_kunci" class="form-control" value="<?= old('kata_kunci') ?? $arsip['kata_kunci'] ?>">
                <div class="form-text">Pisahkan dengan koma untuk kata kunci lebih dari satu</div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Status Daftar Arsip</label>
                        <select name="status_daftar_arsip" class="form-select" required>
                            <option value="aktif" <?= (old('status_daftar_arsip') ?? $arsip['status_daftar_arsip']) == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                            <option value="inaktif" <?= (old('status_daftar_arsip') ?? $arsip['status_daftar_arsip']) == 'inaktif' ? 'selected' : '' ?>>Inaktif</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">File Arsip</label>
                        <input type="file" name="file_arsip" class="form-control" id="file-input">
                        <div class="form-text" id="file-help-text">
                            Max 10MB. Format: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG<br>
                            <em class="text-info">Kosongkan jika tidak ingin mengubah file</em>
                        </div>
                        <?php if (!empty($arsip['nama_file'])): ?>
                            <div class="mt-2">
                                <small class="text-success">
                                    <i class="bi bi-file-earmark"></i> File saat ini: <?= esc($arsip['nama_file']) ?>
                                </small>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update
                </button>
                <a href="<?= base_url('admin/arsip') ?>" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
// Simplified JavaScript since all archives are now static
document.addEventListener('DOMContentLoaded', function() {
    console.log('Edit arsip form loaded - all archives are static');
});
</script>

<?= $this->include('layout/admin_footer') ?>