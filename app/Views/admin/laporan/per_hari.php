<?= $this->include('layout/admin_header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-calendar-day"></i> <?= $title ?></h2>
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
            <div class="col-md-3">
                <label for="tahun" class="form-label">Tahun</label>
                <select name="tahun" id="tahun" class="form-select">
                    <?php for ($y = date('Y'); $y >= 2020; $y--): ?>
                        <option value="<?= $y ?>" <?= $tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-3">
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
            <div class="col-md-3">
                <label for="hari" class="form-label">Hari</label>
                <select name="hari" id="hari" class="form-select">
                    <?php 
                    $days_in_month = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
                    for ($d = 1; $d <= $days_in_month; $d++): ?>
                        <option value="<?= $d ?>" <?= $hari == $d ? 'selected' : '' ?>><?= $d ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-3">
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
                <h3 class="text-primary"><?= number_format($total_hari) ?></h3>
                <p class="mb-0">Total Daftar Arsip pada <?= $hari ?> <?= $bulan_nama[$bulan] ?> <?= $tahun ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Hourly Report Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail Daftar Arsip - <?= $hari ?> <?= $bulan_nama[$bulan] ?> <?= $tahun ?></h5>
        <div class="btn-group">
            <a href="<?= base_url('admin/laporan/download-per-hari?' . http_build_query(['tahun' => $tahun, 'bulan' => $bulan, 'hari' => $hari])) ?>" class="btn btn-success btn-sm">
                <i class="bi bi-file-earmark-spreadsheet"></i> Download Excel
            </a>
            <a href="<?= base_url('admin/laporan/download-per-hari-pdf?' . http_build_query(['tahun' => $tahun, 'bulan' => $bulan, 'hari' => $hari])) ?>" class="btn btn-primary btn-sm" target="_blank">
                <i class="bi bi-printer"></i> Print
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="12%">Waktu (Jam:Menit)</th>
                        <th width="18%">Nomor Daftar Arsip</th>
                        <th width="65%">Judul Daftar Arsip</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($arsip_detail)): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($arsip_detail as $arsip): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td class="text-center">
                                    <span class="badge bg-info">
                                        <?= date('H:i', strtotime($arsip['created_at'])) ?>
                                    </span>
                                </td>
                                <td>
                                    <code><?= esc($arsip['nomor_daftar_arsip']) ?></code>
                                </td>
                                <td>
                                    <strong><?= esc($arsip['judul']) ?></strong>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                <i class="bi bi-inbox"></i> Tidak ada data arsip pada tanggal ini
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="3" class="text-end">TOTAL:</th>
                        <th><?= number_format($total_hari) ?> arsip</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<?= $this->include('layout/admin_footer') ?>