<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Pengelola UMKM — StokIn</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/stokin-public.css') }}" rel="stylesheet">
</head>
<body class="sk-body auth-umkm">
<div class="auth-shell">

    {{-- Panel samping (hanya desktop) --}}
    <aside class="auth-aside">
        <a class="sk-logo" href="{{ route('home') }}"><span class="sk-logo-mark"><i class="bi bi-box-seam-fill"></i></span> StokIn</a>
        <div>
            <h2>Stok toko Anda, rapi hari ini.</h2>
            <ul>
                <li><i class="bi bi-check-circle-fill"></i> Catat barang masuk dan keluar dalam beberapa ketukan.</li>
                <li><i class="bi bi-check-circle-fill"></i> Dapat peringatan saat stok menipis atau habis.</li>
                <li><i class="bi bi-check-circle-fill"></i> Data toko Anda terpisah dari toko lain.</li>
            </ul>
        </div>
        <small>&copy; {{ date('Y') }} StokIn</small>
    </aside>

    <main class="auth-main">
        <div class="auth-card">
            <a href="{{ route('home') }}" class="auth-back d-inline-block mb-3"><i class="bi bi-arrow-left"></i> Kembali ke beranda</a>

            <span class="auth-badge"><i class="bi bi-shop"></i> Pemilik &amp; pegawai toko</span>
            <h1>Masuk ke toko Anda</h1>
            <p class="text-muted small mb-4">Gunakan email dan kata sandi akun pengelola UMKM.</p>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show small" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Alamat email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" id="email" name="email" class="form-control" placeholder="nama@toko.com" value="{{ old('email') }}" autocomplete="username" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Kata sandi</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                        <button type="button" class="pw-toggle" data-pw-toggle="password" aria-label="Tampilkan kata sandi" aria-pressed="false" title="Tampilkan kata sandi">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small text-muted" for="remember">Ingat sesi saya</label>
                </div>

                <button type="submit" class="sk-btn sk-btn-solid w-100">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk ke toko
                </button>
            </form>

            <div class="auth-switch">
                <div class="mb-2">Belum punya akun toko? <a href="{{ route('register') }}" class="fw-bold">Daftarkan toko baru</a></div>
                <div>Administrator platform? <a href="{{ route('admin.login') }}" class="fw-bold">Buka portal admin</a></div>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/password-toggle.js') }}"></script>
</body>
</html>
