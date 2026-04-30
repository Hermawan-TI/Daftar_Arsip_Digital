<?= $this->include('layout/admin_header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-file-earmark-text"></i> Manajemen Daftar Arsip</h2>
    <a href="<?= base_url('admin/arsip/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Daftar Arsip
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="<?= base_url('admin/arsip') ?>" method="get" class="row g-3">
            <div class="col-md-6">
                <input type="text" name="keyword" class="form-control" placeholder="Cari daftar arsip..." value="<?= esc($keyword) ?>">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="aktif" <?= $status == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="nonaktif" <?= $status == 'nonaktif' ? 'selected' : '' ?>>Inaktif</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Cari
                </button>
                <a href="<?= base_url('admin/arsip') ?>" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Nomor Daftar Arsip</th>
                        <th>Tahun</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($arsip_list)): ?>
                        <?php foreach ($arsip_list as $index => $arsip): ?>
                            <tr>
                                <td class="text-center"><?= $index + 1 ?></td>
                                <td>
                                    <div style="max-width: 200px; word-wrap: break-word;">
                                        <?= esc($arsip['judul']) ?>
                                    </div>
                                </td>
                                <td><?= esc($arsip['nomor_daftar_arsip']) ?: '-' ?></td>
                                <td class="text-center"><?= $arsip['tahun'] ?></td>
                                <td>
                                    <div style="max-width: 150px; word-wrap: break-word;">
                                        <?= esc($arsip['nama_kategori'] ?? '-') ?>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <?php
                                    $status = $arsip['status_daftar_arsip'] ?? 'aktif';
                                    $statusClass = '';
                                    $statusText = '';
                                    
                                    switch($status) {
                                        case 'aktif':
                                            $statusClass = 'bg-success';
                                            $statusText = 'Aktif';
                                            break;
                                        case 'inaktif':
                                            $statusClass = 'bg-secondary';
                                            $statusText = 'Inaktif';
                                            break;
                                        case 'nonaktif':
                                            // Legacy support
                                            $statusClass = 'bg-secondary';
                                            $statusText = 'Inaktif';
                                            break;
                                        default:
                                            $statusClass = 'bg-secondary';
                                            $statusText = ucfirst($status);
                                    }
                                    ?>
                                    <span class="badge <?= $statusClass ?>">
                                        <?= $statusText ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="<?= base_url('admin/arsip/edit/' . $arsip['id']) ?>" 
                                           class="btn btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="<?= base_url('admin/arsip/delete/' . $arsip['id']) ?>" class="btn btn-danger" onclick="return confirmDelete()" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">Tidak ada data</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (!empty($arsip_list)): ?>
            <div class="mt-3">
                <?= $pager->links() ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function confirmDelete() {
    return confirm('Apakah Anda yakin ingin menghapus daftar arsip ini? Tindakan ini tidak dapat dibatalkan.');
}
</script>

<?= $this->include('layout/admin_footer') ?>
