@extends('layouts.admin')

@section('title', 'Data Pendaftar (Formulir Selesai)')
@section('page-title', 'Data Pendaftar PMB')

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

    /* Filter Form */
    .filter-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid rgba(var(--stainaa-dark-rgb), 0.06);
        padding: 1.25rem 1.5rem;
        margin-bottom: 1.5rem;
    }

    /* Table Styles */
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

    .avatar-initial {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: linear-gradient(135deg, var(--stainaa-green-light) 0%, #ccead7 100%);
        color: var(--stainaa-green);
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        flex-shrink: 0;
    }

    .avatar-photo {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        object-fit: cover;
        border: 1.5px solid var(--stainaa-green);
        flex-shrink: 0;
    }

    /* Badges */
    .badge-status {
        padding: 0.35rem 0.65rem;
        border-radius: 6px;
        font-size: 0.72rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        white-space: nowrap;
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

    .badge-info-subtle {
        background-color: #e0f2fe;
        color: #0369a1;
    }

    /* Stat Quick Chips */
    .stat-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.45rem 0.9rem;
        border-radius: 50px;
        font-size: 0.82rem;
        font-weight: 600;
        border: 1px solid rgba(var(--stainaa-dark-rgb), 0.08);
        background: #ffffff;
    }

    /* Modal detail styling */
    .detail-section-title {
        font-size: 0.88rem;
        font-weight: 700;
        color: var(--stainaa-green);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding-bottom: 0.5rem;
        margin-bottom: 1rem;
        border-bottom: 2px solid var(--stainaa-green-light);
    }

    .detail-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--stainaa-gray);
        margin-bottom: 0.15rem;
        text-transform: uppercase;
    }

    .detail-value {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--stainaa-dark);
        margin-bottom: 0.85rem;
        word-break: break-word;
    }

    .doc-preview-card {
        border: 1px solid rgba(var(--stainaa-dark-rgb), 0.08);
        border-radius: 12px;
        padding: 0.75rem;
        text-align: center;
        background-color: #fafbfc;
        transition: all 0.2s ease;
    }

    .doc-preview-card:hover {
        border-color: var(--stainaa-green);
        box-shadow: 0 4px 12px rgba(11, 107, 58, 0.08);
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-0">

    <!-- Header Section -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">
                <i class="bi bi-people-fill text-success me-2"></i>Data Pendaftar PMB
            </h3>
            <p class="text-muted mb-0" style="font-size: 0.88rem;">
                Menampilkan pendaftar calon mahasiswa baru yang <strong>sudah menyelesaikan pengisian formulir</strong>.
            </p>
        </div>

        <!-- Quick Summary Chips -->
        <div class="d-flex flex-wrap gap-2">
            <div class="stat-chip text-success" style="border-color: #a3cfbb; background-color: #f3faf6;">
                <i class="bi bi-check-circle-fill"></i>
                <span>Formulir Selesai: <strong>{{ $countFormulirSelesai }}</strong></span>
            </div>
            <div class="stat-chip text-primary">
                <i class="bi bi-credit-card-fill"></i>
                <span>Bayar Terverifikasi: <strong>{{ $countBayarSelesai }}</strong></span>
            </div>
            <div class="stat-chip text-secondary">
                <i class="bi bi-people"></i>
                <span>Total Akun: <strong>{{ $countTotalAkun }}</strong></span>
            </div>
        </div>
    </div>

    <!-- Filter & Search Card -->
    <div class="filter-card shadow-sm">
        <form action="{{ url('admin/pendaftar') }}" method="GET" class="row g-2 align-items-end">
            <!-- Search -->
            <div class="col-md-6 col-lg-3">
                <label class="form-label fw-bold small text-muted mb-1">Cari Pendaftar</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Nama, NIK, No. HP, Token..." value="{{ request('search') }}">
                </div>
            </div>

            <!-- Filter Tahun Daftar -->
            <div class="col-md-6 col-lg-2">
                <label class="form-label fw-bold small text-muted mb-1">Tahun Daftar</label>
                <select name="tahun" class="form-select form-select-sm" onchange="this.form.submit()">
                    @foreach($tahunList as $th)
                        <option value="{{ $th }}" {{ (string) $tahunFilter === (string) $th ? 'selected' : '' }}>
                            {{ $th }} {{ (string) $th === (string) $tahunSekarang ? '(Aktif)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Status Formulir -->
            <div class="col-md-4 col-lg-2">
                <label class="form-label fw-bold small text-muted mb-1">Status Formulir</label>
                <select name="status_formulir" class="form-select form-select-sm">
                    <option value="selesai" {{ request('status_formulir', 'selesai') == 'selesai' ? 'selected' : '' }}>Hanya Selesai ({{ $countFormulirSelesai }})</option>
                    <option value="semua" {{ request('status_formulir') == 'semua' ? 'selected' : '' }}>Semua Akun ({{ $countTotalAkun }})</option>
                    <option value="belum" {{ request('status_formulir') == 'belum' ? 'selected' : '' }}>Belum Selesai</option>
                </select>
            </div>

            <!-- Filter Program Studi -->
            <div class="col-md-4 col-lg-2">
                <label class="form-label fw-bold small text-muted mb-1">Prodi (Pilihan 1)</label>
                <select name="prodi" class="form-select form-select-sm">
                    <option value="">-- Semua Prodi --</option>
                    @foreach($prodis as $p)
                        <option value="{{ $p->id_prodi }}" {{ request('prodi') == $p->id_prodi ? 'selected' : '' }}>
                            {{ $p->nama_prodi }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Pembayaran -->
            <div class="col-md-4 col-lg-2">
                <label class="form-label fw-bold small text-muted mb-1">Status Bayar</label>
                <select name="bayar" class="form-select form-select-sm">
                    <option value="">-- Semua Status --</option>
                    <option value="selesai" {{ request('bayar') == 'selesai' ? 'selected' : '' }}>Lunas / Selesai</option>
                    <option value="belum" {{ request('bayar') == 'belum' ? 'selected' : '' }}>Belum Bayar</option>
                </select>
            </div>

            <!-- Tombol Action -->
            <div class="col-md-12 col-lg-1 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-success flex-grow-1" title="Terapkan Filter">
                    <i class="bi bi-funnel-fill"></i>
                </button>
                <a href="{{ url('admin/pendaftar') }}" class="btn btn-sm btn-outline-secondary" title="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Main Table Card -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h5 class="admin-card-title">
                <i class="bi bi-file-earmark-check-fill text-success"></i>
                Daftar Calon Mahasiswa 
                <span class="badge bg-success-subtle text-success fs-6 fw-bold ms-2">
                    {{ $pendaftarList->total() }} Data
                </span>
            </h5>
        </div>

        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Calon Mahasiswa</th>
                        <th>No. Pendaftaran / Token</th>
                        <th>Pilihan Program Studi</th>
                        <th>Formulir</th>
                        <th>Pembayaran</th>
                        <th>Kelulusan</th>
                        <th class="text-center" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendaftarList as $index => $maba)
                        @php
                            $form = $maba->formulir;
                            $approve = $maba->approve;
                            $seleksiProdi = $maba->seleksiProdi;
                            
                            $statusFormulir = $approve->status_formulir ?? 'belum';
                            $statusBayar = $approve->status_pembayaran ?? 'belum';
                            $statusLulus = $approve->status ?? 'tidak';
                            $prodiPrimerNama = $seleksiProdi->prodiPrimer->nama_prodi ?? 'Belum Pilih';
                            $prodiSekunderNama = $seleksiProdi->prodiSekunder->nama_prodi ?? null;
                            
                            $noHp = $form->no_hp ?? '';
                            // Format WA clean number
                            $cleanWa = preg_replace('/[^0-9]/', '', $noHp);
                            if (str_starts_with($cleanWa, '0')) {
                                $cleanWa = '62' . substr($cleanWa, 1);
                            }
                        @endphp
                        @php
                            $modalData = [
                                "nama" => $maba->nama,
                                "email" => $maba->email,
                                "token" => $maba->token ?: "ID-".$maba->id_pmb,
                                "nik" => $form->nik ?? "-",
                                "no_kk" => $form->no_kk ?? "-",
                                "nisn" => $form->nisn ?? "-",
                                "tempat_lahir" => $form->tempat_lahir ?? "-",
                                "tanggal_lahir" => $form->tanggal_lahir ?? "-",
                                "jenis_kelamin" => ($form->jenis_kelamin ?? "") == "l" ? "Laki-laki" : (($form->jenis_kelamin ?? "") == "p" ? "Perempuan" : "-"),
                                "no_hp" => $form->no_hp ?? "-",
                                "jalur_pendaftaran" => $form->jalur_pendaftaran ?? "-",
                                "jenis_pendaftaran" => $form->jenis_pendaftaran ?? "-",
                                "alamat" => trim(($form->jalan ?? "")." ".($form->dusun ?? "")." RT ".($form->rt ?? 0)."/RW ".($form->rw ?? 0)),
                                "desa" => $form->desa ?? "-",
                                "kecamatan" => $form->kecamatan ?? "-",
                                "kabupaten" => $form->kabupaten ?? "-",
                                "provinsi" => $form->provinsi ?? "-",
                                "nama_ayah" => $form->nama_ayah ?? "-",
                                "pekerjaan_ayah" => $form->pekerjaan_ayah ?? "-",
                                "nama_ibu" => $form->nama_ibu ?? "-",
                                "pekerjaan_ibu" => $form->pekerjaan_ibu ?? "-",
                                "prodi_1" => $prodiPrimerNama,
                                "prodi_2" => $prodiSekunderNama ?? "-",
                                "status_formulir" => $statusFormulir,
                                "status_bayar" => $statusBayar,
                                "status_lulus" => $statusLulus,
                                "foto_diri" => $form->foto_diri ?? "",
                                "foto_ktp" => $form->foto_ktp ?? "",
                                "foto_kk" => $form->foto_kk ?? "",
                                "foto_ijazah" => $form->foto_ijazah ?? "",
                                "foto_suket_santri" => $form->foto_suket_santri ?? "",
                                "berkas_url" => asset("uploads/pmb/berkas")
                            ];
                        @endphp
                        <tr>
                            <!-- No -->
                            <td class="text-muted font-monospace">
                                {{ ($pendaftarList->currentPage() - 1) * $pendaftarList->perPage() + $loop->iteration }}
                            </td>

                            <!-- Calon Mahasiswa -->
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if(!empty($form->foto_diri) && file_exists(public_path('uploads/pmb/berkas/' . $form->foto_diri)))
                                        <img src="{{ asset('uploads/pmb/berkas/' . $form->foto_diri) }}" alt="{{ $maba->nama }}" class="avatar-photo">
                                    @else
                                        <div class="avatar-initial">
                                            {{ strtoupper(substr($maba->nama, 0, 1)) }}
                                        </div>
                                    @endif

                                    <div>
                                        <div class="fw-bold text-dark fs-6">{{ $maba->nama }}</div>
                                        <div class="d-flex flex-wrap align-items-center gap-2 text-muted small mt-1">
                                            @if(!empty($form->nik))
                                                <span><i class="bi bi-person-vcard me-1"></i>NIK: {{ $form->nik }}</span>
                                            @endif
                                            @if(!empty($form->jenis_kelamin))
                                                <span class="badge bg-light text-dark border" style="font-size: 0.68rem;">
                                                    {{ strtoupper($form->jenis_kelamin) == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-muted" style="font-size: 0.76rem;">
                                            <i class="bi bi-envelope me-1"></i>{{ $maba->email }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- No. Pendaftaran & Tgl Daftar -->
                            <td>
                                <div>
                                    <code class="fw-bold text-success font-monospace px-2 py-1 bg-light rounded border border-success-subtle" style="font-size: 0.85rem;">
                                        {{ $maba->token ?: 'ID-'.$maba->id_pmb }}
                                    </code>
                                    <div class="text-muted mt-1" style="font-size: 0.74rem;">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        {{ !empty($form->tanggal_daftar) ? \Carbon\Carbon::parse($form->tanggal_daftar)->format('d M Y H:i') : '-' }}
                                    </div>
                                </div>
                            </td>

                            <!-- Program Studi -->
                            <td>
                                <div>
                                    <span class="fw-semibold text-dark d-block" style="font-size: 0.84rem;">
                                        1. {{ $prodiPrimerNama }}
                                    </span>
                                    @if($prodiSekunderNama)
                                        <span class="text-muted d-block" style="font-size: 0.76rem;">
                                            2. {{ $prodiSekunderNama }}
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Status Formulir -->
                            <td>
                                @if($statusFormulir === 'selesai')
                                    <span class="badge-status badge-selesai">
                                        <i class="bi bi-check-circle-fill"></i> Selesai
                                    </span>
                                @else
                                    <span class="badge-status badge-belum">
                                        <i class="bi bi-hourglass-split"></i> Belum
                                    </span>
                                @endif
                            </td>

                            <!-- Status Bayar -->
                            <td>
                                @if($statusBayar === 'selesai')
                                    <span class="badge-status badge-selesai">
                                        <i class="bi bi-check-circle-fill"></i> Lunas
                                    </span>
                                @else
                                    <span class="badge-status badge-belum">
                                        <i class="bi bi-x-circle"></i> Belum Bayar
                                    </span>
                                @endif
                            </td>

                            <!-- Status Kelulusan -->
                            <td>
                                @if($statusLulus === 'setuju')
                                    <span class="badge-status badge-selesai">
                                        <i class="bi bi-award-fill"></i> Lulus
                                    </span>
                                @else
                                    <span class="badge-status badge-menunggu">
                                        <i class="bi bi-clock"></i> Belum Lulus
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <!-- Tombol Buka Modal Detail -->
                                    <button type="button" 
                                            class="btn btn-outline-success btn-detail" 
                                            title="Lihat Detail Biodata & Berkas"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#detailModal"
                                            data-pendaftar='@json($modalData)'>
                                        <i class="bi bi-eye"></i> Detail
                                    </button>

                                    @if(!empty($cleanWa))
                                        <a href="https://wa.me/{{ $cleanWa }}" target="_blank" class="btn btn-outline-secondary" title="Hubungi via WhatsApp">
                                            <i class="bi bi-whatsapp text-success"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                                <h6 class="fw-bold mb-1">Tidak ada data pendaftar yang cocok</h6>
                                <p class="small text-muted mb-0">Coba ubah filter atau kata kunci pencarian Anda.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($pendaftarList->hasPages())
            <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                <small class="text-muted">
                    Menampilkan <strong>{{ $pendaftarList->firstItem() }}</strong> sampai <strong>{{ $pendaftarList->lastItem() }}</strong> dari <strong>{{ $pendaftarList->total() }}</strong> pendaftar
                </small>
                <div>
                    {{ $pendaftarList->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>

</div>

<!-- MODAL DETAIL PENDAFTAR -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header bg-success text-white py-3 px-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; font-size: 1.25rem;">
                        <i class="bi bi-person-check-fill"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="detailModalLabel">Detail Data Calon Mahasiswa</h5>
                        <small class="opacity-75" id="modalTokenText">Token / No. Pendaftaran</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                <!-- Status Badges Bar -->
                <div class="p-3 rounded-3 bg-light border mb-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="small text-muted fw-bold">Status:</span>
                        <span id="badgeModalFormulir" class="badge-status"></span>
                        <span id="badgeModalBayar" class="badge-status"></span>
                        <span id="badgeModalLulus" class="badge-status"></span>
                    </div>
                    <div id="modalWaBtnWrapper"></div>
                </div>

                <!-- Nav Tabs Detail -->
                <ul class="nav nav-pills mb-3 gap-2" id="detailTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active rounded-pill px-3 py-1 small fw-bold" id="biodata-tab" data-bs-toggle="pill" data-bs-target="#biodata-content" type="button" role="tab">
                            <i class="bi bi-person-fill me-1"></i> Biodata Calon Mahasiswa
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill px-3 py-1 small fw-bold" id="ortu-tab" data-bs-toggle="pill" data-bs-target="#ortu-content" type="button" role="tab">
                            <i class="bi bi-people-fill me-1"></i> Orang Tua / Wali
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill px-3 py-1 small fw-bold" id="prodi-tab" data-bs-toggle="pill" data-bs-target="#prodi-content" type="button" role="tab">
                            <i class="bi bi-mortarboard-fill me-1"></i> Pilihan Prodi
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill px-3 py-1 small fw-bold" id="berkas-tab" data-bs-toggle="pill" data-bs-target="#berkas-content" type="button" role="tab">
                            <i class="bi bi-folder-fill me-1"></i> Berkas Upload
                        </button>
                    </li>
                </ul>

                <div class="tab-content pt-2" id="detailTabContent">
                    <!-- Tab 1: Biodata -->
                    <div class="tab-pane fade show active" id="biodata-content" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="detail-label">Nama Lengkap</div>
                                <div class="detail-value" id="modalNama">-</div>
                            </div>
                            <div class="col-md-6">
                                <div class="detail-label">Email Akun</div>
                                <div class="detail-value" id="modalEmail">-</div>
                            </div>
                            <div class="col-md-6">
                                <div class="detail-label">NIK (KTP)</div>
                                <div class="detail-value" id="modalNik">-</div>
                            </div>
                            <div class="col-md-6">
                                <div class="detail-label">Nomor Kartu Keluarga (KK)</div>
                                <div class="detail-value" id="modalNoKk">-</div>
                            </div>
                            <div class="col-md-6">
                                <div class="detail-label">Tempat & Tanggal Lahir</div>
                                <div class="detail-value" id="modalTtl">-</div>
                            </div>
                            <div class="col-md-6">
                                <div class="detail-label">Jenis Kelamin</div>
                                <div class="detail-value" id="modalJk">-</div>
                            </div>
                            <div class="col-md-6">
                                <div class="detail-label">Nomor HP / WhatsApp</div>
                                <div class="detail-value" id="modalNoHp">-</div>
                            </div>
                            <div class="col-md-6">
                                <div class="detail-label">Jalur Pendaftaran</div>
                                <div class="detail-value" id="modalJalur">-</div>
                            </div>
                            <div class="col-12">
                                <div class="detail-label">Alamat Lengkap</div>
                                <div class="detail-value" id="modalAlamat">-</div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab 2: Orang Tua -->
                    <div class="tab-pane fade" id="ortu-content" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-light">
                                    <div class="fw-bold text-success mb-2"><i class="bi bi-person-fill"></i> Data Ayah</div>
                                    <div class="detail-label">Nama Ayah</div>
                                    <div class="detail-value" id="modalNamaAyah">-</div>
                                    <div class="detail-label">Pekerjaan Ayah</div>
                                    <div class="detail-value mb-0" id="modalPekerjaanAyah">-</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-light">
                                    <div class="fw-bold text-success mb-2"><i class="bi bi-person-heart"></i> Data Ibu</div>
                                    <div class="detail-label">Nama Ibu</div>
                                    <div class="detail-value" id="modalNamaIbu">-</div>
                                    <div class="detail-label">Pekerjaan Ibu</div>
                                    <div class="detail-value mb-0" id="modalPekerjaanIbu">-</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab 3: Prodi -->
                    <div class="tab-pane fade" id="prodi-content" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-light border-success-subtle">
                                    <span class="badge bg-success mb-2">Pilihan 1 (Utama)</span>
                                    <div class="fw-bold text-dark fs-6" id="modalProdi1">-</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-light">
                                    <span class="badge bg-secondary mb-2">Pilihan 2 (Alternatif)</span>
                                    <div class="fw-bold text-dark fs-6" id="modalProdi2">-</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab 4: Berkas -->
                    <div class="tab-pane fade" id="berkas-content" role="tabpanel">
                        <div class="row g-3" id="berkasContainer">
                            <!-- Populated via JS -->
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light py-2 px-4">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const detailButtons = document.querySelectorAll('.btn-detail');

        detailButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const data = JSON.parse(this.getAttribute('data-pendaftar'));

                // Set Title & Token
                document.getElementById('modalTokenText').textContent = 'No. Pendaftaran: ' + data.token;
                document.getElementById('modalNama').textContent = data.nama || '-';
                document.getElementById('modalEmail').textContent = data.email || '-';
                document.getElementById('modalNik').textContent = data.nik || '-';
                document.getElementById('modalNoKk').textContent = data.no_kk || '-';
                document.getElementById('modalTtl').textContent = (data.tempat_lahir || '-') + ', ' + (data.tanggal_lahir || '-');
                document.getElementById('modalJk').textContent = data.jenis_kelamin || '-';
                document.getElementById('modalNoHp').textContent = data.no_hp || '-';
                document.getElementById('modalJalur').textContent = data.jalur_pendaftaran || '-';
                document.getElementById('modalAlamat').textContent = data.alamat || '-';

                // Data Ortu
                document.getElementById('modalNamaAyah').textContent = data.nama_ayah || '-';
                document.getElementById('modalPekerjaanAyah').textContent = data.pekerjaan_ayah || '-';
                document.getElementById('modalNamaIbu').textContent = data.nama_ibu || '-';
                document.getElementById('modalPekerjaanIbu').textContent = data.pekerjaan_ibu || '-';

                // Prodi
                document.getElementById('modalProdi1').textContent = data.prodi_1 || '-';
                document.getElementById('modalProdi2').textContent = data.prodi_2 || '-';

                // Badges
                const bForm = document.getElementById('badgeModalFormulir');
                if (data.status_formulir === 'selesai') {
                    bForm.className = 'badge-status badge-selesai';
                    bForm.innerHTML = '<i class="bi bi-check-circle-fill"></i> Formulir Selesai';
                } else {
                    bForm.className = 'badge-status badge-belum';
                    bForm.innerHTML = '<i class="bi bi-hourglass-split"></i> Formulir Belum';
                }

                const bBayar = document.getElementById('badgeModalBayar');
                if (data.status_bayar === 'selesai') {
                    bBayar.className = 'badge-status badge-selesai';
                    bBayar.innerHTML = '<i class="bi bi-check-circle-fill"></i> Pembayaran Lunas';
                } else {
                    bBayar.className = 'badge-status badge-belum';
                    bBayar.innerHTML = '<i class="bi bi-x-circle"></i> Belum Bayar';
                }

                const bLulus = document.getElementById('badgeModalLulus');
                if (data.status_lulus === 'setuju') {
                    bLulus.className = 'badge-status badge-selesai';
                    bLulus.innerHTML = '<i class="bi bi-award-fill"></i> Lulus PMB';
                } else {
                    bLulus.className = 'badge-status badge-menunggu';
                    bLulus.innerHTML = '<i class="bi bi-clock"></i> Belum Lulus';
                }

                // WhatsApp Button in Modal
                const cleanWa = (data.no_hp || '').replace(/[^0-9]/g, '');
                const waFormatted = cleanWa.startsWith('0') ? '62' + cleanWa.slice(1) : cleanWa;
                const waWrapper = document.getElementById('modalWaBtnWrapper');
                if (waFormatted.length > 5) {
                    waWrapper.innerHTML = `
                        <a href="https://wa.me/${waFormatted}" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-3">
                            <i class="bi bi-whatsapp me-1"></i> Chat WhatsApp
                        </a>
                    `;
                } else {
                    waWrapper.innerHTML = '';
                }

                // Berkas Upload List
                const berkasContainer = document.getElementById('berkasContainer');
                berkasContainer.innerHTML = '';

                const berkasList = [
                    { title: 'Pas Foto Diri', file: data.foto_diri, icon: 'bi-image' },
                    { title: 'Scan KTP', file: data.foto_ktp, icon: 'bi-person-badge' },
                    { title: 'Scan Kartu Keluarga', file: data.foto_kk, icon: 'bi-file-earmark-person' },
                    { title: 'Scan Ijazah / SKL', file: data.foto_ijazah, icon: 'bi-mortarboard' },
                    { title: 'Suket Santri', file: data.foto_suket_santri, icon: 'bi-file-earmark-check' }
                ];

                berkasList.forEach(item => {
                    const col = document.createElement('div');
                    col.className = 'col-sm-6 col-md-4';

                    if (item.file && item.file.trim() !== '') {
                        const fileUrl = data.berkas_url + '/' + item.file;
                        const isPdf = item.file.toLowerCase().endsWith('.pdf');

                        col.innerHTML = `
                            <div class="doc-preview-card h-100 d-flex flex-direction-column justify-content-between">
                                <div>
                                    <i class="bi ${item.icon} text-success fs-3 d-block mb-2"></i>
                                    <h6 class="fw-bold small mb-1">${item.title}</h6>
                                    <span class="badge bg-success-subtle text-success small mb-2">Tersedia</span>
                                </div>
                                <div class="mt-2">
                                    <a href="${fileUrl}" target="_blank" class="btn btn-xs btn-outline-success rounded-pill px-3 py-1" style="font-size: 0.75rem;">
                                        <i class="bi bi-box-arrow-up-right me-1"></i> Buka File
                                    </a>
                                </div>
                            </div>
                        `;
                    } else {
                        col.innerHTML = `
                            <div class="doc-preview-card h-100 d-flex flex-direction-column justify-content-between opacity-75">
                                <div>
                                    <i class="bi ${item.icon} text-muted fs-3 d-block mb-2"></i>
                                    <h6 class="fw-bold small text-muted mb-1">${item.title}</h6>
                                    <span class="badge bg-light text-muted border small mb-2">Belum Diunggah</span>
                                </div>
                                <div class="mt-2 text-muted small" style="font-size: 0.72rem;">Tidak ada berkas</div>
                            </div>
                        `;
                    }
                    berkasContainer.appendChild(col);
                });
            });
        });
    });
</script>
@endpush
