<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('code') — @yield('title') · StokIn</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/stokin-public.css') }}" rel="stylesheet">
</head>
<body class="sk-body">
<div class="err-wrap">
    <div class="err-card">
        <a class="sk-logo mb-4" href="{{ url('/') }}"><span class="sk-logo-mark"><i class="bi bi-box-seam-fill"></i></span> StokIn</a>
        <div class="err-code">@yield('code')</div>
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>
        <div class="d-flex flex-wrap gap-2 justify-content-center mt-4">
            <a href="{{ url('/') }}" class="sk-btn sk-btn-solid"><i class="bi bi-house"></i> Ke beranda</a>
            <a href="javascript:history.back()" class="sk-btn sk-btn-ghost">Kembali</a>
        </div>
    </div>
</div>
</body>
</html>
