<?= $this->include('layout/admin_header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-pencil"></i> Edit Instansi/OPD</h2>
    <a href="<?= base_url('admin/instansi') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= base_url('admin/instansi/update/' . $instansi['id']) ?>" method="post">
            <div class="mb-3">
                <label class="form-label">Nama Instansi <span class="text-danger">*</span></label>
                <input type="text" name="nama_instansi" class="form-control" required value="<?= old('nama_instansi') ?? $instansi['nama_instansi'] ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Kode Instansi</label>
                <input type="text" name="kode_instansi" class="form-control" value="<?= old('kode_instansi') ?? $instansi['kode_instansi'] ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3"><?= old('alamat') ?? $instansi['alamat'] ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Telepon</label>
                <input type="text" name="telepon" class="form-control" value="<?= old('telepon') ?? $instansi['telepon'] ?>">
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update
                </button>
                <a href="<?= base_url('admin/instansi') ?>" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->include('layout/admin_footer') ?>
