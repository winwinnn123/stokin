<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — StokIn</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/stokin-public.css') }}" rel="stylesheet">
    <link href="{{ asset('css/stokin-app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="sk-app">
@php
    $isSuper = auth()->user()->isSuperAdmin();
    $isOwner = !$isSuper && isset($currentUserRole) && $currentUserRole === 'owner';
    $isStaff = !$isSuper && isset($currentUserRole) && $currentUserRole === 'staff';
    $roleLabel = $isSuper ? 'Super Admin' : ($isOwner ? 'Pemilik Toko' : 'Pegawai Toko');
@endphp

    <aside id="sidebar">
        <a class="sb-brand" href="{{ $isSuper ? route('superadmin.dashboard') : route('dashboard') }}">
            <span class="sb-mark"><i class="bi bi-box-seam-fill"></i></span> StokIn
        </a>

        @if($isSuper)
            <div class="sb-context">
                <small>Masuk sebagai</small>
                <strong>Super Admin</strong>
                <span>Administrator Platform</span>
            </div>
        @elseif(isset($currentStore))
            <div class="sb-context">
                <small>Toko aktif</small>
                <strong>{{ $currentStore->name }}</strong>
                <span>{{ $currentStore->code }} · {{ $roleLabel }}</span>
            </div>
        @endif

        <nav class="sb-menu">
            @if($isSuper)
                <div class="sb-title">Platform StokIn</div>
                <a href="{{ route('superadmin.dashboard') }}" class="sb-link {{ request()->routeIs('superadmin.dashboard', 'superadmin.stores.*') ? 'active' : '' }}">
                    <i class="bi bi-shop"></i> Dashboard & Daftar Toko
                </a>
            @else
                <div class="sb-title">Utama</div>
                <a href="{{ route('dashboard') }}" class="sb-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
                <a href="{{ route('products.index') }}" class="sb-link {{ request()->routeIs('products.*') ? 'active' : '' }}"><i class="bi bi-boxes"></i> Produk</a>
                @if($isOwner)
                <a href="{{ route('categories.index') }}" class="sb-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"><i class="bi bi-tag"></i> Kategori</a>
                @endif

                <div class="sb-title">Transaksi</div>
                <a href="{{ route('transactions.stock_in') }}" class="sb-link {{ request()->routeIs('transactions.stock_in') ? 'active' : '' }}"><i class="bi bi-box-arrow-in-down"></i> Stok Masuk</a>
                <a href="{{ route('transactions.stock_out') }}" class="sb-link {{ request()->routeIs('transactions.stock_out') ? 'active' : '' }}"><i class="bi bi-box-arrow-up"></i> Stok Keluar</a>
                <a href="{{ route('transactions.history') }}" class="sb-link {{ request()->routeIs('transactions.history', 'transactions.show') ? 'active' : '' }}"><i class="bi bi-clock-history"></i> Riwayat</a>

                <div class="sb-title">Pemantauan</div>
                <a href="{{ route('notifications.index') }}" class="sb-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}"><i class="bi bi-bell"></i> Notifikasi Stok</a>
                @if($isOwner)
                <a href="{{ route('reports.index') }}" class="sb-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"><i class="bi bi-file-earmark-text"></i> Laporan</a>
                @endif

                @if($isOwner)
                <div class="sb-title">Pengaturan Toko</div>
                <a href="{{ route('staff.index') }}" class="sb-link {{ request()->routeIs('staff.*') ? 'active' : '' }}"><i class="bi bi-people"></i> Pegawai</a>
                <a href="{{ route('settings.store') }}" class="sb-link {{ request()->routeIs('settings.store') ? 'active' : '' }}"><i class="bi bi-gear"></i> Profil Toko</a>
                @endif
            @endif
        </nav>

        <div class="sb-foot">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sk-btn sk-btn-outline-light"><i class="bi bi-box-arrow-right"></i> Keluar</button>
            </form>
        </div>
    </aside>

    <div id="content-wrapper">
        <header id="topbar">
            <button class="btn btn-light d-lg-none" id="sidebarToggle" type="button" aria-label="Buka menu"><i class="bi bi-list fs-5"></i></button>
            <div class="d-none d-lg-flex align-items-center gap-2">
                <span class="sk-chip {{ $isSuper ? 'habis' : ($isOwner ? 'aman' : 'menipis') }}">
                    {{ $roleLabel }}
                </span>
            </div>
            <div class="tb-user">
                <div class="text-end d-none d-sm-block">
                    <div class="name">{{ auth()->user()->name }}</div>
                    <div class="role">{{ $roleLabel }}</div>
                </div>
                <div class="tb-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Keluar dari akun">
                        <i class="bi bi-box-arrow-right"></i> <span class="d-none d-md-inline">Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        <main class="main-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <div class="fw-bold mb-1">Data belum bisa disimpan:</div>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', function () {
            document.getElementById('sidebar').classList.toggle('show');
        });
    </script>
    @stack('scripts')
</body>
</html>
