@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="page-head">
            <div>
                <h1>Ubah Data Produk</h1>
                <p>Perbarui spesifikasi produk {{ $product->name }}.</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card p-4">
            @if($errors->any())
                <div class="alert alert-danger mb-3" role="alert">
                    <div class="fw-bold mb-1"><i class="bi bi-exclamation-circle me-1"></i> Gagal memperbarui produk</div>
                    <p class="small mb-0">Periksa kembali kolom yang ditandai merah di bawah ini lalu coba simpan lagi.</p>
                </div>
            @endif

            <form action="{{ route('products.update', $product->id) }}" method="POST" class="js-product-form" novalidate>
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="sku" class="form-label">Kode SKU <span class="text-danger">*</span></label>
                        <input type="text" id="sku" name="sku" class="form-control font-monospace @error('sku') is-invalid @enderror" value="{{ old('sku', $product->sku) }}" required>
                        @error('sku')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="category_id" class="form-label">Kategori Produk</label>
                        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">-- Tanpa Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label for="unit" class="form-label">Satuan <span class="text-danger">*</span></label>
                        <input type="text" id="unit" name="unit" class="form-control @error('unit') is-invalid @enderror" value="{{ old('unit', $product->unit) }}" required>
                        @error('unit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="minimum_stock" class="form-label">Batas Minimum Stok <span class="text-danger">*</span></label>
                        <input type="number" id="minimum_stock" name="minimum_stock" class="form-control @error('minimum_stock') is-invalid @enderror" min="0" value="{{ old('minimum_stock', $product->minimum_stock) }}" required>
                        @error('minimum_stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="purchase_price" class="form-label">Harga Beli / Satuan (Rp)</label>
                        <input type="number" id="purchase_price" name="purchase_price" class="form-control @error('purchase_price') is-invalid @enderror" min="0" step="0.01" value="{{ old('purchase_price', $product->purchase_price) }}">
                        @error('purchase_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi Produk</label>
                    <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Informasi Keamanan Stok -->
                <div class="p-3 bg-light rounded border mb-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small d-block">Stok Fisik Saat Ini</span>
                            <span class="fs-5 fw-bold text-dark">{{ $product->stock }} {{ $product->unit }}</span>
                            <span class="badge {{ $product->stock_status_badge['class'] }} ms-2">{{ $product->stock_status_badge['label'] }}</span>
                        </div>
                        <div class="text-muted small text-end" style="max-width: 320px;">
                            <i class="bi bi-shield-lock-fill text-secondary"></i> Stok fisik dilindungi dari manipulasi langsung. Gunakan menu <strong>Stok Masuk</strong> atau <strong>Stok Keluar</strong> untuk penyesuaian.
                        </div>
                    </div>
                </div>

                <!-- Loading State saat submit -->
                <div id="form-loading-banner" class="alert alert-info d-none align-items-center gap-2 mb-3" role="status" aria-live="polite">
                    <span class="spinner-border spinner-border-sm flex-shrink-0" role="status" aria-hidden="true"></span>
                    <span class="small fw-semibold">Sistem sedang memproses pembaruan produk. Mohon tunggu...</span>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('products.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary px-4" data-submit-btn data-loading-text="Memperbarui produk...">
                        <i class="bi bi-save me-1"></i> Perbarui Produk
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
