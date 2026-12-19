@extends('layouts.admin')

@section('title', 'Data Transaksi Pembayaran User')
@section('page-title', 'Pembayaran — Data Transaksi Calon Mahasiswa')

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
        padding: 0.9rem 1.15rem;
        white-space: nowrap;
    }

    .admin-table tbody td {
        padding: 0.95rem 1.15rem;
        vertical-align: middle;
        border-bottom: 1px solid rgba(var(--stainaa-dark-rgb), 0.04);
        font-size: 0.84rem;
    }

    .admin-table tbody tr:hover {
        background-color: #fbfdfc;
    }

    .action-btn-group {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        flex-wrap: wrap;
        justify-content: center;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.28rem;
        padding: 0.28rem 0.58rem;
        font-size: 0.74rem;
        font-weight: 600;
        border-radius: 7px;
        border: 1px solid transparent;
        text-decoration: none;
        transition: all 0.15s ease-in-out;
        white-space: nowrap;
        line-height: 1.25;
        cursor: pointer;
    }

    .btn-action-info {
        background-color: #f0f9ff;
        color: #0284c7;
        border-color: #bae6fd;
    }
    .btn-action-info:hover {
        background-color: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
    }

    .btn-action-approve {
        background-color: #ecfdf5;
        color: #059669;
        border-color: #a7f3d0;
    }
    .btn-action-approve:hover {
        background-color: #059669;
        color: #ffffff;
        border-color: #059669;
    }

    .btn-action-reject {
        background-color: #fff1f2;
        color: #e11d48;
        border-color: #fecdd3;
    }
    .btn-action-reject:hover {
        background-color: #e11d48;
        color: #ffffff;
        border-color: #e11d48;
    }
</style>
@endpush

@section('content')
<div class="container-fluid p-0">
    <!-- Navigation Tabs (2 Cabang Menu Pembayaran) -->
    <ul class="nav nav-tabs nav-tabs-custom mb-4">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.pembayaran') }}">
                <i class="bi bi-sliders2 me-2"></i>Pengaturan Nominal Biaya
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" href="{{ route('admin.pembayaran.transaksi') }}">
                <i class="bi bi-receipt-cutoff me-2"></i>Data Transaksi User
                @if($pendingTransaksiCount > 0)
                    <span class="badge bg-warning text-dark rounded-pill ms-1">{{ $pendingTransaksiCount }}</span>
                @endif
            </a>
        </li>
    </ul>

    <!-- Metric Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon-box bg-success-subtle text-success">
                    <i class="bi bi-cash-coin"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Rp {{ number_format($totalDanaTerverifikasi, 0, ',', '.') }}</h5>
                    <span class="text-muted small fw-medium">Total Dana Terverifikasi</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon-box bg-warning-subtle text-warning">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0 text-dark">{{ $pendingTransaksiCount }}</h4>
                    <span class="text-muted small fw-medium">Menunggu Verifikasi</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon-box bg-primary-subtle text-primary">
                    <i class="bi bi-patch-check-fill"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0 text-dark">{{ $verifiedTransaksiCount }}</h4>
                    <span class="text-muted small fw-medium">Transaksi Terverifikasi</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon-box bg-info-subtle text-info">
                    <i class="bi bi-person-check-fill"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0 text-dark">{{ $totalPesertaLunas }}</h4>
                    <span class="text-muted small fw-medium">Calon Maba Lunas</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Card: Daftar Transaksi Pembayaran User -->
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h5 class="admin-card-title">
                    <i class="bi bi-receipt-cutoff text-success"></i> Data Hasil Transaksi Pembayaran Calon Mahasiswa
                </h5>
                <small class="text-muted">Periksa bukti pembayaran dari Lembaga Keuangan Nurul Abror Al-Robbaniyin, validasi pembayaran angsuran maupun lunas langsung, dan pantau sisa tagihan peserta.</small>
            </div>
            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2 fw-semibold">
                <i class="bi bi-calendar-check me-1"></i> Periode Tahun {{ $tahunSekarang ?? date('Y') }}
            </span>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="p-3 bg-light border-bottom">
            <form action="{{ route('admin.pembayaran.transaksi') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-6">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama, token, email, atau kode transaksi..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- Semua Status --</option>
                        <option value="proses" {{ request('status') == 'proses' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Terverifikasi (Selesai)</option>
                        <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 w-100">Filter</button>
                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('admin.pembayaran.transaksi') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-2" title="Reset Filter">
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
                        <th style="width: 50px;" class="text-center">No</th>
                        <th>Calon Mahasiswa</th>
                        <th>Detail Transaksi</th>
                        <th>Nominal & Progres</th>
                        <th>Tanggal & Bukti</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="width: 210px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksiList as $index => $tx)
                        @php
                            $u = $tx->user;
                            $prodiNama = optional(optional(optional($u)->seleksiProdi)->prodiPrimer)->nama_prodi ?: '-';
                            $summary = $userSummaries[$tx->token] ?? [
                                'total_tagihan' => $tx->pembayaran ? (int) $tx->pembayaran->jumlah_pembayaran : 0,
                                'terverifikasi' => 0,
                                'proses' => 0,
                                'sisa_verifikasi' => 0,
                                'is_lunas' => false,
                                'max_angsuran' => $tx->pembayaran ? max(1, (int) $tx->pembayaran->jumlah_ansuran) : 1,
                            ];
                            $nom = is_numeric($tx->nominal) ? (int) $tx->nominal : 0;
                            $isLunasLangsung = ((int) $tx->pembayaran_ke === 1 && $summary['total_tagihan'] > 0 && $nom >= $summary['total_tagihan']);
                            $buktiUrl = $tx->bukti_transaksi ? asset('uploads/pmb/pembayaran/' . $tx->bukti_transaksi) : '';
                            $isPdf = $tx->bukti_transaksi && str_ends_with(strtolower($tx->bukti_transaksi), '.pdf');
                        @endphp
                        <tr>
                            <td class="text-center fw-bold text-muted">{{ $transaksiList->firstItem() + $index }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $u ? $u->nama : 'User Tidak Ditemukan' }}</div>
                                <div class="small text-muted">{{ $prodiNama }}</div>
                                <span class="badge bg-light text-dark border font-monospace mt-1" style="font-size: 0.68rem;">
                                    Token: {{ $tx->token }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-1 flex-wrap mb-1">
                                    @if($isLunasLangsung)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">
                                            <i class="bi bi-lightning-charge-fill me-1"></i>Bayar Langsung (Lunas)
                                        </span>
                                    @else
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">
                                            Angsuran Ke-{{ $tx->pembayaran_ke }} / {{ $summary['max_angsuran'] }}
                                        </span>
                                    @endif
                                    @if($tx->pembayaran)
                                        <span class="badge bg-light text-secondary border" style="font-size: 0.68rem;">Th. {{ $tx->pembayaran->tahun }}</span>
                                    @endif
                                </div>
                                <div class="small font-monospace text-muted">Kode: {{ $tx->kode_transaksi ?: '-' }}</div>
                                @if($tx->keterangan)
                                    <div class="small text-muted text-truncate" style="max-width: 220px;" title="{{ $tx->keterangan }}">
                                        <i class="bi bi-chat-left-text me-1"></i>{{ $tx->keterangan }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-dark fs-6">Rp {{ number_format($nom, 0, ',', '.') }}</div>
                                @if($summary['total_tagihan'] > 0)
                                    <div class="small text-muted">
                                        Terverifikasi: <strong class="text-success">Rp {{ number_format($summary['terverifikasi'], 0, ',', '.') }}</strong> / Rp {{ number_format($summary['total_tagihan'], 0, ',', '.') }}
                                    </div>
                                    @if($summary['is_lunas'])
                                        <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.68rem;">
                                            <i class="bi bi-check-all me-1"></i>Tagihan Lunas
                                        </span>
                                    @else
                                        <small class="text-danger fw-semibold" style="font-size: 0.72rem;">
                                            Sisa: Rp {{ number_format($summary['sisa_verifikasi'], 0, ',', '.') }}
                                        </small>
                                    @endif
                                @endif
                            </td>
                            <td>
                                <div class="small text-dark mb-1">
                                    <i class="bi bi-calendar3 me-1 text-muted"></i>{{ $tx->tanggal_transaksi ?: '-' }}
                                </div>
                                @if($buktiUrl)
                                    <button type="button"
                                            class="btn btn-outline-primary btn-sm rounded-pill py-0 px-2 btn-preview-bukti"
                                            style="font-size: 0.74rem;"
                                            data-url="{{ $buktiUrl }}"
                                            data-pdf="{{ $isPdf ? '1' : '0' }}"
                                            data-title="Bukti Pembayaran Ke-{{ $tx->pembayaran_ke }} — {{ $u ? $u->nama : $tx->token }}"
                                            data-nominal="Rp {{ number_format($nom, 0, ',', '.') }}">
                                        <i class="bi {{ $isPdf ? 'bi-file-earmark-pdf-fill' : 'bi-image' }} me-1"></i> Lihat Bukti
                                    </button>
                                @else
                                    <span class="text-muted small">Tidak ada file</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($tx->status_transaksi === 'selesai')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 fw-semibold">
                                        <i class="bi bi-check-circle-fill me-1"></i> Terverifikasi
                                    </span>
                                @elseif($tx->status_transaksi === 'proses')
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2.5 py-1 fw-semibold">
                                        <i class="bi bi-clock-fill me-1"></i> Menunggu
                                    </span>
                                @elseif($tx->status_transaksi === 'ditolak')
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2.5 py-1 fw-semibold">
                                        <i class="bi bi-x-circle-fill me-1"></i> Ditolak
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-1">
                                        {{ ucfirst($tx->status_transaksi) }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="action-btn-group">
                                    <button type="button"
                                            class="btn-action btn-action-info btn-detail-user"
                                            data-token="{{ $tx->token }}"
                                            title="Lihat Seluruh Riwayat Pembayaran Peserta">
                                        <i class="bi bi-clock-history"></i> Riwayat
                                    </button>

                                    @if($tx->status_transaksi !== 'selesai')
                                        <button type="button"
                                                class="btn-action btn-action-approve btn-verifikasi-tx"
                                                data-id="{{ $tx->id_transaksi }}"
                                                data-nama="{{ $u ? $u->nama : $tx->token }}"
                                                data-ke="{{ $tx->pembayaran_ke }}"
                                                data-nominal="Rp {{ number_format($nom, 0, ',', '.') }}"
                                                title="Verifikasi / Setujui Pembayaran">
                                            <i class="bi bi-check-lg"></i> Setujui
                                        </button>
                                    @endif

                                    @if($tx->status_transaksi !== 'ditolak')
                                        <button type="button"
                                                class="btn-action btn-action-reject btn-tolak-tx"
                                                data-id="{{ $tx->id_transaksi }}"
                                                data-nama="{{ $u ? $u->nama : $tx->token }}"
                                                data-ke="{{ $tx->pembayaran_ke }}"
                                                data-nominal="Rp {{ number_format($nom, 0, ',', '.') }}"
                                                title="Tolak Bukti Pembayaran">
                                            <i class="bi bi-x-lg"></i> Tolak
                                        </button>
                                    @endif
                                </div>

                                <form id="formVerifikasi-{{ $tx->id_transaksi }}" action="{{ route('admin.pembayaran.transaksi.verifikasi', $tx->id_transaksi) }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                                <form id="formTolak-{{ $tx->id_transaksi }}" action="{{ route('admin.pembayaran.transaksi.tolak', $tx->id_transaksi) }}" method="POST" class="d-none">
                                    @csrf
                                    <input type="hidden" name="alasan_penolakan" id="alasanTolak-{{ $tx->id_transaksi }}" value="">
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-receipt fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                Belum ada data transaksi pembayaran dari calon mahasiswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transaksiList->hasPages())
            <div class="p-3 border-top">
                {{ $transaksiList->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Preview Bukti Transfer -->
<div class="modal fade" id="modalPreviewBukti" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white py-3">
                <div>
                    <h6 class="modal-title fw-bold mb-0" id="previewBuktiTitle">Bukti Transfer</h6>
                    <small class="text-white-50" id="previewBuktiNominal"></small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3 bg-light text-center" id="previewBuktiBody" style="min-height: 260px;">
            </div>
            <div class="modal-footer bg-white border-0 py-2">
                <a href="#" id="previewBuktiOpenNew" target="_blank" class="btn btn-primary btn-sm rounded-pill px-3">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Buka di Tab Baru
                </a>
                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Riwayat Pembayaran Lengkap per Peserta -->
<div class="modal fade" id="modalDetailUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-success text-white py-3">
                <h6 class="modal-title fw-bold">
                    <i class="bi bi-person-vcard-fill me-1"></i> Riwayat Pembayaran: <span id="detailUserNama">-</span>
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="detailUserBody">
                <div class="text-center py-4 text-muted">
                    <div class="spinner-border spinner-border-sm text-success me-2"></div> Memuat data riwayat pembayaran...
                </div>
            </div>
            <div class="modal-footer bg-light border-0 py-2">
                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function fmtRp(n) {
        return 'Rp ' + parseInt(n || 0, 10).toLocaleString('id-ID');
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Preview Bukti Modal
        const modalPreview = new bootstrap.Modal(document.getElementById('modalPreviewBukti'));
        document.querySelectorAll('.btn-preview-bukti').forEach(btn => {
            btn.addEventListener('click', function () {
                const url = this.dataset.url;
                const isPdf = this.dataset.pdf === '1';
                document.getElementById('previewBuktiTitle').textContent = this.dataset.title;
                document.getElementById('previewBuktiNominal').textContent = 'Nominal: ' + this.dataset.nominal;
                document.getElementById('previewBuktiOpenNew').href = url;

                const body = document.getElementById('previewBuktiBody');
                if (isPdf) {
                    body.innerHTML = `<iframe src="${url}" style="width:100%;height:500px;border:0;border-radius:8px;"></iframe>`;
                } else {
                    body.innerHTML = `<img src="${url}" alt="Bukti Transfer" class="img-fluid rounded-3 shadow-sm" style="max-height:520px;object-fit:contain;">`;
                }
                modalPreview.show();
            });
        });

        // Verifikasi Transaksi
        document.querySelectorAll('.btn-verifikasi-tx').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.dataset.id;
                const nama = this.dataset.nama;
                const ke = this.dataset.ke;
                const nominal = this.dataset.nominal;
                const form = document.getElementById(`formVerifikasi-${id}`);

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Verifikasi Pembayaran?',
                        html: `Setujui <strong>Pembayaran Ke-${ke}</strong> dari <strong>${nama}</strong> sebesar <strong class="text-success">${nominal}</strong>?`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#0B6B3A',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="bi bi-check-circle me-1"></i> Ya, Verifikasi',
                        cancelButtonText: 'Batal',
                        reverseButtons: true
                    }).then(res => {
                        if (res.isConfirmed) form.submit();
                    });
                } else if (confirm(`Verifikasi pembayaran ke-${ke} dari ${nama} sebesar ${nominal}?`)) {
                    form.submit();
                }
            });
        });

        // Tolak Transaksi dengan Alasan
        document.querySelectorAll('.btn-tolak-tx').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.dataset.id;
                const nama = this.dataset.nama;
                const ke = this.dataset.ke;
                const nominal = this.dataset.nominal;
                const form = document.getElementById(`formTolak-${id}`);
                const alasanInput = document.getElementById(`alasanTolak-${id}`);

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Tolak Bukti Pembayaran?',
                        html: `<p class="small text-muted mb-2">Tolak <strong>Pembayaran Ke-${ke}</strong> dari <strong>${nama}</strong> (${nominal}). Pendaftar akan diminta mengunggah ulang bukti pembayaran dari Lembaga Keuangan.</p>`,
                        input: 'text',
                        inputLabel: 'Alasan Penolakan (opsional)',
                        inputPlaceholder: 'Contoh: Foto kwitansi buram / nominal pembayaran tidak sesuai',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="bi bi-x-circle me-1"></i> Tolak Pembayaran',
                        cancelButtonText: 'Batal',
                        reverseButtons: true
                    }).then(res => {
                        if (res.isConfirmed) {
                            alasanInput.value = res.value || '';
                            form.submit();
                        }
                    });
                } else {
                    const reason = prompt(`Alasan menolak pembayaran ke-${ke} dari ${nama}:`);
                    if (reason !== null) {
                        alasanInput.value = reason;
                        form.submit();
                    }
                }
            });
        });

        // Detail Riwayat Pembayaran User (AJAX Modal)
        const modalDetail = new bootstrap.Modal(document.getElementById('modalDetailUser'));
        document.querySelectorAll('.btn-detail-user').forEach(btn => {
            btn.addEventListener('click', function () {
                const token = this.dataset.token;
                const body = document.getElementById('detailUserBody');
                document.getElementById('detailUserNama').textContent = 'Memuat...';
                body.innerHTML = `<div class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-success me-2"></div> Memuat data riwayat pembayaran...</div>`;
                modalDetail.show();

                fetch(`/admin/pembayaran/transaksi/user/${token}`)
                    .then(r => r.json())
                    .then(res => {
                        if (!res.success) {
                            body.innerHTML = `<div class="alert alert-danger small mb-0">Gagal memuat riwayat pembayaran.</div>`;
                            return;
                        }
                        const d = res.data;
                        document.getElementById('detailUserNama').textContent = d.user.nama;

                        let rows = '';
                        if (d.transaksi.length === 0) {
                            rows = `<tr><td colspan="6" class="text-center text-muted py-3">Belum ada transaksi.</td></tr>`;
                        } else {
                            d.transaksi.forEach(t => {
                                let badge = `<span class="badge bg-secondary">${t.status_transaksi}</span>`;
                                if (t.status_transaksi === 'selesai') badge = `<span class="badge bg-success">Terverifikasi</span>`;
                                else if (t.status_transaksi === 'proses') badge = `<span class="badge bg-warning text-dark">Menunggu</span>`;
                                else if (t.status_transaksi === 'ditolak') badge = `<span class="badge bg-danger">Ditolak</span>`;

                                const buktiLink = t.bukti_url
                                    ? `<a href="${t.bukti_url}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill py-0 px-2" style="font-size:0.72rem;"><i class="bi bi-receipt me-1"></i>Bukti</a>`
                                    : '-';

                                rows += `<tr>
                                    <td class="fw-semibold">${t.metode_label}<div class="small text-muted font-monospace">${t.kode_transaksi}</div></td>
                                    <td class="small">${t.tanggal_transaksi}</td>
                                    <td class="fw-bold text-dark">${fmtRp(t.nominal)}</td>
                                    <td>${buktiLink}</td>
                                    <td>${badge}</td>
                                    <td class="small text-muted">${t.keterangan}</td>
                                </tr>`;
                            });
                        }

                        body.innerHTML = `
                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <div class="p-3 bg-light rounded-3 border h-100 small">
                                        <div class="fw-bold text-dark mb-1">${d.user.nama}</div>
                                        <div class="text-muted">Token: <code class="text-dark">${d.user.token}</code></div>
                                        <div class="text-muted">Email: ${d.user.email}</div>
                                        <div class="text-muted">Prodi: ${d.user.prodi}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 bg-light rounded-3 border h-100 small">
                                        <div class="d-flex justify-content-between mb-1"><span>Tarif Tahun ${d.tarif.tahun}:</span><strong>${fmtRp(d.tarif.total_tagihan)}</strong></div>
                                        <div class="d-flex justify-content-between mb-1"><span>Wajib Bayar 1 / Maks. Angsuran:</span><span>${fmtRp(d.tarif.minimal_pembayaran)} / ${d.tarif.max_angsuran}x</span></div>
                                        <div class="d-flex justify-content-between mb-1"><span>Terverifikasi:</span><strong class="text-success">${fmtRp(d.ringkasan.total_terverifikasi)}</strong></div>
                                        <div class="d-flex justify-content-between"><span>Sisa Tagihan:</span><strong class="${d.ringkasan.is_lunas ? 'text-success' : 'text-danger'}">${d.ringkasan.is_lunas ? 'LUNAS' : fmtRp(d.ringkasan.sisa_verifikasi)}</strong></div>
                                    </div>
                                </div>
                            </div>
                            <h6 class="fw-bold small text-dark mb-2"><i class="bi bi-list-ul text-success me-1"></i> Rincian Pembayaran Peserta:</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Pembayaran</th>
                                            <th>Tanggal</th>
                                            <th>Nominal</th>
                                            <th>Bukti</th>
                                            <th>Status</th>
                                            <th>Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>${rows}</tbody>
                                </table>
                            </div>
                        `;
                    })
                    .catch(() => {
                        body.innerHTML = `<div class="alert alert-danger small mb-0">Terjadi kesalahan saat memuat data.</div>`;
                    });
            });
        });
    });
</script>
@endpush
