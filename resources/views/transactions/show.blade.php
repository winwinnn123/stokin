@extends('layouts.app')

@section('title', 'Detail Transaksi — ' . $transaction->transaction_number)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h1>Bukti Transaksi Persediaan</h1>
                <p class="text-muted small mb-0 font-monospace">Nomor: {{ $transaction->transaction_number }}</p>
            </div>
            <a href="{{ route('transactions.history') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat
            </a>
        </div>

        <div class="card p-4 mb-4">
            <div class="row g-3 border-bottom pb-4 mb-4">
                <div class="col-sm-6">
                    <span class="text-muted small d-block">Jenis Mutasi:</span>
                    @if($transaction->type === 'in')
                        <span class="badge bg-success-subtle text-success fs-6"><i class="bi bi-arrow-down-left"></i> Stok Masuk</span>
                    @else
                        <span class="badge bg-danger-subtle text-danger fs-6"><i class="bi bi-arrow-up-right"></i> Stok Keluar</span>
                    @endif
                </div>
                <div class="col-sm-6 text-sm-end">
                    <span class="text-muted small d-block">Tanggal Transaksi:</span>
                    <span class="fw-bold fs-6">{{ $transaction->transaction_date->format('d F Y') }}</span>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-6">
                    <span class="text-muted small d-block">Petugas / Operator:</span>
                    <span class="fw-semibold text-dark">{{ $transaction->user?->name ?? 'Sistem' }} ({{ $transaction->user?->email }})</span>
                </div>
                <div class="col-sm-6">
                    <span class="text-muted small d-block">Pemasok / Penerima / Alasan:</span>
                    <span class="fw-semibold text-dark">{{ $transaction->supplier_or_recipient ?: ($transaction->reason ?: '-') }}</span>
                </div>
                @if($transaction->reference_number)
                <div class="col-sm-6">
                    <span class="text-muted small d-block">Nomor Referensi Dokumen:</span>
                    <span class="font-monospace fw-semibold">{{ $transaction->reference_number }}</span>
                </div>
                @endif
                @if($transaction->notes)
                <div class="col-12">
                    <span class="text-muted small d-block">Catatan:</span>
                    <p class="small text-secondary mb-0 bg-light p-2 rounded">{{ $transaction->notes }}</p>
                </div>
                @endif
            </div>

            <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Rincian Item Barang</h6>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>SKU</th>
                            <th>Nama Produk</th>
                            <th class="text-center">Stok Sebelum</th>
                            <th class="text-center">Perubahan</th>
                            <th class="text-center">Stok Sesudah</th>
                            <th class="text-end">Harga Satuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaction->items as $item)
                            <tr>
                                <td class="font-monospace small text-primary">{{ $item->product ? $item->product->sku : '-' }}</td>
                                <td class="fw-semibold">{{ $item->product ? $item->product->name : '[Produk Dihapus]' }}</td>
                                <td class="text-center">{{ $item->stock_before }}</td>
                                <td class="text-center fw-bold {{ $transaction->type === 'in' ? 'text-success' : 'text-danger' }}">
                                    {{ $transaction->type === 'in' ? '+' : '-' }}{{ $item->quantity }}
                                </td>
                                <td class="text-center fw-bold">{{ $item->stock_after }}</td>
                                <td class="text-end">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

