<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Perpustakaan Digital') - Perpustakaan Digital Sekolah</title>
    <meta name="description" content="Sistem Manajemen Perpustakaan Digital Sekolah">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4F46E5;
            --primary-light: #818CF8;
            --primary-dark: #3730A3;
            --secondary: #7C3AED;
            --accent: #F59E0B;
            --success: #10B981;
            --danger: #F43F5E;
            --warning: #F59E0B;
            --info: #06B6D4;
            --dark: #0F172A;
            --dark-card: #1E293B;
            --dark-sidebar: #111827;
            --dark-border: #334155;
            --text-primary: #F1F5F9;
            --text-secondary: #94A3B8;
            --text-muted: #64748B;
            --sidebar-width: 280px;
            --gradient-1: linear-gradient(135deg, #4F46E5, #7C3AED);
            --gradient-2: linear-gradient(135deg, #06B6D4, #10B981);
            --gradient-3: linear-gradient(135deg, #F59E0B, #EF4444);
            --gradient-4: linear-gradient(135deg, #EC4899, #8B5CF6);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--dark);
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--dark-sidebar);
            border-right: 1px solid var(--dark-border);
            z-index: 1000;
            transition: transform 0.3s ease;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 24px 20px;
            border-bottom: 1px solid var(--dark-border);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-brand .brand-icon {
            width: 44px;
            height: 44px;
            background: var(--gradient-1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: white;
            flex-shrink: 0;
        }

        .sidebar-brand .brand-text h5 {
            font-size: 16px;
            font-weight: 700;
            color: white;
            margin-bottom: 2px;
        }

        .sidebar-brand .brand-text small {
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar-menu {
            padding: 16px 12px;
        }

        .sidebar-menu .menu-label {
            font-size: 11px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1.2px;
            padding: 8px 12px;
            margin-top: 8px;
        }

        .sidebar-menu .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 2px;
            transition: all 0.2s ease;
            font-size: 14px;
            font-weight: 500;
        }

        .sidebar-menu .menu-item:hover {
            background: rgba(79, 70, 229, 0.1);
            color: var(--primary-light);
        }

        .sidebar-menu .menu-item.active {
            background: var(--gradient-1);
            color: white;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.4);
        }

        .sidebar-menu .menu-item i {
            font-size: 18px;
            width: 24px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        /* Top Navbar */
        .top-navbar {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--dark-border);
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .top-navbar .page-title {
            font-size: 20px;
            font-weight: 700;
        }

        .top-navbar .navbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 12px;
            background: var(--dark-card);
            border-radius: 12px;
            border: 1px solid var(--dark-border);
            cursor: pointer;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            background: var(--gradient-1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            color: white;
        }

        .user-info .user-name {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .user-info .user-role {
            font-size: 11px;
            color: var(--text-muted);
        }

        /* Page Content */
        .page-content {
            padding: 32px;
        }

        /* Stat Cards */
        .stat-card {
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 16px;
            padding: 24px;
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.3);
        }

        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: white;
            margin-bottom: 16px;
        }

        .stat-card .stat-value {
            font-size: 32px;
            font-weight: 800;
            color: var(--text-primary);
            line-height: 1;
            margin-bottom: 4px;
        }

        .stat-card .stat-label {
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            opacity: 0.05;
        }

        .stat-card.gradient-1 .stat-icon { background: var(--gradient-1); }
        .stat-card.gradient-2 .stat-icon { background: var(--gradient-2); }
        .stat-card.gradient-3 .stat-icon { background: var(--gradient-3); }
        .stat-card.gradient-4 .stat-icon { background: var(--gradient-4); }

        /* Cards */
        .custom-card {
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 16px;
            overflow: hidden;
        }

        .custom-card .card-header-custom {
            padding: 20px 24px;
            border-bottom: 1px solid var(--dark-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .custom-card .card-header-custom h5 {
            font-size: 16px;
            font-weight: 700;
            margin: 0;
        }

        .custom-card .card-body-custom {
            padding: 24px;
        }

        /* Table */
        .custom-table {
            width: 100%;
            border-collapse: collapse;
        }

        .custom-table thead th {
            background: rgba(79, 70, 229, 0.1);
            padding: 14px 16px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            border-bottom: 1px solid var(--dark-border);
            text-align: left;
        }

        .custom-table tbody td {
            padding: 14px 16px;
            font-size: 14px;
            border-bottom: 1px solid rgba(51, 65, 85, 0.5);
            color: var(--text-secondary);
        }

        .custom-table tbody tr {
            transition: background 0.2s ease;
        }

        .custom-table tbody tr:hover {
            background: rgba(79, 70, 229, 0.05);
        }

        /* Buttons */
        .btn-primary-custom {
            background: var(--gradient-1);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
            color: white;
        }

        .btn-success-custom {
            background: var(--gradient-2);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s ease;
        }

        .btn-success-custom:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
            color: white;
        }

        .btn-danger-custom {
            background: linear-gradient(135deg, #F43F5E, #DC2626);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s ease;
        }

        .btn-danger-custom:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(244, 63, 94, 0.4);
            color: white;
        }

        .btn-warning-custom {
            background: linear-gradient(135deg, #F59E0B, #D97706);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s ease;
        }

        .btn-warning-custom:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
            color: white;
        }

        .btn-info-custom {
            background: linear-gradient(135deg, #06B6D4, #0891B2);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s ease;
        }

        .btn-info-custom:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(6, 182, 212, 0.4);
            color: white;
        }

        /* Badge */
        .badge-status {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-dipinjam { background: rgba(245, 158, 11, 0.15); color: #F59E0B; }
        .badge-dikembalikan { background: rgba(16, 185, 129, 0.15); color: #10B981; }
        .badge-terlambat { background: rgba(244, 63, 94, 0.15); color: #F43F5E; }

        /* Forms */
        .form-control-custom,
        .form-select-custom {
            background: var(--dark);
            border: 1px solid var(--dark-border);
            color: var(--text-primary);
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-control-custom:focus,
        .form-select-custom:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
            background: var(--dark);
            color: var(--text-primary);
        }

        .form-control-custom::placeholder {
            color: var(--text-muted);
        }

        .form-label-custom {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 6px;
        }

        /* Search Bar */
        .search-box {
            position: relative;
        }

        .search-box input {
            padding-left: 44px;
        }

        .search-box i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        /* Alert Custom */
        .alert-custom {
            border: none;
            border-radius: 12px;
            padding: 16px 20px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.3s ease;
        }

        .alert-success-custom {
            background: rgba(16, 185, 129, 0.15);
            color: #10B981;
            border-left: 4px solid #10B981;
        }

        .alert-danger-custom {
            background: rgba(244, 63, 94, 0.15);
            color: #F43F5E;
            border-left: 4px solid #F43F5E;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Mobile Toggle */
        .sidebar-toggle {
            display: none;
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            color: var(--text-primary);
            width: 40px;
            height: 40px;
            border-radius: 10px;
            font-size: 18px;
            cursor: pointer;
        }

        /* Pagination Custom */
        .pagination .page-link {
            background: var(--dark-card);
            border-color: var(--dark-border);
            color: var(--text-secondary);
            border-radius: 8px;
            margin: 0 2px;
            padding: 8px 14px;
            font-size: 13px;
        }

        .pagination .page-link:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .pagination .page-item.active .page-link {
            background: var(--primary);
            border-color: var(--primary);
        }

        .pagination .page-item.disabled .page-link {
            background: var(--dark);
            border-color: var(--dark-border);
            color: var(--text-muted);
        }

        /* Animations */
        .fade-in {
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .sidebar-toggle {
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .page-content {
                padding: 16px;
            }

            .top-navbar {
                padding: 12px 16px;
            }

            .stat-card .stat-value {
                font-size: 24px;
            }
        }

        /* Overlay for mobile sidebar */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        .sidebar-overlay.active {
            display: block;
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: var(--dark);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--dark-border);
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--text-muted);
        }

        /* Action buttons group */
        .btn-action-group {
            display: flex;
            gap: 6px;
        }

        .btn-action {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .btn-action.view {
            background: rgba(6, 182, 212, 0.15);
            color: #06B6D4;
        }

        .btn-action.edit {
            background: rgba(245, 158, 11, 0.15);
            color: #F59E0B;
        }

        .btn-action.delete {
            background: rgba(244, 63, 94, 0.15);
            color: #F43F5E;
        }

        .btn-action:hover {
            transform: scale(1.1);
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state i {
            font-size: 64px;
            color: var(--text-muted);
            margin-bottom: 16px;
        }

        .empty-state h5 {
            color: var(--text-secondary);
            margin-bottom: 8px;
        }

        .empty-state p {
            color: var(--text-muted);
            font-size: 14px;
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">
                <i class="bi bi-book-half"></i>
            </div>
            <div class="brand-text">
                <h5>Perpustakaan</h5>
                <small>Digital Sekolah</small>
            </div>
        </div>

        <nav class="sidebar-menu">
            @if(auth()->user()->isAdmin())
                <div class="menu-label">Menu Utama</div>
                <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                <a href="{{ route('admin.buku.index') }}" class="menu-item {{ request()->routeIs('admin.buku.*') ? 'active' : '' }}">
                    <i class="bi bi-book-fill"></i> Data Buku
                </a>
                <a href="{{ route('admin.kategori.index') }}" class="menu-item {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                    <i class="bi bi-tags-fill"></i> Data Kategori
                </a>
                <a href="{{ route('admin.anggota.index') }}" class="menu-item {{ request()->routeIs('admin.anggota.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i> Data Anggota
                </a>
                <a href="{{ route('admin.transaksi.index') }}" class="menu-item {{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-left-right"></i> Transaksi
                </a>

                <div class="menu-label">Fitur AI</div>
                <a href="{{ route('chatbot') }}" class="menu-item {{ request()->routeIs('chatbot') ? 'active' : '' }}">
                    <i class="bi bi-robot"></i> Chatbot AI
                </a>
            @else
                <div class="menu-label">Menu Utama</div>
                <a href="{{ route('siswa.katalog') }}" class="menu-item {{ request()->routeIs('siswa.katalog') ? 'active' : '' }}">
                    <i class="bi bi-book-fill"></i> Katalog Buku
                </a>
                <a href="{{ route('siswa.dashboard') }}" class="menu-item {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                <a href="{{ route('siswa.riwayat') }}" class="menu-item {{ request()->routeIs('siswa.riwayat') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i> Riwayat Peminjaman
                </a>

                <div class="menu-label">Fitur AI</div>
                <a href="{{ route('chatbot') }}" class="menu-item {{ request()->routeIs('chatbot') ? 'active' : '' }}">
                    <i class="bi bi-robot"></i> Chatbot AI
                </a>
            @endif
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Navbar -->
        <header class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="sidebar-toggle" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <h1 class="page-title">@yield('title', 'Dashboard')</h1>
            </div>
            <div class="navbar-right">
                <div class="user-profile dropdown">
                    <div class="d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-avatar">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                        <div class="user-info d-none d-md-block">
                            <div class="user-name">{{ auth()->user()->name }}</div>
                            <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
                        </div>
                        <i class="bi bi-chevron-down text-muted ms-1"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end" style="background: var(--dark-card); border-color: var(--dark-border); margin-top: 10px; border-radius: 12px; min-width: 200px;">
                        <li>
                            <div class="dropdown-item-text px-3 py-2" style="color: var(--text-secondary);">
                                <small class="d-block" style="color: var(--text-muted);">Login sebagai</small>
                                <strong>{{ auth()->user()->name }}</strong>
                            </div>
                        </li>
                        <li><hr class="dropdown-divider" style="border-color: var(--dark-border);"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item px-3 py-2" style="color: #F43F5E;">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <div class="page-content fade-in">
            {{-- Alerts --}}
            @if(session('success'))
                <div class="alert alert-custom alert-success-custom mb-4" id="alertSuccess">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close btn-close-white ms-auto" onclick="this.parentElement.remove()" style="font-size: 12px;"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-custom alert-danger-custom mb-4" id="alertError">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close btn-close-white ms-auto" onclick="this.parentElement.remove()" style="font-size: 12px;"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-custom alert-danger-custom mb-4">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <div>
                        <strong>Terdapat kesalahan:</strong>
                        <ul class="mb-0 mt-1" style="padding-left: 16px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            document.getElementById('sidebarOverlay').classList.toggle('active');
        }

        // Auto-hide alerts after 5 seconds
        setTimeout(() => {
            document.querySelectorAll('.alert-custom').forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
    @yield('scripts')
</body>
</html>
