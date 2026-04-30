<?= $this->include('layout/admin_header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-pencil"></i> Edit Kategori</h2>
    <a href="<?= base_url('admin/kategori') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= base_url('admin/kategori/update/' . $kategori['id']) ?>" method="post">
            <div class="mb-3">
                <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text" name="nama_kategori" class="form-control" required value="<?= old('nama_kategori') ?? $kategori['nama_kategori'] ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Kode Kategori</label>
                <input type="text" name="kode_kategori" class="form-control" value="<?= old('kode_kategori') ?? $kategori['kode_kategori'] ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3"><?= old('deskripsi') ?? $kategori['deskripsi'] ?></textarea>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update
                </button>
                <a href="<?= base_url('admin/kategori') ?>" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->include('layout/admin_footer') ?>
<?= $this->include('layout/admin_footer') ?>
