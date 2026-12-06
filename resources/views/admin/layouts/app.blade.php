<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | Admin PUNDI Group</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body class="admin-body">

<div class="d-lg-flex">
    {{-- Sidebar: tampil tetap di layar besar, menjadi offcanvas di layar kecil --}}
    <aside class="admin-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="adminSidebar">
        <div class="offcanvas-header d-lg-none">
            <span class="navbar-brand fw-bold text-white">PUNDI<span>Group</span></span>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                    data-bs-target="#adminSidebar" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column p-3 h-100">
            <a href="{{ route('admin.dashboard') }}" class="navbar-brand fw-bold text-white fs-4 px-2 mb-1 d-none d-lg-block">
                PUNDI<span>Group</span>
            </a>
            <small class="text-white-50 px-2 mb-3 d-none d-lg-block">Panel Administrator</small>

            <nav class="nav flex-column gap-1">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>

                <div class="sidebar-heading">Kelola Konten</div>
                <a class="nav-link {{ request()->routeIs('admin.profiles.*') ? 'active' : '' }}" href="{{ route('admin.profiles.index') }}">
                    <i class="bi bi-building"></i> Profil Perusahaan
                </a>
                <a class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}" href="{{ route('admin.services.index') }}">
                    <i class="bi bi-briefcase"></i> Layanan
                </a>
                <a class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}" href="{{ route('admin.articles.index') }}">
                    <i class="bi bi-newspaper"></i> Berita
                </a>
                <a class="nav-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}" href="{{ route('admin.galleries.index') }}">
                    <i class="bi bi-images"></i> Galeri
                </a>

                <div class="sidebar-heading">Laporan</div>
                <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
                    <i class="bi bi-file-earmark-pdf"></i> Report PDF
                </a>

                <div class="sidebar-heading">Lainnya</div>
                <a class="nav-link" href="{{ route('home') }}" target="_blank">
                    <i class="bi bi-box-arrow-up-right"></i> Lihat Website
                </a>
            </nav>

            <form action="{{ route('admin.logout') }}" method="POST" class="mt-auto pt-4" data-confirm="Keluar dari halaman admin?">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="admin-main flex-grow-1">
        {{-- Topbar --}}
        <header class="bg-white border-bottom px-3 px-lg-4 py-3 d-flex align-items-center gap-3 sticky-top">
            <button class="btn btn-outline-primary d-lg-none" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Buka menu">
                <i class="bi bi-list"></i>
            </button>
            <h1 class="h5 fw-bold mb-0 flex-grow-1">@yield('title', 'Dashboard')</h1>
            <div class="text-end small">
                <div class="fw-semibold"><i class="bi bi-person-circle"></i> {{ $currentAdmin->name ?? 'Admin' }}</div>
                <div class="text-muted">{{ $currentAdmin->email ?? '' }}</div>
            </div>
        </header>

        <main class="p-3 p-lg-4">
            @include('admin.partials.flash')
            @yield('content')
        </main>
    </div>
</div>

</body>
</html>
