@extends('layouts.public')

@section('title', 'StokIn — Catat stok toko tanpa buku catatan')

@section('content')

{{-- ===== HERO ===== --}}
<section class="sk-hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h1>Isi rak dan catatan stok selalu sama.</h1>
                <p class="lead mt-3 mb-4">StokIn mencatat setiap barang masuk dan keluar, memberi tanda saat stok menipis, dan menyusun laporan persediaan untuk toko Anda.</p>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <a href="{{ route('register') }}" class="sk-btn sk-btn-solid sk-btn-lg"><i class="bi bi-shop"></i> Daftarkan toko</a>
                    <a href="{{ route('login') }}" class="sk-btn sk-btn-ghost sk-btn-lg">Masuk ke toko</a>
                </div>
                <p class="sk-hero-note mb-0">Pendaftaran membuat akun pemilik dan toko sekaligus. Kategori awal sudah disiapkan.</p>
            </div>

            <div class="col-lg-6">
                {{-- Demo interaktif --}}
                <div class="sk-ledger" id="stock-demo" aria-label="Contoh buku stok interaktif">
                    <div class="sk-ledger-head">
                        <strong><i class="bi bi-journal-text me-2"></i>Buku stok · Toko Berkah Sembako</strong>
                        <small>Contoh</small>
                    </div>
                    <div class="sk-ledger-tools">
                        <span>Jumlah per klik</span>
                        <div class="sk-seg" role="group" aria-label="Jumlah per klik">
                            <button type="button" data-step="1" aria-pressed="true">1</button>
                            <button type="button" data-step="5" aria-pressed="false">5</button>
                            <button type="button" data-step="10" aria-pressed="false">10</button>
                        </div>
                        <button type="button" class="sk-reset" data-reset>Atur ulang</button>
                    </div>
                    <ul class="sk-rows" data-rows></ul>
                    <div class="sk-ledger-foot">
                        <div class="sk-value"><span>Nilai persediaan (harga beli)</span><strong data-value>Rp 0</strong></div>
                        <div class="sk-status-msg" data-msg role="status" aria-live="polite"></div>
                        <ul class="sk-log" data-log aria-label="Riwayat transaksi contoh"></ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== FAKTA SINGKAT ===== --}}
<section class="sk-facts" aria-label="Ringkasan">
    <div class="container">
        <div class="row">
            <div class="col-6 col-lg-3"><div class="sk-fact"><i class="bi bi-shield-check"></i><div><strong>Stok tidak bisa minus</strong><span>Barang keluar melebihi stok langsung ditolak.</span></div></div></div>
            <div class="col-6 col-lg-3"><div class="sk-fact"><i class="bi bi-clock-history"></i><div><strong>Setiap mutasi terekam</strong><span>Waktu, petugas, stok sebelum dan sesudah.</span></div></div></div>
            <div class="col-6 col-lg-3"><div class="sk-fact"><i class="bi bi-bell"></i><div><strong>Peringatan otomatis</strong><span>Aman, menipis, atau habis dihitung sendiri.</span></div></div></div>
            <div class="col-6 col-lg-3"><div class="sk-fact"><i class="bi bi-file-earmark-spreadsheet"></i><div><strong>Laporan ke Excel</strong><span>Unduh rekap dalam format CSV.</span></div></div></div>
        </div>
    </div>
</section>

{{-- ===== FITUR ===== --}}
<section class="sk-section" id="fitur">
    <div class="container">
        <div class="mb-5">
            <h2 class="sk-h2">Semua yang dibutuhkan untuk menjaga stok tetap benar</h2>
            <p class="sk-sub mt-3 mb-0">Dari katalog produk sampai laporan, dibuat untuk dipakai pemilik dan pegawai di sela melayani pelanggan.</p>
        </div>

        <div class="row g-3">
            <div class="col-lg-7">
                <div class="sk-tile dark">
                    <div class="sk-ico"><i class="bi bi-arrow-up-right-circle"></i></div>
                    <h3>Stok keluar yang divalidasi</h3>
                    <p>Pegawai mencatat barang keluar saat menjual atau ada yang rusak. Jika jumlahnya melebihi stok, sistem menolak dan stok tidak berubah.</p>
                    <div class="sk-code" aria-hidden="true">
                        Beras premium 5 kg · stok tersedia 24<br>
                        <span class="ok">keluar 6  → diterima, stok 18</span><br>
                        <span class="bad">keluar 30 → ditolak, melebihi stok</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="sk-tile mint">
                    <div class="sk-ico"><i class="bi bi-bell-fill"></i></div>
                    <h3>Status stok otomatis</h3>
                    <p>Bandingkan stok dengan batas minimum tiap produk. Halaman notifikasi menampilkan barang yang perlu dibeli lagi.</p>
                    <div class="sk-chips">
                        <span class="sk-chip aman">Aman: di atas minimum</span>
                        <span class="sk-chip menipis">Menipis: sama atau di bawah minimum</span>
                        <span class="sk-chip habis">Habis: stok nol</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="sk-tile">
                    <div class="sk-ico"><i class="bi bi-boxes"></i></div>
                    <h3>Katalog produk &amp; kategori</h3>
                    <p>Simpan SKU, satuan, harga beli, dan batas minimum. Kategori awal Umum, Bahan Baku, dan Barang Jadi langsung tersedia.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="sk-tile">
                    <div class="sk-ico"><i class="bi bi-clock-history"></i></div>
                    <h3>Riwayat yang bisa diaudit</h3>
                    <p>Tiap transaksi punya nomor bukti, supplier atau penerima, dan stok sebelum serta sesudah. Selisih mudah dilacak.</p>
                </div>
            </div>
            <div class="col-md-12 col-lg-4">
                <div class="sk-tile">
                    <div class="sk-ico"><i class="bi bi-graph-up-arrow"></i></div>
                    <h3>Dashboard &amp; grafik 7 hari</h3>
                    <p>Lihat ringkasan stok dan pergerakan barang masuk dan keluar seminggu terakhir dalam satu layar.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="sk-tile">
                    <div class="sk-ico"><i class="bi bi-file-earmark-bar-graph"></i></div>
                    <h3>Laporan persediaan &amp; ekspor CSV</h3>
                    <p>Filter menurut periode dan kategori, lihat nilai persediaan, lalu unduh untuk dibuka di Excel atau Google Sheets.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="sk-tile">
                    <div class="sk-ico"><i class="bi bi-people"></i></div>
                    <h3>Pegawai dengan akses terbatas</h3>
                    <p>Pemilik menambah pegawai dan bisa menonaktifkan akunnya kapan saja. Pegawai hanya mencatat stok, tanpa akses ke pengaturan toko.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== CARA KERJA ===== --}}
<section class="sk-section alt" id="cara-kerja">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <h2 class="sk-h2">Mulai dalam tiga langkah</h2>
                <p class="sk-sub mt-3">Tidak perlu memasang aplikasi. Buka lewat browser di ponsel atau komputer kasir.</p>
                <a href="{{ route('register') }}" class="sk-btn sk-btn-solid mt-2">Daftarkan toko</a>
            </div>
            <div class="col-lg-7">
                <ol class="sk-steps">
                    <li class="sk-step">
                        <h3>Daftarkan toko</h3>
                        <p>Isi data pemilik dan toko. Akun pemilik, toko, dan tiga kategori awal dibuat sekaligus.</p>
                    </li>
                    <li class="sk-step">
                        <h3>Masukkan produk</h3>
                        <p>Tambahkan barang dengan SKU, satuan, harga beli, dan batas minimum. Jumlah stok awal dicatat lewat transaksi stok masuk.</p>
                    </li>
                    <li class="sk-step">
                        <h3>Catat setiap hari</h3>
                        <p>Catat barang masuk dari supplier dan barang keluar saat terjual. Dashboard dan laporan ikut diperbarui.</p>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</section>

{{-- ===== PERAN & AKSES ===== --}}
<section class="sk-section" id="peran">
    <div class="container">
        <div class="mb-5">
            <h2 class="sk-h2">Dua pintu masuk, hak akses berbeda</h2>
            <p class="sk-sub mt-3 mb-0">Pengelola toko dan administrator platform memakai formulir login yang terpisah, sehingga akun admin tidak bercampur dengan akun toko.</p>
        </div>

        <div class="row g-3 mb-5">
            <div class="col-lg-6">
                <div class="sk-portal">
                    <div class="sk-ico mb-3"><i class="bi bi-shop-window"></i></div>
                    <h3>Pengelola UMKM</h3>
                    <p class="text-secondary">Untuk pemilik dan pegawai toko. Masuk untuk mencatat stok, mengelola produk, dan melihat laporan toko sendiri.</p>
                    <p class="mb-4"><span class="path">/login</span></p>
                    <div class="d-flex flex-wrap gap-2 mt-auto">
                        <a href="{{ route('login') }}" class="sk-btn sk-btn-solid">Masuk pengelola UMKM</a>
                        <a href="{{ route('register') }}" class="sk-btn sk-btn-ghost">Daftarkan toko</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="sk-portal admin">
                    <div class="sk-ico mb-3" style="background: rgba(244,63,94,.18); color:#fda4af;"><i class="bi bi-shield-lock-fill"></i></div>
                    <h3>Super Admin StokIn</h3>
                    <p>Untuk tim pengelola platform. Memantau seluruh toko, melihat metrik gabungan, dan menonaktifkan toko bila perlu. Tidak tersedia pendaftaran publik.</p>
                    <p class="mb-4"><span class="path">/admin/login</span></p>
                    <div class="mt-auto">
                        <a href="{{ route('admin.login') }}" class="sk-btn sk-btn-outline-light">Buka portal admin</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="sk-matrix">
                <thead>
                    <tr><th scope="col">Kemampuan</th><th scope="col">Pegawai</th><th scope="col">Pemilik</th><th scope="col">Super Admin</th></tr>
                </thead>
                <tbody>
                    @php
                        $matrix = [
                            ['Lihat produk, notifikasi, dan laporan toko', 1, 1, 1],
                            ['Catat stok masuk dan stok keluar', 1, 1, 1],
                            ['Tambah, ubah, dan hapus produk atau kategori', 0, 1, 1],
                            ['Kelola pegawai dan profil toko', 0, 1, 1],
                            ['Pantau semua toko dan metrik platform', 0, 0, 1],
                            ['Aktifkan atau nonaktifkan toko', 0, 0, 1],
                        ];
                    @endphp
                    @foreach($matrix as $row)
                        <tr>
                            <td>{{ $row[0] }}</td>
                            @foreach([1,2,3] as $c)
                                <td>
                                    @if($row[$c])
                                        <i class="bi bi-check-circle-fill sk-yes" aria-hidden="true"></i><span class="visually-hidden">Bisa</span>
                                    @else
                                        <i class="bi bi-dash-lg sk-no" aria-hidden="true"></i><span class="visually-hidden">Tidak bisa</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>

{{-- ===== FAQ ===== --}}
<section class="sk-section alt" id="faq">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <h2 class="sk-h2">Pertanyaan yang sering muncul</h2>
                <p class="sk-sub mt-3">Belum menemukan jawabannya? Tulis ke <a href="mailto:halo@stokin.id">halo@stokin.id</a>.</p>
            </div>
            <div class="col-lg-8">
                <div class="accordion sk-faq" id="faqList">
                    @php
                        $faqs = [
                            ['Apakah toko lain bisa melihat data toko saya?', 'Tidak. Setiap produk, kategori, pegawai, dan transaksi terikat pada satu toko. Pengguna toko lain tidak bisa membuka atau mengubahnya, termasuk lewat perubahan alamat halaman.'],
                            ['Mengapa stok tidak bisa diubah langsung di form produk?', 'Agar setiap perubahan jumlah punya jejak. Stok hanya berubah lewat transaksi masuk atau keluar, sehingga selisih bisa dilacak sampai ke tanggal dan petugasnya.'],
                            ['Apa bedanya pemilik dan pegawai?', 'Pemilik mengelola produk, kategori, pegawai, dan profil toko. Pegawai mencatat stok masuk dan keluar, melihat riwayat, notifikasi, dan laporan, tetapi tidak bisa mengubah pengaturan toko.'],
                            ['Bagaimana jika pegawai berhenti bekerja?', 'Pemilik dapat menonaktifkan akun pegawai dari halaman Manajemen Pegawai. Akun yang nonaktif tidak bisa masuk, dan riwayat transaksinya tetap tersimpan.'],
                            ['Laporan bisa dibuka di Excel?', 'Bisa. Laporan persediaan dapat diunduh sebagai file CSV, lalu dibuka di Excel, Google Sheets, atau aplikasi spreadsheet lain.'],
                            ['Bagaimana Super Admin masuk?', 'Lewat portal admin di alamat /admin/login. Akun Super Admin tidak bisa dipakai di formulir login pengelola UMKM, dan sebaliknya.'],
                        ];
                    @endphp
                    @foreach($faqs as $i => $f)
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button {{ $i ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}" aria-expanded="{{ $i ? 'false' : 'true' }}" aria-controls="faq{{ $i }}">{{ $f[0] }}</button>
                            </h3>
                            <div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i ? '' : 'show' }}" data-bs-parent="#faqList">
                                <div class="accordion-body">{{ $f[1] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== CTA ===== --}}
<section class="sk-cta">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <h2>Hitung stok sekali, lalu biarkan sistem menjaganya.</h2>
                <p class="mb-0 mt-2">Daftarkan toko Anda dan catat barang masuk pertama hari ini.</p>
            </div>
            <div class="col-lg-5 d-flex flex-wrap gap-2 justify-content-lg-end">
                <a href="{{ route('register') }}" class="sk-btn sk-btn-light sk-btn-lg">Daftarkan toko</a>
                <a href="{{ route('login') }}" class="sk-btn sk-btn-outline-light sk-btn-lg">Masuk</a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/stokin-home.js') }}"></script>
@endpush
