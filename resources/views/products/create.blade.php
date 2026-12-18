@extends('layouts.app')

@section('title', 'Tambah Produk Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="page-head">
            <div>
                <h1>Tambah Produk Baru</h1>
                <p>Daftarkan data produk ke dalam katalog inventaris toko Anda.</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
            </a>
        </div>

        <div class="card p-4">
            @if($errors->any())
                <div class="alert alert-danger mb-3" role="alert">
                    <div class="fw-bold mb-1"><i class="bi bi-exclamation-circle me-1"></i> Formulir belum lengkap atau tidak valid</div>
                    <p class="small mb-0">Periksa kembali kolom yang ditandai merah di bawah ini, lalu klik Simpan Produk untuk mencoba lagi.</p>
                </div>
            @endif

            <form action="{{ route('products.store') }}" method="POST" class="js-product-form" novalidate>
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="sku" class="form-label">Kode SKU <span class="text-danger">*</span></label>
                        <input type="text" id="sku" name="sku" class="form-control font-monospace @error('sku') is-invalid @enderror" placeholder="Contoh: BRS-001" value="{{ old('sku') }}" required>
                        @error('sku')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @else
                            <small class="text-muted" style="font-size: 0.75rem;">Kode SKU unik untuk produk di toko ini.</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="category_id" class="form-label">Kategori Produk</label>
                        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: Beras Pandan Wangi 5kg" value="{{ old('name') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label for="unit" class="form-label">Satuan <span class="text-danger">*</span></label>
                        <input type="text" id="unit" name="unit" class="form-control @error('unit') is-invalid @enderror" placeholder="Contoh: pcs, karung, kg" value="{{ old('unit', 'pcs') }}" required>
                        @error('unit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="minimum_stock" class="form-label">Batas Minimum Stok <span class="text-danger">*</span></label>
                        <input type="number" id="minimum_stock" name="minimum_stock" class="form-control @error('minimum_stock') is-invalid @enderror" min="0" placeholder="5" value="{{ old('minimum_stock', 5) }}" required>
                        @error('minimum_stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @else
                            <small class="text-muted" style="font-size: 0.75rem;">Peringatan muncul bila stok mencapai angka ini.</small>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="purchase_price" class="form-label">Harga Beli / Satuan (Rp)</label>
                        <input type="number" id="purchase_price" name="purchase_price" class="form-control @error('purchase_price') is-invalid @enderror" min="0" step="0.01" placeholder="0" value="{{ old('purchase_price', 0) }}">
                        @error('purchase_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label">Deskripsi Produk</label>
                    <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" rows="3" placeholder="Deskripsi atau catatan spesifikasi barang">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="alert alert-info d-flex align-items-center mb-3" role="alert">
                    <i class="bi bi-info-circle-fill fs-5 me-2"></i>
                    <small>Catatan: Produk baru dibuat dengan <strong>stok awal 0</strong>. Untuk mengisi stok pertama kali, gunakan menu <strong>Stok Masuk</strong> agar tercatat dalam riwayat audit persediaan.</small>
                </div>

                <!-- Loading State saat submit -->
                <div id="form-loading-banner" class="alert alert-info d-none align-items-center gap-2 mb-3" role="status" aria-live="polite">
                    <span class="spinner-border spinner-border-sm flex-shrink-0" role="status" aria-hidden="true"></span>
                    <span class="small fw-semibold">Sistem sedang memproses penyimpanan produk. Mohon tunggu dan jangan klik kirim ulang...</span>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('products.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary px-4" data-submit-btn data-loading-text="Menyimpan produk...">
                        <i class="bi bi-save me-1"></i> Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/product-crud.js') }}"></script>
@endpush
