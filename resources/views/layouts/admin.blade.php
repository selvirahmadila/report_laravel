<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - SIMPEL')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="layout admin-layout role-layout">
    <aside class="sidebar">
        <div class="logo">
            <img class="sidebar-brand-logo" src="{{ asset('images/logo_rsud.png') }}" alt="Logo RSUD Pasaman Barat">
            <h2>SIMPEL</h2>
            <p>Administrator RSUD</p>
        </div>
        <ul class="menu">
            <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a></li>
            <li><a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">Laporan</a></li>
            <li><a href="{{ route('admin.inventory.index') }}" class="{{ request()->routeIs('admin.inventory.index', 'admin.inventory.create', 'admin.inventory.edit', 'admin.inventory.show', 'admin.inventory.update', 'admin.inventory.store') ? 'active' : '' }}">Data Barang</a></li>
            <li><a href="{{ route('admin.inventory.categories') }}" class="{{ request()->routeIs('admin.inventory.categories*') ? 'active' : '' }}">Kategori Barang</a></li>
            <li><a href="{{ route('admin.inventory.maintenance') }}" class="{{ request()->routeIs('admin.inventory.maintenance*') ? 'active' : '' }}">Riwayat Perbaikan</a></li>
            <li><a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Kelola Akun</a></li>
            <li><a href="{{ route('admin.users.create') }}" class="{{ request()->routeIs('admin.users.create') ? 'active' : '' }}">Pendaftaran Akun</a></li>
            <li><a href="{{ route('admin.pegawai.index') }}" class="{{ request()->routeIs('admin.pegawai.*') ? 'active' : '' }}">Data Pegawai</a></li>
            <li><a href="{{ route('admin.profile') }}" class="{{ request()->routeIs('admin.profile*') ? 'active' : '' }}">Profil</a></li>
        </ul>
        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout-button">Logout</button>
        </form>
    </aside>
    <header class="mobile-header">
        <button type="button" class="menu-toggle" id="adminMenuToggle" aria-label="Buka menu">☰</button>
        <div class="mobile-title"><img class="mobile-brand-logo" src="{{ asset('images/logo_rsud.png') }}" alt=""><span><strong>SIMPEL</strong><small>Administrator RSUD</small></span></div>
    </header>
    <div class="sidebar-overlay" id="adminSidebarOverlay"></div>
    <main class="content">
        @unless (request()->routeIs('admin.dashboard'))
            <a href="{{ route('admin.dashboard') }}" class="page-back-button" onclick="if (document.referrer && document.referrer.split('/').slice(0, 3).join('/') === window.location.origin) { window.history.back(); return false; }">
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
<script>
    const adminMenuToggle = document.getElementById('adminMenuToggle');
    const adminSidebar = document.querySelector('.admin-layout .sidebar');
    const adminSidebarOverlay = document.getElementById('adminSidebarOverlay');

    adminMenuToggle.addEventListener('click', function () {
        adminSidebar.classList.toggle('show');
        adminSidebarOverlay.classList.toggle('show');
    });

    adminSidebarOverlay.addEventListener('click', function () {
        adminSidebar.classList.remove('show');
        adminSidebarOverlay.classList.remove('show');
    });
</script>
</body>
</html>
