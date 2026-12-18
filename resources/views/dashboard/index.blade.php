@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    $isOwner = isset($currentUserRole) && $currentUserRole === 'owner';
@endphp
<div class="page-head">
    <div>
        <h1>Dashboard {{ $isOwner ? 'Pemilik Toko' : 'Pegawai' }}</h1>
        <p>{{ $isOwner ? 'Ringkasan stok, laporan, dan operasional toko Anda.' : 'Ringkasan stok dan pencatatan barang masuk atau keluar.' }}</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('transactions.stock_in') }}" class="btn btn-primary btn-sm">Catat stok masuk</a>
        <a href="{{ route('transactions.stock_out') }}" class="btn btn-outline-secondary btn-sm">Catat stok keluar</a>
        @if($isOwner)
            <a href="{{ route('products.create') }}" class="btn btn-outline-secondary btn-sm">Tambah produk</a>
        @endif
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card stat">
            <div class="label">Jenis produk</div>
            <div class="value">{{ number_format($totalProducts) }}</div>
            <div class="note">Terdaftar di katalog</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat">
            <div class="label">Total unit di gudang</div>
            <div class="value">{{ number_format($totalStockQty) }}</div>
            <div class="note">Semua produk</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat warn">
            <div class="label">Stok menipis</div>
            <div class="value">{{ number_format($lowStockCount) }}</div>
            <div class="note"><a href="{{ route('notifications.index') }}">Lihat daftar</a></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat bad">
            <div class="label">Stok habis</div>
            <div class="value">{{ number_format($outOfStockCount) }}</div>
            <div class="note"><a href="{{ route('notifications.index') }}">Perlu restock</a></div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6>Pergerakan stok 7 hari terakhir</h6>
                <small class="text-muted">Masuk dan keluar</small>
            </div>
            <div class="card-body">
                <div style="height: 260px;"><canvas id="stockMovementChart"></canvas></div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6>Perlu restock</h6>
                <a href="{{ route('notifications.index') }}" class="small fw-bold text-decoration-none">Semua</a>
            </div>
            @if($restockAlerts->isEmpty())
                <div class="sk-empty">Semua stok masih aman.</div>
            @else
                <ul class="list-group list-group-flush">
                    @foreach($restockAlerts as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-center gap-2 px-3 py-2">
                            <div class="min-w-0">
                                <div class="fw-bold small">{{ $item->name }}</div>
                                <div class="text-muted" style="font-size: .76rem;">Minimum {{ $item->minimum_stock }} {{ $item->unit }}</div>
                            </div>
                            <span class="{{ $item->stock_status_badge['class'] }}">{{ $item->stock }} {{ $item->unit }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6>Transaksi terbaru</h6>
        <a href="{{ route('transactions.history') }}" class="btn btn-light btn-sm">Lihat semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-3">No. transaksi</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Produk</th>
                    <th>Dicatat oleh</th>
                    <th class="text-end pe-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentTransactions as $trx)
                    <tr>
                        <td class="ps-3 font-monospace">{{ $trx->transaction_number }}</td>
                        <td>{{ $trx->transaction_date->format('d/m/Y') }}</td>
                        <td>
                            @if($trx->type === 'in')
                                <span class="sk-chip aman">Masuk</span>
                            @else
                                <span class="sk-chip habis">Keluar</span>
                            @endif
                        </td>
                        <td>
                            @foreach($trx->items as $item)
                                <div class="small">
                                    <span class="fw-bold">{{ $item->product ? $item->product->name : '[Produk dihapus]' }}</span>
                                    <span class="text-muted">· {{ $item->quantity }} {{ $item->product?->unit ?? 'unit' }}</span>
                                </div>
                            @endforeach
                        </td>
                        <td class="small text-muted">{{ $trx->user?->name ?? 'Sistem' }}</td>
                        <td class="text-end pe-3"><a href="{{ route('transactions.show', $trx->id) }}" class="btn btn-outline-secondary btn-sm">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="sk-empty">Belum ada transaksi stok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    Chart.defaults.font.family = "'Plus Jakarta Sans', system-ui, sans-serif";
    Chart.defaults.color = '#5b7168';
    const ctx = document.getElementById('stockMovementChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [
                {
                    label: 'Stok Masuk',
                    data: {!! json_encode($chartStockIn) !!},
                    backgroundColor: '#047857',
                    borderRadius: 4,
                },
                {
                    label: 'Stok Keluar',
                    data: {!! json_encode($chartStockOut) !!},
                    backgroundColor: '#be123c',
                    borderRadius: 4,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
</script>
@endpush

