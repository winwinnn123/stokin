@extends('layouts.app')

@section('title', 'Transaksi Stok Keluar')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h1>Catat Stok Keluar</h1>
                <p>Catat pengurangan persediaan untuk penjualan, barang rusak, retur, atau pemakaian.</p>
            </div>
            <a href="{{ route('transactions.history') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-clock-history me-1"></i> Riwayat Transaksi
            </a>
        </div>

        <div class="card p-4">
            <form action="{{ route('transactions.stock_out') }}" method="POST">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Transaksi <span class="text-danger">*</span></label>
                        <input type="date" name="transaction_date" class="form-control" value="{{ old('transaction_date', date('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Alasan Barang Keluar <span class="text-danger">*</span></label>
                        <select name="reason" class="form-select" required>
                            <option value="">-- Pilih Alasan --</option>
                            <option value="Penjualan Pelanggan" {{ old('reason') === 'Penjualan Pelanggan' ? 'selected' : '' }}>Penjualan Pelanggan</option>
                            <option value="Barang Rusak / Kedaluwarsa" {{ old('reason') === 'Barang Rusak / Kedaluwarsa' ? 'selected' : '' }}>Barang Rusak / Kedaluwarsa</option>
                            <option value="Penggunaan Internal Toko" {{ old('reason') === 'Penggunaan Internal Toko' ? 'selected' : '' }}>Penggunaan Internal Toko</option>
                            <option value="Retur ke Pemasok" {{ old('reason') === 'Retur ke Pemasok' ? 'selected' : '' }}>Retur ke Pemasok</option>
                            <option value="Lainnya" {{ old('reason') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pilih Produk <span class="text-danger">*</span></label>
                    <select name="product_id" id="product_id_out" class="form-select" required>
                        <option value="">-- Pilih Produk yang Dikeluarkan --</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}" data-stock="{{ $p->stock }}" data-unit="{{ $p->unit }}" {{ old('product_id') == $p->id ? 'selected' : '' }}>
                                [{{ $p->sku }}] {{ $p->name }} — (Tersedia: {{ $p->stock }} {{ $p->unit }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Info stok saat ini -->
                <div class="alert alert-secondary border-0 p-2 px-3 small d-flex justify-content-between align-items-center mb-3">
                    <span>Stok fisik tersedia saat ini:</span>
                    <span class="fw-bold" id="available-stock-text">- unit</span>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Jumlah Keluar <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="quantity" id="quantity_out" class="form-control" min="1" placeholder="0" value="{{ old('quantity') }}" required>
                            <span class="input-group-text bg-light text-muted" id="unit-label-out">unit</span>
                        </div>
                        <small class="text-muted" style="font-size: 0.75rem;">Sistem akan menolak transaksi jika jumlah melebihi stok yang ada.</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Penerima / Pelanggan / Referensi</label>
                        <input type="text" name="recipient" class="form-control" placeholder="Nama pelanggan atau tujuan pengeluaran" value="{{ old('recipient') }}">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Catatan Pengeluaran Barang</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Keterangan kondisi atau nomor nota penjualan">{{ old('notes') }}</textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('dashboard') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-dash-circle me-1"></i> Simpan Stok Keluar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const selectProduct = document.getElementById('product_id_out');
    const availableText = document.getElementById('available-stock-text');
    const unitLabel = document.getElementById('unit-label-out');
    const qtyInput = document.getElementById('quantity_out');

    function updateStockDisplay() {
        const opt = selectProduct.options[selectProduct.selectedIndex];
        if (opt && opt.value) {
            const stock = parseInt(opt.getAttribute('data-stock') || '0');
            const unit = opt.getAttribute('data-unit') || 'unit';
            availableText.textContent = `${stock} ${unit}`;
            unitLabel.textContent = unit;
            qtyInput.max = stock;
        } else {
            availableText.textContent = '- unit';
            unitLabel.textContent = 'unit';
            qtyInput.removeAttribute('max');
        }
    }

    selectProduct.addEventListener('change', updateStockDisplay);
    updateStockDisplay();
</script>
@endpush

