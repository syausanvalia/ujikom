<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apotek Sehat - Sistem Informasi Penjualan Obat</title>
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

        /* Sidebar Styling for Admins & Apoteker (White/Light modern) */
        .sidebar {
            width: 260px;
            background-color: var(--bg-sidebar);
            color: #334155;
            min-height: 100vh;
            transition: all 0.3s ease;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            box-shadow: 4px 0 15px rgba(124, 58, 237, 0.04);
            border-right: 1px solid #f3e8ff;
        }

        .sidebar .brand {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid #f3e8ff;
            font-family: var(--font-headings);
            font-weight: 700;
            font-size: 1.25rem;
            color: #1e1b4b;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .sidebar-menu {
            padding: 1.5rem 0.75rem;
            list-style: none;
            margin: 0;
        }

        .sidebar-menu li {
            margin-bottom: 0.5rem;
        }

        .sidebar-menu a {
            color: #475569;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            text-decoration: none;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
            font-weight: 500;
        }

        .sidebar-menu a i {
            color: #94a3b8;
            transition: color 0.2s ease;
        }

        .sidebar-menu a:hover {
            color: var(--primary-color);
            background-color: var(--bg-sidebar-hover);
        }

        .sidebar-menu a:hover i {
            color: var(--primary-color);
        }

        .sidebar-menu a.active-link {
            color: var(--primary-color) !important;
            background-color: #ede9fe !important; /* violet-100 pill */
            font-weight: 600;
        }

        .sidebar-menu a.active-link i {
            color: var(--primary-color) !important;
        }

        .main-content {
            margin-left: 260px;
            padding: 2rem;
            flex-grow: 1;
            transition: all 0.3s ease;
        }

        /* Header for Panel */
        .dashboard-header {
            background: #fff;
            padding: 1rem 1.5rem;
            border-radius: 1rem;
            box-shadow: 0 4px 15px rgba(124, 58, 237, 0.03);
            border: 1px solid #f3e8ff;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Responsive Layouts */
        @media (max-width: 991.98px) {
            .sidebar {
                margin-left: -260px;
            }
            .sidebar.active {
                margin-left: 0;
            }
            .main-content {
                margin-left: 0;
                padding: 1.5rem 1rem;
            }
            .main-content.active {
                margin-left: 260px;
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
            <div class="brand">
                <i class="fa-solid fa-heart-pulse text-primary fs-4"></i>
                <span>Apotek Sehat</span>
            </div>
            <ul class="sidebar-menu">
                @if ($user->role === 'admin')
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active-link' : '' }}">
                            <i class="fa-solid fa-chart-line"></i> Dashboard Admin
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.apoteker.index') }}" class="{{ request()->routeIs('admin.apoteker.*') ? 'active-link' : '' }}">
                            <i class="fa-solid fa-user-doctor"></i> Kelola Apoteker
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.obat_supplier.index') }}" class="{{ request()->routeIs('admin.obat_supplier.*') ? 'active-link' : '' }}">
                            <i class="fa-solid fa-pills"></i> Obat & Supplier
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.disease.index') }}" class="{{ request()->routeIs('admin.disease.*') ? 'active-link' : '' }}">
                            <i class="fa-solid fa-virus"></i> Kelola Penyakit
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.laporan') }}" class="{{ request()->routeIs('admin.laporan') ? 'active-link' : '' }}">
                            <i class="fa-solid fa-file-invoice-dollar"></i> Laporan & Restock
                        </a>
                    </li>
                @elseif ($user->role === 'apoteker')
                    <li>
                        <a href="{{ route('apoteker.dashboard') }}" class="{{ request()->routeIs('apoteker.dashboard') ? 'active-link' : '' }}">
                            <i class="fa-solid fa-gauge"></i> Dashboard Apoteker
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('apoteker.obat.index') }}" class="{{ request()->routeIs('apoteker.obat.*') ? 'active-link' : '' }}">
                            <i class="fa-solid fa-capsules"></i> Kelola Obat
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('apoteker.penjualan.index') }}" class="{{ request()->routeIs('apoteker.penjualan.*') ? 'active-link' : '' }}">
                            <i class="fa-solid fa-cash-register"></i> Penjualan & Kasir
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('apoteker.kadaluarsa.index') }}" class="{{ request()->routeIs('apoteker.kadaluarsa.*') ? 'active-link' : '' }}">
                            <i class="fa-solid fa-calendar-times"></i> Kedaluwarsa
                        </a>
                    </li>
                @endif
                <li class="mt-4 pt-4 border-top border-secondary">
                    <a href="{{ route('home') }}">
                        <i class="fa-solid fa-globe"></i> Halaman Publik
                    </a>
                </li>
                <li>
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-danger">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </a>
                </li>
            </ul>
        </div>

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
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3 sticky-top shadow-sm">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                    <i class="fa-solid fa-heart-pulse text-primary fs-3"></i>
                    <span class="navbar-brand-custom">Apotek Sehat</span>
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
                                <a class="nav-link {{ request()->routeIs('pelanggan.dashboard') ? 'active fw-semibold text-primary' : '' }}" href="{{ route('pelanggan.dashboard') }}">Beli Obat & Histori</a>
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
                                        <li><a class="dropdown-menu-item dropdown-item" href="{{ route('pelanggan.dashboard') }}"><i class="fa-solid fa-user me-2"></i>Dashboard Saya</a></li>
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

        <!-- Main Workspace for Customers/Guests -->
        <main class="py-5 flex-grow-1">
            <div class="container">
                <!-- Messages -->
                @include('layouts.partials.alerts')

                @yield('content')
            </div>
        </main>

        <footer class="bg-white border-top py-4 text-center text-muted">
            <div class="container">
                <p class="mb-1">&copy; {{ date('Y') }} Apotek Sehat. Hak Cipta Dilindungi.</p>
                <small>Sistem Informasi Pengelolaan Penjualan Obat Apotek Multi-Role</small>
            </div>
        </footer>
    @endif

    <!-- Bootstrap 5 Bundle with Popper JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Sidebar Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const sidebarCollapse = document.getElementById('sidebarCollapse');
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');

            if (sidebarCollapse) {
                sidebarCollapse.addEventListener('click', function () {
                    sidebar.classList.toggle('active');
                    mainContent.classList.toggle('active');
                });
            }
        });
    </script>
    @yield('scripts')
</body>
</html>
