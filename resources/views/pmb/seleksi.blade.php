@extends('pmb.layouts.app')

@section('title', 'Seleksi & Ujian Masuk Online')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1 text-dark">
                    <i class="bi bi-mortarboard-fill text-primary me-2"></i>Pilihan Program Studi & Ujian Seleksi
                </h4>
                <p class="text-muted small mb-0">Tentukan program studi pilihan Anda dan selesaikan ujian seleksi masuk online PMB STAINAA.</p>
            </div>
            <a href="{{ route('pmb.dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Dashboard
            </a>
        </div>

        <!-- 1. Pilihan Program Studi Section -->
        <div class="card card-pmb border-0 p-4 shadow-sm mb-4">
            <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-weight: bold;">
                        1
                    </div>
                    <h5 class="fw-bold text-dark mb-0">Pilihan Program Studi</h5>
                </div>
                @if($seleksiProdi)
                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Telah Dipilih</span>
                @else
                    <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i> Belum Dipilih</span>
                @endif
            </div>

            @if($seleksiProdi)
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="badge bg-primary mb-2">Pilihan 1 (Primer)</span>
                            <h5 class="fw-bold text-dark mb-1">
                                {{ $seleksiProdi->prodiPrimer ? $seleksiProdi->prodiPrimer->nama_prodi : 'Prodi ID ' . $seleksiProdi->prodi_primer }}
                            </h5>
                            <small class="text-muted">Jenjang: S1 (Strata 1)</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="badge bg-secondary mb-2">Pilihan 2 (Sekunder)</span>
                            <h5 class="fw-bold text-dark mb-1">
                                {{ $seleksiProdi->prodiSekunder ? $seleksiProdi->prodiSekunder->nama_prodi : 'Prodi ID ' . $seleksiProdi->prodi_sekunder }}
                            </h5>
                            <small class="text-muted">Jenjang: S1 (Strata 1)</small>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Form Edit / Pilih Prodi -->
            <form action="{{ route('pmb.seleksi.prodi') }}" method="POST" class="mt-2">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Pilih Program Studi Ke-1 (Utama) <span class="text-danger">*</span></label>
                        <select name="prodi_primer" class="form-select @error('prodi_primer') is-invalid @enderror" required>
                            <option value="">-- Pilih Program Studi 1 --</option>
                            @foreach($prodiList as $prodi)
                                <option value="{{ $prodi->id_prodi }}" {{ old('prodi_primer', $seleksiProdi ? $seleksiProdi->prodi_primer : '') == $prodi->id_prodi ? 'selected' : '' }}>
                                    {{ $prodi->nama_prodi }} ({{ $prodi->code_jenjang_pendidikan }})
                                </option>
                            @endforeach
                        </select>
                        @error('prodi_primer')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Pilih Program Studi Ke-2 (Alternatif) <span class="text-danger">*</span></label>
                        <select name="prodi_sekunder" class="form-select @error('prodi_sekunder') is-invalid @enderror" required>
                            <option value="">-- Pilih Program Studi 2 --</option>
                            @foreach($prodiList as $prodi)
                                <option value="{{ $prodi->id_prodi }}" {{ old('prodi_sekunder', $seleksiProdi ? $seleksiProdi->prodi_sekunder : '') == $prodi->id_prodi ? 'selected' : '' }}>
                                    {{ $prodi->nama_prodi }} ({{ $prodi->code_jenjang_pendidikan }})
                                </option>
                            @endforeach
                        </select>
                        @error('prodi_sekunder')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-pmb btn-sm rounded-pill px-4">
                        <i class="bi bi-save me-1"></i> {{ $seleksiProdi ? 'Ubah Pilihan Prodi' : 'Simpan Pilihan Program Studi' }}
                    </button>
                </div>
            </form>
        </div>

        <!-- 2. Ujian Seleksi Online Section -->
        <div class="card card-pmb border-0 p-4 shadow-sm">
            <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-weight: bold;">
                        2
                    </div>
                    <h5 class="fw-bold text-dark mb-0">Ujian Masuk Online (Computer Based Test)</h5>
                </div>
                @if($seleksi)
                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Ujian Selesai</span>
                @else
                    <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i> Belum Dilaksanakan</span>
                @endif
            </div>

            @if($seleksi)
                @php
                    $scoreVal = (int) $seleksi->score;
                    $scoreColor = $scoreVal >= 70 ? 'text-success' : ($scoreVal >= 50 ? 'text-warning' : 'text-danger');
                    $isLulusSeleksi = $approve && $approve->status_seleksi === 'selesai';
                @endphp
                <!-- Exam Result Card -->
                <div class="bg-light border rounded-3 p-4 mb-4">
                    <div class="row align-items-center text-center text-md-start">
                        <div class="col-md-3 text-center border-end mb-3 mb-md-0">
                            <small class="text-muted text-uppercase fw-semibold">Skor Akhir Ujian</small>
                            <div class="display-3 fw-bold {{ $scoreColor }} my-1">{{ $seleksi->score }}</div>
                            @if($isLulusSeleksi)
                                <span class="badge bg-success px-3 py-1 rounded-pill">
                                    <i class="bi bi-check-circle me-1"></i> Status: Lulus Seleksi
                                </span>
                                <div class="mt-2">
                                    <a href="{{ route('pmb.pembayaran') }}" class="btn btn-outline-success btn-sm rounded-pill px-3 py-1" style="font-size: 0.75rem;">
                                        Lanjut Pembayaran <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            @else
                                <span class="badge bg-warning text-dark px-3 py-1 rounded-pill">
                                    <i class="bi bi-clock-history me-1"></i> Belum Lulus / Menunggu Approve
                                </span>
                                <small class="d-block text-muted mt-1" style="font-size: 0.72rem;">Menunggu persetujuan hasil seleksi oleh Admin</small>
                            @endif
                        </div>
                        <div class="col-md-9 ps-md-4">
                            <h6 class="fw-bold text-dark mb-2">Ringkasan Hasil Ujian Seleksi PMB</h6>
                            <div class="row g-2 mb-3">
                                <div class="col-6 col-sm-3">
                                    <div class="bg-white p-2 rounded border text-center">
                                        <small class="text-muted d-block">Total Soal</small>
                                        <strong class="fs-5 text-dark">{{ $seleksi->total_soal }}</strong>
                                    </div>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <div class="bg-white p-2 rounded border text-center">
                                        <small class="text-muted d-block">Jawaban Benar</small>
                                        <strong class="fs-5 text-success">{{ $seleksi->total_benar }}</strong>
                                    </div>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <div class="bg-white p-2 rounded border text-center">
                                        <small class="text-muted d-block">Jawaban Salah</small>
                                        <strong class="fs-5 text-danger">{{ $seleksi->total_salah }}</strong>
                                    </div>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <div class="bg-white p-2 rounded border text-center">
                                        <small class="text-muted d-block">Durasi Pengerjaan</small>
                                        <strong class="fs-5 text-primary">{{ $seleksi->total_durasi }}</strong>
                                    </div>
                                </div>
                            </div>
                            <small class="text-muted">
                                <i class="bi bi-calendar-event me-1"></i> Tanggal Ujian: {{ $seleksi->tanggal_mulai }} | Kode Seleksi: <span class="font-monospace text-dark">{{ $seleksi->kode_seleksi }}</span>
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Detail Jawaban Per Soal Accordion -->
                @if(count($jawabanUser) > 0)
                    <div class="accordion" id="accordionJawaban">
                        <div class="accordion-item border rounded-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed py-2" type="button" data-bs-toggle="collapse" data-bs-target="#collapseJawaban">
                                    <i class="bi bi-list-check me-2 text-primary"></i> Lihat Detail Lembar Jawaban Soal ({{ count($jawabanUser) }} Butir)
                                </button>
                            </h2>
                            <div id="collapseJawaban" class="accordion-collapse collapse" data-bs-parent="#accordionJawaban">
                                <div class="accordion-body p-3">
                                    <div class="table-responsive">
                                        <table class="table table-sm table-hover align-middle mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th style="width: 50px;">No</th>
                                                    <th>Pertanyaan</th>
                                                    <th style="width: 120px;" class="text-center">Jawaban Anda</th>
                                                    <th style="width: 100px;" class="text-center">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($jawabanUser as $idx => $jb)
                                                    <tr>
                                                        <td>{{ $idx + 1 }}</td>
                                                        <td>{{ $jb->pertanyaan ? $jb->pertanyaan->pertanyaan : 'Pertanyaan #' . $jb->id_pertanyaan }}</td>
                                                        <td class="text-center text-uppercase fw-bold">{{ $jb->jawaban }}</td>
                                                        <td class="text-center">
                                                            @if($jb->status === 'benar')
                                                                <span class="badge bg-success"><i class="bi bi-check"></i> Benar</span>
                                                            @else
                                                                <span class="badge bg-danger"><i class="bi bi-x"></i> Salah</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @else
                <!-- Pre-exam Instructions and Start Button -->
                <div class="p-3 bg-light rounded-3 border mb-4">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-info-circle me-1 text-primary"></i> Petunjuk Ujian Seleksi Online:</h6>
                    <ul class="small text-muted mb-0 ps-3">
                        <li class="mb-1">Ujian terdiri dari <strong>{{ $totalPertanyaan }} butir pertanyaan pilihan ganda</strong> (Materi: Furudul Ainiyah, Pendahuluan, Akhlaq, Tauhid).</li>
                        <li class="mb-1">Alokasi waktu pengerjaan adalah <strong>30 menit</strong> sejak tombol Mulai Ujian ditekan.</li>
                        <li class="mb-1">Pastikan koneksi internet Anda stabil sebelum memulai ujian.</li>
                        <li class="mb-1">Jawaban akan terkoreksi otomatis dan nilai Anda akan langsung keluar setelah dikirimkan.</li>
                        <li>Ujian hanya dapat dikerjakan <strong>1 (satu) kali</strong>.</li>
                    </ul>
                </div>

                <div class="text-center py-2">
                    @if(!$seleksiProdi)
                        <div class="alert alert-warning d-inline-block small mb-3">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> Mohon simpan <strong>Pilihan Program Studi</strong> di atas terlebih dahulu sebelum memulai ujian.
                        </div>
                    @else
                        <a href="{{ route('pmb.seleksi.ujian') }}" id="btnMulaiUjian" class="btn btn-success btn-lg px-5 py-3 rounded-pill shadow fw-bold">
                            <i class="bi bi-play-circle-fill me-2"></i> Mulai Ujian Seleksi Sekarang
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const btnMulai = document.getElementById('btnMulaiUjian');
        if (btnMulai) {
            btnMulai.addEventListener('click', function (e) {
                e.preventDefault();
                const targetUrl = this.getAttribute('href');

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Mulai Ujian Masuk Online?',
                        html: `
                            <p class="text-muted small mb-3">
                                Apakah Anda sudah siap memulai ujian seleksi masuk online PMB STAINAA?
                            </p>
                            <div class="p-3 rounded-3 text-start small mb-1" style="background-color: #f8f9fa; border: 1px solid #e9ecef;">
                                <div class="d-flex align-items-start gap-2 mb-2">
                                    <i class="bi bi-clock-history text-success fs-5 lh-1"></i>
                                    <div>
                                        <strong class="text-dark">Durasi Pengerjaan:</strong>
                                        <div class="text-secondary">Waktu <strong>30 menit</strong> akan langsung berjalan setelah Anda menekan tombol di bawah.</div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-start gap-2">
                                    <i class="bi bi-exclamation-circle text-warning fs-5 lh-1"></i>
                                    <div>
                                        <strong class="text-dark">Ketentuan:</strong>
                                        <div class="text-secondary">Pastikan koneksi internet stabil. Ujian hanya dapat dikerjakan <strong>1 (satu) kali</strong>.</div>
                                    </div>
                                </div>
                            </div>
                        `,
                        icon: 'question',
                        iconColor: '#0B6B3A',
                        showCancelButton: true,
                        confirmButtonColor: '#0B6B3A',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="bi bi-play-circle-fill me-1"></i> Ya, Mulai Ujian Sekarang',
                        cancelButtonText: 'Batal',
                        reverseButtons: true,
                        allowOutsideClick: false,
                        focusConfirm: true,
                        customClass: {
                            confirmButton: 'px-4 py-2 rounded-pill fw-semibold',
                            cancelButton: 'px-4 py-2 rounded-pill'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: 'Menyiapkan Soal Ujian...',
                                text: 'Mohon tunggu sebentar, Anda sedang dialihkan ke lembar ujian.',
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                showConfirmButton: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });
                            window.location.href = targetUrl;
                        }
                    });
                } else {
                    if (confirm('Apakah Anda sudah siap memulai ujian seleksi? Waktu 30 menit akan berjalan setelah Anda klik OK.')) {
                        window.location.href = targetUrl;
                    }
                }
            });
        }
    });
</script>
@endpush
