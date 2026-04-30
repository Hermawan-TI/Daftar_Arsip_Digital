<?= $this->include('layout/admin_header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-list-ul"></i> <?= $title ?></h2>
    <div class="btn-group" role="group">
        <?php 
        $downloadParams = [];
        if ($selected_instansi) $downloadParams[] = 'instansi_id=' . $selected_instansi;
        if ($per_page != 10) $downloadParams[] = 'per_page=' . $per_page;
        $downloadQuery = !empty($downloadParams) ? '?' . implode('&', $downloadParams) : '';
        ?>
        <a href="<?= base_url('admin/laporan/download-semua-arsip' . $downloadQuery) ?>" class="btn btn-success">
            <i class="bi bi-file-earmark-spreadsheet"></i> Download Excel
        </a>
        <a href="<?= base_url('admin/laporan/download-semua-arsip-pdf' . $downloadQuery) ?>" class="btn btn-primary" target="_blank">
            <i class="bi bi-printer"></i> Print PDF
        </a>
    </div>
</div>

<!-- Filter Form -->
<div class="card mb-4">
    <div class="card-header">
        <h6 class="mb-0"><i class="bi bi-funnel"></i> Filter Laporan</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="<?= base_url('admin/laporan/semua-arsip') ?>">
            <div class="row align-items-end">
                <div class="col-md-3">
                    <label for="instansi_id" class="form-label">Filter Berdasarkan Instansi</label>
                    <select name="instansi_id" id="instansi_id" class="form-select">
                        <option value="">Semua Instansi</option>
                        <?php foreach ($instansi_list as $instansi): ?>
                            <option value="<?= $instansi['id'] ?>" <?= $selected_instansi == $instansi['id'] ? 'selected' : '' ?>>
                                <?= esc($instansi['nama_instansi']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="per_page" class="form-label">Data per Halaman</label>
                    <select name="per_page" id="per_page" class="form-select">
                        <option value="10" <?= $per_page == 10 ? 'selected' : '' ?>>10</option>
                        <option value="25" <?= $per_page == 25 ? 'selected' : '' ?>>25</option>
                        <option value="50" <?= $per_page == 50 ? 'selected' : '' ?>>50</option>
                        <option value="100" <?= $per_page == 100 ? 'selected' : '' ?>>100</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <?php if ($selected_instansi): ?>
                        <a href="<?= base_url('admin/laporan/semua-arsip') ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle"></i> Reset
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Results -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-table"></i> Daftar Arsip
            <?php if ($selected_instansi): ?>
                <?php 
                $selected_instansi_name = '';
                foreach ($instansi_list as $instansi) {
                    if ($instansi['id'] == $selected_instansi) {
                        $selected_instansi_name = $instansi['nama_instansi'];
                        break;
                    }
                }
                ?>
                - <?= esc($selected_instansi_name) ?>
            <?php endif; ?>
            <span class="badge bg-primary ms-2"><?= $total_count ?> arsip</span>
        </h5>
    </div>
    <div class="card-body">
        <?php if (empty($arsip_list)): ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                <p class="text-muted mt-3">Tidak ada data arsip ditemukan</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover table-sm">
                    <thead class="table-dark">
                        <tr>
                            <th width="3%">No</th>
                            <th width="25%">Judul Daftar Arsip</th>
                            <th width="10%">Nomor Daftar Arsip</th>
                            <th width="8%">Tahun</th>
                            <th width="20%">Kategori</th>
                            <th width="20%">Instansi/OPD</th>
                            <th width="8%">Status</th>
                           
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($arsip_list as $arsip): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td>
                                    <strong><?= esc($arsip['judul']) ?></strong>
                                    <?php if (!empty($arsip['deskripsi'])): ?>
                                        <br><small class="text-muted"><?= esc(substr($arsip['deskripsi'], 0, 80)) ?><?= strlen($arsip['deskripsi']) > 80 ? '...' : '' ?></small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <code><?= esc($arsip['nomor_daftar_arsip']) ?></code>
                                </td>
                                <td class="text-center">
                                    <?= esc($arsip['tahun']) ?>
                                </td>
                                <td>
                                    <?php if ($arsip['nama_kategori'] != '-'): ?>
                                        <?php $categories = explode(', ', $arsip['nama_kategori']); ?>
                                        <?php foreach ($categories as $category): ?>
                                            <span class="badge bg-warning text-dark me-1 mb-1"><?= esc($category) ?></span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= esc($arsip['nama_instansi'] ?? 'Tidak ada') ?>
                                </td>
                                <td class="text-center">
                                    <?php
                                    $status_badge = '';
                                    switch($arsip['status_daftar_arsip']) {
                                        case 'aktif':
                                            $status_badge = '<span class="badge bg-success">Aktif</span>';
                                            break;
                                        case 'inaktif':
                                            $status_badge = '<span class="badge bg-secondary">Inaktif</span>';
                                            break;
                                        default:
                                            $status_badge = '<span class="badge bg-secondary">-</span>';
                                    }
                                    echo $status_badge;
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Pagination -->
    <?php if ($pager->getPageCount() > 1): ?>
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div class="mb-2 mb-md-0">
                    <small class="text-muted">
                        Menampilkan <?= ($pager->getCurrentPage() - 1) * $pager->getPerPage() + 1 ?> - 
                        <?= min($pager->getCurrentPage() * $pager->getPerPage(), $total_count) ?> 
                        dari <?= number_format($total_count) ?> data
                    </small>
                </div>
                <div>
                    <?= $pager->links('default', 'bootstrap_pagination') ?>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="card-footer">
            <small class="text-muted">
                Total: <?= number_format($total_count) ?> data
            </small>
        </div>
    <?php endif; ?>
</div>

<div class="mt-4">
    <a href="<?= base_url('admin/laporan') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali 
    </a>
</div>

<?= $this->include('layout/admin_footer') ?>