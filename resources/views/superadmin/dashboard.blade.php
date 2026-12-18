@extends('layouts.app')

@section('title', 'Dashboard Super Admin')

@section('content')
<div class="page-head">
    <div>
        <h1>Dashboard Super Admin</h1>
        <p>Pemantauan platform StokIn dan pengelolaan status toko UMKM yang terdaftar.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card stat">
            <div class="label">Toko Terdaftar</div>
            <div class="value">{{ number_format($totalStores) }}</div>
            <div class="note">{{ $activeStores }} aktif</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat">
            <div class="label">Pengguna UMKM</div>
            <div class="value">{{ number_format($totalUsers) }}</div>
            <div class="note">Pemilik dan pegawai</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat">
            <div class="label">Total Produk</div>
            <div class="value">{{ number_format($totalProducts) }}</div>
            <div class="note">Di semua toko</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat">
            <div class="label">Total Transaksi</div>
            <div class="value">{{ number_format($totalTransactions) }}</div>
            <div class="note">Stok masuk dan keluar</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h6>Daftar Toko Terdaftar</h6>
        <form method="GET" action="{{ route('superadmin.dashboard') }}" class="d-flex flex-wrap gap-2">
            <select name="status" class="form-select form-select-sm" style="width: auto;">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Ditangguhkan</option>
            </select>
            <input type="text" name="search" class="form-control form-control-sm" style="width: 210px;" placeholder="Cari nama atau kode toko" value="{{ request('search') }}">
            <button type="submit" class="btn btn-light btn-sm" aria-label="Cari"><i class="bi bi-search"></i></button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('superadmin.dashboard') }}" class="btn btn-light btn-sm" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
            @endif
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-3">Kode</th>
                    <th>Toko</th>
                    <th>Kontak</th>
                    <th class="text-end">Pegawai</th>
                    <th class="text-end">Produk</th>
                    <th class="text-end">Transaksi</th>
                    <th>Status</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stores as $st)
                    <tr>
                        <td class="ps-3 font-monospace">{{ $st->code }}</td>
                        <td>
                            <div class="fw-bold">{{ $st->name }}</div>
                            <small class="text-muted">Sejak {{ $st->created_at->format('d M Y') }}</small>
                        </td>
                        <td class="small text-muted">
                            <div>{{ $st->phone ?: '-' }}</div>
                            <div class="text-truncate" style="max-width: 200px;">{{ $st->address ?: '-' }}</div>
                        </td>
                        <td class="text-end">{{ $st->users_count }}</td>
                        <td class="text-end">{{ $st->products_count }}</td>
                        <td class="text-end">{{ $st->stock_transactions_count }}</td>
                        <td>
                            @if($st->is_active)
                                <span class="sk-chip aman">Aktif</span>
                            @else
                                <span class="sk-chip habis">Ditangguhkan</span>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            <div class="btn-group">
                                <a href="{{ route('superadmin.stores.show', $st->id) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                <form action="{{ route('superadmin.stores.toggle-status', $st->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Ubah status keaktifan toko {{ $st->name }}?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $st->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                        {{ $st->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="sk-empty">Belum ada toko terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($stores->hasPages())
        <div class="card-footer">{{ $stores->links() }}</div>
    @endif
</div>
@endsection
