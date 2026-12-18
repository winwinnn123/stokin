@extends('layouts.app')

@section('title', 'Riwayat Transaksi Stok')

@section('content')
<div class="page-head">
    <div>
        <h1>Riwayat & Mutasi Persediaan</h1>
        <p>Audit lengkap pergerakan barang masuk dan keluar toko Anda.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('transactions.stock_in') }}" class="btn btn-success btn-sm text-white">
            <i class="bi bi-plus-circle me-1"></i> Stok Masuk
        </a>
        <a href="{{ route('transactions.stock_out') }}" class="btn btn-danger btn-sm">
            <i class="bi bi-dash-circle me-1"></i> Stok Keluar
        </a>
    </div>
</div>

<!-- Filter Riwayat -->
<div class="card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('transactions.history') }}" class="row g-2 align-items-center">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Cari No Trx / Pemasok / Ref..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="type" class="form-select">
                    <option value="">-- Semua Jenis --</option>
                    <option value="in" {{ request('type') === 'in' ? 'selected' : '' }}>Stok Masuk</option>
                    <option value="out" {{ request('type') === 'out' ? 'selected' : '' }}>Stok Keluar</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="product_id" class="form-select">
                    <option value="">-- Semua Produk --</option>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}" title="Dari Tanggal">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100"><i class="bi bi-funnel"></i> Filter</button>
                <a href="{{ route('transactions.history') }}" class="btn btn-light border" title="Reset filter"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Transaksi -->
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Nomor Transaksi</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Item Produk</th>
                    <th>Jumlah</th>
                    <th>Petugas</th>
                    <th>Pihak / Alasan</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                    <tr>
                        <td class="ps-3 font-monospace fw-semibold small text-dark">{{ $trx->transaction_number }}</td>
                        <td class="small">{{ $trx->transaction_date->format('d/m/Y') }}</td>
                        <td>
                            @if($trx->type === 'in')
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    <i class="bi bi-arrow-down-left"></i> Masuk
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                    <i class="bi bi-arrow-up-right"></i> Keluar
                                </span>
                            @endif
                        </td>
                        <td>
                            @foreach($trx->items as $item)
                                <div class="small fw-semibold text-dark">
                                    {{ $item->product ? $item->product->name : '[Produk Dihapus]' }}
                                </div>
                            @endforeach
                        </td>
                        <td>
                            @foreach($trx->items as $item)
                                <span class="fw-bold {{ $trx->type === 'in' ? 'text-success' : 'text-danger' }}">
                                    {{ $trx->type === 'in' ? '+' : '-' }}{{ $item->quantity }}
                                </span>
                                <small class="text-muted">{{ $item->product?->unit ?? 'unit' }}</small>
                            @endforeach
                        </td>
                        <td class="small text-muted">{{ $trx->user?->name ?? 'Sistem' }}</td>
                        <td class="small text-muted text-truncate" style="max-width: 180px;">
                            {{ $trx->reason ?: ($trx->supplier_or_recipient ?: '-') }}
                        </td>
                        <td class="text-end pe-3">
                            <a href="{{ route('transactions.show', $trx->id) }}" class="btn btn-outline-secondary btn-sm py-0 px-2">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                            Tidak ada data transaksi yang sesuai filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($transactions->hasPages())
        <div class="card-footer">
            {{ $transactions->links() }}
        </div>
    @endif
</div>
@endsection

