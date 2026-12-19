@extends('layouts.admin')

@section('title', 'Hasil Ujian Seleksi Masuk')
@section('page-title', 'Hasil Ujian Masuk Online (CBT)')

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

    /* Modern Aesthetic Action Button */
    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        padding: 0.28rem 0.65rem;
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

    .btn-action-info {
        background-color: #f0f9ff;
        color: #0284c7;
        border-color: #bae6fd;
    }
    .btn-action-info:hover {
        background-color: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
        box-shadow: 0 2px 6px rgba(2, 132, 199, 0.25);
        transform: translateY(-1px);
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
        box-shadow: 0 2px 6px rgba(5, 150, 105, 0.25);
        transform: translateY(-1px);
    }

    .btn-action-cancel {
        background-color: #fff1f2;
        color: #e11d48;
        border-color: #fecdd3;
    }
    .btn-action-cancel:hover {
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
            <a class="nav-link" href="{{ route('admin.seleksi') }}">
                <i class="bi bi-folder2-open me-2"></i>Paket Soal CBT
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" href="{{ route('admin.seleksi.hasil') }}">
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
                <div class="metric-icon-box bg-primary-subtle text-primary">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0 text-dark">{{ $totalPeserta }}</h3>
                    <span class="text-muted small fw-medium">Total Peserta Selesai</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon-box bg-success-subtle text-success">
                    <i class="bi bi-bar-chart-fill"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0 text-dark">{{ $avgScore }}</h3>
                    <span class="text-muted small fw-medium">Rata-rata Skor Ujian</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon-box bg-warning-subtle text-warning">
                    <i class="bi bi-trophy-fill"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0 text-dark">{{ $highestScore }}</h3>
                    <span class="text-muted small fw-medium">Skor Tertinggi</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon-box bg-secondary-subtle text-secondary">
                    <i class="bi bi-graph-down"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0 text-dark">{{ $lowestScore }}</h3>
                    <span class="text-muted small fw-medium">Skor Terendah</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Card: Hasil Ujian Peserta Table -->
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h5 class="admin-card-title">
                    <i class="bi bi-award-fill text-success"></i> Data Hasil Ujian Seleksi CBT
                </h5>
                <small class="text-muted">Daftar calon mahasiswa baru tahun {{ date('Y') }} yang telah menyelesaikan ujian masuk online.</small>
            </div>
            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2 fw-semibold">
                <i class="bi bi-calendar-check me-1"></i> Periode Tahun {{ date('Y') }}
            </span>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="p-3 bg-light border-bottom">
            <form action="{{ route('admin.seleksi.hasil') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama, token/nomor pendaftaran, atau kode seleksi..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status_seleksi" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- Semua Status Seleksi --</option>
                        <option value="menunggu" {{ request('status_seleksi') == 'menunggu' ? 'selected' : '' }}>Menunggu Approve ({{ $pendingSeleksiApprove ?? 0 }})</option>
                        <option value="lulus" {{ request('status_seleksi') == 'lulus' ? 'selected' : '' }}>Lulus Seleksi</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 w-100">Cari Data</button>
                    @if(request()->hasAny(['search', 'status_seleksi']))
                        <a href="{{ route('admin.seleksi.hasil') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-2" title="Reset Filter">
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
                        <th style="width: 55px;" class="text-center">No</th>
                        <th>Calon Mahasiswa</th>
                        <th>Program Studi Pilihan</th>
                        <th>Waktu Ujian</th>
                        <th class="text-center" style="width: 130px;">Hasil Ujian</th>
                        <th class="text-center" style="width: 90px;">Skor</th>
                        <th class="text-center" style="width: 145px;">Status Seleksi</th>
                        <th class="text-center" style="width: 215px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($hasilList as $index => $item)
                        @php
                            $user = $item->user;
                            $approve = $user ? $user->approve : null;
                            $isLulusSeleksi = $approve && $approve->status_seleksi === 'selesai';
                            $isFinalApproved = $approve && $approve->status === 'setuju';
                            $prodiPrimer = $user && $user->seleksiProdi && $user->seleksiProdi->prodiPrimer ? $user->seleksiProdi->prodiPrimer->nama_prodi : '-';
                            $score = (int) $item->score;
                            $scoreClass = $score >= 70 ? 'text-success' : ($score >= 50 ? 'text-warning' : 'text-danger');
                        @endphp
                        <tr>
                            <td class="text-center fw-bold text-muted">{{ $hasilList->firstItem() + $index }}</td>
                            <td>
                                <div class="fw-bold text-dark fs-6">{{ $user ? $user->nama : 'User Tidak Ditemukan' }}</div>
                                <div class="d-flex align-items-center gap-1 mt-1 flex-wrap">
                                    <span class="badge bg-light text-dark border font-monospace" style="font-size: 0.7rem;">
                                        Token: {{ $item->token }}
                                    </span>
                                    <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.7rem;">
                                        Kode: {{ $item->kode_seleksi }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $prodiPrimer }}</div>
                                <small class="text-muted">Jenjang S1</small>
                            </td>
                            <td>
                                <div class="text-dark small"><i class="bi bi-calendar-event me-1 text-muted"></i> {{ $item->tanggal_mulai }}</div>
                                <div class="text-muted small"><i class="bi bi-clock me-1 text-muted"></i> Durasi: {{ $item->total_durasi }}</div>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1 mb-1">
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5" title="Benar">
                                        {{ $item->total_benar }} B
                                    </span>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-0.5" title="Salah">
                                        {{ $item->total_salah }} S
                                    </span>
                                </div>
                                <small class="text-muted d-block" style="font-size: 0.72rem;">Total: {{ $item->total_soal }} Soal</small>
                            </td>
                            <td class="text-center">
                                <span class="fs-4 fw-bold {{ $scoreClass }}">{{ $score }}</span>
                            </td>
                            <td class="text-center">
                                @if($isLulusSeleksi)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 fw-semibold">
                                        <i class="bi bi-check-circle-fill me-1"></i> Lulus Seleksi
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2.5 py-1 fw-semibold">
                                        <i class="bi bi-clock-fill me-1"></i> Menunggu Approve
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center justify-content-center gap-1 flex-wrap">
                                    <button type="button" class="btn-action btn-action-info btn-detail-jawaban"
                                            data-id="{{ $item->id_seleksi }}"
                                            data-nama="{{ $user ? $user->nama : '-' }}"
                                            data-token="{{ $item->token }}"
                                            data-skor="{{ $score }}"
                                            data-benar="{{ $item->total_benar }}"
                                            data-salah="{{ $item->total_salah }}"
                                            data-durasi="{{ $item->total_durasi }}"
                                            title="Lihat Lembar Jawaban CBT">
                                        <i class="bi bi-eye-fill"></i> Lembar
                                    </button>

                                    @if(!$isLulusSeleksi)
                                        <button type="button" class="btn-action btn-action-approve btn-approve-seleksi"
                                                data-id="{{ $item->id_seleksi }}"
                                                data-nama="{{ $user ? $user->nama : $item->token }}"
                                                data-skor="{{ $score }}"
                                                title="Approve Hasil Seleksi (Luluskan Ujian)">
                                            <i class="bi bi-check-lg"></i> Approve
                                        </button>
                                        <form id="formApproveSeleksi-{{ $item->id_seleksi }}" action="{{ route('admin.seleksi.hasil.approve', $item->id_seleksi) }}" method="POST" class="d-none">
                                            @csrf
                                        </form>
                                    @elseif(!$isFinalApproved)
                                        <button type="button" class="btn-action btn-action-cancel btn-batal-seleksi"
                                                data-id="{{ $item->id_seleksi }}"
                                                data-nama="{{ $user ? $user->nama : $item->token }}"
                                                title="Batalkan Approve Hasil Seleksi">
                                            <i class="bi bi-arrow-counterclockwise"></i> Batal
                                        </button>
                                        <form id="formBatalSeleksi-{{ $item->id_seleksi }}" action="{{ route('admin.seleksi.hasil.batal', $item->id_seleksi) }}" method="POST" class="d-none">
                                            @csrf
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                Belum ada riwayat hasil ujian seleksi masuk calon mahasiswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($hasilList->hasPages())
            <div class="p-3 border-top">
                {{ $hasilList->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Detail Lembar Jawaban Peserta -->
<div class="modal fade" id="modalDetailJawaban" tabindex="-1" aria-labelledby="modalDetailJawabanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-primary text-white py-3">
                <h6 class="modal-title fw-bold" id="modalDetailJawabanLabel">
                    <i class="bi bi-clipboard-data-fill me-1"></i> Lembar Jawaban CBT: <span id="modalPesertaNama">-</span>
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Summary Header -->
                <div class="row g-2 mb-4 text-center">
                    <div class="col-4">
                        <div class="p-2 rounded bg-light border">
                            <small class="text-muted d-block">Skor Akhir</small>
                            <span class="fs-4 fw-bold text-success" id="modalSkorVal">0</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded bg-light border">
                            <small class="text-muted d-block">Jawaban Benar / Salah</small>
                            <span class="fs-5 fw-bold text-dark"><span class="text-success" id="modalBenarVal">0</span> / <span class="text-danger" id="modalSalahVal">0</span></span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded bg-light border">
                            <small class="text-muted d-block">Durasi Pengerjaan</small>
                            <span class="fs-5 fw-bold text-primary" id="modalDurasiVal">-</span>
                        </div>
                    </div>
                </div>

                <!-- Answer Sheet Container -->
                <h6 class="fw-bold text-dark mb-2"><i class="bi bi-list-check text-primary me-1"></i> Rincian Jawaban Soal:</h6>
                <div id="jawabanContent">
                    <div class="text-center py-4 text-muted">
                        <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div> Memuat rincian lembar jawaban...
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-0 py-2">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const detailButtons = document.querySelectorAll('.btn-detail-jawaban');
        const modalDetail = new bootstrap.Modal(document.getElementById('modalDetailJawaban'));

        detailButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const nama = this.getAttribute('data-nama');
                const skor = this.getAttribute('data-skor');
                const benar = this.getAttribute('data-benar');
                const salah = this.getAttribute('data-salah');
                const durasi = this.getAttribute('data-durasi');

                document.getElementById('modalPesertaNama').textContent = nama;
                document.getElementById('modalSkorVal').textContent = skor;
                document.getElementById('modalBenarVal').textContent = benar;
                document.getElementById('modalSalahVal').textContent = salah;
                document.getElementById('modalDurasiVal').textContent = durasi;

                const jawabanContent = document.getElementById('jawabanContent');
                jawabanContent.innerHTML = `
                    <div class="text-center py-4 text-muted">
                        <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div> Memuat rincian lembar jawaban...
                    </div>
                `;

                modalDetail.show();

                // Fetch details via AJAX
                fetch(`/admin/seleksi/hasil/${id}`)
                    .then(response => response.json())
                    .then(res => {
                        if (res.success && res.data && res.data.jawaban) {
                            if (res.data.jawaban.length === 0) {
                                jawabanContent.innerHTML = `<div class="alert alert-info text-center small py-3 mb-0">Rincian butir jawaban belum tersedia untuk sesi ujian ini.</div>`;
                                return;
                            }

                            let html = '<div class="table-responsive"><table class="table table-sm table-hover align-middle mb-0">';
                            html += '<thead class="table-light"><tr><th style="width:40px;">No</th><th>Pertanyaan</th><th style="width:110px;" class="text-center">Jawaban Anda</th><th style="width:110px;" class="text-center">Kunci</th><th style="width:90px;" class="text-center">Status</th></tr></thead><tbody>';

                            res.data.jawaban.forEach((jb, i) => {
                                const qText = jb.pertanyaan ? jb.pertanyaan.pertanyaan : ('Pertanyaan #' + jb.id_pertanyaan);
                                const kunci = jb.pertanyaan ? jb.pertanyaan.kunci_jawaban : '-';
                                const isCorrect = (jb.status === 'benar');

                                html += `<tr>
                                    <td class="text-center text-muted fw-bold">${i + 1}</td>
                                    <td class="small">${qText}</td>
                                    <td class="text-center text-uppercase fw-bold">${jb.jawaban || '-'}</td>
                                    <td class="text-center text-uppercase text-success fw-bold">${kunci}</td>
                                    <td class="text-center">
                                        ${isCorrect 
                                            ? '<span class="badge bg-success"><i class="bi bi-check"></i> Benar</span>' 
                                            : '<span class="badge bg-danger"><i class="bi bi-x"></i> Salah</span>'}
                                    </td>
                                </tr>`;
                            });

                            html += '</tbody></table></div>';
                            jawabanContent.innerHTML = html;
                        } else {
                            jawabanContent.innerHTML = `<div class="alert alert-danger text-center small py-3 mb-0">Gagal memuat rincian lembar jawaban.</div>`;
                        }
                    })
                    .catch(() => {
                        jawabanContent.innerHTML = `<div class="alert alert-danger text-center small py-3 mb-0">Terjadi kesalahan koneksi saat memuat data.</div>`;
                    });
            });
        });

        // Approve Khusus Hasil Seleksi
        document.querySelectorAll('.btn-approve-seleksi').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.dataset.id;
                const nama = this.dataset.nama;
                const skor = this.dataset.skor;
                const form = document.getElementById(`formApproveSeleksi-${id}`);

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Approve Hasil Seleksi?',
                        html: `Tetapkan <strong>${nama}</strong> (Skor CBT: <strong class="text-success">${skor}</strong>) sebagai <strong>Lulus Seleksi</strong>?<br><small class="text-muted">Menu Pembayaran akan otomatis terbuka bagi peserta ini.</small>`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#0B6B3A',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="bi bi-check-circle me-1"></i> Ya, Approve Lulus',
                        cancelButtonText: 'Batal',
                        reverseButtons: true
                    }).then(res => {
                        if (res.isConfirmed && form) form.submit();
                    });
                } else if (confirm(`Approve hasil seleksi ${nama} (Skor: ${skor}) sebagai Lulus Seleksi?`) && form) {
                    form.submit();
                }
            });
        });

        // Batalkan Approve Hasil Seleksi
        document.querySelectorAll('.btn-batal-seleksi').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.dataset.id;
                const nama = this.dataset.nama;
                const form = document.getElementById(`formBatalSeleksi-${id}`);

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Batalkan Approve Seleksi?',
                        html: `Kembalikan status seleksi <strong>${nama}</strong> menjadi <strong>Menunggu Approve</strong>?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Batalkan',
                        cancelButtonText: 'Tutup',
                        reverseButtons: true
                    }).then(res => {
                        if (res.isConfirmed && form) form.submit();
                    });
                } else if (confirm(`Batalkan approve seleksi untuk ${nama}?`) && form) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
