<?= $this->include('layout/public_header') ?>

<div class="container container-custom my-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url() ?>" class="text-decoration-none">
                    <i class="bi bi-house-door"></i> Beranda
                </a>
            </li>
            <li class="breadcrumb-item">
                <a href="<?= base_url('search') ?>" class="text-decoration-none">
                    <i class="bi bi-search"></i> Pencarian
                </a>
            </li>
            <li class="breadcrumb-item active">Detail Daftar Arsip</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-8 mb-4">
            <!-- Main Content Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-file-earmark-text"></i> 
                        Detail Daftar Arsip Digital
                    </h4>
                </div>
                <div class="card-body p-4">
                    <h1 class="archive-title mb-4"><?= esc($arsip['judul']) ?></h1>
                    
                    <!-- Status Badges -->
                    <div class="mb-4">
                        <span class="badge badge-custom bg-primary me-2">
                            <i class="bi bi-calendar3"></i> <?= $arsip['tahun'] ?>
                        </span>
                        <?php if (!empty($arsip['nama_kategori'])): ?>
                            <span class="badge badge-custom bg-secondary me-2">
                                <i class="bi bi-folder2"></i> <?= esc($arsip['nama_kategori']) ?>
                            </span>
                        <?php endif; ?>
                        <?php if (!empty($arsip['nomor_daftar_arsip'])): ?>
                            <span class="badge badge-custom bg-info me-2">
                                <i class="bi bi-hash"></i> <?= esc($arsip['nomor_daftar_arsip']) ?>
                            </span>
                        <?php endif; ?>
                        
                        <!-- Status Arsip Badge -->
                        <?php if ($arsip['status_daftar_arsip'] == 'aktif'): ?>
                            <span class="badge badge-custom bg-success me-2">
                                <i class="bi bi-check-circle"></i> Aktif
                            </span>
                        <?php else: ?>
                            <span class="badge badge-custom bg-secondary me-2">
                                <i class="bi bi-x-circle"></i> Inaktif
                            </span>
                        <?php endif; ?>
                        
                        <span class="badge badge-custom bg-info">
                            <i class="bi bi-globe"></i> Publik
                        </span>
                    </div>

                    <!-- Archive Information -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="info-item mb-3">
                                <div class="info-label">
                                    <i class="bi bi-building text-primary"></i> Instansi/OPD
                                </div>
                                <div class="info-value">
                                    <?= esc($arsip['nama_instansi'] ?? 'Tidak diketahui') ?>
                                </div>
                            </div>
                            <div class="info-item mb-3">
                                <div class="info-label">
                                    <i class="bi bi-file-earmark text-primary"></i> Tipe File
                                </div>
                                <div class="info-value">
                                    <?= strtoupper(esc($arsip['tipe_file'])) ?>
                                </div>
                            </div>
                            <div class="info-item mb-3">
                                <div class="info-label">
                                    <i class="bi bi-hdd text-primary"></i> Ukuran File
                                </div>
                                <div class="info-value">
                                    <?php 
                                    $size = $arsip['ukuran_file'];
                                    if ($size > 1024 * 1024) {
                                        echo number_format($size / (1024 * 1024), 2) . ' MB';
                                    } else {
                                        echo number_format($size / 1024, 2) . ' KB';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item mb-3">
                                <div class="info-label">
                                    <i class="bi bi-eye text-primary"></i> Total Akses
                                </div>
                                <div class="info-value">
                                    <?= number_format($arsip['jumlah_akses']) ?> kali dilihat
                                </div>
                            </div>
                            <div class="info-item mb-3">
                                <div class="info-label">
                                    <i class="bi bi-clock text-primary"></i> Ditambahkan
                                </div>
                                <div class="info-value">
                                    <?= date('d M Y', strtotime($arsip['created_at'])) ?>
                                </div>
                            </div>
                            <div class="info-item mb-3">
                                <div class="info-label">
                                    <i class="bi bi-calendar-check text-primary"></i> Terakhir Update
                                </div>
                                <div class="info-value">
                                    <?= date('d M Y', strtotime($arsip['updated_at'])) ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <?php if (!empty($arsip['deskripsi'])): ?>
                        <div class="mb-4">
                            <h5 class="section-title">
                                <i class="bi bi-card-text"></i> Deskripsi
                            </h5>
                            <div class="description-box">
                                <?= nl2br(esc($arsip['deskripsi'])) ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Keywords -->
                    <?php if (!empty($arsip['kata_kunci'])): ?>
                        <div class="mb-4">
                            <h5 class="section-title">
                                <i class="bi bi-tags"></i> Kata Kunci Daftar Arsip
                            </h5>
                            <div class="keywords-container">
                                <?php 
                                $keywords = explode(',', $arsip['kata_kunci']);
                                foreach ($keywords as $keyword): 
                                    $keyword = trim($keyword);
                                    if (!empty($keyword)):
                                ?>
                                    <span class="badge badge-custom bg-light text-dark me-2 mb-2">
                                        <i class="bi bi-tag"></i> <?= esc($keyword) ?>
                                    </span>
                                <?php 
                                    endif;
                                endforeach; 
                                ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Action Buttons -->
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="javascript:history.back()" 
                           class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-arrow-left"></i> Kembali 
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Preview Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-eye"></i> Preview Dokumen
                    </h5>
                </div>
                <div class="card-body p-0">
                    <?php 
                    $ext = strtolower(pathinfo($arsip['nama_file'], PATHINFO_EXTENSION));
                    $fileName = $arsip['nama_file'];
                    $fileUrl = base_url('arsip/preview/' . $arsip['id']);
                    ?>
                
                <div class="preview-container">
                        <?php if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'])): ?>
                            <!-- Image Preview -->
                            <div class="preview-container">
                                <img src="<?= $fileUrl ?>" 
                                     class="img-fluid w-100" alt="Preview <?= esc($fileName) ?>" 
                                     style="max-height: 500px; object-fit: contain; background: #f8f9fa;">
                                <div class="preview-actions mt-3 text-center">
                                    <button class="btn btn-outline-primary btn-sm" onclick='openFullscreenPreview("image", "<?= $fileUrl ?>", <?= json_encode($fileName) ?>)'>
                                        <i class="bi bi-arrows-fullscreen"></i> Layar Penuh
                                    </button>
                                </div>
                            </div>
                                 
                        <?php elseif ($ext === 'pdf'): ?>
                            <!-- PDF Preview -->
                            <div class="pdf-preview-container">
                                <iframe src="<?= $fileUrl ?>#toolbar=0&navpanes=0&scrollbar=0&view=FitH&zoom=page-fit" 
                                        width="100%" height="600px" 
                                        style="border: none; background: #f8f9fa;"
                                        loading="lazy">
                                    <p>Browser Anda tidak mendukung preview PDF. 
                                       <a href="<?= $fileUrl ?>" target="_blank">Buka di tab baru</a>
                                    </p>
                                </iframe>
                                <div class="preview-actions mt-3 text-center">
                                    <button class="btn btn-outline-danger btn-sm" onclick='openFullscreenPreview("pdf", "<?= $fileUrl ?>", <?= json_encode($fileName) ?>)'>
                                        <i class="bi bi-arrows-fullscreen"></i> Layar Penuh
                                    </button>
                                </div>
                            </div>
                            
                        <?php elseif (in_array($ext, ['doc', 'docx'])): ?>
                            <!-- Word Document Preview -->
                            <div class="document-preview-container">
                                <div class="preview-header mb-3">
                                    <i class="bi bi-file-earmark-word text-primary" style="font-size: 2rem;"></i>
                                    <h6 class="mt-2">Dokumen Microsoft Word</h6>
                                    <p class="text-muted small"><?= esc($fileName) ?></p>
                                </div>
                                
                                <?php if ($ext === 'docx'): ?>
                                    <div class="preview-loading text-center py-4" id="docx-loading" style="display: none;">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <p class="mt-2">Memuat preview dokumen...</p>
                                    </div>
                                    <div id="docx-preview" class="docx-preview-container" style="display: none;">
                                        <!-- DOCX content will be rendered here -->
                                    </div>
                                    <div class="preview-actions mt-3">
                                        <button class="btn btn-primary btn-sm me-2" onclick="loadDocxPreview('<?= $fileUrl ?>')">
                                            <i class="bi bi-eye"></i> Tampilkan Preview
                                        </button>
                                        <button class="btn btn-outline-primary btn-sm" onclick='openFullscreenPreview("docx", "<?= $fileUrl ?>", <?= json_encode($fileName) ?>)' style="display: none;" id="docx-fullscreen-btn">
                                            <i class="bi bi-arrows-fullscreen"></i> Layar Penuh
                                        </button>
                                    </div>
                                <?php else: ?>
                                    <div class="preview-note">
                                        <div class="alert alert-info">
                                            <i class="bi bi-info-circle"></i>
                                            <strong>Dokumen Word (.doc)</strong><br>
                                            Format DOC lama tidak mendukung preview. Hanya format DOCX yang dapat di-preview.
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                        <?php elseif (in_array($ext, ['xls', 'xlsx'])): ?>
                            <!-- Excel Preview with PHP Backend -->
                            <div class="document-preview-container">
                                <div class="preview-header mb-3">
                                    <i class="bi bi-file-earmark-excel text-success" style="font-size: 2rem;"></i>
                                    <h6 class="mt-2">Spreadsheet Microsoft Excel</h6>
                                    <p class="text-muted small"><?= esc($fileName) ?></p>
                                </div>
                                
                                <div class="preview-loading text-center py-4" id="excel-loading" style="display: none;">
                                    <div class="spinner-border text-success" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <p class="mt-2">Memuat preview spreadsheet...</p>
                                </div>
                                <div id="excel-preview" class="excel-preview-container" style="display: none;">
                                    <!-- Excel content will be rendered here -->
                                </div>
                                <div class="preview-actions mt-3">
                                    <button class="btn btn-success btn-sm me-2" onclick="loadExcelPreview(<?= $arsip['id'] ?>)">
                                        <i class="bi bi-eye"></i> Tampilkan Preview
                                    </button>
                                    <button class="btn btn-outline-success btn-sm" onclick='openFullscreenPreview("excel", <?= $arsip['id'] ?>, <?= json_encode($fileName) ?>)' style="display: none;" id="excel-fullscreen-btn">
                                        <i class="bi bi-arrows-fullscreen"></i> Layar Penuh
                                    </button>
                                </div>
                            </div>
                            
                        <?php else: ?>
                            <!-- Generic File Preview -->
                            <div class="document-preview">
                                <div class="preview-header">
                                    <i class="bi bi-file-earmark text-muted" style="font-size: 3rem;"></i>
                                    <h6 class="mt-2">File <?= strtoupper($ext) ?></h6>
                                    <p class="text-muted small"><?= esc($fileName) ?></p>
                                </div>
                                <div class="file-info mt-3">
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <strong><?= strtoupper($ext) ?></strong><br>
                                            <small class="text-muted">Format</small>
                                        </div>
                                        <div class="col-6">
                                            <strong><?= number_format($arsip['ukuran_file'] / 1024, 2) ?> KB</strong><br>
                                            <small class="text-muted">Ukuran</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- File Info Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle"></i> Informasi File
                    </h5>
                </div>
                <div class="card-body">
                    <div class="file-info-item">
                        <div class="file-info-label">Nama File:</div>
                        <div class="file-info-value"><?= esc($arsip['nama_file']) ?></div>
                    </div>
                    <div class="file-info-item">
                        <div class="file-info-label">Format:</div>
                        <div class="file-info-value"><?= strtoupper($ext) ?></div>
                    </div>
                    <div class="file-info-item">
                        <div class="file-info-label">Status:</div>
                        <div class="file-info-value">
                            <span class="badge bg-success">Tersedia</span>
                        </div>
                    </div>
                </div>
                </div>
            </div>

            <!-- Related Archives -->
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-collection"></i> Arsip Terkait
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">
                        Daftar Arsip lain dari kategori yang sama
                    </p>
                    <div class="d-grid gap-2">
                        <a href="<?= base_url('search?kategori=' . $arsip['kategori_id']) ?>" 
                           class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-folder2"></i> 
                            Lihat Kategori: <?= esc($arsip['nama_kategori']) ?>
                        </a>
                        <a href="<?= base_url('search?instansi=' . $arsip['instansi_id']) ?>" 
                           class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-building"></i> 
                            Arsip dari <?= esc($arsip['nama_instansi']) ?>
                        </a>
                        <a href="<?= base_url('search?tahun=' . $arsip['tahun']) ?>" 
                           class="btn btn-outline-info btn-sm">
                            <i class="bi bi-calendar3"></i> 
                            Arsip Tahun <?= $arsip['tahun'] ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Custom Styles */
.container-custom {
    max-width: 1200px;
}

.archive-title {
    color: #1f2937;
    font-weight: 700;
    line-height: 1.3;
    font-size: 1.75rem;
}

.badge-custom {
    font-size: 0.875rem;
    padding: 0.5rem 0.75rem;
    border-radius: 0.5rem;
    font-weight: 500;
}

.section-title {
    color: #374151;
    font-weight: 600;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #e5e7eb;
}

.info-item {
    border-bottom: 1px solid #f0f0f0;
    padding-bottom: 0.75rem;
}

.info-label {
    font-weight: 600;
    color: #6b7280;
    font-size: 0.875rem;
    margin-bottom: 0.25rem;
}

.info-value {
    color: #1f2937;
    font-size: 1rem;
}

.description-box {
    background: #f8f9fa;
    border-radius: 0.5rem;
    padding: 1.5rem;
    border-left: 4px solid var(--primary-color);
    line-height: 1.6;
}

.keywords-container {
    background: #f8f9fa;
    border-radius: 0.5rem;
    padding: 1rem;
}

.file-info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0;
    border-bottom: 1px solid #f0f0f0;
}

.file-info-item:last-child {
    border-bottom: none;
}

.file-info-label {
    font-weight: 500;
    color: #6b7280;
    font-size: 0.875rem;
}

.file-info-value {
    font-weight: 600;
    color: #1f2937;
    font-size: 0.875rem;
}

.preview-container {
    background: #f8f9fa;
    border-radius: 0.5rem;
    overflow: hidden;
    min-height: 200px;
}

.document-preview-container {
    background: #f8f9fa;
    border-radius: 0.75rem;
    padding: 1.5rem;
    min-height: 300px;
}

.docx-preview-container,
.excel-preview-container {
    background: white;
    border-radius: 0.5rem;
    border: 1px solid #e5e7eb;
    max-height: 600px;
    overflow-y: auto;
    padding: 1rem;
}

.excel-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.875rem;
    margin: 0;
}

.excel-table th,
.excel-table td {
    border: 1px solid #d1d5db;
    padding: 0.5rem;
    text-align: left;
    vertical-align: top;
    word-wrap: break-word;
    max-width: 200px;
}

.excel-table th {
    background-color: #f3f4f6;
    font-weight: 600;
    position: sticky;
    top: 0;
    z-index: 10;
}

.excel-table tr:nth-child(even) {
    background-color: #f9fafb;
}

.excel-table tr:hover {
    background-color: #f0f9ff;
}

.excel-table td:empty::after {
    content: '\00a0';
    color: transparent;
}

.sheet-tabs {
    border-bottom: 1px solid #dee2e6;
    padding-bottom: 0.5rem;
    margin-bottom: 1rem;
}

.sheet-tabs .btn {
    border-radius: 0.25rem 0.25rem 0 0;
    margin-bottom: -1px;
    border-bottom: 2px solid transparent;
}

.sheet-tabs .btn.active {
    border-bottom-color: #0d6efd;
    background-color: #0d6efd;
    color: white;
}

.sheet-tabs .btn:not(.active):hover {
    border-bottom-color: #6c757d;
}

.preview-error {
    background: #fef2f2;
    border: 1px solid #fecaca;
    border-radius: 0.5rem;
    padding: 1rem;
    color: #dc2626;
    text-align: center;
}

/* Fullscreen Preview Modal */
.fullscreen-preview-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(0, 0, 0, 0.95);
    z-index: 9999;
    display: none;
    flex-direction: column;
}

.fullscreen-preview-header {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    padding: 1rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: white;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.fullscreen-preview-title {
    font-size: 1.25rem;
    font-weight: 600;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.fullscreen-preview-controls {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.fullscreen-btn {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 0.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.fullscreen-btn:hover {
    background: rgba(255, 255, 255, 0.2);
    color: white;
}

.fullscreen-preview-content {
    flex: 1;
    overflow: hidden;
    padding: 1rem;
    display: flex;
    flex-direction: column;
    position: relative;
}

#fullscreen-content {
    flex: 1;
    overflow: auto;
    background: white;
    border-radius: 0.5rem;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
}

.fullscreen-loading {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    color: #6b7280;
    z-index: 10;
}

.fullscreen-excel-preview {
    width: 100%;
    height: 100%;
    overflow: auto;
    padding: 2rem;
    background: white;
    border-radius: 0.5rem;
}

.preview-container img {
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
    -webkit-user-drag: none;
    -khtml-user-drag: none;
    -moz-user-drag: none;
    -o-user-drag: none;
    user-drag: none;
}

.fullscreen-image {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    display: block;
    margin: 0 auto;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
    -webkit-user-drag: none;
    -khtml-user-drag: none;
    -moz-user-drag: none;
    -o-user-drag: none;
    user-drag: none;
}

.fullscreen-pdf {
    width: 100%;
    height: 100%;
    background: white;
    border: none;
}

/* Hide PDF viewer controls */
iframe[src*=".pdf"] {
    border: none !important;
}

/* Additional PDF iframe styling */
.pdf-preview-container iframe,
.fullscreen-pdf {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
}
</style>

<script>
function loadExcelPreview(arsipId) {
    const loadingEl = document.getElementById('excel-loading');
    const previewEl = document.getElementById('excel-preview');
    const button = event.target;
    
    // Show loading
    loadingEl.style.display = 'block';
    button.disabled = true;
    button.innerHTML = '<i class="bi bi-hourglass-split"></i> Memuat...';
    
    fetch(`<?= base_url('arsip/preview-excel/') ?>${arsipId}`)
        .then(response => {
            if (!response.ok) throw new Error('Failed to fetch Excel data');
            return response.json();
        })
        .then(data => {
            if (data.error) {
                throw new Error(data.error);
            }
            
            // Show preview
            loadingEl.style.display = 'none';
            previewEl.style.display = 'block';
            
            let htmlContent = '';
            
            // Create sheet tabs if multiple sheets
            if (data.worksheets.length > 1) {
                htmlContent += '<div class="sheet-tabs mb-3">';
                data.worksheets.forEach((sheet, index) => {
                    const activeClass = index === 0 ? 'active btn-primary' : 'btn-outline-primary';
                    htmlContent += `<button class="btn btn-sm ${activeClass} me-2" 
                                      onclick="switchExcelSheet(${index})" 
                                      data-sheet-index="${index}">
                                      ${sheet.name}
                                    </button>`;
                });
                htmlContent += '</div>';
            }
            
            // Create container for sheets
            htmlContent += '<div id="excel-sheets-container">';
            
            data.worksheets.forEach((sheet, sheetIndex) => {
                const isActive = sheetIndex === 0;
                htmlContent += `<div class="excel-sheet" data-sheet="${sheetIndex}" style="display: ${isActive ? 'block' : 'none'}">`;
                
                // Sheet info
                htmlContent += `<div class="mb-3">
                    <h6><i class="bi bi-table"></i> ${sheet.name}</h6>
                    <small class="text-muted">
                        Menampilkan ${sheet.rows} dari ${sheet.totalRows} baris × ${sheet.cols} dari ${sheet.totalCols} kolom
                    </small>
                </div>`;
                
                // Create table
                htmlContent += '<div class="table-responsive" style="max-height: 400px; overflow: auto;">';
                htmlContent += '<table class="table table-bordered excel-table">';
                
                sheet.data.forEach((row, rowIndex) => {
                    htmlContent += '<tr>';
                    row.forEach(cell => {
                        const cellTag = cell.isHeader ? 'th' : 'td';
                        const cellClass = cell.isHeader ? 'table-dark' : '';
                        const alignClass = cell.type === 'number' ? 'text-end' : 
                                         cell.type === 'date' ? 'text-center' : '';
                        
                        htmlContent += `<${cellTag} class="${cellClass} ${alignClass}">${escapeHtml(cell.value || '')}</${cellTag}>`;
                    });
                    htmlContent += '</tr>';
                });
                
                htmlContent += '</table></div></div>';
            });
            
            htmlContent += '</div>';
            
            previewEl.innerHTML = htmlContent;
            
            // Store data for fullscreen view
            window.currentExcelData = data;
            
            button.style.display = 'none';
            document.getElementById('excel-fullscreen-btn').style.display = 'inline-block';
        })
        .catch(error => {
            console.error('Error loading Excel:', error);
            loadingEl.style.display = 'none';
            previewEl.style.display = 'block';
            previewEl.innerHTML = `
                <div class="preview-error">
                    <i class="bi bi-exclamation-triangle"></i>
                    <p class="mt-2 mb-0">Tidak dapat memuat preview Excel: ${error.message}</p>
                </div>
            `;
            button.disabled = false;
            button.innerHTML = '<i class="bi bi-arrow-clockwise"></i> Coba Lagi';
        });
}

function switchExcelSheet(sheetIndex) {
    // Hide all sheets
    document.querySelectorAll('.excel-sheet').forEach(sheet => {
        sheet.style.display = 'none';
    });
    
    // Show selected sheet
    const targetSheet = document.querySelector(`[data-sheet="${sheetIndex}"]`);
    if (targetSheet) {
        targetSheet.style.display = 'block';
    }
    
    // Update active tab
    document.querySelectorAll('[data-sheet-index]').forEach(btn => {
        btn.classList.remove('active', 'btn-primary');
        btn.classList.add('btn-outline-primary');
    });
    
    const activeBtn = document.querySelector(`[data-sheet-index="${sheetIndex}"]`);
    if (activeBtn) {
        activeBtn.classList.add('active', 'btn-primary');
        activeBtn.classList.remove('btn-outline-primary');
    }
}

function loadDocxPreview(fileUrl) {
    const loadingEl = document.getElementById('docx-loading');
    const previewEl = document.getElementById('docx-preview');
    const button = event.target;
    
    // Show loading
    loadingEl.style.display = 'block';
    button.disabled = true;
    button.innerHTML = '<i class="bi bi-hourglass-split"></i> Memuat...';
    
    fetch(fileUrl)
        .then(response => {
            if (!response.ok) throw new Error('Failed to fetch file');
            return response.arrayBuffer();
        })
        .then(data => {
            // Use docx-preview library
            docxPreview.renderAsync(data, previewEl, null, {
                className: "docx-preview-container",
                inWrapper: false,
                ignoreWidth: false,
                ignoreHeight: false,
                ignoreFonts: false,
                breakPages: true,
                ignoreLastRenderedPageBreak: true,
                experimental: false,
                trimXmlDeclaration: true,
                useBase64URL: false,
                useMathMLPolyfill: false,
                renderChanges: false,
                renderHeaders: true,
                renderFooters: true,
                renderFootnotes: true,
                renderEndnotes: true
            }).then(() => {
                // Success
                loadingEl.style.display = 'none';
                previewEl.style.display = 'block';
                button.style.display = 'none';
                document.getElementById('docx-fullscreen-btn').style.display = 'inline-block';
            }).catch(error => {
                throw error;
            });
        })
        .catch(error => {
            console.error('Error loading DOCX:', error);
            loadingEl.style.display = 'none';
            previewEl.style.display = 'block';
            previewEl.innerHTML = `
                <div class="preview-error">
                    <i class="bi bi-exclamation-triangle"></i>
                    <p class="mt-2 mb-0">Tidak dapat memuat preview Word. File mungkin rusak atau format tidak didukung.</p>
                </div>
            `;
            button.disabled = false;
            button.innerHTML = '<i class="bi bi-arrow-clockwise"></i> Coba Lagi';
        });
}

function openFullscreenPreview(type, fileUrlOrId, fileName) {
    console.log('openFullscreenPreview called:', {type, fileUrlOrId, fileName});
    
    const modal = document.getElementById('fullscreen-preview-modal');
    const title = document.getElementById('fullscreen-title');
    const icon = document.getElementById('fullscreen-icon');
    const content = document.getElementById('fullscreen-content');
    const loading = document.getElementById('fullscreen-loading');
    
    if (!modal) {
        console.error('Fullscreen modal not found!');
        alert('Error: Modal tidak ditemukan');
        return;
    }
    
    console.log('Modal elements:', {modal, title, icon, content, loading});
    
    // Set title and icon based on file type
    if (title) title.textContent = fileName;
    
    if (icon) {
        switch(type) {
            case 'image':
                icon.className = 'bi bi-image';
                break;
            case 'pdf':
                icon.className = 'bi bi-file-earmark-pdf';
                break;
            case 'excel':
                icon.className = 'bi bi-file-earmark-excel';
                break;
            case 'docx':
                icon.className = 'bi bi-file-earmark-word';
                break;
            default:
                icon.className = 'bi bi-file-earmark';
        }
    }
    
    // Show modal
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
    console.log('Modal displayed');
    
    // Show loading
    if (loading) loading.style.display = 'block';
    if (content) content.innerHTML = '';
    
    // Load content based on type
    switch(type) {
        case 'image':
            loadFullscreenImage(fileUrlOrId, content, loading);
            break;
        case 'pdf':
            loadFullscreenPdf(fileUrlOrId, content, loading);
            break;
        case 'excel':
            loadFullscreenExcel(fileUrlOrId, content, loading);
            break;
        case 'docx':
            loadFullscreenDocx(fileUrlOrId, content, loading);
            break;
        default:
            console.error('Unknown preview type:', type);
    }
}

function loadFullscreenImage(fileUrl, contentEl, loadingEl) {
    const img = new Image();
    img.onload = function() {
        loadingEl.style.display = 'none';
        contentEl.innerHTML = `<img src="${fileUrl}" class="fullscreen-image" alt="Fullscreen Image">`;
    };
    img.onerror = function() {
        loadingEl.style.display = 'none';
        contentEl.innerHTML = `
            <div class="preview-error">
                <i class="bi bi-exclamation-triangle"></i>
                <p class="mt-2 mb-0">Tidak dapat memuat gambar.</p>
            </div>
        `;
    };
    img.src = fileUrl;
}

function loadFullscreenPdf(fileUrl, contentEl, loadingEl) {
    loadingEl.style.display = 'none';
    contentEl.innerHTML = `
        <iframe src="${fileUrl}#toolbar=0&navpanes=0&scrollbar=0&view=FitH&zoom=page-fit" 
                class="fullscreen-pdf" 
                frameborder="0"
                loading="lazy">
            <p style="color: white;">Browser Anda tidak mendukung preview PDF. 
               <a href="${fileUrl}" target="_blank" style="color: #60a5fa;">Buka di tab baru</a>
            </p>
        </iframe>
    `;
}

function loadFullscreenExcel(arsipId, contentEl, loadingEl) {
    if (!window.currentExcelData) {
        // If no data is loaded, fetch it first
        fetch(`<?= base_url('arsip/preview-excel/') ?>${arsipId}`)
            .then(response => {
                if (!response.ok) throw new Error('Failed to fetch Excel data');
                return response.json();
            })
            .then(data => {
                if (data.error) {
                    throw new Error(data.error);
                }
                window.currentExcelData = data;
                renderFullscreenExcel(data, contentEl, loadingEl);
            })
            .catch(error => {
                console.error('Error loading Excel:', error);
                loadingEl.style.display = 'none';
                contentEl.innerHTML = `
                    <div class="preview-error">
                        <i class="bi bi-exclamation-triangle"></i>
                        <p class="mt-2 mb-0">Tidak dapat memuat preview Excel: ${error.message}</p>
                    </div>
                `;
            });
    } else {
        renderFullscreenExcel(window.currentExcelData, contentEl, loadingEl);
    }
}

function renderFullscreenExcel(data, contentEl, loadingEl) {
    loadingEl.style.display = 'none';
    
    let htmlContent = '<div class="fullscreen-excel-preview">';
    
    // Header
    htmlContent += `<div class="mb-3">
        <h5><i class="bi bi-table"></i> ${data.filename}</h5>
    </div>`;
    
    // Create sheet tabs if multiple sheets
    if (data.worksheets.length > 1) {
        htmlContent += '<div class="sheet-tabs mb-3">';
        data.worksheets.forEach((sheet, index) => {
            const activeClass = index === 0 ? 'active btn-primary' : 'btn-outline-primary';
            htmlContent += `<button class="btn btn-sm ${activeClass} me-2" 
                              onclick="switchFullscreenExcelSheet(${index})" 
                              data-fullscreen-sheet-index="${index}">
                              ${sheet.name}
                            </button>`;
        });
        htmlContent += '</div>';
    }
    
    // Create container for sheets
    htmlContent += '<div id="fullscreen-excel-sheets-container">';
    
    data.worksheets.forEach((sheet, sheetIndex) => {
        const isActive = sheetIndex === 0;
        htmlContent += `<div class="fullscreen-excel-sheet" data-fullscreen-sheet="${sheetIndex}" style="display: ${isActive ? 'block' : 'none'}">`;
        
        // Sheet info
        htmlContent += `<div class="mb-3">
            <h6><i class="bi bi-table"></i> ${sheet.name}</h6>
            <p class="text-muted">
                Menampilkan ${sheet.rows} dari ${sheet.totalRows} baris × ${sheet.cols} dari ${sheet.totalCols} kolom
            </p>
        </div>`;
        
        // Create table
        htmlContent += '<div class="table-responsive" style="max-height: 70vh; overflow: auto;">';
        htmlContent += '<table class="table table-bordered excel-table">';
        
        sheet.data.forEach((row, rowIndex) => {
            htmlContent += '<tr>';
            row.forEach(cell => {
                const cellTag = cell.isHeader ? 'th' : 'td';
                const cellClass = cell.isHeader ? 'table-dark' : '';
                const alignClass = cell.type === 'number' ? 'text-end' : 
                                 cell.type === 'date' ? 'text-center' : '';
                
                htmlContent += `<${cellTag} class="${cellClass} ${alignClass}">${escapeHtml(cell.value || '')}</${cellTag}>`;
            });
            htmlContent += '</tr>';
        });
        
        htmlContent += '</table></div></div>';
    });
    
    htmlContent += '</div></div>';
    
    contentEl.innerHTML = htmlContent;
}

function switchFullscreenExcelSheet(sheetIndex) {
    // Hide all sheets
    document.querySelectorAll('.fullscreen-excel-sheet').forEach(sheet => {
        sheet.style.display = 'none';
    });
    
    // Show selected sheet
    const targetSheet = document.querySelector(`[data-fullscreen-sheet="${sheetIndex}"]`);
    if (targetSheet) {
        targetSheet.style.display = 'block';
    }
    
    // Update active tab
    document.querySelectorAll('[data-fullscreen-sheet-index]').forEach(btn => {
        btn.classList.remove('active', 'btn-primary');
        btn.classList.add('btn-outline-primary');
    });
    
    const activeBtn = document.querySelector(`[data-fullscreen-sheet-index="${sheetIndex}"]`);
    if (activeBtn) {
        activeBtn.classList.add('active', 'btn-primary');
        activeBtn.classList.remove('btn-outline-primary');
    }
}

function loadFullscreenDocx(fileUrl, contentEl, loadingEl) {
    fetch(fileUrl)
        .then(response => {
            if (!response.ok) throw new Error('Failed to fetch file');
            return response.arrayBuffer();
        })
        .then(data => {
            const previewContainer = document.createElement('div');
            previewContainer.className = 'fullscreen-docx-preview';
            previewContainer.style.cssText = 'width: 100%; height: 100%; overflow: auto; padding: 2rem; background: white; border-radius: 0.5rem;';
            contentEl.appendChild(previewContainer);
            
            docxPreview.renderAsync(data, previewContainer, null, {
                className: "fullscreen-docx-preview",
                inWrapper: false,
                ignoreWidth: false,
                ignoreHeight: false,
                ignoreFonts: false,
                breakPages: true,
                ignoreLastRenderedPageBreak: true,
                experimental: false,
                trimXmlDeclaration: true,
                useBase64URL: false,
                useMathMLPolyfill: false,
                renderChanges: false,
                renderHeaders: true,
                renderFooters: true,
                renderFootnotes: true,
                renderEndnotes: true
            }).then(() => {
                loadingEl.style.display = 'none';
            }).catch(error => {
                throw error;
            });
        })
        .catch(error => {
            console.error('Error loading DOCX:', error);
            loadingEl.style.display = 'none';
            contentEl.innerHTML = `
                <div class="preview-error">
                    <i class="bi bi-exclamation-triangle"></i>
                    <p class="mt-2 mb-0">Tidak dapat memuat preview Word.</p>
                </div>
            `;
        });
}

function closeFullscreenPreview() {
    const modal = document.getElementById('fullscreen-preview-modal');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeFullscreenPreview();
    }
    
    // Prevent download shortcuts in fullscreen mode (only critical ones)
    const modal = document.getElementById('fullscreen-preview-modal');
    if (modal && modal.style.display === 'flex') {
        // Prevent Ctrl+S (Save As) - most common download shortcut
        if (e.ctrlKey && e.key === 's') {
            e.preventDefault();
            return false;
        }
    }
});
</script>

<!-- Fullscreen Preview Modal -->
<div id="fullscreen-preview-modal" class="fullscreen-preview-modal">
    <div class="fullscreen-preview-header">
        <h3 class="fullscreen-preview-title">
            <i class="bi bi-file-earmark" id="fullscreen-icon"></i>
            <span id="fullscreen-title">Preview Dokumen</span>
        </h3>
        <div class="fullscreen-preview-controls">
            <button class="fullscreen-btn" onclick="closeFullscreenPreview()">
                <i class="bi bi-x-lg"></i> Tutup
            </button>
        </div>
    </div>
    <div class="fullscreen-preview-content">
        <div class="fullscreen-loading" id="fullscreen-loading">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Memuat preview...</p>
        </div>
        <div id="fullscreen-content"></div>
    </div>
</div>

<!-- JavaScript Libraries for Office Preview -->
<script src="https://unpkg.com/docx-preview@0.1.4/dist/docx-preview.min.js"></script>

<?= $this->include('layout/public_footer') ?>