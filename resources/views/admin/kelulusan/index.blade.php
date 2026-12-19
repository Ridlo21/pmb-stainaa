@extends('layouts.admin')

@section('title', 'Approve & Kelulusan Calon Mahasiswa')
@section('page-title', 'Approve & Penetapan Kelulusan Mahasiswa Baru')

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

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        padding: 0.36rem 0.8rem;
        font-size: 0.76rem;
        font-weight: 600;
        border-radius: 8px;
        border: 1px solid transparent;
        text-decoration: none;
        transition: all 0.15s ease-in-out;
        white-space: nowrap;
        cursor: pointer;
    }

    .btn-action-approve {
        background-color: #0B6B3A;
        color: #ffffff;
        border-color: #0B6B3A;
    }
    .btn-action-approve:hover {
        background-color: #08552e;
        color: #ffffff;
        box-shadow: 0 3px 10px rgba(11, 107, 58, 0.25);
        transform: translateY(-1px);
    }

    .prodi-choice-card {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.9rem 1rem;
        cursor: pointer;
        transition: all 0.2s ease;
        background: #ffffff;
        display: block;
    }

    .prodi-choice-card:hover {
        border-color: #198754;
        background-color: #f8fdf9;
    }

    .prodi-radio:checked + .prodi-choice-card {
        border-color: #0B6B3A;
        background-color: #e6f4ea;
        box-shadow: 0 4px 12px rgba(11, 107, 58, 0.12);
    }
</style>
@endpush

@section('content')
<div class="container-fluid p-0">
    <!-- Metric Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon-box bg-warning-subtle text-warning">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0 text-dark">{{ $totalSiapApprove }}</h4>
                    <span class="text-muted small fw-medium">Siap Di-Approve</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon-box bg-success-subtle text-success">
                    <i class="bi bi-patch-check-fill"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0 text-dark">{{ $totalSudahApprove }}</h4>
                    <span class="text-muted small fw-medium">Total Mahasiswa Diterima</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon-box bg-primary-subtle text-primary">
                    <i class="bi bi-cash-coin"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0 text-dark">{{ $totalLunasApproved }}</h4>
                    <span class="text-muted small fw-medium">Diterima (Pembayaran Lunas)</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon-box bg-info-subtle text-info">
                    <i class="bi bi-layers-fill"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0 text-dark">{{ $totalAngsurApproved }}</h4>
                    <span class="text-muted small fw-medium">Diterima (Masih Mengangsur)</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Format NIM -->
    <div class="alert alert-light border shadow-sm rounded-3 small d-flex align-items-start gap-2 mb-4">
        <i class="bi bi-info-circle-fill text-success fs-5"></i>
        <div>
            <strong>Ketentuan Approve &amp; NIM Otomatis (10 Digit):</strong>
            Calon mahasiswa yang sudah menyelesaikan Formulir, Ujian Seleksi, dan minimal <strong>pembayaran pertama terverifikasi</strong> (baik lunas langsung maupun angsuran pertama) dapat di-approve.
            Admin menetapkan Program Studi dari <strong>Pilihan 1 atau Pilihan 2</strong>, lalu sistem memindahkan data calon mahasiswa ke data mahasiswa di SIAKAD &amp; akun SIAMDOS dengan NIM otomatis.
        </div>
    </div>

    <!-- Main Card: Daftar Kandidat & Mahasiswa Diterima -->
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h5 class="admin-card-title">
                    <i class="bi bi-award-fill text-success"></i> Daftar Calon Mahasiswa Siap Approve &amp; Diterima
                </h5>
                <small class="text-muted">Pilih program studi yang sesuai (Pilihan 1 / Pilihan 2) dan approve untuk menerbitkan NIM otomatis serta akses SIAMDOS.</small>
            </div>
            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2 fw-semibold">
                <i class="bi bi-calendar-check me-1"></i> Periode Tahun {{ $tahunSekarang ?? date('Y') }}
            </span>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="p-3 bg-light border-bottom">
            <form action="{{ route('admin.kelulusan') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama, token, email, NIK..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status_approve" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- Semua Status Approve --</option>
                        <option value="tidak" {{ request('status_approve') == 'tidak' ? 'selected' : '' }}>Menunggu Approve</option>
                        <option value="setuju" {{ request('status_approve') == 'setuju' ? 'selected' : '' }}>Sudah Di-Approve (Diterima)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="prodi" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- Semua Program Studi --</option>
                        @foreach($prodis as $pr)
                            <option value="{{ $pr->id_prodi }}" {{ request('prodi') == $pr->id_prodi ? 'selected' : '' }}>{{ $pr->nama_prodi }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 w-100">Filter</button>
                    @if(request()->hasAny(['search', 'status_approve', 'prodi']))
                        <a href="{{ route('admin.kelulusan') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-2" title="Reset Filter">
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
                        <th>Pilihan Prodi &amp; Skor CBT</th>
                        <th>Status Pembayaran</th>
                        <th class="text-center">Status Approve &amp; NIM</th>
                        <th class="text-center" style="width: 190px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kandidatList as $index => $maba)
                        @php
                            $meta = $kandidatMeta[$maba->token] ?? [];
                            $isApproved = $maba->approve && $maba->approve->status === 'setuju';
                            $prodi1 = optional($maba->seleksiProdi)->prodiPrimer;
                            $prodi2 = optional($maba->seleksiProdi)->prodiSekunder;
                            $prodiAdmin = optional($maba->seleksiProdi)->prodiAdmin;
                            $skor = optional($maba->seleksi)->score;
                            $mhs = $meta['mahasiswa'] ?? null;
                            $isLunas = $meta['is_lunas'] ?? false;
                            $sisaTagihan = $meta['sisa_tagihan'] ?? 0;
                            $totalTerverifikasi = $meta['total_terverifikasi'] ?? 0;
                            $totalTagihan = $meta['total_tagihan'] ?? 0;
                        @endphp
                        <tr>
                            <td class="text-center fw-bold text-muted">{{ $kandidatList->firstItem() + $index }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $maba->nama }}</div>
                                <div class="small text-muted">{{ $maba->email }}</div>
                                <div class="d-flex flex-wrap gap-1 mt-1">
                                    <span class="badge bg-light text-dark border font-monospace" style="font-size: 0.68rem;">
                                        Token: {{ $maba->token }}
                                    </span>
                                    @if($maba->formulir && $maba->formulir->no_hp)
                                        <span class="badge bg-light text-secondary border" style="font-size: 0.68rem;">
                                            <i class="bi bi-whatsapp me-1 text-success"></i>{{ $maba->formulir->no_hp }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="small mb-1">
                                    <span class="badge bg-success-subtle text-success border border-success-subtle me-1">Pil. 1</span>
                                    <strong class="text-dark">{{ $prodi1 ? $prodi1->nama_prodi : '-' }}</strong>
                                </div>
                                <div class="small mb-1">
                                    <span class="badge bg-secondary-subtle text-secondary border me-1">Pil. 2</span>
                                    <span class="text-dark">{{ $prodi2 ? $prodi2->nama_prodi : '-' }}</span>
                                </div>
                                <div class="small text-muted">
                                    Nilai Ujian CBT: <strong class="text-primary">{{ $skor !== null ? $skor : '-' }}</strong>
                                    @if($isApproved && $prodiAdmin)
                                        &bull; Ditetapkan: <strong class="text-success">{{ $prodiAdmin->nama_prodi }}</strong>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($isLunas)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 fw-semibold mb-1">
                                        <i class="bi bi-check-circle-fill me-1"></i> Lunas Sepenuhnya
                                    </span>
                                @else
                                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle rounded-pill px-2.5 py-1 fw-semibold mb-1">
                                        <i class="bi bi-layers-fill me-1"></i> Mengangsur (Bayar Awal Sah)
                                    </span>
                                @endif
                                <div class="small text-muted">
                                    Terverifikasi: <strong class="text-dark">Rp {{ number_format($totalTerverifikasi, 0, ',', '.') }}</strong> / Rp {{ number_format($totalTagihan, 0, ',', '.') }}
                                </div>
                                @if(!$isLunas && $sisaTagihan > 0)
                                    <div class="small text-danger fw-semibold">
                                        Sisa Tagihan: Rp {{ number_format($sisaTagihan, 0, ',', '.') }}
                                    </div>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($isApproved)
                                    <span class="badge bg-success rounded-pill px-3 py-1 fw-semibold d-inline-block mb-1">
                                        <i class="bi bi-patch-check-fill me-1"></i> Diterima (Approved)
                                    </span>
                                    @if($mhs && $mhs->nim)
                                        <div class="mt-1">
                                            <span class="badge bg-dark text-warning font-monospace px-2.5 py-1" style="font-size: 0.78rem;">
                                                NIM: {{ $mhs->nim }}
                                            </span>
                                        </div>
                                    @endif
                                    @if($maba->approve && $maba->approve->tanggal_approve)
                                        <div class="text-muted mt-1" style="font-size: 0.7rem;">
                                            {{ $maba->approve->tanggal_approve }}
                                        </div>
                                    @endif
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-3 py-1 fw-semibold">
                                        <i class="bi bi-clock-fill me-1"></i> Menunggu Approve
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if(!$isApproved)
                                    <button type="button"
                                            class="btn-action btn-action-approve btn-open-approve"
                                            data-token="{{ $maba->token }}"
                                            data-nama="{{ $maba->nama }}"
                                            data-email="{{ $maba->email }}"
                                            data-skor="{{ $skor !== null ? $skor : '-' }}"
                                            data-tahun="{{ $meta['tahun_masuk'] ?? date('Y') }}"
                                            data-lunas="{{ $isLunas ? '1' : '0' }}"
                                            data-terverifikasi="{{ number_format($totalTerverifikasi, 0, ',', '.') }}"
                                            data-total="{{ number_format($totalTagihan, 0, ',', '.') }}"
                                            data-sisa="{{ number_format($sisaTagihan, 0, ',', '.') }}"
                                            data-prodi1-id="{{ $prodi1 ? $prodi1->id_prodi : '' }}"
                                            data-prodi1-nama="{{ $prodi1 ? $prodi1->nama_prodi : '-' }}"
                                            data-prodi1-nim="{{ $meta['preview_nim_1'] ?? '-' }}"
                                            data-prodi2-id="{{ $prodi2 ? $prodi2->id_prodi : '' }}"
                                            data-prodi2-nama="{{ $prodi2 ? $prodi2->nama_prodi : '-' }}"
                                            data-prodi2-nim="{{ $meta['preview_nim_2'] ?? '-' }}">
                                        <i class="bi bi-check2-circle"></i> Approve &amp; Pilih Prodi
                                    </button>
                                @else
                                    @if($mhs && $mhs->nim)
                                        <button type="button"
                                                class="btn btn-outline-success btn-sm rounded-pill px-3 fw-semibold"
                                                onclick="copyNim('{{ $mhs->nim }}', this)">
                                            <i class="bi bi-copy me-1"></i> Salin NIM
                                        </button>
                                    @else
                                        <span class="text-muted small">Sudah Diproses</span>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-award fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                Belum ada calon mahasiswa yang memenuhi syarat untuk di-approve (Formulir selesai, Ujian selesai, dan minimal pembayaran pertama terverifikasi).
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($kandidatList->hasPages())
            <div class="p-3 border-top">
                {{ $kandidatList->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Approve & Penetapan Program Studi -->
<div class="modal fade" id="modalApproveMaba" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-success text-white py-3">
                <h6 class="modal-title fw-bold">
                    <i class="bi bi-patch-check-fill me-1"></i> Approve Kelulusan &amp; Penetapan Program Studi
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formApproveMaba" action="" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <!-- Ringkasan Calon Mahasiswa -->
                    <div class="p-3 rounded-3 bg-light border mb-3">
                        <div class="row g-2 small">
                            <div class="col-md-6">
                                <div class="text-muted">Nama Calon Mahasiswa</div>
                                <div class="fw-bold text-dark fs-6" id="appNama">-</div>
                                <div class="text-muted" id="appEmail">-</div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Token Registrasi:</span>
                                    <code class="text-dark fw-bold" id="appToken">-</code>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Nilai Ujian CBT:</span>
                                    <strong class="text-primary" id="appSkor">-</strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Status Pembayaran:</span>
                                    <span id="appBayarBadge"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pilih Prodi Penempatan (Sesuai Pilihan 1 & Pilihan 2) -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-dark mb-2">
                            Tetapkan Program Studi yang Cocok (Sesuai Pilihan Calon Mahasiswa) <span class="text-danger">*</span>
                        </label>
                        <div class="row g-3">
                            <div class="col-md-6" id="wrapProdi1">
                                <input type="radio" class="d-none prodi-radio" name="id_prodi" id="radioProdi1" value="" required>
                                <label for="radioProdi1" class="prodi-choice-card">
                                    <span class="badge bg-success-subtle text-success mb-1">Pilihan 1 (Utama)</span>
                                    <div class="fw-bold text-dark" id="labelProdi1Nama">-</div>
                                    <div class="small text-muted mt-1">
                                        Estimasi NIM: <code class="fw-bold text-success" id="labelProdi1Nim">-</code>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-6" id="wrapProdi2">
                                <input type="radio" class="d-none prodi-radio" name="id_prodi" id="radioProdi2" value="" required>
                                <label for="radioProdi2" class="prodi-choice-card">
                                    <span class="badge bg-secondary-subtle text-secondary mb-1">Pilihan 2 (Alternatif)</span>
                                    <div class="fw-bold text-dark" id="labelProdi2Nama">-</div>
                                    <div class="small text-muted mt-1">
                                        Estimasi NIM: <code class="fw-bold text-primary" id="labelProdi2Nim">-</code>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Preview NIM Otomatis & Dampak Approve -->
                    <div class="p-3 rounded-3 border border-success-subtle bg-success-subtle mb-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <div class="small fw-bold text-success text-uppercase">NIM Otomatis yang Akan Diterbitkan</div>
                            <div class="small text-muted">Digunakan sebagai Username &amp; Password login SIAMDOS (<code>https://siamdos.stainaa.ac.id</code>)</div>
                        </div>
                        <div class="fs-4 fw-bold font-monospace text-success bg-white px-3 py-1 rounded-3 border" id="previewSelectedNim">-</div>
                    </div>

                    <div id="appLockNotice" class="alert alert-info border-0 small rounded-3 mb-0"></div>
                </div>
                <div class="modal-footer bg-light border-0 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold">
                        <i class="bi bi-patch-check-fill me-1"></i> Approve &amp; Pindahkan ke Data Mahasiswa
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function copyNim(nim, btn) {
        navigator.clipboard.writeText(nim).then(function () {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check2 me-1"></i> Tersalin';
            btn.classList.replace('btn-outline-success', 'btn-success');
            setTimeout(() => {
                btn.innerHTML = orig;
                btn.classList.replace('btn-success', 'btn-outline-success');
            }, 2000);
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        const modalEl = document.getElementById('modalApproveMaba');
        const modalApprove = new bootstrap.Modal(modalEl);
        const formApprove = document.getElementById('formApproveMaba');

        const radio1 = document.getElementById('radioProdi1');
        const radio2 = document.getElementById('radioProdi2');
        const wrap1 = document.getElementById('wrapProdi1');
        const wrap2 = document.getElementById('wrapProdi2');
        const previewNim = document.getElementById('previewSelectedNim');

        function updateNimPreview() {
            if (radio2.checked) {
                previewNim.textContent = radio2.dataset.nim || '-';
            } else {
                previewNim.textContent = radio1.dataset.nim || '-';
            }
        }

        radio1.addEventListener('change', updateNimPreview);
        radio2.addEventListener('change', updateNimPreview);

        document.querySelectorAll('.btn-open-approve').forEach(btn => {
            btn.addEventListener('click', function () {
                const token = this.dataset.token;
                const isLunas = this.dataset.lunas === '1';

                formApprove.action = `/admin/kelulusan/${token}/approve`;

                document.getElementById('appNama').textContent = this.dataset.nama;
                document.getElementById('appEmail').textContent = this.dataset.email;
                document.getElementById('appToken').textContent = token;
                document.getElementById('appSkor').textContent = this.dataset.skor;

                const bayarBadge = document.getElementById('appBayarBadge');
                const lockNotice = document.getElementById('appLockNotice');

                if (isLunas) {
                    bayarBadge.innerHTML = `<span class="badge bg-success">Lunas (Rp ${this.dataset.terverifikasi})</span>`;
                    lockNotice.className = 'alert alert-success border-0 small rounded-3 mb-0';
                    lockNotice.innerHTML = `<i class="bi bi-lock-fill me-1"></i> <strong>Pembayaran Lunas:</strong> Setelah di-approve, seluruh fitur akun calon mahasiswa (Formulir, Seleksi, dan Pembayaran) akan otomatis dikunci dan pengumuman kelulusan + akun SIAMDOS ditampilkan.`;
                } else {
                    bayarBadge.innerHTML = `<span class="badge bg-warning text-dark">Mengangsur (Sisa Rp ${this.dataset.sisa})</span>`;
                    lockNotice.className = 'alert alert-warning border-0 small rounded-3 mb-0';
                    lockNotice.innerHTML = `<i class="bi bi-unlock-fill me-1"></i> <strong>Angsuran Belum Lunas:</strong> Setelah di-approve, Formulir &amp; Seleksi dikunci, tetapi <strong>menu Pembayaran tetap terbuka</strong> agar mahasiswa dapat melunasi sisa tagihan sebesar <strong>Rp ${this.dataset.sisa}</strong>. Pengumuman diterima + akun SIAMDOS + informasi sisa tagihan akan ditampilkan.`;
                }

                // Set Prodi 1 & 2
                const p1Id = this.dataset.prodi1Id;
                const p2Id = this.dataset.prodi2Id;

                radio1.value = p1Id;
                radio1.dataset.nim = this.dataset.prodi1Nim;
                document.getElementById('labelProdi1Nama').textContent = this.dataset.prodi1Nama;
                document.getElementById('labelProdi1Nim').textContent = this.dataset.prodi1Nim;

                radio2.value = p2Id;
                radio2.dataset.nim = this.dataset.prodi2Nim;
                document.getElementById('labelProdi2Nama').textContent = this.dataset.prodi2Nama;
                document.getElementById('labelProdi2Nim').textContent = this.dataset.prodi2Nim;

                wrap1.classList.toggle('d-none', !p1Id);
                wrap2.classList.toggle('d-none', !p2Id);

                if (p1Id) {
                    radio1.checked = true;
                } else if (p2Id) {
                    radio2.checked = true;
                }

                updateNimPreview();
                modalApprove.show();
            });
        });
    });
</script>
@endpush
