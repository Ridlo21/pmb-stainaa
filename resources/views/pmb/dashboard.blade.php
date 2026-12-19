@extends('pmb.layouts.app')

@section('title', 'Dashboard Calon Mahasiswa')

@section('content')
@php
    // =========================================================================
    // DYNAMIC STATUS & PIPELINE STATE VARIABLES
    // =========================================================================
    $isFormulirComplete   = $isFormulirComplete ?? ($approve->status_formulir === 'selesai');
    $isUjianComplete      = $isUjianComplete ?? ($approve->status_seleksi === 'selesai');
    $isPembayaranComplete = $isPembayaranLunas ?? ($approve->status_pembayaran === 'selesai');
    $isPengumumanLulus    = $isApproved ?? ($approve->status === 'setuju');

    // Aturan Akses Kartu Fitur:
    // - Jika sudah di-approve & pembayaran LUNAS: semua fitur dikunci (Formulir, Ujian, Pembayaran).
    // - Jika sudah di-approve & angsuran BELUM lunas: Formulir & Ujian dikunci, Pembayaran TETAP TERBUKA.
    $canAccessFormulir   = !$isPengumumanLulus;
    $canAccessUjian      = $isFormulirComplete && !$isPengumumanLulus;
    $canAccessPembayaran = $isPengumumanLulus
        ? !$isPembayaranComplete
        : ($isFormulirComplete && $isUjianComplete);

    $prodiDiterima = optional(optional($seleksiProdi)->prodiAdmin)->nama_prodi
        ?? optional(optional($mahasiswa)->prodi)->nama_prodi
        ?? optional(optional($seleksiProdi)->prodiPrimer)->nama_prodi
        ?? '-';
    $nimMahasiswa = optional($mahasiswa)->nim;
@endphp

<!-- Welcome Banner -->
<div class="card card-pmb p-4 mb-4 border-0 text-white" style="background: linear-gradient(135deg, #064e3b 0%, #065f46 60%, #047857 100%);">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <span class="badge bg-warning text-dark px-3 py-1 rounded-pill mb-2 fw-bold font-monospace">
                TOKEN: {{ $user->token }}
            </span>
            @if($isPengumumanLulus && $nimMahasiswa)
                <span class="badge bg-white text-success px-3 py-1 rounded-pill mb-2 ms-1 fw-bold font-monospace">
                    NIM: {{ $nimMahasiswa }}
                </span>
            @endif
            <h3 class="fw-bold mb-1">Selamat Datang, {{ $user->nama }}!</h3>
            <p class="mb-0 text-white-50 small">
                Portal Penerimaan Mahasiswa Baru STAI Nurul Abror Al-Robbaniyin (STAINAA) Tahun Akademik {{ date('Y') }}/{{ date('Y')+1 }}
            </p>
        </div>
        <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
            @if($isPengumumanLulus)
                <div class="badge bg-white fs-6 py-2 px-3 rounded-pill shadow-sm" style="color: var(--stainaa-green);">
                    <i class="bi bi-patch-check-fill me-1" style="color: var(--stainaa-green);"></i> STATUS: DITERIMA (MAHASISWA BARU)
                </div>
            @elseif($isPembayaranComplete)
                <div class="badge bg-white fs-6 py-2 px-3 rounded-pill shadow-sm" style="color: var(--stainaa-green);">
                    <i class="bi bi-check-circle-fill me-1" style="color: var(--stainaa-green);"></i> STATUS: MENUNGGU APPROVE ADMIN
                </div>
            @elseif($isUjianComplete)
                <div class="badge bg-white fs-6 py-2 px-3 rounded-pill shadow-sm" style="color: var(--stainaa-gold);">
                    <i class="bi bi-wallet2 me-1" style="color: var(--stainaa-gold);"></i> STATUS: TAHAP PEMBAYARAN
                </div>
            @elseif($isFormulirComplete)
                <div class="badge bg-white fs-6 py-2 px-3 rounded-pill shadow-sm" style="color: var(--stainaa-gold);">
                    <i class="bi bi-clock-history me-1" style="color: var(--stainaa-gold);"></i> STATUS: PROSES SELEKSI &amp; UJIAN
                </div>
            @else
                <div class="badge bg-white fs-6 py-2 px-3 rounded-pill shadow-sm" style="color: var(--stainaa-dark);">
                    <i class="bi bi-file-earmark-text-fill me-1" style="color: var(--stainaa-gray);"></i> STATUS: ISI FORMULIR &amp; BERKAS
                </div>
            @endif
        </div>
    </div>
</div>

{{-- ========================================================================= --}}
{{-- PENGUMUMAN RESMI PENERIMAAN + AKUN SIAMDOS (+ TAGIHAN JIKA BELUM LUNAS)   --}}
{{-- ========================================================================= --}}
@if($isPengumumanLulus)
    <div class="card card-pmb border-0 shadow-sm mb-4 overflow-hidden" style="border: 2px solid #0B6B3A !important;">
        <div class="p-4 text-white" style="background: linear-gradient(135deg, #0B6B3A 0%, #198754 100%);">
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <div class="rounded-circle bg-white text-success d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 54px; height: 54px; flex-shrink: 0;">
                    <i class="bi bi-award-fill fs-2"></i>
                </div>
                <div>
                    <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-1 mb-1">PENGUMUMAN KELULUSAN PMB</span>
                    <h4 class="fw-bold mb-1">Selamat! Anda Telah Diterima!</h4>
                    <p class="mb-0 small text-white-75">
                        Anda telah resmi diterima sebagai Mahasiswa Baru oleh <strong>Sekolah Tinggi Agama Islam Nurul Abror Al-Robbaniyin (STAINAA)</strong> pada Program Studi <strong>{{ $prodiDiterima }}</strong>.
                    </p>
                </div>
            </div>
        </div>

        <div class="p-4 bg-white">
            <div class="row g-4 align-items-stretch">
                <!-- Akun Login Aplikasi SIAMDOS -->
                <div class="{{ !$isPembayaranComplete && ($sisaTagihanVerifikasi ?? 0) > 0 ? 'col-lg-7' : 'col-12' }}">
                    <div class="p-3 p-md-4 rounded-3 border bg-light h-100">
                        <h6 class="fw-bold text-success mb-2">
                            <i class="bi bi-mortarboard-fill me-2"></i>Akses Aplikasi Akademik SIAMDOS STAINAA
                        </h6>
                        <p class="small text-muted mb-3">
                            Silakan masuk ke aplikasi <strong>SIAMDOS</strong> melalui tautan di bawah ini menggunakan <strong>NIM</strong> Anda sebagai <strong>Username</strong> dan <strong>Password</strong>:
                        </p>

                        <div class="mb-3">
                            <div class="small text-muted fw-semibold mb-1">Tautan Aplikasi SIAMDOS:</div>
                            <a href="https://siamdos.stainaa.ac.id" target="_blank" rel="noopener noreferrer" class="btn btn-success rounded-pill px-4 py-2 fw-semibold shadow-sm">
                                <i class="bi bi-box-arrow-up-right me-1"></i> https://siamdos.stainaa.ac.id
                            </a>
                        </div>

                        <div class="row g-2">
                            <div class="col-sm-6">
                                <div class="p-3 bg-white rounded-3 border d-flex align-items-center justify-content-between gap-2">
                                    <div>
                                        <small class="text-muted text-uppercase fw-semibold d-block" style="font-size: 0.7rem;">Username Login</small>
                                        <span class="fs-5 fw-bold font-monospace text-dark">{{ $nimMahasiswa ?: '-' }}</span>
                                    </div>
                                    @if($nimMahasiswa)
                                        <button type="button" class="btn btn-outline-success btn-sm rounded-pill px-2.5" onclick="copyCredential('{{ $nimMahasiswa }}', this)">
                                            <i class="bi bi-copy"></i> Salin
                                        </button>
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-3 bg-white rounded-3 border d-flex align-items-center justify-content-between gap-2">
                                    <div>
                                        <small class="text-muted text-uppercase fw-semibold d-block" style="font-size: 0.7rem;">Password Login</small>
                                        <span class="fs-5 fw-bold font-monospace text-dark">{{ $nimMahasiswa ?: '-' }}</span>
                                    </div>
                                    @if($nimMahasiswa)
                                        <button type="button" class="btn btn-outline-success btn-sm rounded-pill px-2.5" onclick="copyCredential('{{ $nimMahasiswa }}', this)">
                                            <i class="bi bi-copy"></i> Salin
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="small text-muted mt-3 mb-0">
                            <i class="bi bi-shield-check text-success me-1"></i>
                            Demi keamanan akun, segera ubah kata sandi Anda setelah pertama kali berhasil login ke SIAMDOS.
                        </div>
                    </div>
                </div>

                <!-- Informasi Sisa Tagihan (Khusus yang Angsurannya Belum Lunas) -->
                @if(!$isPembayaranComplete && ($sisaTagihanVerifikasi ?? 0) > 0)
                    <div class="col-lg-5">
                        <div class="p-3 p-md-4 rounded-3 border border-warning bg-warning-subtle h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="bi bi-exclamation-triangle-fill text-warning-emphasis fs-5"></i>
                                    <h6 class="fw-bold text-dark mb-0">Tagihan Angsuran yang Harus Dilunasi</h6>
                                </div>
                                <p class="small text-dark mb-3">
                                    Meskipun Anda sudah diterima, masih terdapat sisa tagihan pembayaran pendaftaran yang perlu diselesaikan. Menu <strong>Pembayaran</strong> tetap terbuka untuk pelunasan.
                                </p>

                                <div class="bg-white rounded-3 p-3 border mb-3 small">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-muted">Total Biaya Pendaftaran</span>
                                        <strong class="text-dark">Rp {{ number_format($totalTagihan ?? 0, 0, ',', '.') }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-muted">Sudah Terverifikasi</span>
                                        <strong class="text-success">Rp {{ number_format($totalTerverifikasi ?? 0, 0, ',', '.') }}</strong>
                                    </div>
                                    @if(($totalProses ?? 0) > 0)
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="text-muted">Menunggu Validasi Admin</span>
                                            <strong class="text-warning-emphasis">Rp {{ number_format($totalProses, 0, ',', '.') }}</strong>
                                        </div>
                                    @endif
                                    <hr class="my-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-danger">Sisa Tagihan Harus Dilunasi</span>
                                        <span class="fs-5 fw-bold text-danger">Rp {{ number_format($sisaTagihanVerifikasi, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>

                            <a href="{{ route('pmb.pembayaran') }}" class="btn btn-warning text-dark fw-bold w-100 rounded-pill py-2 shadow-sm">
                                <i class="bi bi-cash-stack me-1"></i> Lunasi / Bayar Angsuran Sekarang
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            @if($isPembayaranComplete)
                <div class="alert alert-success border-0 small rounded-3 mt-3 mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-lock-fill fs-5"></i>
                    <div>
                        <strong>Status Lunas &amp; Akun PMB Dikunci:</strong> Seluruh kewajiban pembayaran pendaftaran Anda telah <strong>LUNAS</strong>. Seluruh fitur pendaftaran PMB (Formulir, Seleksi, dan Pembayaran) kini telah dikunci.
                    </div>
                </div>
            @endif
        </div>
    </div>
@endif

<!-- Progress Stepper -->
<div class="card card-pmb p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0 text-dark">
            <i class="bi bi-diagram-3 me-2 text-success"></i>Tahapan Pendaftaran Calon Mahasiswa
        </h6>
        
        @if($isPengumumanLulus && $isPembayaranComplete)
            <span class="badge px-3 py-1 rounded-pill fw-semibold" style="background-color: var(--stainaa-green-light); color: var(--stainaa-green);">
                Progress: 100% Selesai
            </span>
        @elseif($isPengumumanLulus)
            <span class="badge px-3 py-1 rounded-pill fw-semibold bg-warning-subtle text-warning-emphasis">
                Diterima — Sisa Pelunasan
            </span>
        @elseif($isPembayaranComplete)
            <span class="badge px-3 py-1 rounded-pill fw-semibold" style="background-color: var(--stainaa-green-light); color: var(--stainaa-green);">
                Progress: 75% (Menunggu Approve)
            </span>
        @elseif($isUjianComplete)
            <span class="badge px-3 py-1 rounded-pill fw-semibold" style="background-color: var(--stainaa-green-light); color: var(--stainaa-green);">
                Progress: 50% Selesai
            </span>
        @elseif($isFormulirComplete)
            <span class="badge px-3 py-1 rounded-pill fw-semibold" style="background-color: var(--stainaa-green-light); color: var(--stainaa-green);">
                Progress: 25% Selesai
            </span>
        @else
            <span class="badge bg-light px-3 py-1 rounded-pill fw-semibold border" style="color: var(--stainaa-gray);">
                Progress: 0% Selesai
            </span>
        @endif
    </div>

    <!-- Stepper Visual -->
    <div class="row g-2 text-center mt-2">
        {{-- STEP 1: FORMULIR & BERKAS --}}
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 h-100 d-flex flex-column align-items-center justify-content-center"
                 style="{{ $isFormulirComplete ? 'background-color: var(--stainaa-green-light); border: 1px solid var(--stainaa-green);' : 'background-color: #f8fafc; border: 1px solid #e2e8f0;' }}">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2" 
                     style="width: 38px; height: 38px; min-width: 38px; {{ $isFormulirComplete ? 'background-color: var(--stainaa-green); color: var(--stainaa-white);' : 'background-color: #e2e8f0; color: var(--stainaa-gray);' }}">
                    <i class="bi {{ $isFormulirComplete ? 'bi-check-lg' : 'bi-file-earmark-text' }}"></i>
                </div>
                <div class="fw-bold small text-dark lh-sm d-flex align-items-center justify-content-center text-center" style="min-height: 2.4rem;">
                    1. Formulir & Berkas
                </div>
                <small class="d-flex align-items-center justify-content-center text-center mt-1 lh-sm {{ $isFormulirComplete ? 'fw-semibold' : '' }}" 
                       style="min-height: 1.8rem; color: {{ $isFormulirComplete ? 'var(--stainaa-green)' : 'var(--stainaa-gray)' }};">
                    {{ $isFormulirComplete ? 'Selesai' : 'Belum Lengkap' }}
                </small>
            </div>
        </div>

        {{-- STEP 2: SELEKSI & UJIAN --}}
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 h-100 d-flex flex-column align-items-center justify-content-center"
                 style="{{ $isUjianComplete ? 'background-color: var(--stainaa-green-light); border: 1px solid var(--stainaa-green);' : ($isFormulirComplete ? 'background-color: #fff; border: 1px solid var(--stainaa-gold);' : 'background-color: #f8fafc; border: 1px solid #e2e8f0;') }}">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2" 
                     style="width: 38px; height: 38px; min-width: 38px; {{ $isUjianComplete ? 'background-color: var(--stainaa-green); color: var(--stainaa-white);' : ($isFormulirComplete ? 'background-color: var(--stainaa-gold); color: var(--stainaa-white);' : 'background-color: #f1f5f9; color: #cbd5e1;') }}">
                    <i class="bi {{ $isUjianComplete ? 'bi-check-lg' : ($isFormulirComplete ? 'bi-journal-check' : 'bi-journal-text') }}"></i>
                </div>
                <div class="fw-bold small text-dark lh-sm d-flex align-items-center justify-content-center text-center" style="min-height: 2.4rem;">
                    2. Seleksi & Ujian
                </div>
                <small class="d-flex align-items-center justify-content-center text-center mt-1 lh-sm {{ $isUjianComplete || $isFormulirComplete ? 'fw-semibold' : '' }}" 
                       style="min-height: 1.8rem; color: {{ $isUjianComplete ? 'var(--stainaa-green)' : ($isFormulirComplete ? 'var(--stainaa-gold)' : '#94a3b8') }};">
                    {{ $isUjianComplete ? 'Lulus Seleksi' : ($seleksi ? 'Menunggu Approve' : ($isFormulirComplete ? 'Belum Ujian' : 'Menunggu')) }}
                </small>
            </div>
        </div>

        {{-- STEP 3: PEMBAYARAN --}}
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 h-100 d-flex flex-column align-items-center justify-content-center"
                 style="{{ $isPembayaranComplete ? 'background-color: var(--stainaa-green-light); border: 1px solid var(--stainaa-green);' : ($isUjianComplete ? 'background-color: #fff; border: 1px solid var(--stainaa-gold);' : 'background-color: #f8fafc; border: 1px solid #e2e8f0;') }}">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2" 
                     style="width: 38px; height: 38px; min-width: 38px; {{ $isPembayaranComplete ? 'background-color: var(--stainaa-green); color: var(--stainaa-white);' : ($isUjianComplete ? 'background-color: var(--stainaa-gold); color: var(--stainaa-white);' : 'background-color: #f1f5f9; color: #cbd5e1;') }}">
                    <i class="bi {{ $isPembayaranComplete ? 'bi-check-lg' : 'bi-credit-card' }}"></i>
                </div>
                <div class="fw-bold small text-dark lh-sm d-flex align-items-center justify-content-center text-center" style="min-height: 2.4rem;">
                    3. Pembayaran
                </div>
                <small class="d-flex align-items-center justify-content-center text-center mt-1 lh-sm {{ $isPembayaranComplete || $isUjianComplete ? 'fw-semibold' : '' }}" 
                       style="min-height: 1.8rem; color: {{ $isPembayaranComplete ? 'var(--stainaa-green)' : ($isUjianComplete ? 'var(--stainaa-gold)' : '#94a3b8') }};">
                    @if($isPembayaranComplete)
                        Lunas
                    @elseif(($totalTerverifikasi ?? 0) > 0)
                        Mengangsur
                    @elseif($isUjianComplete)
                        Belum Bayar
                    @else
                        Menunggu
                    @endif
                </small>
            </div>
        </div>

        {{-- STEP 4: PENGUMUMAN --}}
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 h-100 d-flex flex-column align-items-center justify-content-center"
                 style="{{ $isPengumumanLulus ? 'background-color: var(--stainaa-green-light); border: 1px solid var(--stainaa-green);' : 'background-color: #f8fafc; border: 1px solid #e2e8f0;' }}">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2" 
                     style="width: 38px; height: 38px; min-width: 38px; {{ $isPengumumanLulus ? 'background-color: var(--stainaa-green); color: var(--stainaa-white);' : 'background-color: #f1f5f9; color: #cbd5e1;' }}">
                    <i class="bi {{ $isPengumumanLulus ? 'bi-award-fill' : 'bi-hourglass-split' }}"></i>
                </div>
                <div class="fw-bold small text-dark lh-sm d-flex align-items-center justify-content-center text-center" style="min-height: 2.4rem;">
                    4. Pengumuman
                </div>
                <small class="d-flex align-items-center justify-content-center text-center mt-1 lh-sm {{ $isPengumumanLulus ? 'fw-semibold' : '' }}" 
                       style="min-height: 1.8rem; color: {{ $isPengumumanLulus ? 'var(--stainaa-green)' : '#94a3b8' }};">
                    {{ $isPengumumanLulus ? 'Diterima' : 'Menunggu Approve' }}
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Main Action Cards Grid -->
<div class="row g-4 mb-4">
    <!-- Card 1: Formulir & Berkas -->
    <div class="col-md-6 col-lg-4">
        <div class="card card-pmb card-pmb-hover h-100 p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="rounded-3 p-2 bg-success-subtle text-success">
                    <i class="bi bi-file-earmark-person fs-4"></i>
                </div>
                @if($isPengumumanLulus)
                    <span class="badge bg-secondary"><i class="bi bi-lock-fill me-1"></i> Dikunci</span>
                @elseif($approve->status_formulir === 'selesai')
                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Selesai</span>
                @else
                    <span class="badge bg-danger"><i class="bi bi-exclamation-circle me-1"></i> Belum Selesai</span>
                @endif
            </div>
            <h5 class="fw-bold text-dark mb-2">Formulir &amp; Berkas</h5>
            <p class="text-muted small mb-3">
                Lengkapi biodata pribadi, data alamat asal, data orang tua/wali, serta unggah berkas persyaratan (Foto, KTP, KK, Ijazah, Suket Santri).
            </p>
            <div class="mt-auto">
                @if($canAccessFormulir)
                    <a href="{{ route('pmb.formulir') }}" class="btn btn-outline-success w-100 fw-semibold rounded-3">
                        <i class="bi bi-pencil-square me-1"></i> {{ $approve->status_formulir === 'selesai' ? 'Perbarui Formulir' : 'Lengkapi Formulir' }}
                    </a>
                @else
                    <button type="button" class="btn btn-disabled-locked w-100 fw-semibold rounded-3" disabled title="Akun Anda telah diterima, fitur Formulir dikunci">
                        <i class="bi bi-lock-fill me-1"></i> Formulir Dikunci
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Card 2: Pilihan Prodi & Seleksi -->
    <div class="col-md-6 col-lg-4">
        <div class="card card-pmb card-pmb-hover h-100 p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="rounded-3 p-2 bg-primary-subtle text-primary">
                    <i class="bi bi-mortarboard fs-4"></i>
                </div>
                @if($isPengumumanLulus)
                    <span class="badge bg-secondary"><i class="bi bi-lock-fill me-1"></i> Dikunci</span>
                @elseif($approve->status_seleksi === 'selesai')
                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Lulus Seleksi</span>
                @elseif($seleksi)
                    <span class="badge bg-info text-dark"><i class="bi bi-clock-history me-1"></i> Menunggu Approve</span>
                @else
                    <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i> Wajib Ujian</span>
                @endif
            </div>
            <h5 class="fw-bold text-dark mb-2">Pilihan Prodi &amp; Ujian</h5>
            <p class="text-muted small mb-2">
                Pilih program studi yang Anda minati dan kerjakan soal tes seleksi masuk online STAINAA.
            </p>
            @if($seleksi)
                <div class="bg-light p-2 rounded-2 small mb-3 border">
                    <div class="d-flex justify-content-between">
                        <span>Nilai Ujian:</span>
                        <strong class="text-success">{{ $seleksi->score }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Benar / Salah:</span>
                        <span>{{ $seleksi->total_benar }} / {{ $seleksi->total_salah }}</span>
                    </div>
                </div>
            @endif
            <div class="mt-auto">
                @if($canAccessUjian)
                    <a href="{{ route('pmb.seleksi') }}" class="btn btn-outline-primary w-100 fw-semibold rounded-3">
                        <i class="bi bi-journal-check me-1"></i> {{ $seleksi ? 'Lihat Hasil Seleksi' : 'Pilih Prodi & Ujian' }}
                    </a>
                @else
                    <button type="button" class="btn btn-disabled-locked w-100 fw-semibold rounded-3" disabled title="{{ $isPengumumanLulus ? 'Akun Anda telah diterima, fitur Seleksi dikunci' : 'Selesaikan Formulir & Berkas terlebih dahulu' }}">
                        <i class="bi bi-lock-fill me-1"></i> {{ $isPengumumanLulus ? 'Seleksi Dikunci' : ($seleksi ? 'Lihat Hasil Seleksi' : 'Pilih Prodi & Ujian') }}
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Card 3: Pembayaran -->
    <div class="col-md-6 col-lg-4">
        <div class="card card-pmb card-pmb-hover h-100 p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="rounded-3 p-2 bg-warning-subtle text-warning-emphasis">
                    <i class="bi bi-credit-card-2-front fs-4"></i>
                </div>
                @php
                    $hasProsesBayar = isset($transaksi) && $transaksi->where('status_transaksi', 'proses')->count() > 0;
                    $hasSelesaiSebagian = isset($transaksi) && $transaksi->where('status_transaksi', 'selesai')->count() > 0;
                    $hasDitolakBayar = isset($transaksi) && $transaksi->where('status_transaksi', 'ditolak')->count() > 0;
                @endphp
                @if($isPengumumanLulus && $isPembayaranComplete)
                    <span class="badge bg-secondary"><i class="bi bi-lock-fill me-1"></i> Lunas &amp; Dikunci</span>
                @elseif($isPembayaranComplete)
                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Lunas</span>
                @elseif($hasDitolakBayar)
                    <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i> Perlu Unggah Ulang</span>
                @elseif($hasProsesBayar)
                    <span class="badge bg-info text-dark"><i class="bi bi-clock-history me-1"></i> Menunggu Validasi</span>
                @elseif($hasSelesaiSebagian)
                    <span class="badge bg-primary"><i class="bi bi-layers me-1"></i> Mengangsur</span>
                @else
                    <span class="badge bg-warning text-dark"><i class="bi bi-hourglass me-1"></i> Belum Bayar</span>
                @endif
            </div>
            <h5 class="fw-bold text-dark mb-2">Pembayaran Pendaftaran</h5>
            <p class="text-muted small mb-3">
                Unduh bukti pendaftaran, lakukan pembayaran di Lembaga Keuangan Nurul Abror Al-Robbaniyin, dan unggah bukti pembayaran Anda.
            </p>
            <div class="mt-auto">
                @if($canAccessPembayaran)
                    <a href="{{ route('pmb.pembayaran') }}" class="btn btn-outline-warning text-dark w-100 fw-semibold rounded-3">
                        <i class="bi bi-cash-stack me-1"></i> {{ $isPengumumanLulus ? 'Lunasi Sisa Tagihan' : 'Kelola Pembayaran' }}
                    </a>
                @else
                    <button type="button" class="btn btn-disabled-locked w-100 fw-semibold rounded-3" disabled title="{{ ($isPengumumanLulus && $isPembayaranComplete) ? 'Pembayaran telah lunas & akun diterima' : 'Selesaikan Seleksi & Ujian terlebih dahulu' }}">
                        <i class="bi bi-lock-fill me-1"></i> {{ ($isPengumumanLulus && $isPembayaranComplete) ? 'Pembayaran Dikunci (Lunas)' : 'Kelola Pembayaran' }}
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Bottom Section: Announcement -->
<div class="row g-4">
    <!-- Announcements from tb_pmb_informasi -->
    <div class="col-12">
        <div class="card card-pmb p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-bell-fill text-warning me-2"></i>Pengumuman &amp; Notifikasi PMB
                </h6>
                <span class="badge bg-secondary-subtle text-secondary rounded-pill">{{ $informasi->count() }} Informasi</span>
            </div>

            @forelse($informasi as $info)
                <div class="border-start border-3 border-success ps-3 py-2 mb-3 bg-light rounded-end">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-bold text-dark">{{ $info->judul }}</span>
                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>{{ $info->tanggal }}</small>
                    </div>
                    <p class="mb-0 text-muted small" style="white-space: pre-line;">{{ $info->isi }}</p>
                </div>
            @empty
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-chat-left-dots fs-3 d-block mb-2 text-secondary"></i>
                    Belum ada informasi terbaru untuk akun Anda.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function copyCredential(text, btn) {
        navigator.clipboard.writeText(text).then(function () {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check2"></i> Tersalin';
            btn.classList.replace('btn-outline-success', 'btn-success');
            setTimeout(() => {
                btn.innerHTML = orig;
                btn.classList.replace('btn-success', 'btn-outline-success');
            }, 2000);
        });
    }
</script>
@endpush
