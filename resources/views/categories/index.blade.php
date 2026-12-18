@extends('layouts.app')

@section('title', 'Kategori Produk')

@section('content')
<div class="page-head">
    <div>
        <h1>Kategori Produk</h1>
        <p>Kelola kelompok produk untuk mempermudah klasifikasi dan filter inventaris.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Formulir Tambah Kategori -->
    <div class="col-lg-4">
        <div class="card p-4">
            <h6 class="fw-bold mb-3">Tambah Kategori Baru</h6>
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Makanan Ringan" value="{{ old('name') }}" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Keterangan (Opsional)</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Deskripsi singkat kategori">{{ old('description') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-save me-1"></i> Simpan Kategori
                </button>
            </form>
        </div>
    </div>

    <!-- Tabel Daftar Kategori -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Daftar Kategori</h6>
                <form method="GET" action="{{ route('categories.index') }}" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari kategori..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-light btn-sm border"><i class="bi bi-search"></i></button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Nama Kategori</th>
                            <th>Keterangan</th>
                            <th class="text-center">Jumlah Produk</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $cat)
                            <tr>
                                <td class="ps-3 fw-semibold text-dark">{{ $cat->name }}</td>
                                <td class="small text-muted">{{ $cat->description ?: '-' }}</td>
                                <td class="text-center">
                                    <span class="badge bg-light text-primary border">{{ $cat->products_count }} produk</span>
                                </td>
                                <td class="text-end pe-3">
                                    <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editModal{{ $cat->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" {{ $cat->products_count > 0 ? 'disabled title="Kategori masih dipakai produk"' : '' }}>
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                    <!-- Modal Edit Kategori -->
                                    <div class="modal fade" id="editModal{{ $cat->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content text-start">
                                                <form action="{{ route('categories.update', $cat->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title fw-bold">Ubah Kategori</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-semibold">Nama Kategori</label>
                                                            <input type="text" name="name" class="form-control" value="{{ $cat->name }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-semibold">Deskripsi</label>
                                                            <textarea name="description" class="form-control" rows="3">{{ $cat->description }}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada kategori yang ditambahkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($categories->hasPages())
                <div class="card-footer">
                    {{ $categories->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

