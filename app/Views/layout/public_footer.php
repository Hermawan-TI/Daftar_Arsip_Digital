    <footer class="footer">
        <div class="container container-custom">
            <div class="row">
                <div class="col-md-8">
                    <h5>
                        <img src="<?= base_url('uploads/logo.png') ?>" alt="PUSAKA" height="40">
                        <span>Sistem Layanan Daftar Arsip Statis</span>
                    </h5>
                    <p class="footer-text mb-3">
                        Sistem Layanan Daftar Arsip Statis yang dikelola oleh 
                        Kantor Perpustakaan dan Kearsipan Kota Tanjungpinang untuk 
                        memberikan layanan akses informasi publik yang transparan dan akuntabel.
                    </p>
                    <div class="footer-text">
                        <i class="bi bi-geo-alt-fill"></i> 
                       Jl. Jend Yani Km. 5 Atas (Bawah Polresta), Kota Tanjungpinang<br>
                        <i class="bi bi-telephone-fill"></i> 
                        (0771) 21234 | 
                        <i class="bi bi-envelope-fill"></i> 
                        perpustakaan@tanjungpinangkota.go.id
                    </div>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="mb-3">
                        <h6 class="text-white">Tautan Cepat</h6>
                        <div class="d-flex flex-column gap-2">
                            <a href="<?= base_url() ?>" class="footer-text text-decoration-none">
                                <i class="bi bi-house-door"></i> Beranda
                            </a>
                            <a href="<?= base_url('search') ?>" class="footer-text text-decoration-none">
                                <i class="bi bi-search"></i> Pencarian Daftar Arsip
                            </a>
                        </div>
                    </div>
                    <div class="footer-text">
                        <small>
                            © <?= date('Y') ?> Hermawan dan Tommy Susanto <br>
                            Universitas Maritim Raja Ali Haji
                        </small>
                    </div>
                </div>
            </div>
            <hr class="my-4" style="border-color: #4b5563;">
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling untuk anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
        
        // Animasi fade in untuk cards
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);
        
        document.querySelectorAll('.stats-card, .archive-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });
    </script>
</body>
</html>
