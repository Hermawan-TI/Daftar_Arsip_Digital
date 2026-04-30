<?= $this->include('layout/admin_header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-speedometer2 me-2"></i>Dashboard</h2>
        <p class="text-muted mb-0">Selamat datang di panel admin daftar arsip digital</p>
    </div>
    <div class="d-none d-md-block">
        <span class="badge bg-primary px-3 py-2">
            <i class="bi bi-calendar3 me-1"></i>
            <?= date('d M Y') ?>
        </span>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4 justify-content-center">
    <div class="col-xl-4 col-lg-4 col-md-6">
        <div class="card border-0 bg-gradient" style="background: linear-gradient(135deg, #2563eb 0%, #1e40af 50%, #1e3a8a 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h3 class="mb-1 fw-bold" style="color: #1f2937 !important;"><?= number_format($total_arsip) ?></h3>
                        <p class="mb-0" style="color: #374151 !important;">Total Daftar Arsip</p>
                    </div>
                    <div class="bg-white bg-opacity-90 rounded-3 p-3">
                        <i class="bi bi-file-earmark-text" style="font-size: 1.5rem; color: #2563eb !important;"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <small style="color: #4b5563 !important;">
                        <i class="bi bi-arrow-up me-1"></i>
                        Aktif dan tersedia
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-lg-4 col-md-6">
        <div class="card border-0 bg-gradient" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h3 class="mb-1 fw-bold" style="color: #1f2937 !important;"><?= number_format($total_kategori) ?></h3>
                        <p class="mb-0" style="color: #374151 !important;">Kategori</p>
                    </div>
                    <div class="bg-white bg-opacity-90 rounded-3 p-3">
                        <i class="bi bi-folder" style="font-size: 1.5rem; color: #10b981 !important;"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <small style="color: #4b5563 !important;">
                        <i class="bi bi-collection me-1"></i>
                        Klasifikasi daftar arsip
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-lg-4 col-md-6">
        <div class="card border-0 bg-gradient" style="background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h3 class="mb-1 fw-bold" style="color: #1f2937 !important;"><?= number_format($total_instansi) ?></h3>
                        <p class="mb-0" style="color: #374151 !important;">Instansi/OPD</p>
                    </div>
                    <div class="bg-white bg-opacity-90 rounded-3 p-3">
                        <i class="bi bi-building" style="font-size: 1.5rem; color: #2563eb !important;"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <small style="color: #4b5563 !important;">
                        <i class="bi bi-people me-1"></i>
                        Organisasi terdaftar
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card" style="background: linear-gradient(135deg, #334155 0%, #475569 100%); border: 1px solid #64748b;">
            <div class="card-header" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border-bottom: none;">
                <h5 class="mb-0 text-white">
                    <i class="bi bi-lightning-charge me-2"></i>
                    Aksi Cepat
                </h5>
            </div>
            <div class="card-body" style="background: linear-gradient(135deg, #334155 0%, #475569 100%); padding: 2rem;">
                <div class="row g-3">
                    <div class="col-lg-3 col-md-6">
                        <a href="<?= base_url('admin/arsip/create') ?>" class="btn btn-primary w-100 py-3" style="background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); border: none;">
                            <i class="bi bi-plus-circle d-block mb-2" style="font-size: 1.5rem;"></i>
                            <span class="fw-semibold">Tambah Daftar Arsip</span>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="<?= base_url('admin/kategori/create') ?>" class="btn btn-success w-100 py-3" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none;">
                            <i class="bi bi-folder-plus d-block mb-2" style="font-size: 1.5rem;"></i>
                            <span class="fw-semibold">Tambah Kategori</span>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="<?= base_url('admin/instansi/create') ?>" class="btn w-100 py-3" style="background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); border: none; color: white;">
                            <i class="bi bi-building-add d-block mb-2" style="font-size: 1.5rem;"></i>
                            <span class="fw-semibold">Tambah Instansi</span>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="<?= base_url('admin/laporan') ?>" class="btn w-100 py-3" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border: none; color: white;">
                            <i class="bi bi-graph-up d-block mb-2" style="font-size: 1.5rem;"></i>
                            <span class="fw-semibold">Lihat Laporan</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Tables -->
<div class="row g-4">
    <div class="col-12">
        <div class="card" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border: 1px solid #cbd5e1;">
            <div class="card-header d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); color: white; border-bottom: none;">
                <h5 class="mb-0 text-white">
                    <i class="bi bi-clock-history me-2"></i>
                    Daftar Arsip Terbaru
                </h5>
                <a href="<?= base_url('admin/arsip') ?>" class="btn btn-sm btn-light">
                    Lihat Semua
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead style="background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);">
                            <tr>
                                <th class="border-0" style="color: #1e293b; font-weight: 600;">Judul</th>
                                <th class="border-0 d-none d-md-table-cell" style="color: #1e293b; font-weight: 600;">Kategori</th>
                                <th class="border-0 d-none d-lg-table-cell" style="color: #1e293b; font-weight: 600;">Instansi</th>
                                <th class="border-0 d-none d-lg-table-cell" style="color: #1e293b; font-weight: 600;">Tahun</th>
                                <th class="border-0" style="color: #1e293b; font-weight: 600;">Status</th>
                                <th class="border-0 text-center" style="color: #1e293b; font-weight: 600;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody style="background: white;">
                            <?php if (!empty($arsip_terbaru)): ?>
                                <?php foreach ($arsip_terbaru as $arsip): ?>
                                    <tr style="border-bottom: 1px solid #e2e8f0;">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary bg-opacity-10 rounded-2 p-2 me-3">
                                                    <i class="bi bi-file-earmark-text text-primary"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0 fw-semibold" style="color: #1e293b;"><?= esc($arsip['judul']) ?></h6>
                                                    <small class="text-muted d-md-none">
                                                        <?= esc($arsip['nama_kategori'] ?? 'Tanpa Kategori') ?> • <?= $arsip['tahun'] ?>
                                                    </small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="d-none d-md-table-cell">
                                            <span class="badge" style="background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%); color: #475569;">
                                                <?= esc($arsip['nama_kategori'] ?? 'Tanpa Kategori') ?>
                                            </span>
                                        </td>
                                        <td class="d-none d-lg-table-cell">
                                            <span class="text-muted">
                                                <?= esc($arsip['nama_instansi'] ?? 'Tidak diketahui') ?>
                                            </span>
                                        </td>
                                        <td class="d-none d-lg-table-cell">
                                            <span class="fw-semibold" style="color: #374151;"><?= $arsip['tahun'] ?></span>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?= $arsip['status_daftar_arsip'] == 'aktif' ? 'success' : 'secondary' ?>">
                                                <?= ucfirst($arsip['status_daftar_arsip']) ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="<?= base_url('admin/arsip/edit/' . $arsip['id']) ?>" 
                                                   class="btn btn-sm btn-outline-primary" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="<?= base_url('arsip/detail/' . $arsip['id']) ?>" 
                                                   class="btn btn-sm btn-outline-info" title="Lihat Detail" target="_blank">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        <i class="bi bi-inbox d-block mb-2" style="font-size: 2rem;"></i>
                                        Belum ada daftar arsip
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>



<?= $this->include('layout/admin_footer') ?>
