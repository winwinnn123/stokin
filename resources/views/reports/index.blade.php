@extends('layouts.app')

@section('title', 'Laporan Persediaan')

@section('content')
<div class="page-head">
    <div>
        <h1>Laporan Persediaan & Mutasi</h1>
        <p>Analisis pergerakan stok barang, evaluasi nilai aset, dan ekspor data.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.export', request()->all()) }}" class="btn btn-outline-success">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Ekspor Laporan CSV (Excel)
        </a>
        <button onclick="window.print()" class="btn btn-outline-secondary">
            <i class="bi bi-printer me-1"></i> Cetak PDF
        </button>
    </div>
</div>

<!-- Parameter Filter Laporan -->
<div class="card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('reports.index') }}" class="row g-2 align-items-center">
            <div class="col-md-3">
                <label class="form-label mb-1">Jenis Laporan</label>
                <select name="type" class="form-select" onchange="this.form.submit()">
                    <option value="current_stock" {{ $reportType === 'current_stock' ? 'selected' : '' }}>Stok Terkini & Nilai Aset</option>
                    <option value="low_stock" {{ $reportType === 'low_stock' ? 'selected' : '' }}>Khusus Produk Menipis</option>
                    <option value="out_of_stock" {{ $reportType === 'out_of_stock' ? 'selected' : '' }}>Khusus Produk Habis</option>
                    <option value="stock_in" {{ $reportType === 'stock_in' ? 'selected' : '' }}>Mutasi Barang Masuk</option>
                    <option value="stock_out" {{ $reportType === 'stock_out' ? 'selected' : '' }}>Mutasi Barang Keluar</option>
                    <option value="summary" {{ $reportType === 'summary' ? 'selected' : '' }}>Ringkasan Mutasi Periode</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
            </div>

            <div class="col-md-2">
                <label class="form-label mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
            </div>

            <div class="col-md-3">
                <label class="form-label mb-1">Filter Kategori</label>
                <select name="category_id" class="form-select">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-dark w-100" style="margin-top: 1.6rem;"><i class="bi bi-funnel"></i> Terapkan</button>
            </div>
        </form>
    </div>
</div>

@if(in_array($reportType, ['stock_in', 'stock_out', 'summary']))
<!-- Ringkasan Periode -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card stat">
            <span class="small fw-semibold">Total Kuantitas Masuk (Periode Terpilih)</span>
            <h3 class="fw-bold mt-1 mb-0">+{{ number_format($summaryInQty) }} unit</h3>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card stat bad">
            <span class="small fw-semibold">Total Kuantitas Keluar (Periode Terpilih)</span>
            <h3 class="fw-bold mt-1 mb-0">-{{ number_format($summaryOutQty) }} unit</h3>
        </div>
    </div>
</div>
@endif

<!-- Tabel Hasil Laporan -->
<div class="card">
    <div class="table-responsive">
        @if(in_array($reportType, ['current_stock', 'low_stock', 'out_of_stock']))
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">SKU</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th class="text-center">Stok Fisik</th>
                        <th class="text-center">Batas Minimum</th>
                        <th class="text-end">Harga Beli</th>
                        <th class="text-end">Total Nilai Persediaan</th>
                        <th class="text-center pe-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @php $grandTotalValue = 0; @endphp
                    @forelse($stockReport as $p)
                        @php 
                            $val = $p->stock * $p->purchase_price; 
                            $grandTotalValue += $val;
                        @endphp
                        <tr>
                            <td class="ps-3 font-monospace small text-primary">{{ $p->sku }}</td>
                            <td class="fw-semibold text-dark">{{ $p->name }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $p->category?->name ?? '-' }}</span></td>
                            <td class="text-center fw-bold">{{ $p->stock }} {{ $p->unit }}</td>
                            <td class="text-center text-muted small">{{ $p->minimum_stock }} {{ $p->unit }}</td>
                            <td class="text-end">Rp {{ number_format($p->purchase_price, 0, ',', '.') }}</td>
                            <td class="text-end fw-semibold">Rp {{ number_format($val, 0, ',', '.') }}</td>
                            <td class="text-center pe-3">
                                <span class="badge {{ $p->stock_status_badge['class'] }}">{{ $p->stock_status_badge['label'] }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Tidak ada data produk yang memenuhi kriteria.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if($stockReport->isNotEmpty())
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="6" class="ps-3 text-end">TOTAL KESELURUHAN NILAI PERSEDIAAN:</td>
                            <td class="text-end fw-bold">Rp {{ number_format($grandTotalValue, 0, ',', '.') }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        @else
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Tanggal</th>
                        <th>No Transaksi</th>
                        <th>Tipe</th>
                        <th>Nama Produk</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-center">Stok Sebelum &rarr; Sesudah</th>
                        <th>Petugas</th>
                        <th class="pe-3">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactionReport as $item)
                        <tr>
                            <td class="ps-3 small">{{ $item->transaction->transaction_date->format('d/m/Y') }}</td>
                            <td class="font-monospace small fw-semibold">{{ $item->transaction->transaction_number }}</td>
                            <td>
                                @if($item->transaction->type === 'in')
                                    <span class="badge bg-success-subtle text-success">Masuk</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger">Keluar</span>
                                @endif
                            </td>
                            <td class="fw-semibold text-dark">{{ $item->product ? $item->product->name : '[Dihapus]' }}</td>
                            <td class="text-center fw-bold {{ $item->transaction->type === 'in' ? 'text-success' : 'text-danger' }}">
                                {{ $item->transaction->type === 'in' ? '+' : '-' }}{{ $item->quantity }}
                            </td>
                            <td class="text-center small">{{ $item->stock_before }} &rarr; <strong>{{ $item->stock_after }}</strong></td>
                            <td class="small text-muted">{{ $item->transaction->user?->name ?? 'Sistem' }}</td>
                            <td class="small text-muted pe-3">{{ $item->transaction->reason ?: ($item->transaction->supplier_or_recipient ?: '-') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Tidak ada riwayat pergerakan pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection

