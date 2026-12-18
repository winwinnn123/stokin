@extends('layouts.app')

@section('title', 'Notifikasi & Peringatan Stok')

@section('content')
<div class="page-head">
    <div>
        <h1>Notifikasi Stok</h1>
        <p>Produk yang habis atau di bawah batas minimum.</p>
    </div>
    <div>
        <a href="{{ route('transactions.stock_in') }}" class="btn btn-primary btn-sm">Catat stok masuk</a>
    </div>
</div>

<div class="row g-4">
    <!-- Stok Habis (0) -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6>Stok habis ({{ $outOfStockProducts->count() }})</h6>
                <span class="sk-chip habis">Kritis</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">SKU & Produk</th>
                            <th>Kategori</th>
                            <th class="text-center">Stok</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($outOfStockProducts as $p)
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-semibold text-dark">{{ $p->name }}</div>
                                    <small class="text-muted font-monospace">{{ $p->sku }}</small>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $p->category?->name ?? '-' }}</span></td>
                                <td class="text-center">
                                    <span class="sk-chip habis">{{ $p->stock }} {{ $p->unit }}</span>
                                </td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('transactions.stock_in') }}" class="btn btn-sm btn-outline-success">
                                        Isi stok
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    Tidak ada produk dengan stok habis saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Stok Menipis (<= minimum_stock) -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6>Stok menipis ({{ $lowStockProducts->count() }})</h6>
                <span class="sk-chip menipis">Perlu dipesan</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">SKU & Produk</th>
                            <th>Batas Min</th>
                            <th class="text-center">Stok Saat Ini</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lowStockProducts as $p)
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-semibold text-dark">{{ $p->name }}</div>
                                    <small class="text-muted font-monospace">{{ $p->sku }}</small>
                                </td>
                                <td class="small text-muted">{{ $p->minimum_stock }} {{ $p->unit }}</td>
                                <td class="text-center">
                                    <span class="badge bg-warning text-dark">{{ $p->stock }} {{ $p->unit }}</span>
                                </td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('transactions.stock_in') }}" class="btn btn-sm btn-outline-success">
                                        Isi stok
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    Tidak ada produk dalam batas stok menipis saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

