@extends('layouts.public')

@section('title', 'Syarat & Ketentuan — StokIn')
@section('description', 'Ketentuan penggunaan layanan manajemen stok StokIn untuk UMKM.')

@section('content')
<div class="container">
    <article class="sk-legal">
        <h1>Syarat dan ketentuan</h1>
        <p class="meta">Diperbarui {{ now()->translatedFormat('j F Y') }}</p>

        <p>Dengan mendaftar atau memakai StokIn, Anda menyetujui ketentuan berikut.</p>

        <h2>Akun dan toko</h2>
        <p>Pendaftaran membuat satu akun pemilik dan satu toko. Anda bertanggung jawab atas keakuratan data yang diisi dan atas semua aktivitas di akun Anda, termasuk akun pegawai yang Anda tambahkan.</p>

        <h2>Peran pengguna</h2>
        <p>Pemilik mengelola produk, kategori, pegawai, dan profil toko. Pegawai mencatat transaksi stok dan melihat laporan. Administrator platform mengawasi seluruh toko dan dapat menonaktifkan toko yang melanggar ketentuan.</p>

        <h2>Penggunaan yang wajar</h2>
        <ul>
            <li>Jangan mencoba mengakses data toko lain atau area administrator.</li>
            <li>Jangan memasukkan data yang melanggar hukum.</li>
            <li>Jangan mengganggu kinerja layanan.</li>
        </ul>

        <h2>Data dan pencatatan stok</h2>
        <p>Jumlah stok berubah hanya melalui transaksi stok masuk atau keluar. Riwayat transaksi dipakai sebagai jejak audit dan tidak dimaksudkan untuk diubah setelah dicatat.</p>

        <h2>Penonaktifan</h2>
        <p>Toko atau akun yang dinonaktifkan tidak dapat masuk ke sistem sampai diaktifkan kembali oleh pihak yang berwenang.</p>

        <h2>Perubahan ketentuan</h2>
        <p>Kami dapat memperbarui ketentuan ini. Tanggal pembaruan tercantum di bagian atas halaman.</p>

        <p>Pertanyaan? Hubungi <a href="mailto:halo@stokin.id">halo@stokin.id</a>.</p>
    </article>
</div>
@endsection
