<?= $this->include('layout/admin_header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-fire"></i> Arsip Paling Sering Diakses</h2>
    <a href="<?= base_url('admin/laporan') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Top 50 Arsip Populer</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Ranking</th>
                        <th>Judul Arsip</th>
                        <th>Tahun</th>
                        <th>Kategori</th>
                        <th class="text-end">Jumlah Akses</th>
                        <th class="text-end">Jumlah Download</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($arsip_populer)): ?>
                        <?php foreach ($arsip_populer as $index => $arsip): ?>
                            <tr>
                                <td>
                                    <?php if ($index < 3): ?>
                                        <span class="badge bg-warning">🏆 #<?= $index + 1 ?></span>
                                    <?php else: ?>
                                        #<?= $index + 1 ?>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($arsip['judul']) ?></td>
                                <td><?= $arsip['tahun'] ?></td>
                                <td><?= esc($arsip['nama_kategori'] ?? '-') ?></td>
                                <td class="text-end">
                                    <span class="badge bg-primary"><?= number_format($arsip['jumlah_akses']) ?></span>
                                </td>
                                <td class="text-end">
                                    <span class="badge bg-success"><?= number_format($arsip['jumlah_download']) ?></span>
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
