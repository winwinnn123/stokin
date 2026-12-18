@extends('layouts.app')

@section('title', 'Transaksi Stok Masuk')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h1>Catat Stok Masuk</h1>
                <p>Tambahkan kuantitas barang yang diterima dari supplier atau hasil produksi.</p>
            </div>
            <a href="{{ route('transactions.history') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-clock-history me-1"></i> Riwayat Transaksi
            </a>
        </div>

        <div class="card p-4">
            <form action="{{ route('transactions.stock_in') }}" method="POST">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Transaksi <span class="text-danger">*</span></label>
                        <input type="date" name="transaction_date" class="form-control" value="{{ old('transaction_date', date('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nomor Referensi / Surat Jalan (Opsional)</label>
                        <input type="text" name="reference_number" class="form-control" placeholder="Contoh: PO-2026/011" value="{{ old('reference_number') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pilih Produk <span class="text-danger">*</span></label>
                    <select name="product_id" id="product_id" class="form-select" required>
                        <option value="">-- Pilih Produk yang Masuk --</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}" data-stock="{{ $p->stock }}" data-unit="{{ $p->unit }}" data-price="{{ $p->purchase_price }}" {{ old('product_id') == $p->id ? 'selected' : '' }}>
                                [{{ $p->sku }}] {{ $p->name }} — (Stok Saat Ini: {{ $p->stock }} {{ $p->unit }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Jumlah Masuk <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="quantity" class="form-control" min="1" placeholder="0" value="{{ old('quantity') }}" required>
                            <span class="input-group-text bg-light text-muted" id="unit-label">unit</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Harga Beli Baru / Satuan (Opsional)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">Rp</span>
                            <input type="number" name="unit_price" id="unit_price" class="form-control" min="0" step="0.01" placeholder="Biarkan kosong jika tidak berubah" value="{{ old('unit_price') }}">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Pemasok / Sumber Barang</label>
                    <input type="text" name="supplier" class="form-control" placeholder="Contoh: PT Sumber Pangan Makmur" value="{{ old('supplier') }}">
                </div>

                <div class="mb-4">
                    <label class="form-label">Catatan Tambahan</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Catatan kondisi penerimaan, no batch, dsb">{{ old('notes') }}</textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('dashboard') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">
                        Simpan Stok Masuk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('product_id').addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        const unit = selected.getAttribute('data-unit') || 'unit';
        const price = selected.getAttribute('data-price') || '';
        document.getElementById('unit-label').textContent = unit;
        if(price) {
            document.getElementById('unit_price').placeholder = price;
        }
    });
</script>
@endpush

