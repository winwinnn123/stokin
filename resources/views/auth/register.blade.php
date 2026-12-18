<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Toko Baru — StokIn SaaS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/stokin-public.css') }}" rel="stylesheet">
</head>
<body class="sk-body auth-umkm">
<main class="auth-main" style="min-height:100vh;">
<div class="auth-card wide">
    <a href="{{ route('home') }}" class="auth-back d-inline-block mb-3"><i class="bi bi-arrow-left"></i> Kembali ke beranda</a>
    <span class="auth-badge"><i class="bi bi-shop"></i> Pendaftaran pemilik toko</span>
    <h1>Daftarkan akun &amp; toko baru</h1>
    <p class="text-muted small mb-4">Akun pemilik, toko, dan kategori awal dibuat sekaligus.</p>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show small" role="alert">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <h6 class="fw-bold border-bottom pb-2 mb-3" style="color: var(--sk-em-d);"><i class="bi bi-person-badge me-1"></i> Data Pemilik Toko</h6>
        
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-secondary">Nama Lengkap Pemilik <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" placeholder="Contoh: Budi Santoso" value="{{ old('name') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-secondary">Alamat Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" placeholder="budi@example.com" value="{{ old('email') }}" required>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-secondary">Kata Sandi <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="password" id="password" name="password" class="form-control" placeholder="Min. 8 karakter" autocomplete="new-password" required>
                    <button type="button" class="pw-toggle" data-pw-toggle="password" aria-label="Tampilkan kata sandi" aria-pressed="false" title="Tampilkan kata sandi"><i class="bi bi-eye"></i></button>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-secondary">Ulangi Kata Sandi <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Konfirmasi sandi" autocomplete="new-password" required>
                    <button type="button" class="pw-toggle" data-pw-toggle="password_confirmation" aria-label="Tampilkan kata sandi" aria-pressed="false" title="Tampilkan kata sandi"><i class="bi bi-eye"></i></button>
                </div>
            </div>
        </div>

        <h6 class="fw-bold border-bottom pb-2 mb-3" style="color: var(--sk-em-d);"><i class="bi bi-shop-window me-1"></i> Informasi Toko / Usaha UMKM</h6>

        <div class="row g-3 mb-3">
            <div class="col-md-7">
                <label class="form-label small fw-semibold text-secondary">Nama Toko UMKM <span class="text-danger">*</span></label>
                <input type="text" name="store_name" class="form-control" placeholder="Contoh: Toko Berkah Jaya" value="{{ old('store_name') }}" required>
            </div>
            <div class="col-md-5">
                <label class="form-label small fw-semibold text-secondary">Nomor Telepon / WhatsApp</label>
                <input type="text" name="store_phone" class="form-control" placeholder="081234567890" value="{{ old('store_phone') }}">
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label small fw-semibold text-secondary">Alamat Toko</label>
            <textarea name="store_address" class="form-control" rows="2" placeholder="Alamat lengkap toko / gudang UMKM">{{ old('store_address') }}</textarea>
        </div>

        <button type="submit" class="sk-btn sk-btn-solid w-100">
            <i class="bi bi-check2-circle"></i> Selesaikan pendaftaran
        </button>
    </form>

    <div class="auth-switch">
        Sudah memiliki akun? <a href="{{ route('login') }}" class="fw-bold">Masuk di sini</a>
    </div>
</div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/password-toggle.js') }}"></script>
</body>
</html>

