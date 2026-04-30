<?= $this->include('layout/admin_header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-building"></i> Manajemen Instansi/OPD</h2>
    <a href="<?= base_url('admin/instansi/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Instansi
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Instansi</th>
                        <th>Kode</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($instansi_list)): ?>
                        <?php foreach ($instansi_list as $index => $instansi): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= esc($instansi['nama_instansi']) ?></td>
                                <td><?= esc($instansi['kode_instansi']) ?></td>
                                <td><?= esc($instansi['alamat']) ?></td>
                                <td><?= esc($instansi['telepon']) ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('admin/instansi/edit/' . $instansi['id']) ?>" class="btn btn-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="<?= base_url('admin/instansi/delete/' . $instansi['id']) ?>" class="btn btn-danger" onclick="return confirmDelete()">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">Tidak ada data</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->include('layout/admin_footer') ?>
