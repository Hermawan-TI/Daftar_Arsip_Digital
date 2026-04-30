<?= $this->include('layout/admin_header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-calendar2-month"></i> <?= $title ?></h2>
    <div>
        <a href="<?= base_url('admin/laporan') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<!-- Filter Form -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="tahun" class="form-label">Tahun</label>
                <select name="tahun" id="tahun" class="form-select">
                    <?php for ($y = date('Y'); $y >= 2020; $y--): ?>
                        <option value="<?= $y ?>" <?= $tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label for="bulan" class="form-label">Bulan</label>
                <select name="bulan" id="bulan" class="form-select">
                    <?php 
                    $bulan_nama = [
                        '1' => 'Januari', '2' => 'Februari', '3' => 'Maret', '4' => 'April',
                        '5' => 'Mei', '6' => 'Juni', '7' => 'Juli', '8' => 'Agustus',
                        '9' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                    ];
                    foreach ($bulan_nama as $key => $nama): ?>
                        <option value="<?= $key ?>" <?= $bulan == $key ? 'selected' : '' ?>><?= $nama ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body text-center">
                <h3 class="text-primary"><?= number_format($total_bulan) ?></h3>
                <p class="mb-0">Total Daftar Arsip di <?= $bulan_nama[$bulan] ?> <?= $tahun ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Daily Report Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Laporan Harian - <?= $bulan_nama[$bulan] ?> <?= $tahun ?></h5>
        <div class="btn-group">
            <a href="<?= base_url('admin/laporan/download-per-bulan?' . http_build_query(['tahun' => $tahun, 'bulan' => $bulan])) ?>" class="btn btn-success btn-sm">
                <i class="bi bi-file-earmark-spreadsheet"></i> Download Excel
            </a>
            <a href="<?= base_url('admin/laporan/download-per-bulan-pdf?' . http_build_query(['tahun' => $tahun, 'bulan' => $bulan])) ?>" class="btn btn-primary btn-sm" target="_blank">
                <i class="bi bi-printer"></i> Print
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Hari</th>
                        <th>Jumlah Daftar Arsip</th>
                        <th>Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $data_hari = [];
                    foreach ($arsip_per_hari as $item) {
                        $data_hari[$item['hari']] = $item['jumlah'];
                    }
                    
                    $days_in_month = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
                    for ($i = 1; $i <= $days_in_month; $i++): 
                        $jumlah = $data_hari[$i] ?? 0;
                        $persentase = $total_bulan > 0 ? ($jumlah / $total_bulan * 100) : 0;
                    ?>
                        <tr>
                            <td><?= $i ?></td>
                            <td><?= $i ?></td>
                            <td><?= number_format($jumlah) ?></td>
                            <td><?= number_format($persentase, 2) ?>%</td>
                        </tr>
                    <?php endfor; ?>
                </tbody>
                <tfoot>
                    <tr class="table-primary">
                        <th colspan="2">TOTAL</th>
                        <th><?= number_format($total_bulan) ?></th>
                        <th>100%</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<?= $this->include('layout/admin_footer') ?>