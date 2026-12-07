<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Sistem Pelaporan RSUD')</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>

<body>

<div class="layout">

    <!-- MOBILE HEADER -->
    <header class="mobile-header">

        <button type="button" class="menu-toggle" id="menuToggle">
            ☰
        </button>

        <div class="mobile-title">
            <img class="mobile-brand-logo" src="{{ asset('images/logo_rsud.png') }}" alt="">
            <span><strong>SIMPEL</strong><small>Sistem Pelaporan RSUD</small></span>
        </div>

    </header>


    <!-- OVERLAY MOBILE -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>


    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <div class="logo">
            <img class="sidebar-brand-logo" src="{{ asset('images/logo_rsud.png') }}" alt="Logo RSUD Pasaman Barat">
            <h2>SIMPEL</h2>
            <p>Sistem Pelaporan RSUD</p>
        </div>


        <ul class="menu">

            <!-- DASHBOARD -->
            <li>
                <a href="{{ route('user.dashboard') }}"
                   class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
            </li>

            @if (auth()->user()?->ruangan_id)
                <li>
                    <a href="{{ route('user.handling.index') }}" class="{{ request()->routeIs('user.handling.*') ? 'active' : '' }}">Penanganan Laporan</a>
                </li>
            @endif

            <li>
                <a href="{{ route('user.handling.history') }}" class="{{ request()->routeIs('user.handling.history') ? 'active' : '' }}">Riwayat Penanganan</a>
            </li>

            <li>
                <a href="{{ route('user.inventory.index') }}" class="{{ request()->routeIs('user.inventory.*') ? 'active' : '' }}">Daftar Barang</a>
            </li>


            <!-- BUAT LAPORAN -->
            <li>
                <a href="{{ route('user.reports.create') }}"
                   class="{{ request()->routeIs('user.reports.create') ? 'active' : '' }}">
                    Buat Laporan
                </a>
            </li>


            <!-- LAPORAN SAYA -->
            <li>
                <a href="{{ route('user.reports.index', [], false) }}"
                    class="{{ request()->routeIs('user.reports.*') ? 'active' : '' }}"
                >
                    Riwayat Laporan
                </a>
            </li>


            <!-- PROFIL -->
            <li>
                <a href="{{ route('user.profile') }}"
                   class="{{ request()->routeIs('user.profile*') ? 'active' : '' }}">
                    Profil
                </a>
            </li>

        </ul>


        <!-- LOGOUT -->
        <form action="{{ route('logout') }}"
              method="POST"
              class="logout-form">

            @csrf

            <button type="submit" class="logout-button">
                Logout
            </button>

        </form>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="content">

        @unless (request()->routeIs('user.dashboard'))
            <a href="{{ route('user.dashboard') }}" class="page-back-button" onclick="if (document.referrer && document.referrer.split('/').slice(0, 3).join('/') === window.location.origin) { window.history.back(); return false; }">
                <span aria-hidden="true">←</span> Kembali
            </a>
        @endunless

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        @yield('content')

    </main>

</div>


<!-- MOBILE SIDEBAR SCRIPT -->
@stack('scripts')
<script>
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    menuToggle.addEventListener('click', function () {
        sidebar.classList.toggle('show');
        sidebarOverlay.classList.toggle('show');
    });

    sidebarOverlay.addEventListener('click', function () {
        sidebar.classList.remove('show');
        sidebarOverlay.classList.remove('show');
    });
</script>

</body>
</html>
