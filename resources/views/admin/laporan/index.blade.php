@extends('layouts.admin')

@section('title', 'Laporan & Cetak PMB')
@section('page-title', 'Laporan & Cetak Data PMB')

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
        flex-wrap: wrap;
        gap: 1rem;
    }

    .admin-card-title {
        font-size: 1.02rem;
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
        padding: 1.2rem 1.4rem;
        box-shadow: 0 4px 16px rgba(var(--stainaa-dark-rgb), 0.03);
        height: 100%;
        display: flex;
        align-items: center;
        gap: 1.05rem;
    }

    .metric-icon-box {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
    }

    /* Elegant 4-Column Segmented Tab Navigation */
    .laporan-tabs-wrap {
        background: #ffffff;
        border-radius: 14px;
        padding: 0.45rem;
        border: 1px solid rgba(var(--stainaa-dark-rgb), 0.06);
        box-shadow: 0 4px 14px rgba(var(--stainaa-dark-rgb), 0.035);
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.4rem;
        margin-bottom: 1.5rem;
    }

    .laporan-tab-item {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        padding: 0.7rem 0.75rem;
        border-radius: 10px;
        text-decoration: none;
        color: #495057;
        font-size: 0.83rem;
        font-weight: 600;
        transition: all 0.2s ease;
        text-align: center;
        line-height: 1.2;
    }

    .laporan-tab-item:hover {
        background-color: #edf7f1;
        color: var(--stainaa-green);
    }

    .laporan-tab-item.active {
        background: linear-gradient(135deg, var(--stainaa-green) 0%, #15803d 100%);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(11, 107, 58, 0.24);
    }

    .laporan-tab-count {
        font-size: 0.68rem;
        font-weight: 700;
        padding: 0.14rem 0.48rem;
        border-radius: 99px;
        background-color: #eef2f0;
        color: #495057;
    }

    .laporan-tab-item.active .laporan-tab-count {
        background-color: rgba(255, 255, 255, 0.22);
        color: #ffffff;
    }

    @media (max-width: 991.98px) {
        .laporan-tabs-wrap {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    .admin-table {
        margin: 0;
        width: 100%;
    }

    .admin-table thead th {
        background-color: #f8faf9;
        color: var(--stainaa-gray);
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid rgba(var(--stainaa-dark-rgb), 0.08);
        padding: 0.85rem 1rem;
        white-space: nowrap;
    }

    .admin-table tbody td,
    .admin-table tfoot td {
        padding: 0.85rem 1rem;
        vertical-align: middle;
        border-bottom: 1px solid rgba(var(--stainaa-dark-rgb), 0.04);
        font-size: 0.83rem;
    }
</style>
@endpush

@section('content')
@php
    $exportParams = array_filter([
        'tab' => $activeTab,
        'tahun' => $tahunDipilih,
        'search' => $search,
        'prodi' => $filterProdi,
        'jk' => $filterJk,
        'status_bayar' => $filterBayar,
        'status_kelulusan' => $filterKelulusan,
    ], fn ($v) => $v !== '' && $v !== null);
@endphp

<div class="container-fluid p-0">
    <!-- Top Control Bar: Periode Tahun + Cetak PDF & Export Excel -->
    <div class="admin-card p-3 px-4 mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <form action="{{ route('admin.laporan') }}" method="GET" class="d-flex align-items-center gap-2 flex-wrap m-0">
                <input type="hidden" name="tab" value="{{ $activeTab }}">
                <label class="fw-bold small text-dark mb-0"><i class="bi bi-calendar3 text-success me-1"></i> Periode Laporan:</label>
                <select name="tahun" class="form-select form-select-sm rounded-pill px-3 fw-semibold" style="width: auto; min-width: 170px;" onchange="this.form.submit()">
                    @foreach($tahunList as $th)
                        <option value="{{ $th }}" {{ (string) $tahunDipilih === (string) $th ? 'selected' : '' }}>
                            Tahun {{ $th }} {{ (string) $th === (string) $tahunSekarang ? '(Tahun Ini)' : '(Arsip)' }}
                        </option>
                    @endforeach
                </select>
            </form>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.laporan.cetak', $exportParams) }}" target="_blank" rel="opener" onclick="window.open(this.href, '_blank'); return false;" class="btn btn-success btn-sm rounded-pill px-3 py-2 fw-semibold shadow-sm">
                    <i class="bi bi-printer-fill me-1"></i> Cetak / Simpan PDF Resmi
                </a>
                <a href="{{ route('admin.laporan.export', $exportParams) }}" class="btn btn-outline-success btn-sm rounded-pill px-3 py-2 fw-semibold">
                    <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel (.xlsx)
                </a>
            </div>
        </div>
    </div>

    <!-- Metric Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon-box bg-primary-subtle text-primary">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0 text-dark">{{ $summary['total_pendaftar'] }}</h4>
                    <span class="text-muted small fw-medium">Total Pendaftar ({{ $tahunDipilih }})</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon-box bg-success-subtle text-success">
                    <i class="bi bi-award-fill"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0 text-dark">{{ $summary['diterima'] }}</h4>
                    <span class="text-muted small fw-medium">Diterima &amp; Ber-NIM</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon-box bg-info-subtle text-info">
                    <i class="bi bi-cash-coin"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Rp {{ number_format($summary['dana_terverifikasi'], 0, ',', '.') }}</h5>
                    <span class="text-muted small fw-medium">Dana Masuk Terverifikasi</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon-box bg-warning-subtle text-warning">
                    <i class="bi bi-exclamation-circle-fill"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Rp {{ number_format($summary['total_piutang'], 0, ',', '.') }}</h5>
                    <span class="text-muted small fw-medium">Sisa Angsuran ({{ $summary['mengangsur'] }} maba)</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 4-Tab Segmented Navigation -->
    <nav class="laporan-tabs-wrap" aria-label="Jenis Laporan PMB">
        <a class="laporan-tab-item {{ $activeTab === 'pendaftar' ? 'active' : '' }}" href="{{ route('admin.laporan', ['tab' => 'pendaftar', 'tahun' => $tahunDipilih]) }}">
            <i class="bi bi-person-lines-fill"></i>
            <span>Data Pendaftar</span>
            <span class="laporan-tab-count">{{ $summary['total_pendaftar'] }}</span>
        </a>
        <a class="laporan-tab-item {{ $activeTab === 'keuangan' ? 'active' : '' }}" href="{{ route('admin.laporan', ['tab' => 'keuangan', 'tahun' => $tahunDipilih]) }}">
            <i class="bi bi-wallet2"></i>
            <span>Keuangan &amp; Tunggakan</span>
        </a>
        <a class="laporan-tab-item {{ $activeTab === 'diterima' ? 'active' : '' }}" href="{{ route('admin.laporan', ['tab' => 'diterima', 'tahun' => $tahunDipilih]) }}">
            <i class="bi bi-patch-check-fill"></i>
            <span>Diterima &amp; Daftar NIM</span>
            <span class="laporan-tab-count">{{ $summary['diterima'] }}</span>
        </a>
        <a class="laporan-tab-item {{ $activeTab === 'statistik' ? 'active' : '' }}" href="{{ route('admin.laporan', ['tab' => 'statistik', 'tahun' => $tahunDipilih]) }}">
            <i class="bi bi-bar-chart-fill"></i>
            <span>Statistik per Prodi</span>
        </a>
    </nav>

    <!-- Main Report Card -->
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h5 class="admin-card-title">
                    <i class="bi bi-file-earmark-bar-graph-fill text-success"></i>
                    {{ $reportTitle }} — Tahun {{ $tahunDipilih }}
                </h5>
                <small class="text-muted">
                    @if($activeTab === 'pendaftar')
                        Menampilkan {{ $rows->count() }} data pendaftar sesuai filter.
                    @elseif($activeTab === 'keuangan')
                        Rekapitulasi pembayaran dari Lembaga Keuangan Nurul Abror Al-Robbaniyin dan sisa angsuran pendaftar.
                    @elseif($activeTab === 'diterima')
                        Daftar calon mahasiswa yang telah di-approve lengkap dengan NIM otomatis (siap untuk lampiran SK).
                    @else
                        Ringkasan jumlah pendaftar, jenis kelamin, kelulusan, dan realisasi pembayaran per program studi.
                    @endif
                </small>
            </div>
        </div>

        <!-- Filter Toolbar (untuk Tab 1, 2, 3) -->
        @if($activeTab !== 'statistik')
            <div class="p-3 bg-light border-bottom">
                <form action="{{ route('admin.laporan') }}" method="GET" class="row g-2 align-items-center">
                    <input type="hidden" name="tab" value="{{ $activeTab }}">
                    <input type="hidden" name="tahun" value="{{ $tahunDipilih }}">

                    <div class="col-md-3">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama, token, NIK, NIM..." value="{{ $search }}">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <select name="prodi" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">-- Semua Prodi --</option>
                            @foreach($prodis as $pr)
                                <option value="{{ $pr->id_prodi }}" {{ (string) $filterProdi === (string) $pr->id_prodi ? 'selected' : '' }}>{{ $pr->nama_prodi }}</option>
                            @endforeach
                        </select>
                    </div>

                    @if($activeTab === 'pendaftar' || $activeTab === 'diterima')
                        <div class="col-md-2">
                            <select name="jk" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">-- L / P --</option>
                                <option value="l" {{ $filterJk === 'l' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="p" {{ $filterJk === 'p' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                    @endif

                    <div class="col-md-2">
                        <select name="status_bayar" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">-- Status Bayar --</option>
                            <option value="lunas" {{ $filterBayar === 'lunas' ? 'selected' : '' }}>Lunas</option>
                            <option value="mengangsur" {{ $filterBayar === 'mengangsur' ? 'selected' : '' }}>Mengangsur</option>
                            <option value="belum" {{ $filterBayar === 'belum' ? 'selected' : '' }}>Belum Bayar</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-1">
                        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 w-100">Terapkan</button>
                        @if($search !== '' || $filterProdi !== '' || $filterJk !== '' || $filterBayar !== '' || $filterKelulusan !== '')
                            <a href="{{ route('admin.laporan', ['tab' => $activeTab, 'tahun' => $tahunDipilih]) }}" class="btn btn-outline-secondary btn-sm rounded-pill px-2" title="Reset Filter">
                                <i class="bi bi-arrow-clockwise"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        @endif

        <!-- Table Content by Active Tab -->
        <div class="table-responsive">
            @if($activeTab === 'pendaftar')
                <table class="table admin-table align-middle">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Token / Nama</th>
                            <th>NIK &amp; No. HP</th>
                            <th class="text-center">L/P</th>
                            <th>Program Studi</th>
                            <th class="text-center">CBT</th>
                            <th class="text-center">Pembayaran</th>
                            <th class="text-center">Kelulusan &amp; NIM</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $i => $r)
                            <tr>
                                <td class="text-center fw-bold text-muted">{{ $i + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $r['nama'] }}</div>
                                    <small class="text-muted font-monospace">{{ $r['token'] }}</small>
                                </td>
                                <td>
                                    <div class="small font-monospace">{{ $r['nik'] }}</div>
                                    <small class="text-muted">{{ $r['no_hp'] }}</small>
                                </td>
                                <td class="text-center fw-semibold">{{ strtoupper($r['jk'] ?: '-') }}</td>
                                <td>
                                    <div class="small fw-semibold text-dark">1. {{ $r['prodi_1_nama'] }}</div>
                                    <div class="small text-muted">2. {{ $r['prodi_2_nama'] }}</div>
                                </td>
                                <td class="text-center fw-bold text-primary">{{ $r['skor_cbt'] }}</td>
                                <td class="text-center">
                                    @if($r['status_bayar_key'] === 'lunas')
                                        <span class="badge bg-success-subtle text-success rounded-pill">Lunas</span>
                                    @elseif($r['status_bayar_key'] === 'mengangsur')
                                        <span class="badge bg-info-subtle text-info-emphasis rounded-pill">Mengangsur</span>
                                    @elseif($r['status_bayar_key'] === 'proses')
                                        <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill">Validasi</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary rounded-pill">Belum</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($r['is_approved'])
                                        <span class="badge bg-success rounded-pill d-inline-block mb-1">Diterima</span>
                                        <div class="small font-monospace fw-bold text-dark">{{ $r['nim'] }}</div>
                                    @else
                                        <span class="badge bg-light text-secondary border rounded-pill">Belum Approve</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center py-5 text-muted">Tidak ada data pendaftar pada periode/filter ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>

            @elseif($activeTab === 'keuangan')
                <table class="table admin-table align-middle">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Calon Mahasiswa</th>
                            <th>Program Studi</th>
                            <th class="text-end">Total Tagihan</th>
                            <th class="text-end">Terverifikasi</th>
                            <th class="text-end">Sisa Tagihan</th>
                            <th class="text-center">Status Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $i => $r)
                            <tr>
                                <td class="text-center fw-bold text-muted">{{ $i + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $r['nama'] }}</div>
                                    <small class="text-muted font-monospace">Token: {{ $r['token'] }} @if($r['nim'] !== '-') &bull; NIM: {{ $r['nim'] }} @endif</small>
                                </td>
                                <td class="small">{{ $r['prodi_fix_nama'] }}</td>
                                <td class="text-end">Rp {{ number_format($r['total_tagihan'], 0, ',', '.') }}</td>
                                <td class="text-end fw-bold text-success">Rp {{ number_format($r['total_terverifikasi'], 0, ',', '.') }}</td>
                                <td class="text-end fw-bold {{ $r['sisa_tagihan'] > 0 ? 'text-danger' : 'text-success' }}">
                                    Rp {{ number_format($r['sisa_tagihan'], 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    @if($r['status_bayar_key'] === 'lunas')
                                        <span class="badge bg-success-subtle text-success rounded-pill px-2.5">Lunas</span>
                                    @elseif($r['status_bayar_key'] === 'mengangsur')
                                        <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2.5">Mengangsur</span>
                                    @elseif($r['status_bayar_key'] === 'proses')
                                        <span class="badge bg-info-subtle text-info-emphasis rounded-pill px-2.5">Menunggu Validasi</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5">Belum Bayar</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center py-5 text-muted">Tidak ada data keuangan pada periode/filter ini.</td></tr>
                        @endforelse
                    </tbody>
                    @if($rows->isNotEmpty())
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td colspan="3" class="text-end">TOTAL ({{ $rows->count() }} Pendaftar):</td>
                                <td class="text-end">Rp {{ number_format($rows->sum('total_tagihan'), 0, ',', '.') }}</td>
                                <td class="text-end text-success">Rp {{ number_format($rows->sum('total_terverifikasi'), 0, ',', '.') }}</td>
                                <td class="text-end text-danger">Rp {{ number_format($rows->sum('sisa_tagihan'), 0, ',', '.') }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>

            @elseif($activeTab === 'diterima')
                <table class="table admin-table align-middle">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa Baru</th>
                            <th class="text-center">L/P</th>
                            <th>Program Studi Penetapan</th>
                            <th class="text-center">Skor CBT</th>
                            <th>Status Pembayaran</th>
                            <th>Tanggal Approve</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $i => $r)
                            <tr>
                                <td class="text-center fw-bold text-muted">{{ $i + 1 }}</td>
                                <td><span class="badge bg-dark text-warning font-monospace px-2.5 py-1">{{ $r['nim'] }}</span></td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $r['nama'] }}</div>
                                    <small class="text-muted">{{ $r['email'] }} &bull; {{ $r['no_hp'] }}</small>
                                </td>
                                <td class="text-center fw-semibold">{{ strtoupper($r['jk'] ?: '-') }}</td>
                                <td class="fw-semibold text-success">{{ $r['prodi_fix_nama'] }}</td>
                                <td class="text-center fw-bold text-primary">{{ $r['skor_cbt'] }}</td>
                                <td>
                                    @if($r['is_lunas'])
                                        <span class="badge bg-success-subtle text-success rounded-pill">Lunas</span>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill">Mengangsur</span>
                                        <div class="small text-danger fw-semibold">Sisa: Rp {{ number_format($r['sisa_tagihan'], 0, ',', '.') }}</div>
                                    @endif
                                </td>
                                <td class="small text-muted">{{ $r['tanggal_approve'] }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center py-5 text-muted">Belum ada mahasiswa yang di-approve pada periode/filter ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>

            @else
                <table class="table admin-table align-middle">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Program Studi</th>
                            <th class="text-center">Total Pendaftar</th>
                            <th class="text-center">Laki-laki</th>
                            <th class="text-center">Perempuan</th>
                            <th class="text-center">Diterima (NIM)</th>
                            <th class="text-center">Lunas</th>
                            <th class="text-center">Mengangsur</th>
                            <th class="text-end">Dana Terverifikasi</th>
                            <th class="text-end">Sisa Angsuran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($statistikProdi as $i => $st)
                            <tr>
                                <td class="text-center fw-bold text-muted">{{ $i + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $st['nama_prodi'] }}</div>
                                    <small class="text-muted">Jenjang {{ $st['jenjang'] }}</small>
                                </td>
                                <td class="text-center fw-bold">{{ $st['total'] }}</td>
                                <td class="text-center">{{ $st['laki'] }}</td>
                                <td class="text-center">{{ $st['perempuan'] }}</td>
                                <td class="text-center fw-bold text-success">{{ $st['diterima'] }}</td>
                                <td class="text-center">{{ $st['lunas'] }}</td>
                                <td class="text-center">{{ $st['mengangsur'] }}</td>
                                <td class="text-end fw-bold text-success">Rp {{ number_format($st['dana_terverifikasi'], 0, ',', '.') }}</td>
                                <td class="text-end fw-bold text-danger">Rp {{ number_format($st['sisa_tagihan'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="2" class="text-end">GRAND TOTAL:</td>
                            <td class="text-center">{{ collect($statistikProdi)->sum('total') }}</td>
                            <td class="text-center">{{ collect($statistikProdi)->sum('laki') }}</td>
                            <td class="text-center">{{ collect($statistikProdi)->sum('perempuan') }}</td>
                            <td class="text-center text-success">{{ collect($statistikProdi)->sum('diterima') }}</td>
                            <td class="text-center">{{ collect($statistikProdi)->sum('lunas') }}</td>
                            <td class="text-center">{{ collect($statistikProdi)->sum('mengangsur') }}</td>
                            <td class="text-end text-success">Rp {{ number_format(collect($statistikProdi)->sum('dana_terverifikasi'), 0, ',', '.') }}</td>
                            <td class="text-end text-danger">Rp {{ number_format(collect($statistikProdi)->sum('sisa_tagihan'), 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection
