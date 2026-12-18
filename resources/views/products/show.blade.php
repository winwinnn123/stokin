@extends('layouts.app')

@section('title', 'Detail Produk — ' . $product->name)

@section('content')
<div class="page-head">
    <div>
        <div class="d-flex align-items-center gap-2">
            <h4 class="fw-bold mb-0">{{ $product->name }}</h4>
            <span class="badge {{ $product->stock_status_badge['class'] }}">{{ $product->stock_status_badge['label'] }}</span>
        </div>
        <p class="text-muted small mb-0 font-monospace">SKU: {{ $product->sku }} | Kategori: {{ $product->category?->name ?? 'Umum' }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        @if(isset($currentUserRole) && $currentUserRole === 'owner')
        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil me-1"></i> Edit Produk
        </a>
        @endif
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Info Ringkas -->
    <div class="col-md-4">
        <div class="card p-4 h-100">
            <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Informasi Persediaan</h6>
            <div class="mb-3">
                <span class="text-muted small d-block">Stok Fisik Tersedia</span>
                <span class="fs-2 fw-bold text-dark">{{ $product->stock }}</span>
                <span class="text-muted">{{ $product->unit }}</span>
            </div>
            <div class="mb-3">
                <span class="text-muted small d-block">Batas Minimum Peringatan</span>
                <span class="fw-semibold">{{ $product->minimum_stock }} {{ $product->unit }}</span>
            </div>
            <div class="mb-3">
                <span class="text-muted small d-block">Harga Beli Standar</span>
                <span class="fw-semibold">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</span>
            </div>
            <div class="mb-3">
                <span class="text-muted small d-block">Total Nilai Persediaan</span>
                <span class="fw-bold text-success fs-5">Rp {{ number_format($product->stock * $product->purchase_price, 0, ',', '.') }}</span>
            </div>
            @if($product->description)
            <div class="pt-2 border-top">
                <span class="text-muted small d-block">Deskripsi:</span>
                <p class="small text-secondary mb-0">{{ $product->description }}</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Riwayat Kartu Stok Terakhir untuk Produk ini -->
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Kartu Riwayat Mutasi Stok Produk</h6>
                <span class="badge bg-light text-muted border">10 Transaksi Terakhir</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Tanggal</th>
                            <th>No Transaksi</th>
                            <th>Tipe</th>
                            <th>Jumlah</th>
                            <th>Sebelum</th>
                            <th>Sesudah</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTransactions as $item)
                            <tr>
                                <td class="ps-3">{{ $item->transaction->transaction_date->format('d/m/Y') }}</td>
                                <td class="font-monospace fw-semibold">{{ $item->transaction->transaction_number }}</td>
                                <td>
                                    @if($item->transaction->type === 'in')
                                        <span class="badge bg-success-subtle text-success">Masuk</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">Keluar</span>
                                    @endif
                                </td>
                                <td class="fw-bold {{ $item->transaction->type === 'in' ? 'text-success' : 'text-danger' }}">
                                    {{ $item->transaction->type === 'in' ? '+' : '-' }}{{ $item->quantity }}
                                </td>
                                <td>{{ $item->stock_before }}</td>
                                <td class="fw-bold text-dark">{{ $item->stock_after }}</td>
                                <td class="text-muted">{{ $item->transaction->user?->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada pergerakan stok untuk produk ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

