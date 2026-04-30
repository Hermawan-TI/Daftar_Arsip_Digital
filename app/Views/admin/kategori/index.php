<?= $this->include('layout/admin_header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-folder"></i> Manajemen Kategori</h2>
    <a href="<?= base_url('admin/kategori/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Kategori
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Kode</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($kategori_list)): ?>
                        <?php foreach ($kategori_list as $index => $kategori): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= esc($kategori['nama_kategori']) ?></td>
                                <td><?= esc($kategori['kode_kategori']) ?></td>
                                <td><?= esc($kategori['deskripsi']) ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('admin/kategori/edit/' . $kategori['id']) ?>" class="btn btn-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="<?= base_url('admin/kategori/delete/' . $kategori['id']) ?>" class="btn btn-danger" onclick="return confirmDelete()">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">Tidak ada data</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->include('layout/admin_footer') ?>
