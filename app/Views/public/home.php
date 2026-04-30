<?= $this->include('layout/public_header') ?>

<div class="hero-section">
    <div class="container container-custom">
        <div class="hero-content text-center">
            <h1 class="display-3 fw-bold mb-4">
                Daftar Arsip Digital Tanjungpinang
            </h1>
            <p class="lead mb-5 fs-4">
                Portal resmi akses dokumen dan daftar arsip digital<br>
                Kantor Perpustakaan dan Kearsipan Kota Tanjungpinang
            </p>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="search-box">
                        <form action="<?= base_url('search') ?>" method="get">
                            <div class="input-group input-group-lg">
                                <div class="search-autocomplete-container flex-grow-1">
                                    <input type="text" name="keyword" id="heroSearchInput" class="form-control search-input" 
                                           placeholder="Cari daftar arsip berdasarkan judul, nomor daftar arsip, atau kata kunci..." autocomplete="off">
                                    <div id="heroSearchSuggestions" class="search-suggestions"></div>
                                </div>
                                <button class="btn search-btn" type="submit">
                                    <i class="bi bi-search me-2"></i>Cari Daftar Arsip
                                </button>
                            </div>
                        </form>
                        <div class="mt-3">
                            <small class="text-white-50">
                                <i class="bi bi-lightbulb"></i>
                                Tips: Gunakan kata kunci spesifik untuk hasil pencarian yang lebih akurat
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container container-custom my-5">
    <!-- Statistik Section -->
    <div class="row mb-5">
        <div class="col-12 text-center mb-4">
            <h2 class="section-title justify-content-center">
                <i class="bi bi-bar-chart-fill"></i>
                Statistik Daftar Arsip Digital
            </h2>
            <p class="text-muted">Data terkini koleksi arsip digital yang tersedia</p>
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="stats-card">
                <i class="bi bi-file-earmark-text stats-icon"></i>
                <div class="stats-number"><?= number_format($total_arsip) ?></div>
                <div class="stats-label">Total Daftar Arsip</div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="stats-card">
                <i class="bi bi-folder2-open stats-icon"></i>
                <div class="stats-number"><?= count($kategori_list) ?></div>
                <div class="stats-label">Kategori Arsip</div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="stats-card">
                <i class="bi bi-building stats-icon"></i>
                <div class="stats-number"><?= count($instansi_list) ?></div>
                <div class="stats-label">Instansi/OPD</div>
            </div>
        </div>
    </div>

    <!-- Content Section -->
    <div class="row">
        <!-- Daftar Arsip Terbaru -->
        <div class="col-12 mb-5">
            <h3 class="section-title">
                <i class="bi bi-clock-history"></i>
                Daftar Arsip Terbaru
            </h3>
            <div class="row">
                <?php if (!empty($arsip_terbaru)): ?>
                    <?php foreach ($arsip_terbaru as $arsip): ?>
                        <div class="col-lg-6 col-md-6 mb-3">
                            <a href="<?= base_url('arsip/detail/' . $arsip['id']) ?>" 
                               class="list-group-item list-group-item-action list-group-item-custom text-decoration-none">
                                <div class="d-flex w-100 justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h6 class="archive-title mb-2"><?= esc($arsip['judul']) ?></h6>
                                        <div class="archive-meta">
                                            <span class="badge badge-custom bg-primary me-2">
                                                <i class="bi bi-calendar3"></i> <?= $arsip['tahun'] ?>
                                            </span>
                                            <?php if (!empty($arsip['nama_kategori'])): ?>
                                                <span class="badge badge-custom bg-secondary">
                                                    <i class="bi bi-folder"></i> <?= esc($arsip['nama_kategori']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <i class="bi bi-arrow-right-circle text-primary fs-5"></i>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                    
                    <!-- Pagination -->
                    <?php if ($pager->getPageCount() > 1): ?>
                        <div class="col-12 mt-4">
                            <nav aria-label="Pagination">
                                <?= $pager->links() ?>
                            </nav>
                        </div>
                    <?php endif; ?>
                    
                    <div class="col-12 text-center mt-3">
                        <a href="<?= base_url('search?sort=terbaru') ?>" class="btn btn-outline-custom">
                            <i class="bi bi-eye"></i> Lihat Semua Daftar Arsip
                        </a>
                    </div>
                <?php else: ?>
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3">Belum ada Daftar arsip yang tersedia</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Kategori Section -->
    <div class="row mt-5">
        <div class="col-12 text-center mb-4">
            <h3 class="section-title justify-content-center">
                <i class="bi bi-grid-3x3-gap-fill"></i>
                Jelajahi Berdasarkan Kategori
            </h3>
            <p class="text-muted">Temukan Daftar arsip berdasarkan kategori yang tersedia</p>
        </div>
        <?php if (!empty($kategori_list)): ?>
            <?php foreach (array_slice($kategori_list, 0, 6) as $kategori): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <a href="<?= base_url('search?kategori=' . $kategori['id']) ?>" 
                       class="text-decoration-none">
                        <div class="archive-card">
                            <div class="card-body text-center">
                                <i class="bi bi-folder2-open text-primary mb-3" style="font-size: 2.5rem;"></i>
                                <h5 class="archive-title"><?= esc($kategori['nama_kategori']) ?></h5>
                                <p class="text-muted small mb-3">
                                    <?= esc($kategori['deskripsi'] ?? 'Kategori arsip ' . $kategori['nama_kategori']) ?>
                                </p>
                                <span class="badge badge-custom bg-light text-dark">
                                    Kode: <?= esc($kategori['kode_kategori'] ?? '-') ?>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
            <div class="col-12 text-center mt-3">
                <a href="<?= base_url('search') ?>" class="btn btn-outline-custom btn-lg">
                    <i class="bi bi-search"></i> Jelajahi Semua Kategori
                </a>
            </div>
        <?php endif; ?>
    </div>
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
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize autocomplete for hero search
    initializeAutocomplete('heroSearchInput', 'heroSearchSuggestions');
    
    function initializeAutocomplete(inputId, suggestionsId) {
        const searchInput = document.getElementById(inputId);
        const suggestionsContainer = document.getElementById(suggestionsId);
        
        if (!searchInput || !suggestionsContainer) return;
        
        let currentFocus = -1;
        let searchTimeout;

        searchInput.addEventListener('input', function() {
            const query = this.value.trim();
            
            clearTimeout(searchTimeout);
            
            if (query.length < 2) {
                hideSuggestions();
                return;
            }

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
    }
});
</script>

<?= $this->include('layout/public_footer') ?>
