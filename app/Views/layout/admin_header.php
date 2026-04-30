<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin Panel') ?> - Sistem Layanan Daftar Arsip Statis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 280px;
            --sidebar-collapsed-width: 70px;
            --primary-color: #2563eb;
            --secondary-color: #1e40af;
            --primary-gradient: linear-gradient(135deg, #2563eb 0%, #1e40af 50%, #1e3a8a 100%);
            --accent-color: #f59e0b;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --sidebar-bg: #1f2937;
            --sidebar-hover: #374151;
            --text-light: #9ca3af;
            --border-color: #e5e7eb;
            --dark-color: #1f2937;
            --light-color: #f8fafc;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            font-size: 0.9rem;
            background-color: #fafbfc;
            color: #374151;
            line-height: 1.6;
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            color: white;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 1000;
            transition: all 0.3s ease;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 2px;
        }

        .sidebar-header {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
            background: var(--primary-gradient);
        }

        .sidebar-header .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
        }

        .sidebar-header .logo i {
            font-size: 1.75rem;
            color: white;
        }

        .sidebar-header .logo-text {
            transition: all 0.3s ease;
        }

        .sidebar-header .logo-text h5 {
            margin: 0;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .sidebar-header .logo-text small {
            opacity: 0.9;
            font-size: 0.8rem;
        }

        .sidebar.collapsed .logo-text {
            opacity: 0;
            width: 0;
            overflow: hidden;
        }

        .sidebar-nav {
            padding: 1rem 0;
        }

        .nav-item {
            margin: 0.25rem 0;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.875rem 1.25rem;
            color: var(--text-light);
            text-decoration: none;
            transition: all 0.3s ease;
            border-radius: 0;
            position: relative;
            overflow: hidden;
        }

        .nav-link:hover {
            color: white;
            background: var(--sidebar-hover);
            transform: translateX(4px);
        }

        .nav-link.active {
            color: white;
            background: var(--primary-gradient);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: white;
        }

        .nav-link i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
            margin-right: 0.875rem;
            transition: all 0.3s ease;
        }

        .nav-link-text {
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .sidebar.collapsed .nav-link-text {
            opacity: 0;
            width: 0;
            overflow: hidden;
        }

        .sidebar.collapsed .nav-link {
            justify-content: center;
            padding: 0.875rem;
        }

        .sidebar.collapsed .nav-link i {
            margin-right: 0;
        }

        .nav-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.1);
            margin: 1rem 1.25rem;
        }

        .sidebar.collapsed .nav-divider {
            margin: 1rem 0.5rem;
        }

        /* Top Navigation */
        .top-navbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: 70px;
            background: white;
            border-bottom: 1px solid var(--border-color);
            z-index: 999;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .sidebar.collapsed + .top-navbar {
            left: var(--sidebar-collapsed-width);
        }

        .navbar-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 100%;
            padding: 0 1.5rem;
        }

        .navbar-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .sidebar-toggle {
            background: none;
            border: none;
            font-size: 1.25rem;
            color: #64748b;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .sidebar-toggle:hover {
            background: var(--light-color);
            color: var(--primary-color);
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem 1rem;
            background: var(--light-color);
            border-radius: 12px;
            border: 1px solid var(--border-color);
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            background: var(--primary-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .user-details h6 {
            margin: 0;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--dark-color);
        }

        .user-role {
            font-size: 0.75rem;
            color: var(--text-light);
            margin: 0;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: 70px;
            padding: 2rem;
            min-height: calc(100vh - 70px);
            transition: all 0.3s ease;
        }

        .sidebar.collapsed ~ .main-content {
            margin-left: var(--sidebar-collapsed-width);
        }

        /* Cards */
        .card {
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .card-header {
            background: white;
            border-bottom: 1px solid var(--border-color);
            padding: 1.25rem 1.5rem;
            border-radius: 12px 12px 0 0;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Alerts */
        .alert {
            border: none;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            font-weight: 500;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .alert-success {
            background: linear-gradient(135deg, var(--success-color), #059669);
            color: white;
        }

        .alert-danger {
            background: linear-gradient(135deg, var(--danger-color), #dc2626);
            color: white;
        }

        .alert-warning {
            background: linear-gradient(135deg, var(--accent-color), #d97706);
            color: white;
        }

        .alert-info {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }

        /* Buttons */
        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 0.625rem 1.25rem;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: var(--primary-gradient);
            border: none;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4);
        }

        /* Tables */
        .table {
            border-radius: 8px;
            overflow: hidden;
        }

        .table th {
            background: var(--light-color);
            border-bottom: 2px solid var(--border-color);
            font-weight: 600;
            color: #4b5563;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-width);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .top-navbar {
                left: 0;
            }

            .main-content {
                margin-left: 0;
            }

            .navbar-content {
                padding: 0 1rem;
            }

            .user-info {
                padding: 0.375rem 0.75rem;
            }

            .user-details {
                display: none;
            }

            .main-content {
                padding: 1rem;
            }
        }

        @media (max-width: 576px) {
            .main-content {
                padding: 0.75rem;
            }

            .card-body {
                padding: 1rem;
            }

            .navbar-content {
                padding: 0 0.75rem;
            }
        }

        /* Mobile Overlay */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .sidebar-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        /* Tooltip for collapsed sidebar */
        .nav-link[data-bs-toggle="tooltip"] {
            position: relative;
        }

        /* Animation classes */
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* SweetAlert Custom Styles */
        .colored-toast.swal2-icon-success {
            background-color: var(--success-color) !important;
        }

        .colored-toast.swal2-icon-error {
            background-color: var(--danger-color) !important;
        }

        .colored-toast.swal2-icon-warning {
            background-color: var(--accent-color) !important;
        }

        .colored-toast.swal2-icon-info {
            background-color: var(--primary-color) !important;
        }

        .swal2-popup {
            border-radius: 12px !important;
            font-family: 'Inter', sans-serif !important;
        }

        .swal2-title {
            color: var(--dark-color) !important;
            font-weight: 600 !important;
        }

        .swal2-content {
            color: #6b7280 !important;
        }

        .swal2-confirm {
            background-color: var(--primary-color) !important;
            border-radius: 8px !important;
            font-weight: 500 !important;
            padding: 0.5rem 1.5rem !important;
        }

        .swal2-cancel {
            border-radius: 8px !important;
            font-weight: 500 !important;
            padding: 0.5rem 1.5rem !important;
        }

        .swal2-confirm:focus,
        .swal2-cancel:focus {
            box-shadow: none !important;
        }

        .swal2-toast {
            border-radius: 12px !important;
        }

        .swal2-toast .swal2-title {
            font-size: 1rem !important;
            margin: 0 !important;
        }

        .swal2-toast .swal2-content {
            font-size: 0.875rem !important;
            margin: 0 !important;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                 <img src="<?= base_url('uploads/logo.png') ?>" alt="PUSAKA" height="40">
                <div class="logo-text">
                    <h5>SILADAS</h5>
                    <small>Admin Panel</small>
                </div>
            </div>
        </div>
        
        <nav class="sidebar-nav">
            <div class="nav-item">
                <a class="nav-link <?= (current_url() == base_url('admin/dashboard')) ? 'active' : '' ?>" 
                   href="<?= base_url('admin/dashboard') ?>" 
                   data-bs-toggle="tooltip" data-bs-placement="right" title="Dashboard">
                    <i class="bi bi-speedometer2"></i>
                    <span class="nav-link-text">Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a class="nav-link <?= (strpos(current_url(), 'admin/arsip') !== false) ? 'active' : '' ?>" 
                   href="<?= base_url('admin/arsip') ?>"
                   data-bs-toggle="tooltip" data-bs-placement="right" title="Manajemen Daftar Arsip">
                    <i class="bi bi-file-earmark-text"></i>
                    <span class="nav-link-text">Manajemen Daftar Arsip</span>
                </a>
            </div>
            <div class="nav-item">
                <a class="nav-link <?= (strpos(current_url(), 'admin/kategori') !== false) ? 'active' : '' ?>" 
                   href="<?= base_url('admin/kategori') ?>"
                   data-bs-toggle="tooltip" data-bs-placement="right" title="Kategori">
                    <i class="bi bi-folder"></i>
                    <span class="nav-link-text">Kategori</span>
                </a>
            </div>
            <div class="nav-item">
                <a class="nav-link <?= (strpos(current_url(), 'admin/instansi') !== false) ? 'active' : '' ?>" 
                   href="<?= base_url('admin/instansi') ?>"
                   data-bs-toggle="tooltip" data-bs-placement="right" title="Instansi/OPD">
                    <i class="bi bi-building"></i>
                    <span class="nav-link-text">Instansi/OPD</span>
                </a>
            </div>
            <div class="nav-item">
                <a class="nav-link <?= (strpos(current_url(), 'admin/laporan') !== false) ? 'active' : '' ?>" 
                   href="<?= base_url('admin/laporan') ?>"
                   data-bs-toggle="tooltip" data-bs-placement="right" title="Laporan">
                    <i class="bi bi-graph-up"></i>
                    <span class="nav-link-text">Laporan</span>
                </a>
            </div>
            
            <div class="nav-divider"></div>
            
            <div class="nav-item">
                <a class="nav-link <?= (strpos(current_url(), 'admin/ganti-password') !== false) ? 'active' : '' ?>" 
                   href="<?= base_url('admin/ganti-password') ?>"
                   data-bs-toggle="tooltip" data-bs-placement="right" title="Ganti Password">
                    <i class="bi bi-key"></i>
                    <span class="nav-link-text">Ganti Password</span>
                </a>
            </div>
            <div class="nav-item">
                <a class="nav-link" href="<?= base_url() ?>" target="_blank"
                   data-bs-toggle="tooltip" data-bs-placement="right" title="Lihat Website">
                    <i class="bi bi-box-arrow-up-right"></i>
                    <span class="nav-link-text">Lihat Website</span>
                </a>
            </div>
            <div class="nav-item">
                <a class="nav-link" href="<?= base_url('admin/logout') ?>" 
                   data-bs-toggle="tooltip" data-bs-placement="right" title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="nav-link-text">Logout</span>
                </a>
            </div>
        </nav>
    </div>

    <!-- Sidebar Overlay for Mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Top Navigation -->
    <nav class="top-navbar">
        <div class="navbar-content">
            <div class="navbar-left">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <h4 class="mb-0 d-none d-md-block"><?= esc($title ?? 'Admin Panel') ?></h4>
            </div>
            <div class="navbar-right">
                <div class="user-info">
                    <div class="user-avatar">
                        <?= strtoupper(substr(session()->get('admin_nama'), 0, 1)) ?>
                    </div>
                    <div class="user-details">
                        <h6><?= esc(session()->get('admin_nama')) ?></h6>
                        <p class="user-role"><?= esc(session()->get('admin_role')) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show fade-in">
                <i class="bi bi-check-circle me-2"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show fade-in">
                <i class="bi bi-exclamation-circle me-2"></i>
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger alert-dismissible fade show fade-in">
                <i class="bi bi-exclamation-circle me-2"></i>
                <ul class="mb-0">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
