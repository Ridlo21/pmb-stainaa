@extends('layouts.admin')

@section('title', 'Pengaturan Profil Administrator')
@section('page-title', 'Pengaturan Profil Administrator')

@push('styles')
<style>
    .admin-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid rgba(var(--stainaa-dark-rgb), 0.06);
        box-shadow: 0 4px 16px rgba(var(--stainaa-dark-rgb), 0.03);
        margin-bottom: 1.5rem;
        overflow: hidden;
    }

    .admin-card-header {
        padding: 1.2rem 1.5rem;
        border-bottom: 1px solid rgba(var(--stainaa-dark-rgb), 0.06);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .admin-card-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--stainaa-dark);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .profile-hero-avatar {
        width: 84px;
        height: 84px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--stainaa-green);
        padding: 3px;
        background: #fff;
    }
</style>
@endpush

@section('content')
<div class="container-fluid p-0">
    <div class="row g-4">
        <!-- Left Column: Ringkasan Profil -->
        <div class="col-lg-4">
            <div class="admin-card p-4 text-center">
                <img src="{{ $admin->foto ?? asset('assets_portal/images/stainaa.png') }}"
                     alt="Foto Administrator"
                     class="profile-hero-avatar mb-3 shadow-sm">
                <h5 class="fw-bold text-dark mb-1">{{ $admin->nama }}</h5>
                <div class="text-muted small mb-2">{{ $admin->email }}</div>
                <div class="d-flex justify-content-center gap-2 mb-3">
                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1 text-uppercase">
                        {{ $admin->role ?? 'Admin' }}
                    </span>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1">
                        <i class="bi bi-check-circle-fill me-1"></i> {{ ucfirst($admin->status ?? 'aktif') }}
                    </span>
                </div>

                <hr class="my-3">

                <div class="text-start small">
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Hak Akses</span>
                        <span class="fw-semibold text-dark">Administrator PMB</span>
                    </div>
                    <div class="d-flex justify-content-between py-2">
                        <span class="text-muted">Tahun Akademik</span>
                        <span class="fw-semibold text-dark">{{ date('Y') }}/{{ date('Y') + 1 }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Form Profil & Password -->
        <div class="col-lg-8">
            <!-- Form Informasi Profil -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5 class="admin-card-title">
                        <i class="bi bi-person-vcard-fill text-success"></i> Informasi Akun Administrator
                    </h5>
                </div>
                <form action="{{ route('admin.profil.update') }}" method="POST" class="p-4">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Nama Lengkap / Username <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control rounded-3 @error('nama') is-invalid @enderror" value="{{ old('nama', $admin->nama) }}" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Alamat Email Login <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control rounded-3 @error('email') is-invalid @enderror" value="{{ old('email', $admin->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold shadow-sm">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan Profil
                        </button>
                    </div>
                </form>
            </div>

            <!-- Form Ubah Kata Sandi -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5 class="admin-card-title">
                        <i class="bi bi-shield-lock-fill text-warning"></i> Ubah Kata Sandi (Password)
                    </h5>
                </div>
                <form action="{{ route('admin.profil.password') }}" method="POST" class="p-4">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold small text-dark">Kata Sandi Saat Ini <span class="text-danger">*</span></label>
                            <input type="password" name="password_lama" class="form-control rounded-3 @error('password_lama') is-invalid @enderror" placeholder="Masukkan kata sandi saat ini" required>
                            @error('password_lama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Kata Sandi Baru <span class="text-danger">*</span></label>
                            <input type="password" name="password_baru" class="form-control rounded-3 @error('password_baru') is-invalid @enderror" placeholder="Minimal 6 karakter" minlength="6" required>
                            @error('password_baru')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Konfirmasi Kata Sandi Baru <span class="text-danger">*</span></label>
                            <input type="password" name="password_baru_confirmation" class="form-control rounded-3" placeholder="Ulangi kata sandi baru" minlength="6" required>
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-warning text-dark rounded-pill px-4 fw-semibold shadow-sm">
                            <i class="bi bi-key-fill me-1"></i> Perbarui Kata Sandi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
