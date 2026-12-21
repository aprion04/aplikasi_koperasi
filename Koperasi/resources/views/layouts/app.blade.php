<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KoperasiKu')</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .card {
            border-radius: 12px;
            border: none;
        }
        .form-control, .form-select {
            border-radius: 8px;
            padding: 0.6rem 0.9rem;
        }
        .btn {
            border-radius: 8px;
            padding: 0.5rem 1.2rem;
            font-weight: 500;
        }

        /* ==================== SIDEBAR ==================== */
        .app-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 260px;
            display: flex;
            flex-direction: column;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            z-index: 1050;
            transition: transform 0.25s ease;
        }
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 1.15rem 1.25rem;
            color: #fff;
            font-size: 1.15rem;
            font-weight: 700;
            text-decoration: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .sidebar-brand:hover { color: #fff; }
        .sidebar-brand .brand-icon {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #0d6efd;
            box-shadow: 0 6px 14px rgba(13, 110, 253, 0.35);
            font-size: 1.15rem;
        }
        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 0.5rem 0.75rem 1rem;
        }
        .sidebar-nav::-webkit-scrollbar { width: 5px; }
        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.18);
            border-radius: 10px;
        }
        .sidebar-heading {
            padding: 1rem 0.85rem 0.35rem;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.38);
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.62rem 0.85rem;
            margin-bottom: 0.15rem;
            border-radius: 0.6rem;
            color: rgba(255, 255, 255, 0.72);
            font-size: 0.925rem;
            font-weight: 500;
            text-decoration: none;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .sidebar-link i {
            width: 1.25rem;
            text-align: center;
            font-size: 1.05rem;
        }
        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
        }
        .sidebar-link.active {
            background: #0d6efd;
            color: #fff;
            box-shadow: 0 6px 14px rgba(13, 110, 253, 0.3);
        }
        .sidebar-footer {
            padding: 0.85rem 0.9rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }
        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            margin-bottom: 0.7rem;
            color: #fff;
            text-decoration: none;
        }
        .sidebar-user:hover { color: #fff; }
        .sidebar-avatar {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #0d6efd;
            font-weight: 700;
            text-transform: uppercase;
        }
        .sidebar-user-name {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            line-height: 1.2;
        }
        .sidebar-user-role {
            display: block;
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.5);
            text-transform: capitalize;
        }
        .sidebar-logout button {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.5rem;
            border-radius: 0.6rem;
            border: 1px solid rgba(220, 53, 69, 0.35);
            background: rgba(220, 53, 69, 0.15);
            color: #ff8a95;
            font-size: 0.875rem;
            font-weight: 600;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .sidebar-logout button:hover {
            background: #dc3545;
            color: #fff;
        }

        /* ==================== MAIN AREA ==================== */
        .app-main {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .app-topbar {
            position: sticky;
            top: 0;
            z-index: 1020;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding: 0.7rem 1.5rem;
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
        }
        .app-topbar .page-title {
            margin: 0;
            font-size: 1.02rem;
            font-weight: 700;
            color: #0f172a;
        }
        .app-topbar .topbar-subtitle {
            display: block;
            font-size: 0.75rem;
            color: #94a3b8;
        }
        .topbar-user {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 0.75rem;
            border-radius: 2rem;
            background: #f1f5f9;
            color: #334155;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
        }
        .topbar-user:hover {
            background: #e2e8f0;
            color: #0f172a;
        }
        .sidebar-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border: none;
            border-radius: 0.55rem;
            background: #f1f5f9;
            color: #334155;
            font-size: 1.2rem;
        }
        .app-content {
            flex: 1;
        }
        .app-content > .container {
            max-width: 1400px;
        }

        /* ==================== MOBILE ==================== */
        .sidebar-backdrop {
            position: fixed;
            inset: 0;
            z-index: 1040;
            background: rgba(15, 23, 42, 0.55);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.25s ease, visibility 0.25s ease;
        }
        .sidebar-backdrop.show {
            opacity: 1;
            visibility: visible;
        }
        @media (max-width: 991.98px) {
            .app-sidebar {
                transform: translateX(-100%);
            }
            .app-sidebar.show {
                transform: translateX(0);
                box-shadow: 0 0 30px rgba(15, 23, 42, 0.35);
            }
            .app-main {
                margin-left: 0;
            }
            .sidebar-toggle {
                display: inline-flex;
            }
        }
    </style>
</head>
<body>
    @auth
        @php
            $role = auth()->user()->role;
            $linkActive = fn ($pattern) => request()->routeIs($pattern) ? 'active' : '';
            $pageTitle = trim(\Illuminate\Support\Str::before($__env->yieldContent('title', 'Dashboard'), ' - '));
        @endphp

        <!-- SIDEBAR KIRI -->
        <aside class="app-sidebar" id="appSidebar">
            <a class="sidebar-brand" href="{{ route('dashboard') }}">
                <span class="brand-icon"><i class="bi bi-wallet2"></i></span>
                KoperasiKu
            </a>

            <nav class="sidebar-nav">
                <a class="sidebar-link {{ $linkActive('dashboard') }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>

                @if(in_array($role, ['admin', 'pengurus', 'bendahara']))
                    <div class="sidebar-heading">Data Koperasi</div>
                @endif

                @if(in_array($role, ['admin', 'pengurus']))
                    <a class="sidebar-link {{ $linkActive('anggota.*') }}" href="{{ route('anggota.index') }}">
                        <i class="bi bi-people"></i> Data Anggota
                    </a>
                @endif

                @if(in_array($role, ['admin', 'bendahara']))
                    <a class="sidebar-link {{ $linkActive('simpanan.*') }}" href="{{ route('simpanan.index') }}">
                        <i class="bi bi-wallet2"></i> Data Simpanan
                    </a>
                @endif

                @if(in_array($role, ['admin', 'pengurus', 'bendahara']))
                    <a class="sidebar-link {{ $linkActive('pinjaman.*') }}" href="{{ route('pinjaman.index') }}">
                        <i class="bi bi-cash-coin"></i> Data Pinjaman
                    </a>
                @endif

                @if(in_array($role, ['admin', 'bendahara']))
                    <a class="sidebar-link {{ $linkActive('angsuran.*') }}" href="{{ route('angsuran.index') }}">
                        <i class="bi bi-receipt"></i> Data Angsuran
                    </a>

                    <a class="sidebar-link {{ $linkActive('whatsapp.*') }}" href="{{ route('whatsapp.index') }}">
                        <i class="bi bi-whatsapp"></i> Reminder WhatsApp
                    </a>
                @endif

                @if(in_array($role, ['admin', 'pengurus', 'bendahara']))
                    <a class="sidebar-link {{ $linkActive('laporan.*') }}" href="{{ route('laporan.index') }}">
                        <i class="bi bi-file-earmark-bar-graph"></i> Laporan
                    </a>
                @endif

                @if($role === 'admin')
                    <div class="sidebar-heading">Pengaturan</div>
                    <a class="sidebar-link {{ $linkActive('users.*') }}" href="{{ route('users.index') }}">
                        <i class="bi bi-person-gear"></i> Kelola User
                    </a>
                @endif

                <div class="sidebar-heading">Akun</div>
                <a class="sidebar-link {{ $linkActive('profile.*') }}" href="{{ route('profile.edit') }}">
                    <i class="bi bi-person-circle"></i> Profil Saya
                </a>
            </nav>

            <div class="sidebar-footer">
                <a class="sidebar-user" href="{{ route('profile.edit') }}">
                    <span class="sidebar-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                    <span class="text-truncate">
                        <span class="sidebar-user-name text-truncate">{{ Auth::user()->name }}</span>
                        <span class="sidebar-user-role">{{ Auth::user()->role }}</span>
                    </span>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="sidebar-logout">
                    @csrf
                    <button type="submit">
                        <i class="bi bi-box-arrow-right"></i> Keluar (Logout)
                    </button>
                </form>
            </div>
        </aside>

        <!-- BACKDROP MOBILE -->
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <!-- KONTEN UTAMA -->
        <div class="app-main">
            <header class="app-topbar">
                <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Buka menu">
                    <i class="bi bi-list"></i>
                </button>
                <div class="me-auto">
                    <h1 class="page-title">{{ $pageTitle ?: 'Dashboard' }}</h1>
                    <span class="topbar-subtitle">Sistem Informasi Koperasi</span>
                </div>
                <a class="topbar-user" href="{{ route('profile.edit') }}">
                    <i class="bi bi-person-circle"></i>
                    <span class="d-none d-sm-inline">{{ Auth::user()->name }}</span>
                </a>
            </header>

            <div class="app-content">
                @yield('content')
            </div>
        </div>
    @else
        <!-- TAMPILAN GUEST (Belum Login) -->
        <nav class="navbar navbar-expand navbar-dark bg-primary">
            <div class="container">
                <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                    <i class="bi bi-wallet2 me-2"></i>KoperasiKu
                </a>
                <div class="navbar-nav ms-auto">
                    <a class="nav-link text-white fw-semibold" href="{{ route('login') }}">Masuk</a>
                    @if (Route::has('register'))
                        <a class="nav-link text-white fw-semibold" href="{{ route('register') }}">Daftar</a>
                    @endif
                </div>
            </div>
        </nav>

        <main>
            @yield('content')
        </main>
    @endauth

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            var sidebar = document.getElementById('appSidebar');
            var backdrop = document.getElementById('sidebarBackdrop');
            var toggle = document.getElementById('sidebarToggle');

            if (!sidebar || !toggle) return;

            function openSidebar() {
                sidebar.classList.add('show');
                backdrop.classList.add('show');
            }

            function closeSidebar() {
                sidebar.classList.remove('show');
                backdrop.classList.remove('show');
            }

            toggle.addEventListener('click', function () {
                sidebar.classList.contains('show') ? closeSidebar() : openSidebar();
            });

            backdrop.addEventListener('click', closeSidebar);

            window.addEventListener('resize', function () {
                if (window.innerWidth > 991.98) closeSidebar();
            });
        })();
    </script>
</body>
</html>
