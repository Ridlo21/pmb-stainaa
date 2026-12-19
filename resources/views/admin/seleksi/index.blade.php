@extends('layouts.admin')

@section('title', 'Paket Soal & Ujian Seleksi')
@section('page-title', 'Ujian & Seleksi Masuk Online')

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

    /* Metric Cards */
    .metric-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid rgba(var(--stainaa-dark-rgb), 0.06);
        padding: 1.25rem 1.5rem;
        box-shadow: 0 4px 16px rgba(var(--stainaa-dark-rgb), 0.03);
        height: 100%;
        display: flex;
        align-items: center;
        gap: 1.25rem;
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

    /* Navigation Tabs */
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

    .badge-kategori-pendahuluan {
        background-color: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
    }

    .badge-kategori-farduAin {
        background-color: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }

    .badge-kategori-prodi {
        background-color: #f3e8ff;
        color: #7e22ce;
        border: 1px solid #e9d5ff;
    }

    /* Modern Aesthetic Action Buttons */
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

    .btn-action i {
        font-size: 0.8rem;
    }

    /* Setting: Soft Blue/Cyan */
    .btn-action-setting {
        background-color: #f0f9ff;
        color: #0284c7;
        border-color: #bae6fd;
    }
    .btn-action-setting:hover {
        background-color: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
        box-shadow: 0 2px 6px rgba(2, 132, 199, 0.25);
        transform: translateY(-1px);
    }

    /* Edit: Soft Amber/Orange */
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

    /* Delete: Soft Rose/Red */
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
    <!-- Navigation Tabs (Paket Soal vs Hasil Seleksi) -->
    <ul class="nav nav-tabs nav-tabs-custom mb-4">
        <li class="nav-item">
            <a class="nav-link active" href="{{ route('admin.seleksi') }}">
                <i class="bi bi-folder2-open me-2"></i>Paket Soal CBT
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.seleksi.hasil') }}">
                <i class="bi bi-card-checklist me-2"></i>Hasil Ujian Seleksi
                @if(($pendingSeleksiApprove ?? 0) > 0)
                    <span class="badge bg-warning text-dark rounded-pill ms-1">{{ $pendingSeleksiApprove }}</span>
                @endif
            </a>
        </li>
    </ul>

    <!-- Metric Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon-box bg-success-subtle text-success">
                    <i class="bi bi-collection-fill"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0 text-dark">{{ $totalPaket }}</h3>
                    <span class="text-muted small fw-medium">Total Paket Soal</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon-box bg-primary-subtle text-primary">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0 text-dark">{{ $paketAktif }}</h3>
                    <span class="text-muted small fw-medium">Paket Soal Aktif</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon-box bg-warning-subtle text-warning">
                    <i class="bi bi-question-diamond-fill"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0 text-dark">{{ $totalPertanyaan }}</h3>
                    <span class="text-muted small fw-medium">Total Butir Soal</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon-box bg-info-subtle text-info">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0 text-dark">{{ $totalPesertaUjian }}</h3>
                    <span class="text-muted small fw-medium">Peserta Selesai Ujian</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Card: Paket Soal Table -->
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h5 class="admin-card-title">
                    <i class="bi bi-journal-album text-success"></i> Paket Soal Ujian Masuk PMB
                </h5>
                <small class="text-muted">Kelola paket bank soal ujian online Computer Based Test (CBT) PMB STAINAA.</small>
            </div>
            <div>
                <button type="button" class="btn btn-success btn-sm rounded-pill px-3 py-2 fw-semibold shadow-sm d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTambahPaket">
                    <i class="bi bi-plus-circle-fill"></i> Tambah Data Paket
                </button>
            </div>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="p-3 bg-light border-bottom">
            <form action="{{ route('admin.seleksi') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama paket atau kode..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="kategori" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- Semua Kategori --</option>
                        <option value="pendahuluan" {{ request('kategori') == 'pendahuluan' ? 'selected' : '' }}>Pendahuluan</option>
                        <option value="farduAin" {{ request('kategori') == 'farduAin' ? 'selected' : '' }}>Fardlu 'Ain</option>
                        <option value="prodi" {{ request('kategori') == 'prodi' ? 'selected' : '' }}>Prodi</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- Semua Status --</option>
                        <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="tidak" {{ request('status') == 'tidak' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 w-100">Filter</button>
                    @if(request()->hasAny(['search', 'kategori', 'status']))
                        <a href="{{ route('admin.seleksi') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-2" title="Reset Filter">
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
                        <th>Nama Paket</th>
                        <th>Kategori</th>
                        <th class="text-center" style="width: 140px;">Kapasitas Soal</th>
                        <th class="text-center" style="width: 130px;">Terinput</th>
                        <th class="text-center" style="width: 110px;">Status</th>
                        <th class="text-center" style="width: 220px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($paketSoalList as $index => $paket)
                        @php
                            $kategoriLabel = [
                                'pendahuluan' => 'Pendahuluan',
                                'farduAin' => "Fardlu 'Ain",
                                'prodi' => 'Prodi'
                            ][$paket->kategori] ?? ucfirst($paket->kategori);

                            $kategoriClass = 'badge-kategori-' . $paket->kategori;
                            $isComplete = $paket->pertanyaan_count >= $paket->jumlah_soal;
                        @endphp
                        <tr>
                            <td class="text-center fw-bold text-muted">{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-bold text-dark fs-6">{{ $paket->nama_soal }}</div>
                                <span class="badge bg-light text-secondary border font-monospace mt-1" style="font-size: 0.7rem;">
                                    Kode: {{ $paket->kode_soal }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $kategoriClass }} rounded-pill px-3 py-1 fw-semibold">
                                    {{ $kategoriLabel }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border px-3 py-1 rounded-pill fw-semibold">
                                    {{ $paket->jumlah_soal }} Soal
                                </span>
                            </td>
                            <td class="text-center">
                                @if($isComplete)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1 rounded-pill fw-semibold" title="Kapasitas butir soal telah terpenuhi">
                                        <i class="bi bi-check-circle-fill me-1"></i> {{ $paket->pertanyaan_count }} Soal
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-1 rounded-pill fw-semibold" title="Masih kurang {{ $paket->jumlah_soal - $paket->pertanyaan_count }} butir soal">
                                        <i class="bi bi-exclamation-triangle me-1"></i> {{ $paket->pertanyaan_count }} Soal
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <form action="{{ route('admin.seleksi.paket.toggle', $paket->id_soal) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="border-0 bg-transparent p-0" title="Klik untuk mengubah status">
                                        @if($paket->status === 'aktif')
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
                                    <!-- Tombol Setting (Kelola Butir Soal) -->
                                    <a href="{{ route('admin.seleksi.pertanyaan', $paket->id_soal) }}" class="btn-action btn-action-setting" title="Kelola Butir Pertanyaan">
                                        <i class="bi bi-gear-fill"></i> Setting
                                    </a>

                                    <!-- Tombol Edit Paket -->
                                    <button type="button" class="btn-action btn-action-edit btn-edit-paket" 
                                            data-id="{{ $paket->id_soal }}"
                                            data-nama="{{ $paket->nama_soal }}"
                                            data-kategori="{{ $paket->kategori }}"
                                            data-jumlah="{{ $paket->jumlah_soal }}"
                                            data-status="{{ $paket->status }}"
                                            title="Edit Informasi Paket">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>

                                    <!-- Tombol Hapus Paket -->
                                    <button type="button" class="btn-action btn-action-delete btn-delete-paket"
                                            data-id="{{ $paket->id_soal }}"
                                            data-nama="{{ $paket->nama_soal }}"
                                            data-count="{{ $paket->pertanyaan_count }}"
                                            title="Hapus Paket Soal">
                                        <i class="bi bi-trash3-fill"></i> Hapus
                                    </button>

                                    <!-- Hidden form delete -->
                                    <form id="formDeletePaket-{{ $paket->id_soal }}" action="{{ route('admin.seleksi.paket.destroy', $paket->id_soal) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                Belum ada data paket soal yang tersedia. Silakan klik tombol <strong>Tambah Data Paket</strong> di atas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Paket Soal -->
<div class="modal fade" id="modalTambahPaket" tabindex="-1" aria-labelledby="modalTambahPaketLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-success text-white py-3">
                <h6 class="modal-title fw-bold" id="modalTambahPaketLabel">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Data Paket Soal
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.seleksi.paket.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark">Nama Paket Soal <span class="text-danger">*</span></label>
                        <input type="text" name="nama_soal" class="form-control rounded-3" placeholder="Contoh: Tauhid, Akhlaq, Fardlu 'Ain..." required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark">Kategori Soal <span class="text-danger">*</span></label>
                        <select name="kategori" class="form-select rounded-3" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="pendahuluan">Pendahuluan</option>
                            <option value="farduAin">Fardlu 'Ain</option>
                            <option value="prodi">Prodi</option>
                        </select>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small text-dark">Kapasitas Jumlah Soal <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah_soal" class="form-control rounded-3" min="1" max="100" value="5" required>
                            <small class="text-muted" style="font-size: 0.72rem;">Jumlah butir soal yang diujikan.</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small text-dark">Status Paket <span class="text-danger">*</span></label>
                            <select name="status" class="form-select rounded-3" required>
                                <option value="aktif" selected>Aktif (Tampil di Ujian)</option>
                                <option value="tidak">Nonaktif (Disimpan)</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold">
                        <i class="bi bi-save me-1"></i> Simpan Paket
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Paket Soal -->
<div class="modal fade" id="modalEditPaket" tabindex="-1" aria-labelledby="modalEditPaketLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-warning py-3 text-dark">
                <h6 class="modal-title fw-bold" id="modalEditPaketLabel">
                    <i class="bi bi-pencil-square me-1"></i> Edit Data Paket Soal
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditPaket" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark">Nama Paket Soal <span class="text-danger">*</span></label>
                        <input type="text" id="edit_nama_soal" name="nama_soal" class="form-control rounded-3" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark">Kategori Soal <span class="text-danger">*</span></label>
                        <select id="edit_kategori" name="kategori" class="form-select rounded-3" required>
                            <option value="pendahuluan">Pendahuluan</option>
                            <option value="farduAin">Fardlu 'Ain</option>
                            <option value="prodi">Prodi</option>
                        </select>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small text-dark">Kapasitas Jumlah Soal <span class="text-danger">*</span></label>
                            <input type="number" id="edit_jumlah_soal" name="jumlah_soal" class="form-control rounded-3" min="1" max="100" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small text-dark">Status Paket <span class="text-danger">*</span></label>
                            <select id="edit_status" name="status" class="form-select rounded-3" required>
                                <option value="aktif">Aktif (Tampil di Ujian)</option>
                                <option value="tidak">Nonaktif (Disimpan)</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning rounded-pill px-4 fw-semibold text-dark">
                        <i class="bi bi-save me-1"></i> Perbarui Paket
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Modal Edit Button Listener
        const editButtons = document.querySelectorAll('.btn-edit-paket');
        const modalEdit = new bootstrap.Modal(document.getElementById('modalEditPaket'));
        const formEdit = document.getElementById('formEditPaket');

        editButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const nama = this.getAttribute('data-nama');
                const kategori = this.getAttribute('data-kategori');
                const jumlah = this.getAttribute('data-jumlah');
                const status = this.getAttribute('data-status');

                formEdit.action = `/admin/seleksi/paket/${id}`;
                document.getElementById('edit_nama_soal').value = nama;
                document.getElementById('edit_kategori').value = kategori;
                document.getElementById('edit_jumlah_soal').value = jumlah;
                document.getElementById('edit_status').value = status;

                modalEdit.show();
            });
        });

        // Hapus Paket dengan SweetAlert2
        const deleteButtons = document.querySelectorAll('.btn-delete-paket');
        deleteButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const nama = this.getAttribute('data-nama');
                const count = this.getAttribute('data-count');
                const formDelete = document.getElementById(`formDeletePaket-${id}`);

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Hapus Paket Soal?',
                        html: `
                            <p class="text-muted small mb-2">Apakah Anda yakin ingin menghapus paket soal <strong>"${nama}"</strong>?</p>
                            <div class="alert alert-danger text-start small py-2 px-3 mb-0 rounded-3 border-0">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                Tindakan ini juga akan menghapus <strong>${count} butir soal</strong> di dalam paket ini dan tidak dapat dikembalikan.
                            </div>
                        `,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="bi bi-trash-fill me-1"></i> Ya, Hapus Paket',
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
                } else {
                    if (confirm(`Apakah Anda yakin ingin menghapus paket soal "${nama}"? Semua ${count} butir soal di dalamnya juga akan terhapus.`)) {
                        formDelete.submit();
                    }
                }
            });
        });
    });
</script>
@endpush
