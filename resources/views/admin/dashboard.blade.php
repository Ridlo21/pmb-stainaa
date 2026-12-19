@extends('layouts.admin')

@section('title', 'Dashboard Administrator')
@section('page-title', 'Dashboard Utama')

@push('styles')
<style>
    /* Welcome Banner */
    .admin-welcome-banner {
        background: linear-gradient(135deg, var(--stainaa-green) 0%, #157347 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 1.75rem 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 10px 25px rgba(11, 107, 58, 0.15);
        position: relative;
        overflow: hidden;
    }

    .admin-welcome-banner::after {
        content: '';
        position: absolute;
        right: -30px;
        bottom: -30px;
        width: 180px;
        height: 180px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.12) 0%, rgba(255, 255, 255, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    /* Metric Cards */
    .metric-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid rgba(var(--stainaa-dark-rgb), 0.06);
        padding: 1.5rem;
        box-shadow: 0 4px 16px rgba(var(--stainaa-dark-rgb), 0.03);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .metric-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(var(--stainaa-dark-rgb), 0.07);
    }

    .metric-icon-box {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        margin-bottom: 1rem;
    }

    .metric-value {
        font-size: 2rem;
        font-weight: 800;
        color: var(--stainaa-dark);
        line-height: 1.1;
        margin-bottom: 0.25rem;
    }

    .metric-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--stainaa-gray);
        margin-bottom: 0;
    }

    /* Action Shortcuts */
    .action-shortcut {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid rgba(var(--stainaa-dark-rgb), 0.06);
        padding: 1.25rem 1rem;
        text-align: center;
        text-decoration: none;
        color: var(--stainaa-dark);
        transition: all 0.2s ease;
        display: block;
        height: 100%;
    }

    .action-shortcut:hover {
        background: var(--stainaa-green-light);
        border-color: var(--stainaa-green);
        color: var(--stainaa-green);
        transform: translateY(-2px);
    }

    .action-shortcut i {
        font-size: 1.6rem;
        display: block;
        margin-bottom: 0.5rem;
        color: var(--stainaa-green);
    }

    .action-shortcut span {
        font-size: 0.82rem;
        font-weight: 600;
    }

    /* Dashboard Data Cards */
    .admin-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid rgba(var(--stainaa-dark-rgb), 0.06);
        box-shadow: 0 4px 16px rgba(var(--stainaa-dark-rgb), 0.03);
        margin-bottom: 1.75rem;
        overflow: hidden;
    }

    .admin-card-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid rgba(var(--stainaa-dark-rgb), 0.06);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .admin-card-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--stainaa-dark);
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .admin-table {
        margin-bottom: 0;
        font-size: 0.86rem;
    }

    .admin-table thead th {
        background-color: #fafbfc;
        color: var(--stainaa-gray);
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.72rem;
        letter-spacing: 0.5px;
        border-bottom: 1px solid rgba(var(--stainaa-dark-rgb), 0.08);
        padding: 0.9rem 1.25rem;
    }

    .admin-table tbody td {
        padding: 0.9rem 1.25rem;
        vertical-align: middle;
        border-bottom: 1px solid rgba(var(--stainaa-dark-rgb), 0.04);
    }

    .admin-table tbody tr:hover {
        background-color: #f8faf9;
    }

    .avatar-initial {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background-color: var(--stainaa-green-light);
        color: var(--stainaa-green);
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
    }

    .badge-status {
        padding: 0.35rem 0.65rem;
        border-radius: 6px;
        font-size: 0.72rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }

    .badge-selesai {
        background-color: #d1e7dd;
        color: #0f5132;
    }

    .badge-belum {
        background-color: #f8d7da;
        color: #842029;
    }

    .badge-menunggu {
        background-color: #fff3cd;
        color: #664d03;
    }
</style>
@endpush

@section('content')
<!-- Welcome Banner -->
<div class="admin-welcome-banner">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <h3 class="fw-bold mb-1">Selamat Datang, {{ Auth::user()->nama ?? 'Administrator' }}! 👋</h3>
            <p class="mb-0 opacity-75" style="font-size: 0.92rem;">
                Panel Administrasi Penerimaan Mahasiswa Baru STAINAA Tahun Akademik {{ date('Y') }}/{{ date('Y') + 1 }}.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
            <span class="badge bg-white text-dark px-3 py-2 rounded-pill shadow-sm" style="font-size: 0.8rem;">
                <i class="bi bi-calendar3 me-1 text-success"></i> {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
            </span>
        </div>
    </div>
</div>

<!-- 4 Key Metrics Cards -->
<div class="row g-3 mb-4">
    <!-- Total Pendaftar -->
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card">
            <div class="d-flex align-items-center justify-content-between">
                <div class="metric-icon-box" style="background-color: #e8f5e9; color: #2e7d32;">
                    <i class="bi bi-people-fill"></i>
                </div>
                <span class="badge bg-light text-dark fw-normal" style="font-size: 0.72rem;">Total Akun</span>
            </div>
            <div>
                <div class="metric-value">{{ number_format($totalPendaftar, 0, ',', '.') }}</div>
                <div class="metric-label">Total Calon Mahasiswa</div>
            </div>
        </div>
    </div>

    <!-- Formulir Terisi -->
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card">
            <div class="d-flex align-items-center justify-content-between">
                <div class="metric-icon-box" style="background-color: #e3f2fd; color: #1565c0;">
                    <i class="bi bi-file-earmark-text-fill"></i>
                </div>
                <span class="badge bg-light text-primary fw-normal" style="font-size: 0.72rem;">
                    {{ $totalPendaftar > 0 ? round(($formulirSelesai / $totalPendaftar) * 100) : 0 }}% Lengkap
                </span>
            </div>
            <div>
                <div class="metric-value">{{ number_format($formulirSelesai, 0, ',', '.') }}</div>
                <div class="metric-label">Formulir Selesai Diisi</div>
            </div>
        </div>
    </div>

    <!-- Pembayaran Terverifikasi -->
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card">
            <div class="d-flex align-items-center justify-content-between">
                <div class="metric-icon-box" style="background-color: #fff8e1; color: #f57f17;">
                    <i class="bi bi-credit-card-2-front-fill"></i>
                </div>
                <span class="badge bg-light text-warning fw-normal" style="font-size: 0.72rem;">
                    {{ $totalPendaftar > 0 ? round(($pembayaranSelesai / $totalPendaftar) * 100) : 0 }}% Selesai
                </span>
            </div>
            <div>
                <div class="metric-value">{{ number_format($pembayaranSelesai, 0, ',', '.') }}</div>
                <div class="metric-label">Pembayaran Terverifikasi</div>
            </div>
        </div>
    </div>

    <!-- Lulus Seleksi -->
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card">
            <div class="d-flex align-items-center justify-content-between">
                <div class="metric-icon-box" style="background-color: #f3e5f5; color: #7b1fa2;">
                    <i class="bi bi-award-fill"></i>
                </div>
                <span class="badge bg-light text-purple fw-normal" style="font-size: 0.72rem;">Diterima</span>
            </div>
            <div>
                <div class="metric-value">{{ number_format($lulusSeleksi, 0, ',', '.') }}</div>
                <div class="metric-label">Kelulusan Disetujui</div>
            </div>
        </div>
    </div>
</div>

<!-- Main Row: Data Table (Left) & Sidebar Stats (Right) -->
<div class="row g-4">
    <!-- Left Column: Quick Actions & Recent Table -->
    <div class="col-lg-8">
        <!-- Quick Action Shortcuts -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <a href="{{ url('admin/pendaftar') }}" class="action-shortcut">
                    <i class="bi bi-person-lines-fill"></i>
                    <span>Data Pendaftar</span>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ url('admin/verifikasi') }}" class="action-shortcut">
                    <i class="bi bi-file-earmark-check-fill"></i>
                    <span>Verifikasi Berkas</span>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('admin.pembayaran.transaksi') }}" class="action-shortcut">
                    <i class="bi bi-cash-coin"></i>
                    <span>Konfirmasi Bayar</span>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ url('admin/laporan') }}" class="action-shortcut">
                    <i class="bi bi-printer-fill"></i>
                    <span>Cetak Laporan</span>
                </a>
            </div>
        </div>

        <!-- Tabel Pendaftar Terbaru -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h5 class="admin-card-title">
                    <i class="bi bi-clock-history text-success"></i> 10 Pendaftar Terbaru (Formulir Selesai)
                </h5>
                <a href="{{ url('admin/pendaftar') }}" class="btn btn-sm btn-outline-success rounded-pill px-3" style="font-size: 0.78rem;">
                    Lihat Semua ({{ $formulirSelesai }}) <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table admin-table align-middle">
                    <thead>
                        <tr>
                            <th>Calon Mahasiswa</th>
                            <th>Token / ID</th>
                            <th>Program Studi</th>
                            <th>Formulir</th>
                            <th>Bayar</th>
                            <th>Seleksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendaftarTerbaru as $maba)
                            @php
                                $statusFormulir = $maba->approve->status_formulir ?? 'belum';
                                $statusBayar = $maba->approve->status_pembayaran ?? 'belum';
                                $statusSeleksi = $maba->approve->status_seleksi ?? 'belum';
                                $prodiNama = $maba->seleksiProdi->prodiPrimer->nama_prodi ?? 'Belum Pilih';
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-initial">
                                            {{ strtoupper(substr($maba->nama, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $maba->nama }}</div>
                                            <small class="text-muted" style="font-size: 0.74rem;">{{ $maba->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <code class="text-muted font-monospace" style="font-size: 0.78rem;">
                                        {{ $maba->token ?: 'ID-'.$maba->id_pmb }}
                                    </code>
                                </td>
                                <td>
                                    <span class="text-dark" style="font-size: 0.82rem;">{{ $prodiNama }}</span>
                                </td>
                                <td>
                                    @if($statusFormulir === 'selesai')
                                        <span class="badge-status badge-selesai"><i class="bi bi-check-circle-fill"></i> Lengkap</span>
                                    @else
                                        <span class="badge-status badge-belum"><i class="bi bi-hourglass-split"></i> Belum</span>
                                    @endif
                                </td>
                                <td>
                                    @if($statusBayar === 'selesai')
                                        <span class="badge-status badge-selesai"><i class="bi bi-check-circle-fill"></i> Lunas</span>
                                    @else
                                        <span class="badge-status badge-belum"><i class="bi bi-hourglass-split"></i> Belum</span>
                                    @endif
                                </td>
                                <td>
                                    @if($statusSeleksi === 'selesai')
                                        <span class="badge-status badge-selesai"><i class="bi bi-check-circle-fill"></i> Selesai</span>
                                    @else
                                        <span class="badge-status badge-menunggu"><i class="bi bi-dash-circle"></i> Pending</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    Belum ada data pendaftar calon mahasiswa.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Column: Prodi Distribution & Info -->
    <div class="col-lg-4">
        <!-- Statistik Peminatan Prodi -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h5 class="admin-card-title">
                    <i class="bi bi-pie-chart-fill text-success"></i> Peminatan Prodi
                </h5>
            </div>
            <div class="p-3">
                @forelse($prodiStats as $stat)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold text-dark" style="font-size: 0.84rem;">
                                {{ $stat['nama'] }} ({{ $stat['jenjang'] }})
                            </span>
                            <span class="badge bg-light text-dark fw-bold" style="font-size: 0.74rem;">
                                {{ $stat['count'] }} pendaftar ({{ $stat['percentage'] }}%)
                            </span>
                        </div>
                        <div class="progress" style="height: 7px; border-radius: 4px; background-color: #e9ecef;">
                            <div class="progress-bar" 
                                 role="progressbar" 
                                 style="width: {{ $stat['percentage'] }}%; background-color: var(--stainaa-green);" 
                                 aria-valuenow="{{ $stat['percentage'] }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Belum ada data program studi aktif.</p>
                @endforelse
            </div>
        </div>

        <!-- Status & Informasi Sistem PMB -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h5 class="admin-card-title">
                    <i class="bi bi-info-circle-fill text-success"></i> Info Sistem PMB
                </h5>
            </div>
            <div class="p-3">
                <ul class="list-unstyled mb-0" style="font-size: 0.84rem;">
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Tahun Akademik</span>
                        <span class="fw-bold text-dark">{{ date('Y') }}/{{ date('Y') + 1 }}</span>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Status Gelombang</span>
                        <span class="badge bg-success">Gelombang I (Aktif)</span>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Portal PMB</span>
                        <a href="{{ url('/') }}" target="_blank" class="text-success text-decoration-none fw-semibold">
                            pmb-stainaa.stainaa.ac.id <i class="bi bi-box-arrow-up-right" style="font-size: 0.7rem;"></i>
                        </a>
                    </li>
                    <li class="d-flex justify-content-between py-2">
                        <span class="text-muted">Status Database</span>
                        <span class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> Terhubung</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
