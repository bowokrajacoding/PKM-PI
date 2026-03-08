<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, user-scalable=yes"/>

    <title>SI-PERMATA - @yield('title', 'Dasbor')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    {{-- Custom CSS --}}
    <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
    @stack('styles')

    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow-x: hidden;
        }

        body {
            background: #f5f7fa;
        }

        .app-shell {
            display: flex;
            min-height: 100vh;
            position: relative;
        }

        /* SIDEBAR */
        .app-sidebar {
            width: 230px;
            background: #e8f1ff;
            padding: 15px;
            border-right: 1px solid #d7e3fc;
            transition: transform 0.3s ease;
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            height: 100dvh; /* Dynamic viewport height untuk mobile */
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 1000;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            margin: 0;
            padding-top: 15px;
            padding-bottom: 15px;
        }

        .app-sidebar .brand {
            font-size: 20px;
            font-weight: bold;
            color: #003b95;
            margin: 0 0 20px 0;
            padding: 0;
            line-height: 1.2;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .app-sidebar .nav {
            margin: 0;
            padding: 0;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        .app-sidebar .nav-link {
            padding: 10px 12px;
            border-radius: 8px;
            color: #003b95;
            font-weight: 500;
            margin: 0 0 4px 0;
            text-decoration: none;
            display: block;
            flex-shrink: 0;
        }

        .app-sidebar .nav-link:hover,
        .app-sidebar .nav-link.active {
            background: #d8e8ff;
        }

        .app-sidebar hr {
            margin: 12px 0;
            border-color: #d7e3fc;
            border-width: 1px;
            flex-shrink: 0;
        }

        .app-sidebar form {
            margin-top: auto;
            padding: 0;
            margin-bottom: 0;
            flex-shrink: 0;
        }

        .app-sidebar .btn {
            margin: 0;
            width: 100%;
        }

        /* MAIN CONTENT */
        .app-main {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            margin-left: 230px;
            transition: margin-left 0.3s ease;
        }

        .app-topbar {
            height: 70px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #e0e0e0;
            padding: 0 30px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .app-topbar-brand {
            font-size: 24px;
            font-weight: 700;
            color: #003b95;
            margin: 0;
            flex-shrink: 0;
        }


        .app-topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #333;
            font-size: 14px;
            flex-shrink: 0;
        }

        .app-topbar-user i {
            font-size: 24px;
            color: #003b95;
        }

        .app-content {
            flex-grow: 1;
            max-width: 100%;
            overflow-x: hidden;
            width: 100%;
            box-sizing: border-box;
        }

        .app-footer {
            color: #777;
            font-size: 14px;
        }

        /* Hamburger Menu Button */
        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #003b95;
            cursor: pointer;
            padding: 8px;
            margin-right: 10px;
        }

        /* Sidebar Overlay for Mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        .sidebar-overlay.active {
            display: block;
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .app-sidebar {
                transform: translateX(-100%);
            }

            .app-sidebar.active {
                transform: translateX(0);
            }

            .app-main {
                margin-left: 0 !important;
                width: 100% !important;
            }

            .sidebar-toggle {
                display: flex !important;
                align-items: center;
                justify-content: center;
            }

            .app-topbar {
                padding: 0 15px;
                height: 60px;
            }

            .app-topbar-brand {
                font-size: 18px;
            }

            .app-topbar-user {
                font-size: 12px;
            }

            .app-topbar-user span {
                display: none;
            }
        }

        /* Pastikan sidebar kembali normal saat layar besar */
        @media (min-width: 769px) {
            .app-sidebar {
                transform: translateX(0) !important;
            }

            .app-main {
                margin-left: 230px !important;
            }

            .sidebar-overlay {
                display: none !important;
            }

            .sidebar-toggle {
                display: none !important;
            }
        }

        @media (max-width: 576px) {
            .app-topbar {
                height: 50px;
            }

            .app-sidebar {
                width: 100%;
                max-width: 280px;
            }
        }
    </style>

</head>

<body>

<div class="app-shell">

    {{-- Sidebar Overlay for Mobile --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- SIDEBAR --}}
    <aside class="app-sidebar" id="sidebar">
        <div class="brand">
    <img src="{{ asset('images/Logo SI-PERMATA nbg.png') }}" alt="Logo SI-PERMATA" style="height: 60px; margin-right: 10px;">
    <img src="{{ asset('images/Logo Ogan Komering Ilir.png') }}" alt="Logo Ogan Komering Ilir" style="height: 60px;">
</div>

        <nav class="nav flex-column">

            <a class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}" 
               href="{{ route('dashboard') }}">
                🏠 Dashboard
            </a>

            {{-- MENU KHUSUS ADMIN --}}
            @if(auth()->user()->hasRole('admin'))
                <a class="nav-link {{ Request::is('letters*') ? 'active' : '' }}" 
                   href="{{ route('letters.index') }}">
                    📥 Surat Masuk
                </a>

                <a class="nav-link {{ Request::is('suratkeluar*') ? 'active' : '' }}" 
                   href="{{ route('suratkeluar.index') }}">
                    📤 Surat Keluar
                </a>
            @endif

            {{-- MENU KHUSUS PIMPINAN --}}
            @if(auth()->user()->hasRole('pimpinan'))
                <a class="nav-link {{ Request::is('admin/accounts*') ? 'active' : '' }}" 
                   href="{{ route('admin.accounts.index') }}">
                    ⚙️ Kelola Akun
                </a>
            @endif

            <a class="nav-link {{ Request::is('arsip*') ? 'active' : '' }}" 
               href="{{ route('arsip.index') }}">
                🗄 Arsip Digital
            </a>

            <a class="nav-link {{ Request::is('profile*') ? 'active' : '' }}" 
               href="{{ route('profile.index') }}">
                👤 Profil
            </a>

            <hr>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-danger w-100">🔓 Keluar</button>
            </form>

        </nav>
    </aside>

    {{-- MAIN CONTENT --}}
    <div class="app-main">

        {{-- TOPBAR --}}
        <header class="app-topbar">
            <button class="sidebar-toggle" id="sidebarToggle" type="button" aria-label="Buka/tutup panel samping">
                <i class="bi bi-list"></i>
            </button>
            
            <div class="app-topbar-brand">SI-PERMATA</div>
            
            <div class="app-topbar-user">
                <a href="{{ route('profile.index') }}" class="d-flex align-items-center text-decoration-none text-dark">
                    <i class="bi bi-person-circle"></i>
                    <span class="ms-2">Halo, {{ auth()->user()->name }}!</span>
                </a>
            </div>
        </header>

        {{-- PAGE CONTENT --}}
        <main class="app-content p-4">
            @yield('content')
        </main>

        {{-- FOOTER --}}
        <footer class="app-footer text-center py-3">
            © {{ date('Y') }} SI-PERMATA
        </footer>

    </div>

</div>

{{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Sidebar Toggle Script --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        function toggleSidebar() {
            sidebar.classList.toggle('active');
            sidebarOverlay.classList.toggle('active');
        }

        function handleResize() {
            const width = window.innerWidth;
            // Jika layar lebih besar dari 768px, pastikan sidebar kembali normal
            if (width > 768) {
                sidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
                // Force reflow untuk memastikan CSS diterapkan
                sidebar.offsetHeight;
            } else {
                // Jika layar kecil, pastikan sidebar tersembunyi kecuali active
                if (!sidebar.classList.contains('active')) {
                    sidebar.style.transform = 'translateX(-100%)';
                }
            }
        }

        // Event listener untuk resize window dengan debounce
        let resizeTimer;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                handleResize();
            }, 100);
        });

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', toggleSidebar);
        }

        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', toggleSidebar);
        }

        // Close sidebar when clicking on a link (mobile)
        const navLinks = document.querySelectorAll('.app-sidebar .nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    sidebar.classList.remove('active');
                    sidebarOverlay.classList.remove('active');
                }
            });
        });

        // Inisialisasi: cek ukuran layar saat pertama kali load
        handleResize();
    });
</script>

{{-- JS STACK --}}
@stack('scripts')

</body>
</html>
