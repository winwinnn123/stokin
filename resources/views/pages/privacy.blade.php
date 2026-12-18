@extends('layouts.public')

@section('title', 'Kebijakan Privasi — StokIn')
@section('description', 'Cara StokIn mengumpulkan, menggunakan, dan melindungi data akun dan data toko Anda.')

@section('content')
<div class="container">
    <article class="sk-legal">
        <h1>Kebijakan privasi</h1>
        <p class="meta">Diperbarui {{ now()->translatedFormat('j F Y') }}</p>

        <p>Halaman ini menjelaskan data apa yang dikumpulkan StokIn, untuk apa data itu dipakai, dan bagaimana kami menjaganya.</p>

        <h2>Data yang kami kumpulkan</h2>
        <ul>
            <li><strong>Data akun:</strong> nama, alamat email, dan kata sandi. Kata sandi disimpan dalam bentuk hash, bukan teks asli.</li>
            <li><strong>Data toko:</strong> nama toko, nomor telepon, dan alamat yang Anda isi saat mendaftar atau di profil toko.</li>
            <li><strong>Data operasional:</strong> produk, kategori, transaksi stok masuk dan keluar, serta nama petugas yang mencatatnya.</li>
        </ul>

        <h2>Cara data dipakai</h2>
        <p>Data dipakai untuk menjalankan fitur StokIn: autentikasi, pencatatan stok, notifikasi stok menipis, laporan, dan pengelolaan pegawai. Kami tidak menjual data Anda kepada pihak lain.</p>

        <h2>Pemisahan data antar toko</h2>
        <p>Data setiap toko terikat pada toko tersebut. Pengguna toko lain tidak dapat melihat atau mengubahnya. Administrator platform dapat melihat data toko untuk keperluan pengawasan dan dukungan.</p>

        <h2>Keamanan</h2>
        <p>Akses dibatasi berdasarkan peran (pemilik, pegawai, administrator). Sesi login memakai cookie sesi, dan Anda dapat keluar kapan saja. Jagalah kerahasiaan kata sandi dan jangan membagikannya.</p>

        <h2>Hak Anda</h2>
        <p>Anda dapat memperbarui profil toko dari menu pengaturan, dan meminta penghapusan akun atau toko dengan menghubungi kami.</p>

        <h2>Kontak</h2>
        <p>Pertanyaan tentang privasi dapat dikirim ke <a href="mailto:halo@stokin.id">halo@stokin.id</a>.</p>
    </article>
</div>
@endsection
