<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{  config('app.name') }} | @yield('title')</title>

    {{-- Google Fonts: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-color: #4f46e5; /* Indigo Modern */
            --primary-hover: #4338ca;
            --sidebar-bg: #ffffff;
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 80px;
            --body-bg: #f3f4f6;
            --text-main: #1f2937;
            --text-muted: #6b7280;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--body-bg);
            color: var(--text-main);
            overflow-x: hidden;
        }

        /* --- SIDEBAR STYLING --- */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            background: var(--sidebar-bg);
            border-right: 1px solid rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            height: 70px;
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--primary-color);
            border-bottom: 1px solid rgba(0,0,0,0.03);
        }

        .nav-link {
            color: var(--text-muted);
            font-weight: 500;
            padding: 0.8rem 1.5rem;
            border-radius: 0;
            border-left: 3px solid transparent;
            transition: all 0.2s;
            display: flex;
            align-items: center;
        }

        .nav-link:hover {
            color: var(--primary-color);
            background-color: #f9fafb;
        }

        .nav-link.active {
            color: var(--primary-color);
            background-color: #eef2ff;
            border-left-color: var(--primary-color);
        }

        .nav-link i {
            font-size: 1.2rem;
            width: 24px;
            margin-right: 12px;
            text-align: center;
        }

        /* Collapsed State (Desktop) */
        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }
        .sidebar.collapsed .nav-link span,
        .sidebar.collapsed .sidebar-title {
            display: none; /* Hide text */
        }
        .sidebar.collapsed .sidebar-brand span {
            display: none;
        }
        .sidebar.collapsed .sidebar-brand {
            justify-content: center;
            padding: 0;
        }
        .sidebar.collapsed .nav-link {
            justify-content: center;
            padding: 1rem 0;
        }
        .sidebar.collapsed .nav-link i {
            margin-right: 0;
        }

        /* --- MAIN CONTENT WRAPPER --- */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            transition: all 0.3s ease;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .main-wrapper.expanded {
            margin-left: var(--sidebar-collapsed-width);
        }

        /* --- HEADER --- */
        .top-header {
            height: 70px;
            background: white;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        /* Search Input */
        .search-group {
            background: #f3f4f6;
            border-radius: 8px;
            padding: 0.35rem 0.75rem;
            width: 300px;
        }
        .search-group input {
            border: none;
            background: transparent;
            font-size: 0.9rem;
        }
        .search-group input:focus {
            box-shadow: none;
        }

        /* --- MOBILE RESPONSIVENESS --- */
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); } /* Hide desktop sidebar */
            .main-wrapper { margin-left: 0 !important; }
        }

        /* Utilities */
        .card-custom {
            border: none;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border-radius: 12px;
            background: white;
        }
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        .avatar-circle {
            width: 38px;
            height: 38px;
            background-color: #e0e7ff;
            color: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
    </style>
</head>
<body>

    {{-- 1. SIDEBAR (Desktop) --}}
    <aside class="sidebar d-none d-lg-flex" id="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-book-half me-2 fs-4"></i>
            <span>Perpustakaan</span>
        </div>

        <div class="flex-grow-1 overflow-auto py-3">
            <small class="text-uppercase text-muted fw-bold px-4 mb-2 d-block fs-7 sidebar-title" style="font-size: 0.75rem;">Menu Utama</small>

            <nav class="nav flex-column">
                @if (Auth::user()->role === 'admin')
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ url('/admin/dashboard') }}">
                        <i class="bi bi-grid-1x2"></i> <span>Dashboard</span>
                    </a>
                    <a class="nav-link {{ request()->is('visitors') ? 'active' : '' }}" href="{{ url('/visitors') }}">
                        <i class="bi bi-people"></i> <span>Pengunjung</span>
                    </a>
                    <a class="nav-link {{ request()->is('visitors/stats') ? 'active' : '' }}" href="{{ url('/visitors/stats') }}">
                        <i class="bi bi-bar-chart"></i> <span>Statistik</span>
                    </a>
                    <a class="nav-link {{ request()->is('donations') ? 'active' : '' }}" href="{{ url('/donations') }}">
                        <i class="bi bi-book"></i> <span>Sumbangan Buku</span>
                    </a>
                    <hr class="mx-3 my-3 text-muted opacity-25">

                    <small class="text-uppercase text-muted fw-bold px-4 mb-2 d-block fs-7 sidebar-title" style="font-size: 0.75rem;">Sistem</small>
                    <nav class="nav flex-column">
                        <a class="nav-link {{ request()->is('laporan/pengunjung*') ? 'active' : '' }}" href="{{ url('/laporan/pengunjung') }}">
                            <i class="bi bi-file-earmark-bar-graph"></i> <span>Laporan</span>
                        </a>
                        <a class="nav-link {{ request()->is('admin/settings*') ? 'active' : '' }}" href="{{ url('/admin/settings') }}">
                            <i class="bi bi-gear"></i> <span>Pengaturan</span>
                        </a>
                    </nav>
                @elseif (Auth::user()->role === 'pimpinan')
                    <a class="nav-link {{ request()->routeIs('head.dashboard') ? 'active' : '' }}" href="{{ url('/head/dashboard') }}">
                        <i class="bi bi-grid-1x2"></i> <span>Dashboard</span>
                    </a>
                    <a class="nav-link {{ request()->is('head.clearances.index') ? 'active' : '' }}" href="{{ url('/head/clearances') }}">
                        <i class="bi bi-journal-album"></i> <span>Bebas Pustaka</span>
                    </a>
                    <a class="nav-link {{ request()->is('visitors') ? 'active' : '' }}" href="{{ url('/visitors') }}">
                        <i class="bi bi-people"></i> <span>Pengunjung</span>
                    </a>
                    <a class="nav-link {{ request()->is('visitors.stats') ? 'active' : '' }}" href="{{ url('/visitors/stats') }}">
                        <i class="bi bi-bar-chart"></i> <span>Statistik</span>
                    </a>
                    <a class="nav-link {{ request()->is('donations') ? 'active' : '' }}" href="{{ url('/donations') }}">
                        <i class="bi bi-book"></i> <span>Sumbangan Buku</span>
                    </a>
                    <small class="text-uppercase text-muted fw-bold px-4 mb-2 d-block fs-7 sidebar-title" style="font-size: 0.75rem;">Sistem</small>
                    <nav class="nav flex-column">
                        <a class="nav-link {{ request()->is('laporan/pengunjung*') ? 'active' : '' }}" href="{{ url('/laporan/pengunjung') }}">
                            <i class="bi bi-file-earmark-bar-graph"></i> <span>Laporan</span>
                        </a>
                        {{-- <a class="nav-link {{ request()->is('admin/settings*') ? 'active' : '' }}" href="{{ url('/admin/settings') }}">
                            <i class="bi bi-gear"></i> <span>Pengaturan</span>
                        </a> --}}
                    </nav>
                @elseif (Auth::user()->role === 'mahasiswa')
                    <a class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}" href="{{ url('/mhs/dashboard') }}">
                        <i class="bi bi-grid-1x2"></i> <span>Dashboard</span>
                    </a>
                    <a class="nav-link {{ request()->is('student.clearance.index') ? 'active' : '' }}" href="{{ url('/mhs/clearance/create') }}">
                        <i class="bi bi-journal-album"></i> <span>Bebas Pustaka</span>
                    </a>

                @elseif (Auth::user()->role === 'staf')
                    <a class="nav-link {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}" href="{{ url('/staff/dashboard') }}">
                        <i class="bi bi-grid-1x2"></i> <span>Dashboard</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('staff.clearances.index') ? 'active' : '' }}" href="{{ url('/staff/clearances') }}">
                        <i class="bi bi-journal-album"></i> <span>Bebas Pustaka</span>
                    </a>
                    <small class="text-uppercase text-muted fw-bold px-4 mb-2 d-block fs-7 sidebar-title" style="font-size: 0.75rem;">Sistem</small>
                    <nav class="nav flex-column">
                        <a class="nav-link {{ request()->is('laporan/pengunjung*') ? 'active' : '' }}" href="{{ url('/laporan/pengunjung') }}">
                            <i class="bi bi-file-earmark-bar-graph"></i> <span>Laporan</span>
                        </a>
                    </nav>
                @endif
            </nav>
        </div>

        <div class="p-3 border-top">
            <div class="nav-link text-danger" style="cursor: pointer;" onclick="document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right"></i> <span>Keluar</span>
            </div>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        </div>
    </aside>

    {{-- 2. OFFCANVAS SIDEBAR (Mobile Only) --}}
    <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fw-bold text-primary" id="mobileSidebarLabel">
                <i class="bi bi-book-half me-2"></i> Perpustakaan
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0">
            {{-- Clone of navigation for mobile --}}
            <nav class="nav flex-column py-3">
                <a class="nav-link text-dark py-3 border-bottom px-4" href="{{ url('/admin/dashboard') }}">Dashboard</a>
                <a class="nav-link text-dark py-3 border-bottom px-4" href="{{ url('/admin/visitors') }}">Data Pengunjung</a>
                <a class="nav-link text-dark py-3 border-bottom px-4" href="{{ url('/laporan/pengunjung') }}">Laporan</a>
                <a class="nav-link text-dark py-3 border-bottom px-4" href="{{ url('/admin/settings') }}">Pengaturan</a>
                <a class="nav-link text-danger py-3 px-4" href="#" onclick="document.getElementById('logout-form').submit();">Keluar</a>
            </nav>
        </div>
    </div>

    {{-- 3. MAIN WRAPPER --}}
    <div class="main-wrapper" id="mainWrapper">

        {{-- TOP HEADER --}}
        <header class="top-header">
            <div class="d-flex align-items-center">
                {{-- Toggle Button (Desktop & Mobile handled by logic) --}}
                <button class="btn btn-light border-0 me-3 d-none d-lg-block" id="sidebarToggle" title="Toggle Sidebar">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <button class="btn btn-light border-0 me-3 d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                    <i class="bi bi-list fs-5"></i>
                </button>

                {{-- Page Title (Breadcrumb simplified) --}}
                <div class="d-none d-md-block">
                    <h5 class="mb-0 fw-bold">@yield('title', 'Dashboard')</h5>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                {{-- Search Bar --}}
                <form class="d-none d-md-flex search-group align-items-center" action="{{ url('/admin/search') }}" method="GET">
                    <i class="bi bi-search text-muted me-2"></i>
                    <input type="text" name="q" class="form-control shadow-none p-0" placeholder="Cari data...">
                </form>

                {{-- Notification --}}
                <button class="btn btn-light position-relative rounded-circle p-2" style="width:40px; height:40px;">
                    <i class="bi bi-bell"></i>
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                        <span class="visually-hidden">New alerts</span>
                    </span>
                </button>

                {{-- User Profile --}}
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="avatar-circle me-2">
                            {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                        </div>
                        <div class="d-none d-md-block text-start lh-1">
                            <div class="fw-semibold text-dark small">{{ auth()->user()->name ?? 'Admin' }}</div>
                            <small class="text-muted" style="font-size: 10px;">Administrator</small>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item py-2" href="{{ url('/profile') }}"><i class="bi bi-person me-2"></i> Profil Saya</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item py-2 text-danger" href="#" onclick="document.getElementById('logout-form').submit();">
                                <i class="bi bi-box-arrow-right me-2"></i> Keluar
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        {{-- MAIN CONTENT --}}
        <main class="flex-fill p-4">
            {{-- Mobile Title (shown only on mobile) --}}
            <div class="d-md-none mb-3">
                <h4 class="fw-bold">@yield('title', 'Dashboard')</h4>
            </div>

            {{-- Alert/Flash Message Area --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Slot Content --}}
            <div class="fade-in">
                {{ $slot }}
            </div>
        </main>

        {{-- FOOTER --}}
        <footer class="bg-white text-muted py-3 px-4 border-top mt-auto">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small">
                <span>&copy; {{ date('Y') }} Perpustakaan Universitas Lakidende. All rights reserved.</span>
                <span class="mt-2 mt-md-0">Version 2.0</span>
            </div>
        </footer>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
    {{-- Scripts --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');
            const mainWrapper = document.getElementById('mainWrapper');

            // Toggle Sidebar logic (Desktop)
            if(sidebarToggle) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('collapsed');
                    mainWrapper.classList.toggle('expanded');

                    // Save preference
                    const isCollapsed = sidebar.classList.contains('collapsed');
                    localStorage.setItem('sidebarState', isCollapsed ? 'collapsed' : 'expanded');
                });
            }

            // Restore state on load
            const savedState = localStorage.getItem('sidebarState');
            if (savedState === 'collapsed' && window.innerWidth >= 992) {
                sidebar.classList.add('collapsed');
                mainWrapper.classList.add('expanded');
            }
        });
    </script>
</body>
</html>
