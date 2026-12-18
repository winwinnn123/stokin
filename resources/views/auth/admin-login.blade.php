<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Portal Admin — StokIn</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/stokin-public.css') }}" rel="stylesheet">
</head>
<body class="sk-body auth-admin">
<div class="auth-shell">
    <main class="admin-card">
        <div class="admin-seal"><i class="bi bi-shield-lock-fill"></i></div>
        <h1>Portal Super Admin</h1>
        <p class="small mb-3" style="color:#94a3b8;">Khusus administrator platform StokIn.</p>

        <div class="admin-warn">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span>Area terbatas. Pemilik dan pegawai toko silakan masuk lewat portal pengelola UMKM.</span>
        </div>

        @if($errors->any())
            <div class="admin-alert" role="alert">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email administrator</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                    <input type="email" id="email" name="email" class="form-control" placeholder="admin@stokin.id" value="{{ old('email') }}" autocomplete="username" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Kata sandi</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-key"></i></span>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Kata sandi administrator" autocomplete="current-password" required>
                    <button type="button" class="pw-toggle" data-pw-toggle="password" aria-label="Tampilkan kata sandi" aria-pressed="false" title="Tampilkan kata sandi">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small" for="remember">Ingat sesi di perangkat ini</label>
            </div>

            <button type="submit" class="btn btn-admin w-100">
                <i class="bi bi-shield-check me-1"></i> Masuk sebagai admin
            </button>
        </form>

        <div class="mt-4 pt-3 text-center small" style="border-top:1px solid var(--sk-night-line);">
            <a href="{{ route('login') }}" class="auth-back"><i class="bi bi-arrow-left"></i> Portal pengelola UMKM</a>
            <span class="mx-2" style="color:#475569;">|</span>
            <a href="{{ route('home') }}" class="auth-back">Beranda</a>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/password-toggle.js') }}"></script>
</body>
</html>
