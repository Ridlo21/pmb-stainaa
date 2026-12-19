@extends('layouts.admin')

@section('title', 'Pengaturan Nominal Pembayaran')
@section('page-title', 'Pembayaran — Pengaturan Nominal & Angsuran')

@push('styles')
<style>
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
        flex-wrap: wrap;
        gap: 1rem;
    }

    .admin-card-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--stainaa-dark);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .metric-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid rgba(var(--stainaa-dark-rgb), 0.06);
        padding: 1.25rem 1.5rem;
        box-shadow: 0 4px 16px rgba(var(--stainaa-dark-rgb), 0.03);
        height: 100%;
        display: flex;
        align-items: center;
        gap: 1.15rem;
    }

    .metric-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
    }

    .nav-tabs-custom {
        border-bottom: 2px solid rgba(var(--stainaa-dark-rgb), 0.08);
        gap: 0.5rem;
    }

    .nav-tabs-custom .nav-link {
        border: none;
        border-bottom: 3px solid transparent;
        color: var(--stainaa-gray);
        font-weight: 600;
        padding: 0.75rem 1.25rem;
        font-size: 0.9rem;
        transition: all 0.2s ease;
    }

    .nav-tabs-custom .nav-link:hover {
        color: var(--stainaa-green);
        border-bottom-color: rgba(11, 107, 58, 0.3);
    }

    .nav-tabs-custom .nav-link.active {
        color: var(--stainaa-green);
        background: transparent;
        border-bottom-color: var(--stainaa-green);
    }

    .admin-table {
        margin: 0;
        width: 100%;
    }

    .admin-table thead th {
        background-color: #f8faf9;
        color: var(--stainaa-gray);
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid rgba(var(--stainaa-dark-rgb), 0.08);
        padding: 0.9rem 1.25rem;
        white-space: nowrap;
    }

    .admin-table tbody td {
        padding: 1rem 1.25rem;
        vertical-align: middle;
        border-bottom: 1px solid rgba(var(--stainaa-dark-rgb), 0.04);
        font-size: 0.85rem;
    }

    .admin-table tbody tr:hover {
        background-color: #fbfdfc;
    }

    .action-btn-group {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.3rem;
        padding: 0.28rem 0.62rem;
        font-size: 0.76rem;
        font-weight: 600;
        border-radius: 7px;
        border: 1px solid transparent;
        text-decoration: none;
        transition: all 0.15s ease-in-out;
        white-space: nowrap;
        line-height: 1.25;
        cursor: pointer;
    }

    .btn-action-edit {
        background-color: #fffbeb;
        color: #b45309;
        border-color: #fde68a;
    }
    .btn-action-edit:hover {
        background-color: #d97706;
        color: #ffffff;
        border-color: #d97706;
        box-shadow: 0 2px 6px rgba(217, 119, 6, 0.25);
        transform: translateY(-1px);
    }

    .btn-action-delete {
        background-color: #fff1f2;
        color: #e11d48;
        border-color: #fecdd3;
    }
    .btn-action-delete:hover {
        background-color: #e11d48;
        color: #ffffff;
        border-color: #e11d48;
        box-shadow: 0 2px 6px rgba(225, 29, 72, 0.25);
        transform: translateY(-1px);
    }
</style>
@endpush

@section('content')
<div class="container-fluid p-0">
    <!-- Navigation Tabs (2 Cabang Menu Pembayaran) -->
    <ul class="nav nav-tabs nav-tabs-custom mb-4">
        <li class="nav-item">
            <a class="nav-link active" href="{{ route('admin.pembayaran') }}">
                <i class="bi bi-sliders2 me-2"></i>Pengaturan Nominal Biaya
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.pembayaran.transaksi') }}">
                <i class="bi bi-receipt-cutoff me-2"></i>Data Transaksi User
                @if($pendingTransaksiCount > 0)
                    <span class="badge bg-warning text-dark rounded-pill ms-1">{{ $pendingTransaksiCount }}</span>
                @endif
            </a>
        </li>
    </ul>

    @if(!$tarifTahunIni)
        <div class="alert alert-warning border-0 shadow-sm rounded-3 d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill fs-5 text-warning"></i>
                <div>
                    <strong>Perhatian:</strong> Pengaturan biaya pembayaran aktif untuk tahun sekarang (<strong>{{ $tahunSekarang }}</strong>) belum tersedia.
                    Silakan tambahkan atau aktifkan nominal biaya tahun {{ $tahunSekarang }} agar calon mahasiswa dapat melakukan pembayaran.
                </div>
            </div>
            <button type="button" class="btn btn-warning btn-sm rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahPembayaran">
                <i class="bi bi-plus-circle me-1"></i> Atur Biaya {{ $tahunSekarang }}
            </button>
        </div>
    @endif

    <!-- Metric Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon-box bg-success-subtle text-success">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark">
                        {{ $tarifAktif ? 'Rp ' . number_format((int) $tarifAktif->jumlah_pembayaran, 0, ',', '.') : 'Belum Diatur' }}
                    </h5>
                    <span class="text-muted small fw-medium">
                        Total Biaya Aktif {{ $tarifAktif ? '(' . $tarifAktif->tahun . ')' : '(' . $tahunSekarang . ')' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon-box bg-primary-subtle text-primary">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark">
                        {{ $tarifAktif ? 'Rp ' . number_format((int) $tarifAktif->minimal_pembayaran, 0, ',', '.') : '-' }}
                    </h5>
                    <span class="text-muted small fw-medium">Wajib Pembayaran Pertama</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon-box bg-warning-subtle text-warning">
                    <i class="bi bi-layers-fill"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark">
                        @if($tarifAktif)
                            {{ (int) $tarifAktif->jumlah_ansuran > 1 ? 'Maks. ' . $tarifAktif->jumlah_ansuran . 'x Angsuran' : 'Bayar Langsung (1x)' }}
                        @else
                            -
                        @endif
                    </h5>
                    <span class="text-muted small fw-medium">Batas Angsuran Aktif</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon-box bg-info-subtle text-info">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark">{{ $pengaturanAktif }} / {{ $totalPengaturan }}</h5>
                    <span class="text-muted small fw-medium">Tarif Aktif / Total Data</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Card: Daftar Pengaturan Nominal Pembayaran -->
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h5 class="admin-card-title">
                    <i class="bi bi-currency-exchange text-success"></i> Pengaturan Nominal Biaya Pendaftaran PMB
                </h5>
                <small class="text-muted">Atur total biaya pendaftaran, nominal wajib pembayaran pertama, dan batas maksimal angsuran sesuai tahun pendaftaran.</small>
            </div>
            <div>
                <button type="button" class="btn btn-success btn-sm rounded-pill px-3 py-2 fw-semibold shadow-sm d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTambahPembayaran">
                    <i class="bi bi-plus-circle-fill"></i> Tambah Pengaturan Biaya
                </button>
            </div>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="p-3 bg-light border-bottom">
            <form action="{{ route('admin.pembayaran') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Cari tahun atau kode pembayaran..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- Semua Status --</option>
                        <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="tidak" {{ request('status') == 'tidak' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 w-100">Filter</button>
                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('admin.pembayaran') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-2" title="Reset Filter">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Table Data -->
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 60px;" class="text-center">No</th>
                        <th>Tahun & Kode</th>
                        <th>Total Nominal Biaya</th>
                        <th>Wajib Bayar Pertama</th>
                        <th class="text-center">Metode / Angsuran</th>
                        <th class="text-center">Transaksi</th>
                        <th class="text-center" style="width: 120px;">Status</th>
                        <th class="text-center" style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembayaranList as $index => $item)
                        @php
                            $totalBiaya = (int) $item->jumlah_pembayaran;
                            $minBayar = (int) $item->minimal_pembayaran;
                            $ansuran = max(1, (int) $item->jumlah_ansuran);
                            $persenAwal = $totalBiaya > 0 ? round(($minBayar / $totalBiaya) * 100) : 0;
                            $isTahunIni = ((string) $item->tahun === (string) $tahunSekarang);
                        @endphp
                        <tr>
                            <td class="text-center fw-bold text-muted">{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-bold text-dark fs-6">Tahun {{ $item->tahun }}</span>
                                    @if($isTahunIni)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill" style="font-size: 0.68rem;">Tahun Sekarang</span>
                                    @endif
                                </div>
                                <span class="badge bg-light text-secondary border font-monospace mt-1" style="font-size: 0.7rem;">
                                    {{ $item->kode_pembayaran }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark fs-6">Rp {{ number_format($totalBiaya, 0, ',', '.') }}</div>
                                <small class="text-muted">Total tagihan penuh (100%)</small>
                            </td>
                            <td>
                                <div class="fw-bold text-primary">Rp {{ number_format($minBayar, 0, ',', '.') }}</div>
                                <small class="text-muted">{{ $persenAwal }}% dari total biaya</small>
                            </td>
                            <td class="text-center">
                                @if($ansuran > 1 && $minBayar < $totalBiaya)
                                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle rounded-pill px-3 py-1 fw-semibold">
                                        <i class="bi bi-layers me-1"></i> Langsung / Maks. {{ $ansuran }}x Angsuran
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-3 py-1 fw-semibold">
                                        <i class="bi bi-check2-all me-1"></i> Bayar Langsung (1x Lunas)
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border rounded-pill px-2.5 py-1 fw-semibold">
                                    {{ $item->transaksi_submitted_count }} transaksi
                                </span>
                            </td>
                            <td class="text-center">
                                <form action="{{ route('admin.pembayaran.toggle', $item->id_pembayaran) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="border-0 bg-transparent p-0" title="Klik untuk mengubah status">
                                        @if($item->status === 'aktif')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 fw-semibold" style="cursor: pointer; font-size: 0.72rem;">
                                                <i class="bi bi-check-circle-fill me-1"></i> Aktif
                                            </span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-2.5 py-1 fw-semibold" style="cursor: pointer; font-size: 0.72rem;">
                                                <i class="bi bi-dash-circle me-1"></i> Nonaktif
                                            </span>
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td class="text-center">
                                <div class="action-btn-group">
                                    <button type="button" class="btn-action btn-action-edit btn-edit-pembayaran"
                                            data-id="{{ $item->id_pembayaran }}"
                                            data-tahun="{{ $item->tahun }}"
                                            data-jumlah="{{ $totalBiaya }}"
                                            data-minimal="{{ $minBayar }}"
                                            data-ansuran="{{ $ansuran }}"
                                            data-status="{{ $item->status }}"
                                            title="Edit Pengaturan Biaya">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>

                                    <button type="button" class="btn-action btn-action-delete btn-delete-pembayaran"
                                            data-id="{{ $item->id_pembayaran }}"
                                            data-tahun="{{ $item->tahun }}"
                                            data-count="{{ $item->transaksi_submitted_count }}"
                                            title="Hapus Pengaturan Biaya">
                                        <i class="bi bi-trash3-fill"></i> Hapus
                                    </button>

                                    <form id="formDeletePembayaran-{{ $item->id_pembayaran }}" action="{{ route('admin.pembayaran.destroy', $item->id_pembayaran) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-cash-coin fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                Belum ada data pengaturan biaya pembayaran. Silakan klik tombol <strong>Tambah Pengaturan Biaya</strong> di atas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Pengaturan Pembayaran -->
<div class="modal fade" id="modalTambahPembayaran" tabindex="-1" aria-labelledby="modalTambahPembayaranLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-success text-white py-3">
                <h6 class="modal-title fw-bold" id="modalTambahPembayaranLabel">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Pengaturan Nominal Pembayaran
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.pembayaran.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Tahun Pendaftaran <span class="text-danger">*</span></label>
                            <input type="number" name="tahun" class="form-control rounded-3" min="2020" max="2099" value="{{ old('tahun', $tahunSekarang) }}" required>
                            <small class="text-muted" style="font-size: 0.72rem;">Default tahun sekarang ({{ $tahunSekarang }}).</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Status Pengaturan <span class="text-danger">*</span></label>
                            <select name="status" class="form-select rounded-3" required>
                                <option value="aktif" selected>Aktif (Berlaku Sekarang)</option>
                                <option value="tidak">Nonaktif (Disimpan)</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold small text-dark">Total Harga / Nominal Biaya (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold">Rp</span>
                                <input type="number" id="add_jumlah_pembayaran" name="jumlah_pembayaran" class="form-control" min="1000" step="1000" value="{{ old('jumlah_pembayaran', 2000000) }}" placeholder="Contoh: 2000000" required>
                            </div>
                            <div class="small text-success fw-semibold mt-1" id="add_jumlah_preview">Rp 2.000.000</div>
                        </div>

                        <div class="col-md-5">
                            <label class="form-label fw-semibold small text-dark">Maksimal Angsuran <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" id="add_jumlah_ansuran" name="jumlah_ansuran" class="form-control" min="1" max="12" value="{{ old('jumlah_ansuran', 3) }}" required>
                                <span class="input-group-text bg-light small">Kali</span>
                            </div>
                            <small class="text-muted" style="font-size: 0.72rem;">Isi <strong>1</strong> jika hanya boleh bayar langsung.</small>
                        </div>

                        <div class="col-md-7">
                            <label class="form-label fw-semibold small text-dark">Wajib Pembayaran Pertama (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold">Rp</span>
                                <input type="number" id="add_minimal_pembayaran" name="minimal_pembayaran" class="form-control" min="1000" step="1000" value="{{ old('minimal_pembayaran', 1000000) }}" placeholder="Contoh: 1000000" required>
                            </div>
                            <div class="small text-primary fw-semibold mt-1" id="add_minimal_preview">Rp 1.000.000</div>
                        </div>
                    </div>

                    <div class="alert alert-light border small mt-3 mb-0 rounded-3">
                        <i class="bi bi-info-circle-fill text-success me-1"></i>
                        Calon mahasiswa dapat memilih <strong>Bayar Langsung (Lunas)</strong> atau <strong>Berangsur</strong> hingga batas maksimal di atas. Pada metode berangsur, <strong>pembayaran pertama wajib sesuai nominal yang ditentukan di sini</strong>.
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold">
                        <i class="bi bi-save me-1"></i> Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Pengaturan Pembayaran -->
<div class="modal fade" id="modalEditPembayaran" tabindex="-1" aria-labelledby="modalEditPembayaranLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-warning py-3 text-dark">
                <h6 class="modal-title fw-bold" id="modalEditPembayaranLabel">
                    <i class="bi bi-pencil-square me-1"></i> Edit Pengaturan Nominal Pembayaran
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditPembayaran" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Tahun Pendaftaran <span class="text-danger">*</span></label>
                            <input type="number" id="edit_tahun" name="tahun" class="form-control rounded-3" min="2020" max="2099" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Status Pengaturan <span class="text-danger">*</span></label>
                            <select id="edit_status" name="status" class="form-select rounded-3" required>
                                <option value="aktif">Aktif (Berlaku Sekarang)</option>
                                <option value="tidak">Nonaktif (Disimpan)</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold small text-dark">Total Harga / Nominal Biaya (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold">Rp</span>
                                <input type="number" id="edit_jumlah_pembayaran" name="jumlah_pembayaran" class="form-control" min="1000" step="1000" required>
                            </div>
                            <div class="small text-success fw-semibold mt-1" id="edit_jumlah_preview">Rp 0</div>
                        </div>

                        <div class="col-md-5">
                            <label class="form-label fw-semibold small text-dark">Maksimal Angsuran <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" id="edit_jumlah_ansuran" name="jumlah_ansuran" class="form-control" min="1" max="12" required>
                                <span class="input-group-text bg-light small">Kali</span>
                            </div>
                            <small class="text-muted" style="font-size: 0.72rem;">Isi <strong>1</strong> untuk lunas langsung saja.</small>
                        </div>

                        <div class="col-md-7">
                            <label class="form-label fw-semibold small text-dark">Wajib Pembayaran Pertama (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold">Rp</span>
                                <input type="number" id="edit_minimal_pembayaran" name="minimal_pembayaran" class="form-control" min="1000" step="1000" required>
                            </div>
                            <div class="small text-primary fw-semibold mt-1" id="edit_minimal_preview">Rp 0</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning rounded-pill px-4 fw-semibold text-dark">
                        <i class="bi bi-save me-1"></i> Perbarui Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function formatRupiah(val) {
        const num = parseInt(val || 0, 10);
        if (isNaN(num)) return 'Rp 0';
        return 'Rp ' + num.toLocaleString('id-ID');
    }

    function bindModalSync(prefix) {
        const totalEl = document.getElementById(`${prefix}_jumlah_pembayaran`);
        const minEl = document.getElementById(`${prefix}_minimal_pembayaran`);
        const ansuranEl = document.getElementById(`${prefix}_jumlah_ansuran`);
        const totalPrev = document.getElementById(`${prefix}_jumlah_preview`);
        const minPrev = document.getElementById(`${prefix}_minimal_preview`);

        function sync() {
            const total = parseInt(totalEl.value || 0, 10);
            const ansuran = parseInt(ansuranEl.value || 1, 10);

            if (ansuran <= 1) {
                minEl.value = total;
                minEl.readOnly = true;
                minEl.classList.add('bg-light');
            } else {
                minEl.readOnly = false;
                minEl.classList.remove('bg-light');
                if (total > 0) {
                    minEl.max = total;
                }
            }

            totalPrev.textContent = formatRupiah(totalEl.value);
            minPrev.textContent = formatRupiah(minEl.value) + (ansuran <= 1 ? ' (Otomatis sama dengan total biaya)' : '');
        }

        totalEl.addEventListener('input', sync);
        minEl.addEventListener('input', sync);
        ansuranEl.addEventListener('input', sync);
        sync();

        return sync;
    }

    document.addEventListener('DOMContentLoaded', function () {
        bindModalSync('add');
        const syncEdit = bindModalSync('edit');

        const modalEdit = new bootstrap.Modal(document.getElementById('modalEditPembayaran'));
        const formEdit = document.getElementById('formEditPembayaran');

        document.querySelectorAll('.btn-edit-pembayaran').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.dataset.id;
                formEdit.action = `/admin/pembayaran/${id}`;
                document.getElementById('edit_tahun').value = this.dataset.tahun;
                document.getElementById('edit_jumlah_pembayaran').value = this.dataset.jumlah;
                document.getElementById('edit_minimal_pembayaran').value = this.dataset.minimal;
                document.getElementById('edit_jumlah_ansuran').value = this.dataset.ansuran;
                document.getElementById('edit_status').value = this.dataset.status;

                syncEdit();
                modalEdit.show();
            });
        });

        document.querySelectorAll('.btn-delete-pembayaran').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.dataset.id;
                const tahun = this.dataset.tahun;
                const count = parseInt(this.dataset.count || 0, 10);
                const formDelete = document.getElementById(`formDeletePembayaran-${id}`);

                if (count > 0 && typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Tidak Dapat Dihapus',
                        html: `Pengaturan biaya tahun <strong>${tahun}</strong> sudah memiliki <strong>${count} transaksi</strong> dari pendaftar. Nonaktifkan saja statusnya jika sudah tidak digunakan.`,
                        icon: 'info',
                        confirmButtonColor: '#0B6B3A',
                        confirmButtonText: 'Mengerti'
                    });
                    return;
                }

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Hapus Pengaturan Biaya?',
                        html: `<p class="text-muted small mb-0">Apakah Anda yakin ingin menghapus pengaturan nominal pembayaran untuk tahun <strong>${tahun}</strong>?</p>`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="bi bi-trash-fill me-1"></i> Ya, Hapus',
                        cancelButtonText: 'Batal',
                        reverseButtons: true,
                        customClass: {
                            confirmButton: 'px-4 py-2 rounded-pill fw-semibold',
                            cancelButton: 'px-4 py-2 rounded-pill'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            formDelete.submit();
                        }
                    });
                } else if (confirm(`Hapus pengaturan biaya tahun ${tahun}?`)) {
                    formDelete.submit();
                }
            });
        });
    });
</script>
@endpush
