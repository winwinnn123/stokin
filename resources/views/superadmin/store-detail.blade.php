@extends('layouts.app')

@section('title', 'Detail Toko — ' . $store->name)

@section('content')
<div class="page-head">
    <div>
        <h1>{{ $store->name }}</h1>
        <p>Ringkasan informasi toko terdaftar (Kode: <span class="font-monospace">{{ $store->code }}</span>)</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('superadmin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Toko
        </a>
        <form action="{{ route('superadmin.stores.toggle-status', $store->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Ubah status keaktifan toko {{ $store->name }}?');">
            @csrf
            <button type="submit" class="btn btn-sm {{ $store->is_active ? 'btn-outline-danger' : 'btn-primary' }}">
                {{ $store->is_active ? 'Nonaktifkan Toko' : 'Aktifkan Toko' }}
            </button>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card stat">
            <div class="label">Status Toko</div>
            <div class="mt-2">
                @if($store->is_active)
                    <span class="sk-chip aman">Aktif</span>
                @else
                    <span class="sk-chip habis">Ditangguhkan</span>
                @endif
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat">
            <div class="label">Jumlah Pengguna</div>
            <div class="value">{{ number_format($store->users_count) }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat">
            <div class="label">Jumlah Produk</div>
            <div class="value">{{ number_format($store->products_count) }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat">
            <div class="label">Total Transaksi</div>
            <div class="value">{{ number_format($store->stock_transactions_count) }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card p-4 h-100">
            <h6 class="fw-bold mb-3">Profil Toko</h6>
            <dl class="row mb-0 small">
                <dt class="col-sm-4 text-muted">Nama Toko</dt>
                <dd class="col-sm-8 fw-semibold">{{ $store->name }}</dd>

                <dt class="col-sm-4 text-muted">Kode Toko</dt>
                <dd class="col-sm-8 font-monospace">{{ $store->code }}</dd>

                <dt class="col-sm-4 text-muted">Telepon</dt>
                <dd class="col-sm-8">{{ $store->phone ?: '-' }}</dd>

                <dt class="col-sm-4 text-muted">Alamat</dt>
                <dd class="col-sm-8">{{ $store->address ?: '-' }}</dd>

                <dt class="col-sm-4 text-muted">Terdaftar</dt>
                <dd class="col-sm-8">{{ $store->created_at->format('d M Y H:i') }}</dd>
            </dl>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header">
                <h6>Pengguna Terdaftar di Toko Ini</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead>
                        <tr>
                            <th class="ps-3">Nama</th>
                            <th>Email</th>
                            <th>Peran</th>
                            <th class="pe-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($store->users as $u)
                            <tr>
                                <td class="ps-3 fw-semibold">{{ $u->name }}</td>
                                <td class="text-muted">{{ $u->email }}</td>
                                <td>{{ $u->pivot->role === 'owner' ? 'Pemilik Toko' : 'Pegawai' }}</td>
                                <td class="pe-3">
                                    @if($u->pivot->is_active)
                                        <span class="sk-chip aman">Aktif</span>
                                    @else
                                        <span class="sk-chip habis">Nonaktif</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="sk-empty">Tidak ada pengguna.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
