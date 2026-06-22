<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apotek Lyaa - Sistem Informasi Penjualan Obat</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            /* Theme color tokens */
            --primary-color: #7c3aed; /* Violet 600 */
            --primary-dark: #6d28d9;  /* Violet 700 */
            --bg-sidebar: #ffffff;    /* Light sidebar as in the user's image */
            --bg-sidebar-hover: #f5f3ff; /* Light violet hover */
            --accent-color: #a855f7;  /* Purple 500 */
            --font-main: 'Inter', sans-serif;
            --font-headings: 'Outfit', sans-serif;

            /* Bootstrap color overrides */
            --bs-primary: #7c3aed;
            --bs-primary-rgb: 124, 58, 237;
            --bs-primary-bg-subtle: #f5f3ff;
            --bs-primary-border-subtle: #ddd6fe;
            --bs-primary-text-emphasis: #6d28d9;
            
            --bs-info: #0ea5e9;
            --bs-info-rgb: 14, 165, 233;
            --bs-info-bg-subtle: #e0f2fe;
            --bs-info-border-subtle: #bae6fd;
            --bs-info-text-emphasis: #0369a1;

            --bs-success: #10b981;
            --bs-success-rgb: 16, 185, 129;
            --bs-success-bg-subtle: #d1fae5;
            --bs-success-border-subtle: #a7f3d0;
            --bs-success-text-emphasis: #047857;

            --bs-warning: #f59e0b;
            --bs-warning-rgb: 245, 158, 11;
            --bs-warning-bg-subtle: #fef3c7;
            --bs-warning-border-subtle: #fde68a;
            --bs-warning-text-emphasis: #b45309;

            --bs-danger: #f43f5e;
            --bs-danger-rgb: 244, 63, 94;
            --bs-danger-bg-subtle: #ffe4e6;
            --bs-danger-border-subtle: #fecdd3;
            --bs-danger-text-emphasis: #be123c;
            
            --bs-link-color: #7c3aed;
            --bs-link-hover-color: #6d28d9;
            --bs-link-color-rgb: 124, 58, 237;
            --bs-link-hover-color-rgb: 109, 40, 217;
        }

        body {
            font-family: var(--font-main);
            background-color: #f8fafc;
            color: #334155;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-headings);
            font-weight: 600;
        }

        .navbar-brand-custom {
            font-family: var(--font-headings);
            font-weight: 700;
            font-size: 1.5rem;
            color: #0f172a !important;
            background: linear-gradient(135deg, #7c3aed, #a855f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Custom Button Overrides for Violet Theme */
        .btn-primary {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: #fff !important;
        }
        .btn-primary:hover, .btn-primary:focus, .btn-primary:active {
            background-color: var(--primary-dark) !important;
            border-color: var(--primary-dark) !important;
            color: #fff !important;
            box-shadow: 0 4px 12px rgba(124, 58, 237, 0.25) !important;
        }
        .btn-outline-primary {
            color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
        }
        .btn-outline-primary:hover, .btn-outline-primary:focus, .btn-outline-primary:active {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: #fff !important;
        }

        /* ===== Modern Collapsible Sidebar (Hover Expand) ===== */
        .sidebar {
            position: fixed;
            left: 20px;
            top: 20px;
            z-index: 9999;
            height: calc(100vh - 40px);
            width: 84px;
            overflow: hidden;
            border-radius: 32px;
            border: 1px solid #e2e8f0;
            background: rgba(255, 255, 255, 0.92);
            color: #1e293b;
            box-shadow: 0 10px 50px rgba(124, 58, 237, 0.16);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar:hover {
            width: 285px;
        }

        .sidebar-inner {
            display: flex;
            flex-direction: column;
            height: 100%;
            padding: 20px 12px;
        }

        /* Brand / Logo Area */
        .sidebar .brand {
            display: flex;
            align-items: center;
            margin-bottom: 2.5rem;
            padding: 0;
            border: none;
            gap: 0;
        }

        .sidebar .brand-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 60px;
            width: 60px;
            height: 60px;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: #fff;
            font-size: 1.5rem;
            flex-shrink: 0;
            box-shadow: 0 4px 15px rgba(124, 58, 237, 0.3);
        }

        .sidebar .brand-text {
            margin-left: 16px;
            opacity: 0;
            white-space: nowrap;
            transition: opacity 0.3s ease;
        }

        .sidebar:hover .brand-text {
            opacity: 1;
        }

        .sidebar .brand-text h1 {
            font-family: var(--font-headings);
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: -1.5px;
            line-height: 1;
            margin: 0;
            background: linear-gradient(135deg, #7c3aed, #a855f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .sidebar .brand-text p {
            margin: 4px 0 0;
            font-size: 0.65rem;
            font-weight: 600;
            color: #64748b;
            line-height: 1.3;
            letter-spacing: -0.2px;
            max-width: 175px;
        }

        /* ===== Menu Items ===== */
        .sidebar-menu {
            padding: 0;
            list-style: none;
            margin: 0;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .sidebar-menu li {
            margin-bottom: 0;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            height: 56px;
            width: 100%;
            border-radius: 16px;
            color: #64748b;
            text-decoration: none;
            transition: all 0.3s ease;
            padding: 0;
            gap: 0;
            font-weight: 500;
        }

        .sidebar-menu a .menu-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 60px;
            width: 60px;
            height: 56px;
            font-size: 1.15rem;
            flex-shrink: 0;
            transition: color 0.3s ease;
        }

        .sidebar-menu a .menu-text {
            margin-left: 12px;
            white-space: nowrap;
            font-size: 0.875rem;
            font-weight: 600;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .sidebar:hover .sidebar-menu a .menu-text {
            opacity: 1;
        }

        /* Hover State */
        .sidebar-menu a:hover {
            background-color: #f5f3ff;
            color: var(--primary-color);
        }

        .sidebar-menu a:hover .menu-icon {
            color: var(--primary-color);
        }

        /* Active State — solid violet pill */
        .sidebar-menu a.active-link {
            background: linear-gradient(135deg, #7c3aed, #8b5cf6) !important;
            color: #fff !important;
            box-shadow: 0 4px 15px rgba(124, 58, 237, 0.35);
        }

        .sidebar-menu a.active-link .menu-icon {
            color: #fff !important;
        }

        .sidebar-menu a.active-link .menu-text {
            color: #fff !important;
        }

        /* ===== Divider ===== */
        .sidebar-divider {
            margin: 8px 12px;
            border: none;
            border-top: 1px solid #e2e8f0;
        }

        /* ===== Bottom Section (Logout, etc.) ===== */
        .sidebar-bottom {
            margin-top: auto;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .sidebar-bottom a {
            display: flex;
            align-items: center;
            height: 56px;
            width: 100%;
            border-radius: 16px;
            text-decoration: none;
            transition: all 0.3s ease;
            padding: 0;
            gap: 0;
            font-weight: 500;
        }

        .sidebar-bottom a .menu-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 60px;
            width: 60px;
            height: 56px;
            font-size: 1.15rem;
            flex-shrink: 0;
            transition: color 0.3s ease;
        }

        .sidebar-bottom a .menu-text {
            margin-left: 12px;
            white-space: nowrap;
            font-size: 0.875rem;
            font-weight: 600;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .sidebar:hover .sidebar-bottom a .menu-text {
            opacity: 1;
        }

        .sidebar-bottom .sidebar-link-public {
            color: #64748b;
        }
        .sidebar-bottom .sidebar-link-public:hover {
            background-color: #f5f3ff;
            color: var(--primary-color);
        }

        .sidebar-bottom .sidebar-link-logout {
            color: #ef4444;
        }
        .sidebar-bottom .sidebar-link-logout:hover {
            background-color: #fef2f2;
            color: #dc2626;
        }

        /* ===== Main Content Adjusted ===== */
        .main-content {
            margin-left: 124px; /* 84px sidebar + 20px left + 20px gap */
            padding: 2rem;
            flex-grow: 1;
            transition: all 0.3s ease;
        }

        /* Header for Panel */
        .dashboard-header {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            padding: 1rem 1.5rem;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(124, 58, 237, 0.06);
            border: 1px solid #ede9fe;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* ===== Responsive Layouts ===== */
        @media (max-width: 991.98px) {
            .sidebar {
                left: 0;
                top: 0;
                height: 100vh;
                border-radius: 0 24px 24px 0;
                transform: translateX(-100%);
            }
            .sidebar.active {
                transform: translateX(0);
            }
            /* Disable hover expand on mobile — only show when active */
            .sidebar:hover {
                width: 285px;
            }
            .sidebar.active {
                width: 285px;
            }
            .sidebar.active .brand-text,
            .sidebar.active .sidebar-menu a .menu-text,
            .sidebar.active .sidebar-bottom a .menu-text {
                opacity: 1;
            }
            .main-content {
                margin-left: 0;
                padding: 1.5rem 1rem;
            }

            /* Overlay backdrop */
            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.3);
                backdrop-filter: blur(4px);
                z-index: 9998;
            }
            .sidebar-overlay.active {
                display: block;
            }
        }

        /* Sleek Cards */
        .card-custom {
            border: 1px solid #f3e8ff !important;
            border-radius: 1rem;
            box-shadow: 0 4px 15px rgba(124, 58, 237, 0.03);
            background-color: #fff;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-custom:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 20px -3px rgba(124, 58, 237, 0.1), 0 4px 8px -4px rgba(124, 58, 237, 0.08) !important;
        }

        /* Table Styling */
        .table-custom {
            background-color: #fff;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(124, 58, 237, 0.03);
            border: 1px solid #f3e8ff;
        }

        .table-custom th {
            background-color: #fcfaff;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            color: #6d28d9;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #f3e8ff;
        }

        .table-custom td {
            padding: 1rem 1.5rem;
            vertical-align: middle;
            border-bottom: 1px solid #fcfaff;
        }

        /* Custom Gradient Utilities */
        .bg-grad-primary {
            background: linear-gradient(135deg, #7c3aed, #a855f7) !important;
        }
        .bg-grad-success {
            background: linear-gradient(135deg, #10b981, #059669) !important;
        }
        .bg-grad-danger {
            background: linear-gradient(135deg, #f43f5e, #e11d48) !important;
        }
        .bg-grad-warning {
            background: linear-gradient(135deg, #f59e0b, #d97706) !important;
        }
        .bg-grad-info {
            background: linear-gradient(135deg, #0ea5e9, #2563eb) !important;
        }
        .bg-grad-purple-light {
            background: linear-gradient(135deg, #ede9fe, #ddd6fe) !important;
        }
        .bg-grad-red-light {
            background: linear-gradient(135deg, #ffe4e6, #fecdd3) !important;
        }

        /* ===== Premium Purple Pagination ===== */
        .pagination {
            gap: 6px;
        }
        .pagination .page-item .page-link {
            color: var(--primary-color);
            background-color: #fff;
            border: 1px solid #e9e3ff;
            border-radius: 10px !important;
            font-family: var(--font-headings);
            font-weight: 600;
            padding: 0.55rem 0.95rem;
            transition: all 0.2s ease-in-out;
            box-shadow: 0 2px 4px rgba(124, 58, 237, 0.02);
        }
        .pagination .page-item .page-link:hover {
            color: var(--primary-dark);
            background-color: #f5f3ff;
            border-color: #ddd6fe;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(124, 58, 237, 0.08);
        }
        .pagination .page-item.active .page-link {
            color: #fff !important;
            background: linear-gradient(135deg, #7c3aed, #8b5cf6) !important;
            border-color: transparent !important;
            box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3) !important;
        }
        .pagination .page-item.disabled .page-link {
            color: #94a3b8;
            background-color: #f8fafc;
            border-color: #e2e8f0;
            pointer-events: none;
            box-shadow: none;
        }
        .pagination .page-item .page-link:focus {
            box-shadow: 0 0 0 0.25rem rgba(124, 58, 237, 0.2);
            outline: 0;
        }

        /* Footer styling */
        footer {
            margin-top: auto;
            background-color: #fff;
            border-top: 1px solid #f3e8ff;
        }
    </style>
</head>
<body>

    @php
        $user = auth()->user();
        $isDashboardUser = $user && in_array($user->role, ['admin', 'apoteker']);
    @endphp

    @if ($isDashboardUser)
        <!-- Sidebar Navigation for Admin/Apoteker -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-inner">
                <!-- Brand / Logo -->
                <div class="brand">
                    <div class="brand-icon">
                        <i class="fa-solid fa-heart-pulse"></i>
                    </div>
                    <div class="brand-text">
                        <h1>Apotek Lyaa</h1>
                        <p>Sistem Informasi Penjualan Obat Apotek</p>
                    </div>
                </div>

                <!-- Menu Items -->
                <ul class="sidebar-menu">
                    @if ($user->role === 'admin')
                        <li>
                            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active-link' : '' }}">
                                <span class="menu-icon"><i class="fa-solid fa-chart-line"></i></span>
                                <span class="menu-text">Dashboard Admin</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.apoteker.index') }}" class="{{ request()->routeIs('admin.apoteker.*') ? 'active-link' : '' }}">
                                <span class="menu-icon"><i class="fa-solid fa-user-doctor"></i></span>
                                <span class="menu-text">Kelola Apoteker</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.obat_supplier.index') }}" class="{{ request()->routeIs('admin.obat_supplier.*') ? 'active-link' : '' }}">
                                <span class="menu-icon"><i class="fa-solid fa-pills"></i></span>
                                <span class="menu-text">Obat & Supplier</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.disease.index') }}" class="{{ request()->routeIs('admin.disease.*') ? 'active-link' : '' }}">
                                <span class="menu-icon"><i class="fa-solid fa-virus"></i></span>
                                <span class="menu-text">Kelola Penyakit</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.laporan') }}" class="{{ request()->routeIs('admin.laporan') ? 'active-link' : '' }}">
                                <span class="menu-icon"><i class="fa-solid fa-file-invoice-dollar"></i></span>
                                <span class="menu-text">Laporan & Restock</span>
                            </a>
                        </li>
                    @elseif ($user->role === 'apoteker')
                        <li>
                            <a href="{{ route('apoteker.dashboard') }}" class="{{ request()->routeIs('apoteker.dashboard') ? 'active-link' : '' }}">
                                <span class="menu-icon"><i class="fa-solid fa-gauge"></i></span>
                                <span class="menu-text">Dashboard Apoteker</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('apoteker.obat.index') }}" class="{{ request()->routeIs('apoteker.obat.*') ? 'active-link' : '' }}">
                                <span class="menu-icon"><i class="fa-solid fa-capsules"></i></span>
                                <span class="menu-text">Kelola Obat</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('apoteker.penjualan.index') }}" class="{{ request()->routeIs('apoteker.penjualan.*') ? 'active-link' : '' }}">
                                <span class="menu-icon"><i class="fa-solid fa-cash-register"></i></span>
                                <span class="menu-text">Penjualan & Kasir</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('apoteker.kadaluarsa.index') }}" class="{{ request()->routeIs('apoteker.kadaluarsa.*') ? 'active-link' : '' }}">
                                <span class="menu-icon"><i class="fa-solid fa-calendar-times"></i></span>
                                <span class="menu-text">Kedaluwarsa</span>
                            </a>
                        </li>
                    @endif
                </ul>

                <!-- Bottom Section -->
                <div class="sidebar-bottom">
                    <hr class="sidebar-divider">
                    <a href="{{ route('home') }}" class="sidebar-link-public">
                        <span class="menu-icon"><i class="fa-solid fa-globe"></i></span>
                        <span class="menu-text">Halaman Publik</span>
                    </a>
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="sidebar-link-logout">
                        <span class="menu-icon"><i class="fa-solid fa-right-from-bracket"></i></span>
                        <span class="menu-text">Logout</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Mobile Overlay -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>

        <!-- Main Workspace for Admin/Apoteker -->
        <div class="main-content" id="main-content">
            <!-- Dashboard header -->
            <div class="dashboard-header">
                <button class="btn btn-outline-secondary d-lg-none" id="sidebarCollapse">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-primary px-3 py-2 text-capitalize">{{ $user->role }}</span>
                    <span class="fw-semibold">{{ $user->name }}</span>
                </div>
                <div class="text-muted d-none d-md-block">
                    <i class="fa-regular fa-calendar-days me-1"></i> {{ date('d F Y') }}
                </div>
            </div>

            <!-- Messages -->
            @include('layouts.partials.alerts')

            <!-- Content Area -->
            @yield('content')
        </div>
    @else
        <!-- Header Top Navbar for Customers and Guest Public Access -->
        @if (!request()->routeIs('login') && !request()->routeIs('register'))
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3 sticky-top shadow-sm">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                    <i class="fa-solid fa-heart-pulse text-primary fs-3"></i>
                    <span class="navbar-brand-custom">Apotek Lyaa</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold text-primary' : '' }}" href="{{ route('home') }}">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('rekomendasi') ? 'active fw-semibold text-primary' : '' }}" href="{{ route('rekomendasi') }}">Rekomendasi Obat</a>
                        </li>
                        @if ($user && $user->role === 'pelanggan')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('pelanggan.dashboard') ? 'active fw-semibold text-primary' : '' }}" href="{{ route('pelanggan.dashboard') }}"><i class="fa-solid fa-cart-shopping me-1"></i> Beli Obat & Histori</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('pelanggan.profile') ? 'active fw-semibold text-primary' : '' }}" href="{{ route('pelanggan.profile') }}"><i class="fa-solid fa-user me-1"></i> Profil Saya</a>
                            </li>
                        @endif
                    </ul>
                    <div class="d-flex align-items-center gap-2">
                        @if ($user)
                            <div class="dropdown">
                                <button class="btn btn-outline-dark dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa-regular fa-user me-2"></i>{{ $user->name }}
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="userDropdown">
                                    @if ($user->role === 'admin')
                                        <li><a class="dropdown-menu-item dropdown-item" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-chart-line me-2"></i>Dashboard Admin</a></li>
                                    @elseif ($user->role === 'apoteker')
                                        <li><a class="dropdown-menu-item dropdown-item" href="{{ route('apoteker.dashboard') }}"><i class="fa-solid fa-gauge me-2"></i>Dashboard Apoteker</a></li>
                                    @else
                                        <li><a class="dropdown-menu-item dropdown-item" href="{{ route('pelanggan.dashboard') }}"><i class="fa-solid fa-gauge me-2"></i>Dashboard Saya</a></li>
                                        <li><a class="dropdown-menu-item dropdown-item" href="{{ route('pelanggan.profile') }}"><i class="fa-solid fa-user me-2"></i>Profil Saya</a></li>
                                    @endif
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('public-logout-form').submit();">
                                            <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <form id="public-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-primary px-4">Login</a>
                            <a href="{{ route('register') }}" class="btn btn-primary px-4">Sign Up</a>
                        @endif
                    </div>
                </div>
            </div>
        </nav>
        @endif

        <!-- Main Workspace for Customers/Guests -->
        @if (request()->routeIs('login') || request()->routeIs('register'))
            @yield('content')
        @else
            <main class="py-5 flex-grow-1">
                <div class="container">
                    <!-- Messages -->
                    @include('layouts.partials.alerts')

                    @yield('content')
                </div>
            </main>
        @endif

        @if (!request()->routeIs('login') && !request()->routeIs('register'))
        <footer class="bg-white border-top py-4 text-center text-muted">
            <div class="container">
                <p class="mb-1">&copy; {{ date('Y') }} Apotek Lyaa. Hak Cipta Dilindungi.</p>
                <small>Sistem Informasi Pengelolaan Penjualan Obat Apotek Multi-Role</small>
            </div>
        </footer>
        @endif
    @endif

    <!-- Bootstrap 5 Bundle with Popper JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Sidebar Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const sidebarCollapse = document.getElementById('sidebarCollapse');
            const sidebar = document.getElementById('sidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');

            if (sidebarCollapse && sidebar) {
                sidebarCollapse.addEventListener('click', function () {
                    sidebar.classList.toggle('active');
                    if (sidebarOverlay) sidebarOverlay.classList.toggle('active');
                });
            }

            // Close sidebar when clicking overlay
            if (sidebarOverlay) {
                sidebarOverlay.addEventListener('click', function () {
                    sidebar.classList.remove('active');
                    sidebarOverlay.classList.remove('active');
                });
            }
        });
    </script>
    @yield('scripts')
</body>
</html>
