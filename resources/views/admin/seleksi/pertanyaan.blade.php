@extends('layouts.admin')

@section('title', 'Kelola Soal - ' . $paket->nama_soal)
@section('page-title', 'Kelola Butir Soal Paket')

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

    /* Question Card Styling */
    .question-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid rgba(var(--stainaa-dark-rgb), 0.08);
        padding: 1.5rem;
        margin-bottom: 1.25rem;
        transition: all 0.2s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
    }

    .question-card:hover {
        border-color: var(--stainaa-green);
        box-shadow: 0 6px 18px rgba(11, 107, 58, 0.06);
    }

    .choice-box {
        background-color: #f8faf9;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        padding: 0.65rem 1rem;
        font-size: 0.86rem;
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        height: 100%;
        transition: all 0.2s ease;
    }

    .choice-box.is-correct {
        background-color: #ecfdf5;
        border-color: #a7f3d0;
        color: #065f46;
        font-weight: 600;
    }

    .choice-badge {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        font-weight: 700;
        flex-shrink: 0;
        background-color: #e5e7eb;
        color: #374151;
    }

    .choice-box.is-correct .choice-badge {
        background-color: #10b981;
        color: #ffffff;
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
    <!-- Back button & Header Info -->
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <a href="{{ route('admin.seleksi') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 shadow-sm d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Paket Soal
        </a>

        <div>
            <button type="button" class="btn btn-success btn-sm rounded-pill px-4 py-2 fw-semibold shadow-sm d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTambahPertanyaan">
                <i class="bi bi-plus-circle-fill"></i> Tambah Butir Soal
            </button>
        </div>
    </div>

    <!-- Package Overview Banner Card -->
    @php
        $kategoriLabel = [
            'pendahuluan' => 'Pendahuluan',
            'farduAin' => "Fardlu 'Ain",
            'prodi' => 'Prodi'
        ][$paket->kategori] ?? ucfirst($paket->kategori);

        $kategoriClass = 'badge-kategori-' . $paket->kategori;
        $totalInput = $pertanyaanList->count();
        $targetKapasitas = $paket->jumlah_soal;
        $persentase = $targetKapasitas > 0 ? min(100, round(($totalInput / $targetKapasitas) * 100)) : 0;
    @endphp

    <div class="admin-card mb-4">
        <div class="p-4 bg-light border-bottom">
            <div class="row align-items-center g-3">
                <div class="col-md-7">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge {{ $kategoriClass }} rounded-pill px-3 py-1 fw-semibold">
                            Kategori: {{ $kategoriLabel }}
                        </span>
                        <span class="badge bg-white text-dark border font-monospace" style="font-size: 0.72rem;">
                            Kode Paket: {{ $paket->kode_soal }}
                        </span>
                        @if($paket->status === 'aktif')
                            <span class="badge bg-success rounded-pill px-2.5 py-1">Aktif</span>
                        @else
                            <span class="badge bg-secondary rounded-pill px-2.5 py-1">Nonaktif</span>
                        @endif
                    </div>
                    <h4 class="fw-bold text-dark mb-1">{{ $paket->nama_soal }}</h4>
                    <p class="text-muted small mb-0">Halaman ini digunakan untuk mengelola seluruh butir soal pilihan ganda yang tergabung pada paket soal ini.</p>
                </div>

                <div class="col-md-5">
                    <div class="bg-white p-3 rounded-3 border">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small fw-bold text-dark">Kapasitas Butir Soal Terinput:</span>
                            <span class="badge {{ $totalInput >= $targetKapasitas ? 'bg-success' : 'bg-warning text-dark' }} rounded-pill px-3">
                                {{ $totalInput }} / {{ $targetKapasitas }} Butir Soal
                            </span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar {{ $totalInput >= $targetKapasitas ? 'bg-success' : 'bg-warning' }}" role="progressbar" style="width: {{ $persentase }}%" aria-valuenow="{{ $persentase }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <small class="text-muted" style="font-size: 0.7rem;">Target: {{ $targetKapasitas }} soal</small>
                            <small class="text-muted" style="font-size: 0.7rem;">Kelengkapan: {{ $persentase }}%</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Question List Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold text-dark mb-0">
            <i class="bi bi-list-task text-success me-1"></i> Daftar Butir Pertanyaan ({{ $totalInput }} Soal)
        </h6>
        @if($totalInput < $targetKapasitas)
            <span class="text-danger small">
                <i class="bi bi-exclamation-circle-fill me-1"></i> Masih diperlukan <strong>{{ $targetKapasitas - $totalInput }}</strong> butir soal lagi untuk memenuhi target paket.
            </span>
        @endif
    </div>

    <!-- Questions Items -->
    @forelse($pertanyaanList as $index => $item)
        <div class="question-card">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-success text-white rounded-pill px-3 py-1 fs-6 fw-bold">
                        No. {{ $index + 1 }}
                    </span>
                    <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.7rem;">
                        ID: #{{ $item->id_pertanyaan }} &bull; Kode: {{ $item->kode_pertanyaan }}
                    </span>
                    @if($item->status === 'aktif')
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-0.5" style="font-size: 0.7rem;">
                            Aktif
                        </span>
                    @else
                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-2 py-0.5" style="font-size: 0.7rem;">
                            Nonaktif
                        </span>
                    @endif
                </div>

                <div class="action-btn-group">
                    <!-- Edit Button -->
                    <button type="button" class="btn-action btn-action-edit btn-edit-pertanyaan"
                            data-id="{{ $item->id_pertanyaan }}"
                            data-pertanyaan="{{ $item->pertanyaan }}"
                            data-pa="{{ $item->pilihan_a }}"
                            data-pb="{{ $item->pilihan_b }}"
                            data-pc="{{ $item->pilihan_c }}"
                            data-pd="{{ $item->pilihan_d }}"
                            data-kunci="{{ $item->kunci_jawaban }}"
                            data-status="{{ $item->status }}"
                            title="Edit Butir Soal">
                        <i class="bi bi-pencil-square"></i> Edit
                    </button>

                    <!-- Delete Button -->
                    <button type="button" class="btn-action btn-action-delete btn-delete-pertanyaan"
                            data-id="{{ $item->id_pertanyaan }}"
                            data-no="{{ $index + 1 }}"
                            title="Hapus Butir Soal">
                        <i class="bi bi-trash3-fill"></i> Hapus
                    </button>

                    <form id="formDeletePertanyaan-{{ $item->id_pertanyaan }}" action="{{ route('admin.seleksi.pertanyaan.destroy', $item->id_pertanyaan) }}" method="POST" class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>

            <!-- Pertanyaan Content -->
            <div class="fs-6 text-dark fw-semibold mb-3 lh-base">
                {!! nl2br(e($item->pertanyaan)) !!}
            </div>

            <!-- Choices Grid (A, B, C, D) -->
            <div class="row g-2">
                @php
                    $choices = [
                        'a' => $item->pilihan_a,
                        'b' => $item->pilihan_b,
                        'c' => $item->pilihan_c,
                        'd' => $item->pilihan_d,
                    ];
                @endphp

                @foreach($choices as $opt => $text)
                    @php
                        $isCorrect = (strtolower($item->kunci_jawaban) === $opt);
                    @endphp
                    <div class="col-md-6">
                        <div class="choice-box {{ $isCorrect ? 'is-correct' : '' }}">
                            <div class="choice-badge">{{ strtoupper($opt) }}</div>
                            <div class="flex-grow-1">
                                {{ $text }}
                            </div>
                            @if($isCorrect)
                                <span class="badge bg-success rounded-pill px-2 py-1 ms-auto" style="font-size: 0.68rem;">
                                    <i class="bi bi-check-circle-fill me-1"></i> Kunci Jawaban
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="admin-card p-5 text-center text-muted">
            <i class="bi bi-file-earmark-plus fs-1 d-block mb-3 text-secondary opacity-50"></i>
            <h5 class="fw-bold text-dark mb-1">Belum Ada Butir Soal</h5>
            <p class="text-muted small mb-3">Paket soal ini belum memiliki butir pertanyaan. Silakan klik tombol di bawah untuk menambahkan butir soal pilihan ganda.</p>
            <div>
                <button type="button" class="btn btn-success rounded-pill px-4 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahPertanyaan">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Butir Soal Sekarang
                </button>
            </div>
        </div>
    @endforelse
</div>

<!-- Modal Tambah Butir Pertanyaan -->
<div class="modal fade" id="modalTambahPertanyaan" tabindex="-1" aria-labelledby="modalTambahPertanyaanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-success text-white py-3">
                <h6 class="modal-title fw-bold" id="modalTambahPertanyaanLabel">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Butir Soal ke Paket: {{ $paket->nama_soal }}
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.seleksi.pertanyaan.store', $paket->id_soal) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <!-- Pertanyaan -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark">Teks Pertanyaan <span class="text-danger">*</span></label>
                        <textarea name="pertanyaan" class="form-control rounded-3" rows="3" placeholder="Tuliskan butir pertanyaan di sini..." required></textarea>
                    </div>

                    <!-- Choices A & B -->
                    <div class="row g-3 mb-2">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Pilihan A <span class="text-danger">*</span></label>
                            <textarea name="pilihan_a" class="form-control rounded-3" rows="2" placeholder="Isi pilihan jawaban A..." required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Pilihan B <span class="text-danger">*</span></label>
                            <textarea name="pilihan_b" class="form-control rounded-3" rows="2" placeholder="Isi pilihan jawaban B..." required></textarea>
                        </div>
                    </div>

                    <!-- Choices C & D -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Pilihan C <span class="text-danger">*</span></label>
                            <textarea name="pilihan_c" class="form-control rounded-3" rows="2" placeholder="Isi pilihan jawaban C..." required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Pilihan D <span class="text-danger">*</span></label>
                            <textarea name="pilihan_d" class="form-control rounded-3" rows="2" placeholder="Isi pilihan jawaban D..." required></textarea>
                        </div>
                    </div>

                    <!-- Kunci Jawaban & Status -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Kunci Jawaban Benar <span class="text-danger">*</span></label>
                            <select name="kunci_jawaban" class="form-select rounded-3 fw-semibold text-success border-success" required>
                                <option value="">-- Tentukan Jawaban Benar --</option>
                                <option value="a">A</option>
                                <option value="b">B</option>
                                <option value="c">C</option>
                                <option value="d">D</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Status Butir Soal <span class="text-danger">*</span></label>
                            <select name="status" class="form-select rounded-3" required>
                                <option value="aktif" selected>Aktif (Dikeluarkan pada CBT)</option>
                                <option value="tidak">Nonaktif (Disimpan sementara)</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold">
                        <i class="bi bi-save me-1"></i> Simpan Butir Soal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Butir Pertanyaan -->
<div class="modal fade" id="modalEditPertanyaan" tabindex="-1" aria-labelledby="modalEditPertanyaanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-warning py-3 text-dark">
                <h6 class="modal-title fw-bold" id="modalEditPertanyaanLabel">
                    <i class="bi bi-pencil-square me-1"></i> Edit Butir Pertanyaan
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditPertanyaan" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <!-- Pertanyaan -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark">Teks Pertanyaan <span class="text-danger">*</span></label>
                        <textarea id="edit_pertanyaan" name="pertanyaan" class="form-control rounded-3" rows="3" required></textarea>
                    </div>

                    <!-- Choices A & B -->
                    <div class="row g-3 mb-2">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Pilihan A <span class="text-danger">*</span></label>
                            <textarea id="edit_pa" name="pilihan_a" class="form-control rounded-3" rows="2" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Pilihan B <span class="text-danger">*</span></label>
                            <textarea id="edit_pb" name="pilihan_b" class="form-control rounded-3" rows="2" required></textarea>
                        </div>
                    </div>

                    <!-- Choices C & D -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Pilihan C <span class="text-danger">*</span></label>
                            <textarea id="edit_pc" name="pilihan_c" class="form-control rounded-3" rows="2" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Pilihan D <span class="text-danger">*</span></label>
                            <textarea id="edit_pd" name="pilihan_d" class="form-control rounded-3" rows="2" required></textarea>
                        </div>
                    </div>

                    <!-- Kunci Jawaban & Status -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Kunci Jawaban Benar <span class="text-danger">*</span></label>
                            <select id="edit_kunci" name="kunci_jawaban" class="form-select rounded-3 fw-semibold text-success border-success" required>
                                <option value="a">A</option>
                                <option value="b">B</option>
                                <option value="c">C</option>
                                <option value="d">D</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Status Butir Soal <span class="text-danger">*</span></label>
                            <select id="edit_status_soal" name="status" class="form-select rounded-3" required>
                                <option value="aktif">Aktif (Dikeluarkan pada CBT)</option>
                                <option value="tidak">Nonaktif (Disimpan sementara)</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning rounded-pill px-4 fw-semibold text-dark">
                        <i class="bi bi-save me-1"></i> Perbarui Butir Soal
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
        // Modal Edit Pertanyaan Listener
        const editButtons = document.querySelectorAll('.btn-edit-pertanyaan');
        const modalEdit = new bootstrap.Modal(document.getElementById('modalEditPertanyaan'));
        const formEdit = document.getElementById('formEditPertanyaan');

        editButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const pertanyaan = this.getAttribute('data-pertanyaan');
                const pa = this.getAttribute('data-pa');
                const pb = this.getAttribute('data-pb');
                const pc = this.getAttribute('data-pc');
                const pd = this.getAttribute('data-pd');
                const kunci = this.getAttribute('data-kunci');
                const status = this.getAttribute('data-status');

                formEdit.action = `/admin/seleksi/pertanyaan/${id}`;
                document.getElementById('edit_pertanyaan').value = pertanyaan;
                document.getElementById('edit_pa').value = pa;
                document.getElementById('edit_pb').value = pb;
                document.getElementById('edit_pc').value = pc;
                document.getElementById('edit_pd').value = pd;
                document.getElementById('edit_kunci').value = kunci;
                document.getElementById('edit_status_soal').value = status;

                modalEdit.show();
            });
        });

        // Hapus Pertanyaan dengan SweetAlert2
        const deleteButtons = document.querySelectorAll('.btn-delete-pertanyaan');
        deleteButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const no = this.getAttribute('data-no');
                const formDelete = document.getElementById(`formDeletePertanyaan-${id}`);

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Hapus Butir Soal?',
                        text: `Apakah Anda yakin ingin menghapus butir pertanyaan No. ${no}?`,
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
                } else {
                    if (confirm(`Apakah Anda yakin ingin menghapus butir pertanyaan No. ${no}?`)) {
                        formDelete.submit();
                    }
                }
            });
        });
    });
</script>
@endpush
