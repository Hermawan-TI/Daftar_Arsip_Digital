    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Sidebar functionality
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const isMobile = window.innerWidth <= 768;

        // Toggle sidebar
        sidebarToggle.addEventListener('click', function() {
            if (isMobile) {
                sidebar.classList.toggle('show');
                sidebarOverlay.classList.toggle('show');
                document.body.style.overflow = sidebar.classList.contains('show') ? 'hidden' : 'auto';
            } else {
                sidebar.classList.toggle('collapsed');
                // Update toggle icon
                const icon = this.querySelector('i');
                icon.className = sidebar.classList.contains('collapsed') ? 'bi bi-list' : 'bi bi-x-lg';
            }
        });

        // Close sidebar when clicking overlay (mobile)
        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
            document.body.style.overflow = 'auto';
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            const newIsMobile = window.innerWidth <= 768;
            
            if (newIsMobile !== isMobile) {
                // Reset sidebar state when switching between mobile/desktop
                sidebar.classList.remove('show', 'collapsed');
                sidebarOverlay.classList.remove('show');
                document.body.style.overflow = 'auto';
                
                // Reset toggle icon
                const icon = sidebarToggle.querySelector('i');
                icon.className = 'bi bi-list';
            }
        });

        // Initialize tooltips for collapsed sidebar
        function initTooltips() {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        }

        // Enable/disable tooltips based on sidebar state
        sidebar.addEventListener('transitionend', function() {
            if (sidebar.classList.contains('collapsed') && !isMobile) {
                initTooltips();
            } else {
                // Dispose tooltips
                const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
                tooltips.forEach(function(tooltip) {
                    const bsTooltip = bootstrap.Tooltip.getInstance(tooltip);
                    if (bsTooltip) {
                        bsTooltip.dispose();
                    }
                });
            }
        });

        // Auto dismiss alerts after 5 seconds with SweetAlert
        document.addEventListener('DOMContentLoaded', function() {
            // Handle success alerts
            const successAlerts = document.querySelectorAll('.alert-success');
            successAlerts.forEach(function(alert) {
                const message = alert.textContent.replace(/×/g, '').trim();
                if (message) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: message,
                        timer: 3000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end',
                        customClass: {
                            popup: 'colored-toast'
                        }
                    });
                    alert.remove();
                }
            });

            // Handle error alerts
            const errorAlerts = document.querySelectorAll('.alert-danger');
            errorAlerts.forEach(function(alert) {
                const message = alert.textContent.replace(/×/g, '').trim();
                if (message) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: message,
                        timer: 4000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end',
                        customClass: {
                            popup: 'colored-toast'
                        }
                    });
                    alert.remove();
                }
            });

            // Handle warning alerts
            const warningAlerts = document.querySelectorAll('.alert-warning');
            warningAlerts.forEach(function(alert) {
                const message = alert.textContent.replace(/×/g, '').trim();
                if (message) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan!',
                        text: message,
                        timer: 4000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end',
                        customClass: {
                            popup: 'colored-toast'
                        }
                    });
                    alert.remove();
                }
            });

            // Handle info alerts
            const infoAlerts = document.querySelectorAll('.alert-info');
            infoAlerts.forEach(function(alert) {
                const message = alert.textContent.replace(/×/g, '').trim();
                if (message) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Informasi',
                        text: message,
                        timer: 3000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end',
                        customClass: {
                            popup: 'colored-toast'
                        }
                    });
                    alert.remove();
                }
            });
        });

        // Success notification function
        function showSuccessMessage(title, message) {
            Swal.fire({
                icon: 'success',
                title: title || 'Berhasil!',
                text: message,
                timer: 3000,
                timerProgressBar: true,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        }

        // Error notification function
        function showErrorMessage(title, message) {
            Swal.fire({
                icon: 'error',
                title: title || 'Error!',
                text: message,
                confirmButtonColor: '#ef4444'
            });
        }

        // Warning notification function
        function showWarningMessage(title, message) {
            Swal.fire({
                icon: 'warning',
                title: title || 'Peringatan!',
                text: message,
                confirmButtonColor: '#f59e0b'
            });
        }
        function confirmDelete(message, url) {
            return new Promise((resolve) => {
                Swal.fire({
                    title: 'Konfirmasi Hapus',
                    text: message || 'Yakin ingin menghapus data ini? Data yang dihapus tidak dapat dikembalikan!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    focusCancel: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (url) {
                            // Show loading
                            Swal.fire({
                                title: 'Menghapus...',
                                text: 'Sedang memproses penghapusan data',
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                showConfirmButton: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });
                            
                            // Redirect to delete URL
                            window.location.href = url;
                        }
                        resolve(true);
                    } else {
                        resolve(false);
                    }
                });
            });
        }

        // Handle delete links with data-confirm attribute
        document.addEventListener('DOMContentLoaded', function() {
            // Handle all delete links with onclick confirm
            document.querySelectorAll('a[onclick*="confirm"]').forEach(function(element) {
                const originalOnclick = element.getAttribute('onclick');
                element.removeAttribute('onclick');
                
                element.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    // Extract message from original onclick if exists
                    let message = 'Yakin ingin menghapus data ini?';
                    const confirmMatch = originalOnclick.match(/confirm\(['"]([^'"]+)['"]\)/);
                    if (confirmMatch) {
                        message = confirmMatch[1];
                    }
                    
                    const url = this.href;
                    confirmDelete(message, url);
                });
            });

            // Handle delete forms
            document.querySelectorAll('form[data-confirm]').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const message = this.getAttribute('data-confirm');
                    
                    confirmDelete(message).then((confirmed) => {
                        if (confirmed) {
                            // Show loading
                            Swal.fire({
                                title: 'Menghapus...',
                                text: 'Sedang memproses penghapusan data',
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                showConfirmButton: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });
                            
                            // Submit the form
                            this.submit();
                        }
                    });
                });
            });

            // Handle data-confirm attribute links
            document.querySelectorAll('[data-confirm]').forEach(function(element) {
                element.addEventListener('click', function(e) {
                    e.preventDefault();
                    const message = this.getAttribute('data-confirm');
                    const url = this.href;
                    confirmDelete(message, url);
                });
            });
        });

        // Add loading state to buttons
        function addLoadingState(button, text = 'Memproses...') {
            button.disabled = true;
            const originalText = button.innerHTML;
            button.innerHTML = `<span class="spinner-border spinner-border-sm me-2"></span>${text}`;
            
            return function() {
                button.disabled = false;
                button.innerHTML = originalText;
            };
        }

        // Form submission with loading state
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form[data-loading="true"]');
            forms.forEach(function(form) {
                form.addEventListener('submit', function() {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        addLoadingState(submitBtn);
                    }
                });
            });
        });

        // Table row hover effects
        document.addEventListener('DOMContentLoaded', function() {
            const tableRows = document.querySelectorAll('.table tbody tr');
            tableRows.forEach(function(row) {
                row.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.01)';
                    this.style.boxShadow = '0 4px 15px rgba(0, 0, 0, 0.1)';
                    this.style.transition = 'all 0.3s ease';
                });
                
                row.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1)';
                    this.style.boxShadow = 'none';
                });
            });
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add fade-in animation to cards
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card');
            cards.forEach(function(card, index) {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(function() {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });

        // Enhanced search functionality
        function initTableSearch() {
            const searchInputs = document.querySelectorAll('[data-table-search]');
            searchInputs.forEach(function(input) {
                const tableId = input.getAttribute('data-table-search');
                const table = document.getElementById(tableId);
                
                if (table) {
                    input.addEventListener('keyup', function() {
                        const filter = this.value.toLowerCase();
                        const rows = table.querySelectorAll('tbody tr');
                        
                        rows.forEach(function(row) {
                            const text = row.textContent.toLowerCase();
                            row.style.display = text.includes(filter) ? '' : 'none';
                        });
                    });
                }
            });
        }

        // Initialize search functionality
        document.addEventListener('DOMContentLoaded', initTableSearch);

        // Logout confirmation with SweetAlert
        document.addEventListener('DOMContentLoaded', function() {
            const logoutLink = document.querySelector('a[href*="logout"]');
            if (logoutLink) {
                logoutLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    const href = this.href;
                    
                    Swal.fire({
                        title: 'Konfirmasi Logout',
                        text: 'Yakin ingin keluar dari admin panel?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Ya, Logout',
                        cancelButtonText: 'Batal',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = href;
                        }
                    });
                });
            }
        });

        // Print functionality
        function printTable(tableId) {
            const table = document.getElementById(tableId);
            if (table) {
                const printWindow = window.open('', '_blank');
                printWindow.document.write(`
                    <html>
                        <head>
                            <title>Print Table</title>
                            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                            <style>
                                body { font-family: Arial, sans-serif; }
                                .table { font-size: 12px; }
                                @media print {
                                    .no-print { display: none; }
                                }
                            </style>
                        </head>
                        <body>
                            <div class="container-fluid">
                                <h3 class="text-center mb-4">Data Arsip Digital</h3>
                                ${table.outerHTML}
                            </div>
                        </body>
                    </html>
                `);
                printWindow.document.close();
                printWindow.print();
            }
        }

        // Export to CSV functionality
        function exportToCSV(tableId, filename = 'data.csv') {
            const table = document.getElementById(tableId);
            if (!table) return;

            let csv = [];
            const rows = table.querySelectorAll('tr');

            rows.forEach(function(row) {
                const cols = row.querySelectorAll('td, th');
                const rowData = [];
                cols.forEach(function(col) {
                    rowData.push('"' + col.textContent.replace(/"/g, '""') + '"');
                });
                csv.push(rowData.join(','));
            });

            const csvContent = csv.join('\n');
            const blob = new Blob([csvContent], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = filename;
            a.click();
            window.URL.revokeObjectURL(url);
        }
    </script>
</body>
</html>
