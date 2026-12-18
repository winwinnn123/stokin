@extends('layouts.app')

@section('title', 'Profil & Pengaturan Toko')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h1>Pengaturan Profil Toko</h1>
                <p>Kelola identitas usaha dan kontak toko UMKM Anda.</p>
            </div>
        </div>

        <div class="card p-4">
            <form action="{{ route('settings.store.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Kode Unik Toko</label>
                        <input type="text" class="form-control font-monospace bg-light" value="{{ $store->code }}" readonly disabled>
                        <small class="text-muted" style="font-size: 0.75rem;">Kode identitas toko yang di-generate oleh sistem SaaS.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nama Toko UMKM <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $store->name) }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor Telepon / WhatsApp Toko</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $store->phone) }}" placeholder="Contoh: 081234567890">
                </div>

                <div class="mb-4">
                    <label class="form-label">Alamat Fisik / Lokasi Gudang Toko</label>
                    <textarea name="address" class="form-control" rows="3" placeholder="Alamat lengkap toko">{{ old('address', $store->address) }}</textarea>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

