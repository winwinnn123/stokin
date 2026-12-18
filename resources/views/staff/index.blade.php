@extends('layouts.app')

@section('title', 'Manajemen Pegawai')

@section('content')
<div class="page-head">
    <div>
        <h1>Manajemen Staf & Akses Pegawai</h1>
        <p>Kelola staf operasional yang dapat mencatat stok masuk, keluar, dan mengecek persediaan toko {{ $store->name }}.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Formulir Tambah Pegawai -->
    <div class="col-lg-4">
        <div class="card p-4">
            <h6 class="fw-bold mb-3 text-dark">Daftarkan Pegawai Baru</h6>
            <form action="{{ route('staff.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap Pegawai <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Rian Pratama" value="{{ old('name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" placeholder="rian@toko.com" value="{{ old('email') }}" required>
                    <small class="text-muted" style="font-size: 0.75rem;">Digunakan untuk login ke sistem.</small>
                </div>
                <div class="mb-4">
                    <label class="form-label">Kata Sandi Awal <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" placeholder="Min. 8 karakter" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-person-check me-1"></i> Tambahkan Akun Pegawai
                </button>
            </form>
        </div>
    </div>

    <!-- Tabel Daftar Pegawai -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="fw-bold mb-0">Daftar Pegawai Toko</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Nama Pegawai</th>
                            <th>Email Login</th>
                            <th>Status Akses</th>
                            <th>Terdaftar</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($staffMembers as $staff)
                            <tr>
                                <td class="ps-3 fw-semibold text-dark">{{ $staff->name }}</td>
                                <td class="small">{{ $staff->email }}</td>
                                <td>
                                    @if($staff->pivot->is_active)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary border">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="small text-muted">{{ $staff->created_at->format('d/m/Y') }}</td>
                                <td class="text-end pe-3">
                                    <form action="{{ route('staff.toggle-status', $staff->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $staff->pivot->is_active ? 'btn-outline-secondary' : 'btn-outline-success' }}" title="{{ $staff->pivot->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                            <i class="bi {{ $staff->pivot->is_active ? 'bi-pause-circle' : 'bi-play-circle' }}"></i>
                                            {{ $staff->pivot->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('staff.destroy', $staff->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus staf ini dari toko?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Dari Toko">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Belum ada staf tambahan yang didaftarkan pada toko ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($staffMembers->hasPages())
                <div class="card-footer">
                    {{ $staffMembers->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

