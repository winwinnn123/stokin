@extends('layouts.app')

@section('title', 'Data Produk')

@section('content')
@php
    $isOwner = isset($currentUserRole) && $currentUserRole === 'owner';
@endphp

<div class="page-head">
    <div>
        <h1>Katalog &amp; Persediaan Produk</h1>
        <p>Kelola master data produk, status batas minimum stok, dan harga beli.</p>
    </div>
    @if($isOwner)
    <div class="d-flex gap-2">
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Tambah Produk
        </a>
    </div>
    @endif
</div>

<!-- Filter & Pencarian -->
<div class="card mb-3">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('products.index') }}" id="product-filter-form" class="row g-2 align-items-center">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white text-muted border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama produk / SKU..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status Stok --</option>
                    <option value="safe_stock" {{ request('status') === 'safe_stock' ? 'selected' : '' }}>Stok Aman</option>
                    <option value="low_stock" {{ request('status') === 'low_stock' ? 'selected' : '' }}>Stok Menipis</option>
                    <option value="out_of_stock" {{ request('status') === 'out_of_stock' ? 'selected' : '' }}>Stok Habis</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" id="btn-filter-submit" class="btn btn-dark w-100"><i class="bi bi-funnel"></i> Filter</button>
                <a href="{{ route('products.index') }}" class="btn btn-light border js-products-reload" title="Reset filter"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Loading State Banner -->
<div id="products-loading-state" class="alert alert-info d-none align-items-center gap-2 mb-3" role="status" aria-live="polite">
    <span class="spinner-border spinner-border-sm flex-shrink-0" role="status" aria-hidden="true"></span>
    <span id="products-loading-text" class="fw-semibold small">Memuat data produk... Sistem sedang memproses permintaan Anda.</span>
</div>

@if(!empty($loadError))
    <!-- Error State Pengambilan Data -->
    <div id="products-error-state" class="card p-4 text-center border-danger-subtle">
        <div class="mx-auto mb-2 text-danger" style="font-size: 2.25rem;">
            <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <h5 class="fw-bold text-danger mb-1">Gagal Memuat Data Produk</h5>
        <p class="text-muted small mb-3">{{ $loadError }}</p>
        <div>
            <a href="{{ route('products.index', request()->query()) }}" id="btn-retry-load" class="btn btn-outline-danger btn-sm js-products-reload">
                <i class="bi bi-arrow-clockwise me-1"></i> Coba Lagi
            </a>
        </div>
    </div>
@elseif($products->isEmpty())
    <!-- Empty State -->
    <div id="products-empty-state" class="card p-5 text-center">
        @if($totalStoreProducts === 0 && !$hasFilter)
            <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 64px; height: 64px; background: var(--sk-mint); color: var(--sk-em-d);">
                <i class="bi bi-box-seam fs-2"></i>
            </div>
            <h5 class="fw-bold mb-1">Belum ada produk</h5>
            <p class="text-muted small mx-auto mb-3" style="max-width: 420px;">
                Toko Anda belum memiliki daftar produk. Tambahkan produk pertama untuk mulai mencatat stok masuk dan keluar.
            </p>
            @if($isOwner)
                <div>
                    <a href="{{ route('products.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Produk
                    </a>
                </div>
            @else
                <p class="text-muted small mb-0">Silakan hubungi Pemilik Toko untuk menambahkan produk ke katalog.</p>
            @endif
        @else
            <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 64px; height: 64px; background: var(--sk-paper); color: var(--sk-muted);">
                <i class="bi bi-search fs-2"></i>
            </div>
            <h5 class="fw-bold mb-1">Produk tidak ditemukan</h5>
            <p class="text-muted small mx-auto mb-3" style="max-width: 420px;">
                Tidak ada produk yang cocok dengan kata kunci atau filter yang dipilih.
            </p>
            <div>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm js-products-reload">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Pencarian
                </a>
            </div>
        @endif
    </div>
@else
    <!-- Tabel Produk -->
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">SKU</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga Beli</th>
                        <th>Stok Fisik</th>
                        <th>Batas Min</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $prod)
                        <tr>
                            <td class="ps-3 font-monospace fw-semibold small">{{ $prod->sku }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $prod->name }}</div>
                                @if($prod->description)
                                    <small class="text-muted text-truncate d-block" style="max-width: 250px;">{{ $prod->description }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $prod->category ? $prod->category->name : '-' }}</span>
                            </td>
                            <td class="small">Rp {{ number_format($prod->purchase_price, 0, ',', '.') }}</td>
                            <td>
                                <span class="fw-bold fs-6">{{ number_format($prod->stock) }}</span>
                                <span class="text-muted small">{{ $prod->unit }}</span>
                            </td>
                            <td class="small text-muted">{{ $prod->minimum_stock }} {{ $prod->unit }}</td>
                            <td>
                                <span class="badge {{ $prod->stock_status_badge['class'] }} px-2 py-1">
                                    {{ $prod->stock_status_badge['label'] }}
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <div class="btn-group">
                                    <a href="{{ route('products.show', $prod->id) }}" class="btn btn-sm btn-outline-secondary" title="Detail Produk & Kartu Stok">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if($isOwner)
                                    <a href="{{ route('products.edit', $prod->id) }}" class="btn btn-sm btn-outline-secondary" title="Edit Produk">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('products.destroy', $prod->id) }}" method="POST" class="d-inline js-product-delete-form" data-confirm-message="Apakah Anda yakin ingin menghapus/mengarsipkan produk {{ $prod->name }}? Riwayat transaksi lama tetap tersimpan.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Produk">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="card-footer" id="products-pagination">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endif
@endsection

@push('scripts')
<script src="{{ asset('js/product-crud.js') }}"></script>
@endpush
