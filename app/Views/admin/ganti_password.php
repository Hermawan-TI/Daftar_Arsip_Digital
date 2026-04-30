<?= $this->include('layout/admin_header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-key me-2"></i>Ganti Password</h2>
        <p class="text-muted mb-0">Ubah password akun admin Anda</p>
    </div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
            <li class="breadcrumb-item active">Ganti Password</li>
        </ol>
    </nav>
</div>

<div class="row justify-content-center">
    <div class="col-xl-6 col-lg-8 col-md-10">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-shield-lock me-2"></i>
                    Keamanan Akun
                </h5>
            </div>
            <div class="card-body p-4">
                <div class="alert alert-info border-0">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Tips Keamanan:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Gunakan password yang kuat dengan kombinasi huruf, angka, dan simbol</li>
                        <li>Jangan gunakan password yang sama dengan akun lain</li>
                        <li>Ganti password secara berkala untuk keamanan yang lebih baik</li>
                    </ul>
                </div>

                <form action="<?= base_url('admin/ganti-password') ?>" method="post" data-loading="true" id="changePasswordForm">
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-lock me-1"></i>
                            Password Lama <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="password" name="password_lama" class="form-control" 
                                   id="passwordLama" required placeholder="Masukkan password lama">
                            <button class="btn btn-outline-secondary" type="button" 
                                    onclick="togglePassword('passwordLama', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-key me-1"></i>
                            Password Baru <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="password" name="password_baru" class="form-control" 
                                   id="passwordBaru" required minlength="6" 
                                   placeholder="Masukkan password baru">
                            <button class="btn btn-outline-secondary" type="button" 
                                    onclick="togglePassword('passwordBaru', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="form-text">
                            <i class="bi bi-info-circle me-1"></i>
                            Minimal 6 karakter
                        </div>
                        <div class="password-strength mt-2" id="passwordStrength" style="display: none;">
                            <div class="progress" style="height: 4px;">
                                <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                            </div>
                            <small class="text-muted mt-1 d-block" id="strengthText"></small>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-check-circle me-1"></i>
                            Konfirmasi Password Baru <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="password" name="konfirmasi_password" class="form-control" 
                                   id="konfirmasiPassword" required minlength="6" 
                                   placeholder="Ulangi password baru">
                            <button class="btn btn-outline-secondary" type="button" 
                                    onclick="togglePassword('konfirmasiPassword', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="password-match mt-2" id="passwordMatch" style="display: none;">
                            <small class="text-muted" id="matchText"></small>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-outline-secondary me-md-2">
                            <i class="bi bi-x-circle me-1"></i>
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="bi bi-save me-1"></i>
                            Ganti Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Security Tips Card -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-shield-check me-2"></i>
                    Tips Keamanan Tambahan
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="bg-primary bg-opacity-10 rounded-3 p-2 me-3">
                                <i class="bi bi-clock text-primary"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Ganti Berkala</h6>
                                <small class="text-muted">Ganti password setiap 3-6 bulan sekali</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="bg-success bg-opacity-10 rounded-3 p-2 me-3">
                                <i class="bi bi-eye-slash text-success"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Jaga Kerahasiaan</h6>
                                <small class="text-muted">Jangan bagikan password kepada siapapun</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="bg-warning bg-opacity-10 rounded-3 p-2 me-3">
                                <i class="bi bi-laptop text-warning"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Logout Setelah Selesai</h6>
                                <small class="text-muted">Selalu logout dari komputer umum</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="bg-info bg-opacity-10 rounded-3 p-2 me-3">
                                <i class="bi bi-wifi text-info"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Jaringan Aman</h6>
                                <small class="text-muted">Hindari login dari WiFi publik</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle password visibility
function togglePassword(inputId, button) {
    const input = document.getElementById(inputId);
    const icon = button.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}

// Password strength checker
document.getElementById('passwordBaru').addEventListener('input', function() {
    const password = this.value;
    const strengthDiv = document.getElementById('passwordStrength');
    const progressBar = strengthDiv.querySelector('.progress-bar');
    const strengthText = document.getElementById('strengthText');
    
    if (password.length === 0) {
        strengthDiv.style.display = 'none';
        return;
    }
    
    strengthDiv.style.display = 'block';
    
    let strength = 0;
    let text = '';
    let color = '';
    
    // Length check
    if (password.length >= 6) strength += 20;
    if (password.length >= 8) strength += 10;
    
    // Character variety checks
    if (/[a-z]/.test(password)) strength += 20;
    if (/[A-Z]/.test(password)) strength += 20;
    if (/[0-9]/.test(password)) strength += 15;
    if (/[^A-Za-z0-9]/.test(password)) strength += 15;
    
    if (strength < 40) {
        text = 'Lemah';
        color = 'bg-danger';
    } else if (strength < 70) {
        text = 'Sedang';
        color = 'bg-warning';
    } else {
        text = 'Kuat';
        color = 'bg-success';
    }
    
    progressBar.style.width = strength + '%';
    progressBar.className = 'progress-bar ' + color;
    strengthText.textContent = text;
});

// Password match checker
document.getElementById('konfirmasiPassword').addEventListener('input', function() {
    const password = document.getElementById('passwordBaru').value;
    const confirm = this.value;
    const matchDiv = document.getElementById('passwordMatch');
    const matchText = document.getElementById('matchText');
    
    if (confirm.length === 0) {
        matchDiv.style.display = 'none';
        return;
    }
    
    matchDiv.style.display = 'block';
    
    if (password === confirm) {
        matchText.textContent = '✓ Password cocok';
        matchText.className = 'text-success';
    } else {
        matchText.textContent = '✗ Password tidak cocok';
        matchText.className = 'text-danger';
    }
});

// Form validation with SweetAlert
document.getElementById('changePasswordForm').addEventListener('submit', function(e) {
    const password = document.getElementById('passwordBaru').value;
    const confirm = document.getElementById('konfirmasiPassword').value;
    
    if (password !== confirm) {
        e.preventDefault();
        Swal.fire({
            icon: 'error',
            title: 'Password Tidak Cocok!',
            text: 'Password baru dan konfirmasi password tidak cocok!',
            confirmButtonColor: '#ef4444'
        });
        return false;
    }
    
    if (password.length < 6) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Password Terlalu Pendek!',
            text: 'Password baru minimal 6 karakter!',
            confirmButtonColor: '#f59e0b'
        });
        return false;
    }
});
</script>

<?= $this->include('layout/admin_footer') ?>
