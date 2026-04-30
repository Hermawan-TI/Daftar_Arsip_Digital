<?= $this->include('layout/admin_header') ?>

<h2 class="mb-4"><i class="bi bi-graph-up"></i> Laporan</h2>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-calendar text-primary" style="font-size: 3rem;"></i>
                <h5 class="mt-3">Laporan Per Tahun</h5>
                <p class="text-muted">Lihat statistik daftar arsip berdasarkan tahun</p>
                <div class="d-grid gap-2">
                    <a href="<?= base_url('admin/laporan/per-tahun') ?>" class="btn btn-primary">
                        <i class="bi bi-eye"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-calendar2-month text-success" style="font-size: 3rem;"></i>
                <h5 class="mt-3">Laporan Per Bulan</h5>
                <p class="text-muted">Lihat statistik daftar arsip berdasarkan bulan</p>
                <div class="d-grid gap-2">
                    <a href="<?= base_url('admin/laporan/per-bulan') ?>" class="btn btn-success">
                        <i class="bi bi-eye"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-calendar-day text-warning" style="font-size: 3rem;"></i>
                <h5 class="mt-3">Laporan Per Hari</h5>
                <p class="text-muted">Lihat statistik daftar arsip berdasarkan hari</p>
                <div class="d-grid gap-2">
                    <a href="<?= base_url('admin/laporan/per-hari') ?>" class="btn btn-warning">
                         <i class="bi bi-eye"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-list-ul text-info" style="font-size: 3rem;"></i>
                <h5 class="mt-3">Laporan Semua Daftar Arsip</h5>
                <p class="text-muted">Lihat semua daftar arsip dengan filter berdasarkan instansi</p>
                <div class="d-grid gap-2">
                    <a href="<?= base_url('admin/laporan/semua-arsip') ?>" class="btn btn-info">
                        <i class="bi bi-eye"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('layout/admin_footer') ?>
