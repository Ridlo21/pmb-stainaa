@extends('layouts.admin')

@section('title', 'Pengaturan Landing Page PMB')
@section('page-title', 'Pengaturan PMB — Konten Landing Page')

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

    /* Elegant Segmented Tab Navigation */
    .pengaturan-tabs-wrap {
        background: #ffffff;
        border-radius: 14px;
        padding: 0.45rem;
        border: 1px solid rgba(var(--stainaa-dark-rgb), 0.06);
        box-shadow: 0 4px 14px rgba(var(--stainaa-dark-rgb), 0.035);
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 0.4rem;
        margin-bottom: 1.5rem;
    }

    .pengaturan-tab-item {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        padding: 0.68rem 0.75rem;
        border-radius: 10px;
        text-decoration: none;
        color: #495057;
        font-size: 0.82rem;
        font-weight: 600;
        transition: all 0.2s ease;
        text-align: center;
        line-height: 1.2;
    }

    .pengaturan-tab-item i {
        font-size: 0.95rem;
        opacity: 0.85;
        flex-shrink: 0;
    }

    .pengaturan-tab-item:hover {
        background-color: #edf7f1;
        color: var(--stainaa-green);
    }

    .pengaturan-tab-item.active {
        background: linear-gradient(135deg, var(--stainaa-green) 0%, #15803d 100%);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(11, 107, 58, 0.24);
    }

    .pengaturan-tab-item.active i {
        opacity: 1;
    }

    .pengaturan-tab-count {
        font-size: 0.68rem;
        font-weight: 700;
        padding: 0.14rem 0.45rem;
        border-radius: 99px;
        background-color: #eef2f0;
        color: #495057;
        flex-shrink: 0;
    }

    .pengaturan-tab-item.active .pengaturan-tab-count {
        background-color: rgba(255, 255, 255, 0.22);
        color: #ffffff;
    }

    @media (max-width: 1199.98px) {
        .pengaturan-tabs-wrap {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 575.98px) {
        .pengaturan-tabs-wrap {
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
        padding: 0.85rem 1.15rem;
        white-space: nowrap;
    }

    .admin-table tbody td {
        padding: 0.9rem 1.15rem;
        vertical-align: middle;
        border-bottom: 1px solid rgba(var(--stainaa-dark-rgb), 0.04);
        font-size: 0.84rem;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        gap: 0.28rem;
        padding: 0.28rem 0.6rem;
        font-size: 0.74rem;
        font-weight: 600;
        border-radius: 7px;
        border: 1px solid transparent;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .btn-action-edit {
        background-color: #fffbeb;
        color: #b45309;
        border-color: #fde68a;
    }
    .btn-action-edit:hover {
        background-color: #d97706;
        color: #ffffff;
    }

    .btn-action-delete {
        background-color: #fff1f2;
        color: #e11d48;
        border-color: #fecdd3;
    }
    .btn-action-delete:hover {
        background-color: #e11d48;
        color: #ffffff;
    }
</style>
@endpush

@section('content')
<div class="container-fluid p-0">
    <!-- 5-Tab Segmented Navigation -->
    <nav class="pengaturan-tabs-wrap" aria-label="Menu Pengaturan Landing Page">
        <a class="pengaturan-tab-item {{ $activeTab === 'umum' ? 'active' : '' }}" href="{{ route('admin.pengaturan', ['tab' => 'umum']) }}">
            <i class="bi bi-file-earmark-pdf-fill"></i>
            <span>Brosur &amp; Umum</span>
        </a>
        <a class="pengaturan-tab-item {{ $activeTab === 'jadwal' ? 'active' : '' }}" href="{{ route('admin.pengaturan', ['tab' => 'jadwal']) }}">
            <i class="bi bi-calendar-event-fill"></i>
            <span>Waktu Daftar</span>
            <span class="pengaturan-tab-count">{{ $jadwalList->count() }}</span>
        </a>
        <a class="pengaturan-tab-item {{ $activeTab === 'alur' ? 'active' : '' }}" href="{{ route('admin.pengaturan', ['tab' => 'alur']) }}">
            <i class="bi bi-signpost-split-fill"></i>
            <span>Alur Daftar</span>
            <span class="pengaturan-tab-count">{{ $alurList->count() }}</span>
        </a>
        <a class="pengaturan-tab-item {{ $activeTab === 'visimisi' ? 'active' : '' }}" href="{{ route('admin.pengaturan', ['tab' => 'visimisi']) }}">
            <i class="bi bi-play-btn-fill"></i>
            <span>Video &amp; Visi Misi</span>
        </a>
        <a class="pengaturan-tab-item {{ $activeTab === 'footer' ? 'active' : '' }}" href="{{ route('admin.pengaturan', ['tab' => 'footer']) }}">
            <i class="bi bi-geo-alt-fill"></i>
            <span>Footer &amp; Maps</span>
        </a>
    </nav>

    {{-- ===================================================================== --}}
    {{-- TAB 1: BROSUR & INFORMASI UMUM                                        --}}
    {{-- ===================================================================== --}}
    @if($activeTab === 'umum')
        <div class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h5 class="admin-card-title"><i class="bi bi-file-earmark-pdf-fill text-success"></i> Pengaturan Brosur PDF &amp; Informasi Umum</h5>
                    <small class="text-muted">Atur file brosur yang diunduh pengunjung di halaman awal, tahun akademik aktif, serta deskripsi Tentang STAINAA.</small>
                </div>
                <a href="{{ url('/') }}" target="_blank" class="btn btn-outline-success btn-sm rounded-pill px-3">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Landing Page
                </a>
            </div>
            <form action="{{ route('admin.pengaturan.umum') }}" method="POST" enctype="multipart/form-data" class="p-4">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-dark">Tahun Akademik (Tampil di Subjudul Jadwal) <span class="text-danger">*</span></label>
                        <input type="text" name="tahun_akademik" class="form-control rounded-3" value="{{ old('tahun_akademik', $landing->tahun_akademik) }}" placeholder="Contoh: 2026/2027" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-dark">Judul Bagian Tentang Kampus <span class="text-danger">*</span></label>
                        <input type="text" name="tentang_judul" class="form-control rounded-3" value="{{ old('tentang_judul', $landing->tentang_judul) }}" placeholder="Contoh: Tentang STAINAA" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold small text-dark">Deskripsi Singkat Tentang STAINAA <span class="text-danger">*</span></label>
                        <textarea name="tentang_deskripsi" rows="3" class="form-control rounded-3" required>{{ old('tentang_deskripsi', $landing->tentang_deskripsi) }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold small text-dark">Upload File Brosur PMB Baru (PDF, Opsional)</label>
                        <div class="p-3 bg-light rounded-3 border">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                                <div class="small">
                                    <span class="text-muted">Brosur aktif saat ini:</span>
                                    <code class="text-dark fw-semibold ms-1">{{ $landing->brosur_file }}</code>
                                </div>
                                @if($landing->brosur_file)
                                    <a href="{{ asset($landing->brosur_file) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                        <i class="bi bi-file-earmark-arrow-down me-1"></i> Lihat / Unduh Brosur Saat Ini
                                    </a>
                                @endif
                            </div>
                            <input type="file" name="brosur_file" class="form-control rounded-3" accept="application/pdf,.pdf">
                            <small class="text-muted d-block mt-1">Format PDF, ukuran maksimal 10MB. Kosongkan jika tidak ingin mengganti brosur yang sudah ada.</small>
                        </div>
                    </div>
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold shadow-sm">
                        <i class="bi bi-save me-1"></i> Simpan Pengaturan Umum &amp; Brosur
                    </button>
                </div>
            </form>
        </div>

    {{-- ===================================================================== --}}
    {{-- TAB 2: WAKTU PENDAFTARAN                                              --}}
    {{-- ===================================================================== --}}
    @elseif($activeTab === 'jadwal')
        <div class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h5 class="admin-card-title"><i class="bi bi-calendar-event-fill text-success"></i> Waktu Pendaftaran (Gelombang &amp; Jadwal)</h5>
                    <small class="text-muted">Kelola kartu jadwal pendaftaran (Gelombang I, Gelombang II, Registrasi Ulang, dll.) yang tampil di landing page.</small>
                </div>
                <button type="button" class="btn btn-success btn-sm rounded-pill px-3 py-2 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahJadwal">
                    <i class="bi bi-plus-circle-fill me-1"></i> Tambah Jadwal
                </button>
            </div>

            <div class="table-responsive">
                <table class="table admin-table align-middle">
                    <thead>
                        <tr>
                            <th style="width: 70px;" class="text-center">Urutan</th>
                            <th>Judul &amp; Subjudul</th>
                            <th>Rentang Tanggal</th>
                            <th class="text-center">Ikon</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwalList as $item)
                            <tr>
                                <td class="text-center fw-bold text-muted">{{ $item->urutan }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $item->judul }}</div>
                                    <small class="text-muted">{{ $item->subjudul ?: '-' }}</small>
                                </td>
                                <td class="fw-bold text-success">{{ $item->tanggal_teks }}</td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border px-2 py-1">
                                        <i class="bi {{ $item->ikon }} me-1 text-success"></i><code>{{ $item->ikon }}</code>
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($item->status === 'aktif')
                                        <span class="badge bg-success-subtle text-success rounded-pill px-2.5">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5">Disembunyikan</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn-action btn-action-edit btn-edit-jadwal"
                                            data-id="{{ $item->id }}"
                                            data-judul="{{ $item->judul }}"
                                            data-subjudul="{{ $item->subjudul }}"
                                            data-tanggal="{{ $item->tanggal_teks }}"
                                            data-ikon="{{ $item->ikon }}"
                                            data-urutan="{{ $item->urutan }}"
                                            data-status="{{ $item->status }}">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                    <button type="button" class="btn-action btn-action-delete btn-delete-item"
                                            data-form="formDeleteJadwal-{{ $item->id }}"
                                            data-label="jadwal {{ $item->judul }}">
                                        <i class="bi bi-trash3-fill"></i> Hapus
                                    </button>
                                    <form id="formDeleteJadwal-{{ $item->id }}" action="{{ route('admin.pengaturan.jadwal.destroy', $item->id) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada jadwal waktu pendaftaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Tambah Jadwal -->
        <div class="modal fade" id="modalTambahJadwal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header bg-success text-white py-3">
                        <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-1"></i> Tambah Waktu Pendaftaran</h6>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('admin.pengaturan.jadwal.store') }}" method="POST">
                        @csrf
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Judul Kartu <span class="text-danger">*</span></label>
                                <input type="text" name="judul" class="form-control" placeholder="Contoh: Gelombang I" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Subjudul</label>
                                <input type="text" name="subjudul" class="form-control" placeholder="Contoh: Masa Pendaftaran & Seleksi">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Rentang Tanggal <span class="text-danger">*</span></label>
                                <input type="text" name="tanggal_teks" class="form-control" placeholder="Contoh: 01 April - 30 Juni 2026" required>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-5">
                                    <label class="form-label fw-semibold small">Ikon Bootstrap</label>
                                    <select name="ikon" class="form-select">
                                        <option value="bi-calendar-event">Kalender Event</option>
                                        <option value="bi-calendar-check">Kalender Ceklis</option>
                                        <option value="bi-clock-history">Jam / Tenggat</option>
                                        <option value="bi-megaphone">Pengumuman</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold small">Urutan <span class="text-danger">*</span></label>
                                    <input type="number" name="urutan" class="form-control" min="1" value="{{ $jadwalList->count() + 1 }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small">Status <span class="text-danger">*</span></label>
                                    <select name="status" class="form-select" required>
                                        <option value="aktif">Aktif</option>
                                        <option value="tidak">Sembunyikan</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-0 py-3">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold">Simpan Jadwal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Edit Jadwal -->
        <div class="modal fade" id="modalEditJadwal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header bg-warning text-dark py-3">
                        <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-1"></i> Edit Waktu Pendaftaran</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form id="formEditJadwal" action="" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Judul Kartu <span class="text-danger">*</span></label>
                                <input type="text" id="ej_judul" name="judul" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Subjudul</label>
                                <input type="text" id="ej_subjudul" name="subjudul" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Rentang Tanggal <span class="text-danger">*</span></label>
                                <input type="text" id="ej_tanggal" name="tanggal_teks" class="form-control" required>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-5">
                                    <label class="form-label fw-semibold small">Ikon Bootstrap</label>
                                    <input type="text" id="ej_ikon" name="ikon" class="form-control" placeholder="bi-calendar-event">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold small">Urutan <span class="text-danger">*</span></label>
                                    <input type="number" id="ej_urutan" name="urutan" class="form-control" min="1" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small">Status <span class="text-danger">*</span></label>
                                    <select id="ej_status" name="status" class="form-select" required>
                                        <option value="aktif">Aktif</option>
                                        <option value="tidak">Sembunyikan</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-0 py-3">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-warning text-dark rounded-pill px-4 fw-semibold">Perbarui Jadwal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    {{-- ===================================================================== --}}
    {{-- TAB 3: ALUR PENDAFTARAN                                               --}}
    {{-- ===================================================================== --}}
    @elseif($activeTab === 'alur')
        <div class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h5 class="admin-card-title"><i class="bi bi-signpost-split-fill text-success"></i> Alur Pendaftaran Calon Mahasiswa</h5>
                    <small class="text-muted">Atur urutan langkah-langkah pendaftaran yang ditampilkan di halaman awal portal PMB.</small>
                </div>
                <button type="button" class="btn btn-success btn-sm rounded-pill px-3 py-2 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahAlur">
                    <i class="bi bi-plus-circle-fill me-1"></i> Tambah Langkah
                </button>
            </div>

            <div class="table-responsive">
                <table class="table admin-table align-middle">
                    <thead>
                        <tr>
                            <th style="width: 80px;" class="text-center">Langkah</th>
                            <th>Judul &amp; Deskripsi</th>
                            <th class="text-center">Ikon</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alurList as $item)
                            <tr>
                                <td class="text-center">
                                    <span class="badge bg-success rounded-pill px-2.5 py-1 fw-bold">{{ str_pad((string) $item->urutan, 2, '0', STR_PAD_LEFT) }}</span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $item->judul }}</div>
                                    <div class="small text-muted">{{ $item->deskripsi }}</div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border px-2 py-1">
                                        <i class="bi {{ $item->ikon }} me-1 text-success"></i><code>{{ $item->ikon }}</code>
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($item->status === 'aktif')
                                        <span class="badge bg-success-subtle text-success rounded-pill px-2.5">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5">Disembunyikan</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn-action btn-action-edit btn-edit-alur"
                                            data-id="{{ $item->id }}"
                                            data-urutan="{{ $item->urutan }}"
                                            data-judul="{{ $item->judul }}"
                                            data-deskripsi="{{ $item->deskripsi }}"
                                            data-ikon="{{ $item->ikon }}"
                                            data-status="{{ $item->status }}">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                    <button type="button" class="btn-action btn-action-delete btn-delete-item"
                                            data-form="formDeleteAlur-{{ $item->id }}"
                                            data-label="langkah {{ $item->judul }}">
                                        <i class="bi bi-trash3-fill"></i> Hapus
                                    </button>
                                    <form id="formDeleteAlur-{{ $item->id }}" action="{{ route('admin.pengaturan.alur.destroy', $item->id) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada langkah alur pendaftaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Tambah Alur -->
        <div class="modal fade" id="modalTambahAlur" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header bg-success text-white py-3">
                        <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-1"></i> Tambah Langkah Alur Pendaftaran</h6>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('admin.pengaturan.alur.store') }}" method="POST">
                        @csrf
                        <div class="modal-body p-4">
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small">Nomor Urut <span class="text-danger">*</span></label>
                                    <input type="number" name="urutan" class="form-control" min="1" value="{{ $alurList->count() + 1 }}" required>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold small">Judul Langkah <span class="text-danger">*</span></label>
                                    <input type="text" name="judul" class="form-control" placeholder="Contoh: Membuat Akun" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Deskripsi Langkah <span class="text-danger">*</span></label>
                                <textarea name="deskripsi" rows="3" class="form-control" placeholder="Jelaskan secara singkat apa yang harus dilakukan pendaftar..." required></textarea>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-7">
                                    <label class="form-label fw-semibold small">Class Ikon Bootstrap</label>
                                    <input type="text" name="ikon" class="form-control" value="bi-check-circle-fill" placeholder="Contoh: bi-person-plus-fill">
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label fw-semibold small">Status <span class="text-danger">*</span></label>
                                    <select name="status" class="form-select" required>
                                        <option value="aktif">Aktif</option>
                                        <option value="tidak">Sembunyikan</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-0 py-3">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold">Simpan Langkah</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Edit Alur -->
        <div class="modal fade" id="modalEditAlur" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header bg-warning text-dark py-3">
                        <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-1"></i> Edit Langkah Alur Pendaftaran</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form id="formEditAlur" action="" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body p-4">
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small">Nomor Urut <span class="text-danger">*</span></label>
                                    <input type="number" id="ea_urutan" name="urutan" class="form-control" min="1" required>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold small">Judul Langkah <span class="text-danger">*</span></label>
                                    <input type="text" id="ea_judul" name="judul" class="form-control" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Deskripsi Langkah <span class="text-danger">*</span></label>
                                <textarea id="ea_deskripsi" name="deskripsi" rows="3" class="form-control" required></textarea>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-7">
                                    <label class="form-label fw-semibold small">Class Ikon Bootstrap</label>
                                    <input type="text" id="ea_ikon" name="ikon" class="form-control">
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label fw-semibold small">Status <span class="text-danger">*</span></label>
                                    <select id="ea_status" name="status" class="form-select" required>
                                        <option value="aktif">Aktif</option>
                                        <option value="tidak">Sembunyikan</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-0 py-3">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-warning text-dark rounded-pill px-4 fw-semibold">Perbarui Langkah</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    {{-- ===================================================================== --}}
    {{-- TAB 4: VIDEO, VISI & MISI                                             --}}
    {{-- ===================================================================== --}}
    @elseif($activeTab === 'visimisi')
        <div class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h5 class="admin-card-title"><i class="bi bi-play-btn-fill text-success"></i> Pengaturan Video Profil, Visi &amp; Misi STAINAA</h5>
                    <small class="text-muted">Ubah tautan video YouTube profil kampus serta daftar butir Visi dan Misi yang tampil di halaman awal.</small>
                </div>
            </div>
            <form action="{{ route('admin.pengaturan.visimisi') }}" method="POST" class="p-4">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="form-label fw-semibold small text-dark">Tautan Video YouTube Profil Kampus <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-youtube text-danger"></i></span>
                        <input type="url" name="video_url" class="form-control" value="{{ old('video_url', $landing->video_url) }}" placeholder="https://www.youtube.com/watch?v=..." required>
                        @if($landing->video_url)
                            <a href="{{ $landing->video_url }}" target="_blank" class="btn btn-outline-secondary">
                                <i class="bi bi-box-arrow-up-right me-1"></i> Uji Tautan
                            </a>
                        @endif
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-dark">Visi STAINAA <span class="text-danger">*</span></label>
                        <textarea name="visi" rows="6" class="form-control rounded-3" required>{{ old('visi', $landing->visi) }}</textarea>
                        <small class="text-muted">Tulis 1 butir per baris (Enter untuk menambah butir visi baru).</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-dark">Misi STAINAA <span class="text-danger">*</span></label>
                        <textarea name="misi" rows="6" class="form-control rounded-3" required>{{ old('misi', $landing->misi) }}</textarea>
                        <small class="text-muted">Tulis 1 butir misi per baris (setiap baris otomatis menjadi 1 poin misi di landing page).</small>
                    </div>
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold shadow-sm">
                        <i class="bi bi-save me-1"></i> Simpan Video, Visi &amp; Misi
                    </button>
                </div>
            </form>
        </div>

    {{-- ===================================================================== --}}
    {{-- TAB 5: FOOTER (NARAHUBUNG, MAPS & PRODI FOOTER)                       --}}
    {{-- ===================================================================== --}}
    @elseif($activeTab === 'footer')
        <!-- 5A. Email, Alamat & Lokasi Google Maps -->
        <div class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h5 class="admin-card-title"><i class="bi bi-geo-alt-fill text-success"></i> Alamat, Email &amp; Lokasi Google Maps (Footer)</h5>
                    <small class="text-muted">Perbarui informasi alamat, email resmi, iframe embed peta Google Maps, dan tautan Petunjuk Arah.</small>
                </div>
            </div>
            <form action="{{ route('admin.pengaturan.footer') }}" method="POST" class="p-4">
                @csrf
                @method('PUT')
                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Email Resmi Footer <span class="text-danger">*</span></label>
                            <input type="email" name="email_kontak" class="form-control rounded-3" value="{{ old('email_kontak', $landing->email_kontak) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Keterangan Nama / Alamat Institusi (Footer Kiri) <span class="text-danger">*</span></label>
                            <textarea name="alamat_footer" rows="3" class="form-control rounded-3" required>{{ old('alamat_footer', $landing->alamat_footer) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">URL Embed Google Maps (atau tempel kode <code>&lt;iframe&gt;</code>) <span class="text-danger">*</span></label>
                            <textarea name="maps_embed_url" rows="3" class="form-control rounded-3 font-monospace small" required>{{ old('maps_embed_url', $landing->maps_embed_url) }}</textarea>
                            <small class="text-muted">Buka Google Maps &rarr; Bagikan &rarr; Sematkan Peta &rarr; salin URL/kode iframe-nya lalu tempel di sini.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Tautan Tombol "Petunjuk Arah" <span class="text-danger">*</span></label>
                            <input type="url" name="maps_arah_url" class="form-control rounded-3" value="{{ old('maps_arah_url', $landing->maps_arah_url) }}" placeholder="https://maps.app.goo.gl/..." required>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <label class="form-label fw-semibold small">Preview Peta Saat Ini</label>
                        <div class="p-2 bg-light rounded-3 border">
                            @if($landing->maps_embed_url)
                                <iframe src="{{ $landing->maps_embed_url }}" width="100%" height="230" style="border:0; border-radius: 8px;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            @else
                                <div class="text-center py-5 text-muted small">Belum ada embed peta.</div>
                            @endif
                            @if($landing->maps_arah_url)
                                <a href="{{ $landing->maps_arah_url }}" target="_blank" class="btn btn-outline-success btn-sm w-100 rounded-pill mt-2">
                                    <i class="bi bi-geo-alt-fill me-1"></i> Uji Tautan Petunjuk Arah
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold shadow-sm">
                        <i class="bi bi-save me-1"></i> Simpan Email, Alamat &amp; Maps
                    </button>
                </div>
            </form>
        </div>

        <div class="row g-4">
            <!-- 5B. Nomor HP Narahubung -->
            <div class="col-lg-5">
                <div class="admin-card h-100">
                    <div class="admin-card-header">
                        <div>
                            <h5 class="admin-card-title"><i class="bi bi-whatsapp text-success"></i> Nomor HP Narahubung</h5>
                            <small class="text-muted">Tampil pada bagian Phone / WA di footer.</small>
                        </div>
                        <button type="button" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahKontak">
                            <i class="bi bi-plus-circle me-1"></i> Tambah
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table admin-table align-middle">
                            <thead>
                                <tr>
                                    <th>Label</th>
                                    <th>Nomor HP / WA</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kontakList as $k)
                                    <tr>
                                        <td class="fw-bold text-dark">{{ $k->label }}</td>
                                        <td class="font-monospace small">{{ $k->nomor_hp }}</td>
                                        <td class="text-center">
                                            <span class="badge {{ $k->status === 'aktif' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }} rounded-pill">
                                                {{ $k->status === 'aktif' ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                        <td class="text-center text-nowrap">
                                            <button type="button" class="btn-action btn-action-edit btn-edit-kontak"
                                                    data-id="{{ $k->id }}"
                                                    data-label="{{ $k->label }}"
                                                    data-nomor="{{ $k->nomor_hp }}"
                                                    data-urutan="{{ $k->urutan }}"
                                                    data-status="{{ $k->status }}">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <button type="button" class="btn-action btn-action-delete btn-delete-item"
                                                    data-form="formDeleteKontak-{{ $k->id }}"
                                                    data-label="narahubung {{ $k->label }}">
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>
                                            <form id="formDeleteKontak-{{ $k->id }}" action="{{ route('admin.pengaturan.kontak.destroy', $k->id) }}" method="POST" class="d-none">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada narahubung.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 5C. Daftar Fakultas & Prodi di Footer -->
            <div class="col-lg-7">
                <div class="admin-card h-100">
                    <div class="admin-card-header">
                        <div>
                            <h5 class="admin-card-title"><i class="bi bi-mortarboard-fill text-success"></i> Fakultas &amp; Prodi di Footer</h5>
                            <small class="text-muted">Daftar program studi dan tautan detail yang tampil di kolom tengah footer.</small>
                        </div>
                        <button type="button" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahProdi">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Prodi
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table admin-table align-middle">
                            <thead>
                                <tr>
                                    <th>Fakultas</th>
                                    <th>Nama Prodi &amp; URL</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($footerProdiList as $fp)
                                    <tr>
                                        <td><span class="badge bg-light text-dark border fw-semibold">{{ $fp->nama_fakultas }}</span></td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $fp->nama_prodi }}</div>
                                            @if($fp->url_detail)
                                                <a href="{{ $fp->url_detail }}" target="_blank" class="small text-muted text-truncate d-inline-block" style="max-width: 240px;">
                                                    {{ $fp->url_detail }}
                                                </a>
                                            @else
                                                <span class="small text-muted">Tanpa tautan</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge {{ $fp->status === 'aktif' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }} rounded-pill">
                                                {{ $fp->status === 'aktif' ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                        <td class="text-center text-nowrap">
                                            <button type="button" class="btn-action btn-action-edit btn-edit-fprodi"
                                                    data-id="{{ $fp->id }}"
                                                    data-fakultas="{{ $fp->nama_fakultas }}"
                                                    data-prodi="{{ $fp->nama_prodi }}"
                                                    data-url="{{ $fp->url_detail }}"
                                                    data-urutan="{{ $fp->urutan }}"
                                                    data-status="{{ $fp->status }}">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <button type="button" class="btn-action btn-action-delete btn-delete-item"
                                                    data-form="formDeleteFProdi-{{ $fp->id }}"
                                                    data-label="prodi {{ $fp->nama_prodi }}">
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>
                                            <form id="formDeleteFProdi-{{ $fp->id }}" action="{{ route('admin.pengaturan.footer-prodi.destroy', $fp->id) }}" method="POST" class="d-none">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada prodi di footer.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Tambah & Edit Kontak -->
        <div class="modal fade" id="modalTambahKontak" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header bg-success text-white py-3">
                        <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-1"></i> Tambah Narahubung</h6>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('admin.pengaturan.kontak.store') }}" method="POST">
                        @csrf
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Label Narahubung <span class="text-danger">*</span></label>
                                <input type="text" name="label" class="form-control" placeholder="Contoh: Putra / Putri / Admin PMB" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                                <input type="text" name="nomor_hp" class="form-control" placeholder="Contoh: +62 812-1723-6532" required>
                            </div>
                            <div class="row g-3">
                                <div class="col-6">
                                    <label class="form-label fw-semibold small">Urutan <span class="text-danger">*</span></label>
                                    <input type="number" name="urutan" class="form-control" min="1" value="{{ $kontakList->count() + 1 }}" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-semibold small">Status <span class="text-danger">*</span></label>
                                    <select name="status" class="form-select" required>
                                        <option value="aktif">Aktif</option>
                                        <option value="tidak">Nonaktif</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-0 py-3">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalEditKontak" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header bg-warning text-dark py-3">
                        <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-1"></i> Edit Narahubung</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form id="formEditKontak" action="" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Label Narahubung <span class="text-danger">*</span></label>
                                <input type="text" id="ek_label" name="label" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                                <input type="text" id="ek_nomor" name="nomor_hp" class="form-control" required>
                            </div>
                            <div class="row g-3">
                                <div class="col-6">
                                    <label class="form-label fw-semibold small">Urutan <span class="text-danger">*</span></label>
                                    <input type="number" id="ek_urutan" name="urutan" class="form-control" min="1" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-semibold small">Status <span class="text-danger">*</span></label>
                                    <select id="ek_status" name="status" class="form-select" required>
                                        <option value="aktif">Aktif</option>
                                        <option value="tidak">Nonaktif</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-0 py-3">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-warning text-dark rounded-pill px-4 fw-semibold">Perbarui</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Tambah & Edit Prodi Footer -->
        <div class="modal fade" id="modalTambahProdi" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header bg-success text-white py-3">
                        <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-1"></i> Tambah Prodi di Footer</h6>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('admin.pengaturan.footer-prodi.store') }}" method="POST">
                        @csrf
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Nama Kelompok Fakultas <span class="text-danger">*</span></label>
                                <input type="text" name="nama_fakultas" class="form-control" placeholder="Contoh: Tarbiyah / Syari'ah" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Nama Program Studi <span class="text-danger">*</span></label>
                                <input type="text" name="nama_prodi" class="form-control" placeholder="Contoh: Pendidikan Agama Islam" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">URL Detail Prodi (Opsional)</label>
                                <input type="url" name="url_detail" class="form-control" placeholder="https://stainaa.ac.id/pendidikan/detail/...">
                            </div>
                            <div class="row g-3">
                                <div class="col-6">
                                    <label class="form-label fw-semibold small">Urutan <span class="text-danger">*</span></label>
                                    <input type="number" name="urutan" class="form-control" min="1" value="{{ $footerProdiList->count() + 1 }}" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-semibold small">Status <span class="text-danger">*</span></label>
                                    <select name="status" class="form-select" required>
                                        <option value="aktif">Aktif</option>
                                        <option value="tidak">Nonaktif</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-0 py-3">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold">Simpan Prodi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalEditProdi" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header bg-warning text-dark py-3">
                        <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-1"></i> Edit Prodi di Footer</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form id="formEditFProdi" action="" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Nama Kelompok Fakultas <span class="text-danger">*</span></label>
                                <input type="text" id="efp_fakultas" name="nama_fakultas" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Nama Program Studi <span class="text-danger">*</span></label>
                                <input type="text" id="efp_prodi" name="nama_prodi" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">URL Detail Prodi (Opsional)</label>
                                <input type="url" id="efp_url" name="url_detail" class="form-control">
                            </div>
                            <div class="row g-3">
                                <div class="col-6">
                                    <label class="form-label fw-semibold small">Urutan <span class="text-danger">*</span></label>
                                    <input type="number" id="efp_urutan" name="urutan" class="form-control" min="1" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-semibold small">Status <span class="text-danger">*</span></label>
                                    <select id="efp_status" name="status" class="form-select" required>
                                        <option value="aktif">Aktif</option>
                                        <option value="tidak">Nonaktif</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-0 py-3">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-warning text-dark rounded-pill px-4 fw-semibold">Perbarui Prodi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Edit Jadwal
        const modalEditJadwalEl = document.getElementById('modalEditJadwal');
        if (modalEditJadwalEl) {
            const modalEditJadwal = new bootstrap.Modal(modalEditJadwalEl);
            document.querySelectorAll('.btn-edit-jadwal').forEach(btn => {
                btn.addEventListener('click', function () {
                    document.getElementById('formEditJadwal').action = `/admin/pengaturan/jadwal/${this.dataset.id}`;
                    document.getElementById('ej_judul').value = this.dataset.judul;
                    document.getElementById('ej_subjudul').value = this.dataset.subjudul;
                    document.getElementById('ej_tanggal').value = this.dataset.tanggal;
                    document.getElementById('ej_ikon').value = this.dataset.ikon;
                    document.getElementById('ej_urutan').value = this.dataset.urutan;
                    document.getElementById('ej_status').value = this.dataset.status;
                    modalEditJadwal.show();
                });
            });
        }

        // Edit Alur
        const modalEditAlurEl = document.getElementById('modalEditAlur');
        if (modalEditAlurEl) {
            const modalEditAlur = new bootstrap.Modal(modalEditAlurEl);
            document.querySelectorAll('.btn-edit-alur').forEach(btn => {
                btn.addEventListener('click', function () {
                    document.getElementById('formEditAlur').action = `/admin/pengaturan/alur/${this.dataset.id}`;
                    document.getElementById('ea_urutan').value = this.dataset.urutan;
                    document.getElementById('ea_judul').value = this.dataset.judul;
                    document.getElementById('ea_deskripsi').value = this.dataset.deskripsi;
                    document.getElementById('ea_ikon').value = this.dataset.ikon;
                    document.getElementById('ea_status').value = this.dataset.status;
                    modalEditAlur.show();
                });
            });
        }

        // Edit Kontak
        const modalEditKontakEl = document.getElementById('modalEditKontak');
        if (modalEditKontakEl) {
            const modalEditKontak = new bootstrap.Modal(modalEditKontakEl);
            document.querySelectorAll('.btn-edit-kontak').forEach(btn => {
                btn.addEventListener('click', function () {
                    document.getElementById('formEditKontak').action = `/admin/pengaturan/kontak/${this.dataset.id}`;
                    document.getElementById('ek_label').value = this.dataset.label;
                    document.getElementById('ek_nomor').value = this.dataset.nomor;
                    document.getElementById('ek_urutan').value = this.dataset.urutan;
                    document.getElementById('ek_status').value = this.dataset.status;
                    modalEditKontak.show();
                });
            });
        }

        // Edit Prodi Footer
        const modalEditProdiEl = document.getElementById('modalEditProdi');
        if (modalEditProdiEl) {
            const modalEditProdi = new bootstrap.Modal(modalEditProdiEl);
            document.querySelectorAll('.btn-edit-fprodi').forEach(btn => {
                btn.addEventListener('click', function () {
                    document.getElementById('formEditFProdi').action = `/admin/pengaturan/footer-prodi/${this.dataset.id}`;
                    document.getElementById('efp_fakultas').value = this.dataset.fakultas;
                    document.getElementById('efp_prodi').value = this.dataset.prodi;
                    document.getElementById('efp_url').value = this.dataset.url || '';
                    document.getElementById('efp_urutan').value = this.dataset.urutan;
                    document.getElementById('efp_status').value = this.dataset.status;
                    modalEditProdi.show();
                });
            });
        }

        // Global SweetAlert Delete Confirmation
        document.querySelectorAll('.btn-delete-item').forEach(btn => {
            btn.addEventListener('click', function () {
                const form = document.getElementById(this.dataset.form);
                const label = this.dataset.label || 'data ini';
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Hapus Data?',
                        html: `Apakah Anda yakin ingin menghapus <strong>${label}</strong> dari landing page?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="bi bi-trash-fill me-1"></i> Ya, Hapus',
                        cancelButtonText: 'Batal',
                        reverseButtons: true
                    }).then(res => {
                        if (res.isConfirmed && form) form.submit();
                    });
                } else if (confirm(`Hapus ${label}?`) && form) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
