<?= $this->include('layout/public_header') ?>

<div class="container container-custom my-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url() ?>" class="text-decoration-none">
                    <i class="bi bi-house-door"></i> Beranda
                </a>
            </li>
            <li class="breadcrumb-item active">Pencarian Daftar Arsip</li>
        </ol>
    </nav>

    <div class="text-center mb-5">
        <h1 class="section-title justify-content-center">
            <i class="bi bi-search"></i>
            Pencarian Daftar Arsip Digital
        </h1>
        <p class="text-muted">Temukan dokumen daftar arsip yang Anda butuhkan dengan mudah dan cepat</p>
    </div>

    <!-- Search Form -->
    <div class="card shadow-sm mb-5">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="bi bi-funnel"></i> Filter Pencarian
            </h5>
        </div>
        <div class="card-body p-4">
            <form action="<?= base_url('search') ?>" method="get">
                <div class="row g-4">
                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-search"></i> Kata Kunci Daftar Arsip
                        </label>
                        <div class="search-autocomplete-container">
                            <input type="text" name="keyword" id="searchInput" class="form-control form-control-lg" 
                                   placeholder="Masukkan judul, nomor daftar arsip, atau kata kunci..." 
                                   value="<?= esc($keyword) ?>" autocomplete="off">
                            <div id="searchSuggestions" class="search-suggestions"></div>
                        </div>
                        <div class="form-text">
                            <i class="bi bi-info-circle"></i> 
                            Gunakan kata kunci spesifik untuk hasil yang lebih akurat
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-calendar3"></i> Tahun
                        </label>
                        <select name="tahun" class="form-select">
                            <option value="">Semua Tahun</option>
                            <?php foreach ($tahun_list as $t): ?>
                                <option value="<?= $t['tahun'] ?>" <?= $filters['tahun'] == $t['tahun'] ? 'selected' : '' ?>>
                                    <?= $t['tahun'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-folder2"></i> Kategori
                        </label>
                        <select name="kategori" class="form-select">
                            <option value="">Semua Kategori</option>
                            <?php foreach ($kategori_list as $k): ?>
                                <option value="<?= $k['id'] ?>" <?= $filters['kategori_id'] == $k['id'] ? 'selected' : '' ?>>
                                    <?= esc($k['nama_kategori']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-building"></i> Instansi/OPD
                        </label>
                        <select name="instansi" class="form-select">
                            <option value="">Semua Instansi</option>
                            <?php foreach ($instansi_list as $i): ?>
                                <option value="<?= $i['id'] ?>" <?= $filters['instansi_id'] == $i['id'] ? 'selected' : '' ?>>
                                    <?= esc($i['nama_instansi']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-sort-down"></i> Urutkan
                        </label>
                        <select name="sort" class="form-select">
                            <option value="terbaru" <?= $sort == 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
                            <option value="terlama" <?= $sort == 'terlama' ? 'selected' : '' ?>>Terlama</option>
                            <option value="judul" <?= $sort == 'judul' ? 'selected' : '' ?>>Berdasarkan Judul</option>
                        </select>
                    </div>
                    
                    <div class="col-12">
                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-primary btn-lg px-4">
                                <i class="bi bi-search"></i> Cari Daftar Arsip
                            </button>
                            <a href="<?= base_url('search') ?>" class="btn btn-outline-secondary btn-lg px-4">
                                <i class="bi bi-arrow-clockwise"></i> Reset
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Search Results -->
    <?php if (isset($_GET['keyword']) || isset($_GET['tahun']) || isset($_GET['kategori']) || isset($_GET['instansi']) || isset($_GET['sort'])): ?>
        <?php if (!empty($arsip_list)): ?>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">
                    <i class="bi bi-file-earmark-text"></i> 
                    Hasil Pencarian
                    <span class="badge bg-primary ms-2"><?= count($arsip_list) ?> dokumen</span>
                </h4>
                <?php if (!empty($keyword)): ?>
                    <small class="text-muted">
                        Menampilkan hasil untuk: <strong>"<?= esc($keyword) ?>"</strong>
                    </small>
                <?php endif; ?>
            </div>

            <div class="row">
                <?php foreach ($arsip_list as $arsip): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="archive-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <span class="badge badge-custom bg-primary">
                                        <i class="bi bi-calendar3"></i> <?= $arsip['tahun'] ?>
                                    </span>
                                    <small class="text-muted">
                                        <i class="bi bi-eye"></i> <?= number_format($arsip['jumlah_akses']) ?>
                                    </small>
                                </div>
                                
                                <h5 class="archive-title mb-3">
                                    <?= esc($arsip['judul']) ?>
                                </h5>
                                
                                <?php if (!empty($arsip['deskripsi'])): ?>
                                    <p class="text-muted small mb-3">
                                        <?= esc(substr($arsip['deskripsi'], 0, 120)) ?><?= strlen($arsip['deskripsi']) > 120 ? '...' : '' ?>
                                    </p>
                                <?php endif; ?>
                                
                                <div class="mb-3">
                                    <?php if ($arsip['nama_kategori']): ?>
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
                                    <?php if ($arsip['status_daftar_arsip'] == 'inaktif'): ?>
                                        <span class="badge badge-custom bg-secondary me-2">
                                            <i class="bi bi-x-circle"></i> Inaktif
                                        </span>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="archive-meta mb-3">
                                    <i class="bi bi-building"></i> 
                                    <?= esc($arsip['nama_instansi'] ?? 'Tidak diketahui') ?>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <a href="<?= base_url('arsip/detail/' . $arsip['id']) ?>" 
                                       class="btn btn-outline-custom btn-sm">
                                        <i class="bi bi-eye"></i> Lihat Detail
                                    </a>
                                    <?php if (!empty($arsip['nama_file'])): ?>
                                        <small class="text-muted">
                                            <i class="bi bi-file-earmark"></i> 
                                            <?= strtoupper(pathinfo($arsip['nama_file'], PATHINFO_EXTENSION)) ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if (isset($pager)): ?>
                <div class="d-flex justify-content-center mt-5">
                    <nav aria-label="Navigasi halaman">
                        <?= $pager->links() ?>
                    </nav>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <!-- No Results -->
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="bi bi-search text-muted" style="font-size: 5rem;"></i>
                </div>
                <h4 class="text-muted mb-3">Tidak Ada Hasil Ditemukan</h4>
                <p class="text-muted mb-4">
                    <?php if (!empty($keyword)): ?>
                        Maaf, tidak ada daftar arsip yang cocok dengan pencarian "<strong><?= esc($keyword) ?></strong>".
                    <?php else: ?>
                        Tidak ada daftar arsip yang sesuai dengan filter yang dipilih.
                    <?php endif; ?>
                </p>
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <i class="bi bi-lightbulb"></i> Tips Pencarian:
                                </h6>
                                <ul class="list-unstyled mb-0 text-start">
                                    <li><i class="bi bi-check-circle text-success"></i> Gunakan kata kunci yang lebih umum</li>
                                    <li><i class="bi bi-check-circle text-success"></i> Periksa ejaan kata kunci</li>
                                    <li><i class="bi bi-check-circle text-success"></i> Coba kombinasi kata kunci yang berbeda</li>
                                    <li><i class="bi bi-check-circle text-success"></i> Gunakan filter kategori atau tahun</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="<?= base_url('search') ?>" class="btn btn-primary me-3">
                        <i class="bi bi-arrow-clockwise"></i> Coba Lagi
                    </a>
                    <a href="<?= base_url() ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-house-door"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <!-- Initial State - No Search Performed -->
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="bi bi-search-heart text-primary" style="font-size: 5rem;"></i>
            </div>
            <h4 class="text-primary mb-3">Siap Membantu Pencarian Anda</h4>
            <p class="text-muted mb-4">
                Gunakan form di atas untuk mencari daftar arsip digital yang Anda butuhkan.<br>
                Anda dapat mencari berdasarkan kata kunci, kategori, instansi, atau tahun.
            </p>
            
            <!-- Quick Search Suggestions -->
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h6 class="card-title mb-3">
                                <i class="bi bi-lightning"></i> Pencarian Cepat:
                            </h6>
                            <div class="d-flex flex-wrap justify-content-center gap-2">
                                <a href="<?= base_url('search?sort=terbaru') ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-clock"></i> Daftar Arsip Terbaru
                                </a>
                                <a href="<?= base_url('search?sort=judul') ?>" class="btn btn-outline-success btn-sm">
                                    <i class="bi bi-sort-alpha-down"></i> Berdasarkan Judul
                                </a>
                                <?php if (!empty($kategori_list)): ?>
                                    <?php foreach (array_slice($kategori_list, 0, 3) as $kategori): ?>
                                        <a href="<?= base_url('search?kategori=' . $kategori['id']) ?>" 
                                           class="btn btn-outline-secondary btn-sm">
                                            <i class="bi bi-folder2"></i> <?= esc($kategori['nama_kategori']) ?>
                                        </a>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Statistics -->
            <div class="row mt-5">
                <div class="col-md-4">
                    <div class="stats-card">
                        <i class="bi bi-file-earmark-text stats-icon"></i>
                        <div class="stats-number"><?= isset($statistik) ? number_format($statistik['total_arsip']) : '0' ?></div>
                        <div class="stats-label">Total Daftar Arsip Tersedia</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-card">
                        <i class="bi bi-folder2-open stats-icon"></i>
                        <div class="stats-number"><?= count($kategori_list) ?></div>
                        <div class="stats-label">Kategori Arsip</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-card">
                        <i class="bi bi-building stats-icon"></i>
                        <div class="stats-number"><?= count($instansi_list) ?></div>
                        <div class="stats-label">Instansi/OPD</div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.search-autocomplete-container {
    position: relative;
}

.search-suggestions {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid #e5e7eb;
    border-top: none;
    border-radius: 0 0 0.75rem 0.75rem;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    z-index: 1000;
    max-height: 300px;
    overflow-y: auto;
    display: none;
}

.suggestion-item {
    padding: 0.75rem 1rem;
    cursor: pointer;
    border-bottom: 1px solid #f3f4f6;
    transition: all 0.2s;
    position: relative;
}

.suggestion-item:hover,
.suggestion-item.active {
    background-color: #f8fafc;
    border-left: 3px solid var(--primary-color);
    padding-left: 1.25rem;
}

.suggestion-item:hover::after,
.suggestion-item.active::after {
    content: '\F138';
    font-family: 'bootstrap-icons';
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: var(--primary-color);
    font-size: 0.875rem;
}

.suggestion-item:last-child {
    border-bottom: none;
}

.suggestion-title {
    font-weight: 500;
    color: #1f2937;
    margin-bottom: 0.25rem;
}

.suggestion-subtitle {
    font-size: 0.875rem;
    color: #6b7280;
}

.suggestion-loading {
    padding: 1rem;
    text-align: center;
    color: #6b7280;
    font-size: 0.875rem;
}

.search-suggestions::-webkit-scrollbar {
    width: 6px;
}

.search-suggestions::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.search-suggestions::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.search-suggestions::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const suggestionsContainer = document.getElementById('searchSuggestions');
    const kategoriSelect = document.querySelector('select[name="kategori"]');
    let currentFocus = -1;
    let searchTimeout;

    // Since all archives are now static, no need to filter categories by jenis

    if (!searchInput || !suggestionsContainer) return;

    searchInput.addEventListener('input', function() {
        const query = this.value.trim();
        
        clearTimeout(searchTimeout);
        
        if (query.length < 2) {
            hideSuggestions();
            return;
        }

        // Debounce search requests
        searchTimeout = setTimeout(() => {
            fetchSuggestions(query);
        }, 300);
    });

    searchInput.addEventListener('keydown', function(e) {
        const suggestions = suggestionsContainer.querySelectorAll('.suggestion-item');
        
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            currentFocus++;
            if (currentFocus >= suggestions.length) currentFocus = 0;
            setActiveSuggestion(suggestions);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            currentFocus--;
            if (currentFocus < 0) currentFocus = suggestions.length - 1;
            setActiveSuggestion(suggestions);
        } else if (e.key === 'Enter') {
            if (currentFocus > -1 && suggestions[currentFocus]) {
                e.preventDefault();
                selectSuggestion(suggestions[currentFocus]);
            }
        } else if (e.key === 'Escape') {
            hideSuggestions();
        }
    });

    // Hide suggestions when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !suggestionsContainer.contains(e.target)) {
            hideSuggestions();
        }
    });

    function fetchSuggestions(query) {
        showLoading();
        
        fetch(`<?= base_url('api/suggestions') ?>?q=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                displaySuggestions(data);
            })
            .catch(error => {
                console.error('Error fetching suggestions:', error);
                hideSuggestions();
            });
    }

    function showLoading() {
        suggestionsContainer.innerHTML = '<div class="suggestion-loading"><i class="bi bi-hourglass-split"></i> Mencari...</div>';
        suggestionsContainer.style.display = 'block';
    }

    function displaySuggestions(suggestions) {
        if (suggestions.length === 0) {
            hideSuggestions();
            return;
        }

        let html = '';
        suggestions.forEach((item, index) => {
            html += `
                <div class="suggestion-item" data-value="${escapeHtml(item.value)}" data-id="${item.id}" data-index="${index}">
                    <div class="suggestion-title">${highlightMatch(item.title, searchInput.value)}</div>
                    <div class="suggestion-subtitle">${escapeHtml(item.subtitle)}</div>
                </div>
            `;
        });

        suggestionsContainer.innerHTML = html;
        suggestionsContainer.style.display = 'block';
        currentFocus = -1;

        // Add click event listeners
        suggestionsContainer.querySelectorAll('.suggestion-item').forEach(item => {
            item.addEventListener('click', function() {
                selectSuggestion(this);
            });
        });
    }

    function setActiveSuggestion(suggestions) {
        suggestions.forEach((item, index) => {
            if (index === currentFocus) {
                item.classList.add('active');
            } else {
                item.classList.remove('active');
            }
        });
    }

    function selectSuggestion(suggestionElement) {
        const arsipId = suggestionElement.getAttribute('data-id');
        if (arsipId) {
            // Redirect to detail page
            window.location.href = `<?= base_url('arsip/detail/') ?>${arsipId}`;
        } else {
            // Fallback: fill the input field
            const value = suggestionElement.getAttribute('data-value');
            searchInput.value = value;
            hideSuggestions();
            searchInput.focus();
        }
    }

    function hideSuggestions() {
        suggestionsContainer.style.display = 'none';
        suggestionsContainer.innerHTML = '';
        currentFocus = -1;
    }

    function highlightMatch(text, query) {
        if (!query) return escapeHtml(text);
        
        const regex = new RegExp(`(${escapeRegex(query)})`, 'gi');
        return escapeHtml(text).replace(regex, '<strong>$1</strong>');
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function escapeRegex(string) {
        return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }
});
</script>

<?= $this->include('layout/public_footer') ?>
