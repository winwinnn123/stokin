<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'StokIn — Manajemen Stok untuk UMKM')</title>
    <meta name="description" content="@yield('description', 'StokIn membantu UMKM mencatat stok masuk dan keluar, memantau stok menipis, dan menyusun laporan persediaan tanpa buku catatan manual.')">
    <meta name="theme-color" content="#047857">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/stokin-public.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="sk-body">

<nav class="navbar navbar-expand-lg sk-nav">
    <div class="container">
        <a class="sk-logo" href="{{ route('home') }}" aria-label="StokIn — beranda">
            <span class="sk-logo-mark"><i class="bi bi-box-seam-fill"></i></span> StokIn
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#skNav" aria-controls="skNav" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="skNav">
            <ul class="navbar-nav mx-lg-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#fitur">Fitur</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#cara-kerja">Cara kerja</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#peran">Peran &amp; akses</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#faq">Tanya jawab</a></li>
            </ul>
            <div class="d-flex gap-2 pb-2 pb-lg-0">
                <a href="{{ route('login') }}" class="sk-btn sk-btn-ghost">Masuk</a>
                <a href="{{ route('register') }}" class="sk-btn sk-btn-solid">Daftarkan toko</a>
            </div>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="sk-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <a class="sk-logo" href="{{ route('home') }}"><span class="sk-logo-mark"><i class="bi bi-box-seam-fill"></i></span> StokIn</a>
                <p class="mt-3 mb-2" style="max-width: 38ch;">Platform manajemen stok dan inventaris untuk warung, toko, dan usaha kecil di Indonesia.</p>
                <a href="mailto:halo@stokin.id"><i class="bi bi-envelope me-1"></i> halo@stokin.id</a>
            </div>
            <div class="col-6 col-lg-2 offset-lg-1">
                <h4>Produk</h4>
                <ul>
                    <li><a href="{{ route('home') }}#fitur">Fitur</a></li>
                    <li><a href="{{ route('home') }}#cara-kerja">Cara kerja</a></li>
                    <li><a href="{{ route('home') }}#peran">Peran &amp; akses</a></li>
                    <li><a href="{{ route('home') }}#faq">Tanya jawab</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h4>Akun</h4>
                <ul>
                    <li><a href="{{ route('login') }}">Masuk pengelola UMKM</a></li>
                    <li><a href="{{ route('register') }}">Daftarkan toko</a></li>
                    <li><a href="{{ route('admin.login') }}">Portal admin</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h4>Legal</h4>
                <ul>
                    <li><a href="{{ route('pages.privacy') }}">Kebijakan privasi</a></li>
                    <li><a href="{{ route('pages.terms') }}">Syarat &amp; ketentuan</a></li>
                </ul>
            </div>
        </div>
        <div class="sk-footer-bottom">
            <span>&copy; {{ date('Y') }} StokIn. Seluruh hak dilindungi.</span>
            <span>Dibuat untuk UMKM Indonesia.</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
