@extends('pmb.layouts.app')

@section('title', 'Ruang Ujian Masuk Online - PMB STAINAA')

@push('styles')
<style>
    .cbt-option {
        cursor: pointer;
        transition: all 0.2s ease;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 12px 16px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .cbt-option:hover {
        background-color: #f1f5f9;
        border-color: #94a3b8;
    }
    .form-check-input:checked + .cbt-option {
        background-color: #ecfdf5;
        border-color: #10b981;
        color: #065f46;
        font-weight: 600;
    }
    .cbt-nav-btn {
        width: 38px;
        height: 38px;
        font-size: 0.85rem;
        font-weight: 600;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 3px;
        text-decoration: none;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #475569;
        transition: all 0.2s;
    }
    .cbt-nav-btn.answered {
        background-color: #10b981;
        border-color: #10b981;
        color: #fff;
    }
    .cbt-timer-card {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        color: #fff;
        border-radius: 12px;
    }
</style>
@endpush

@section('content')
<div class="row g-4">
    <!-- Left Column: Questions Form -->
    <div class="col-lg-8">
        <form action="{{ route('pmb.seleksi.submit') }}" method="POST" id="cbtForm">
            @csrf
            <input type="hidden" name="durasi_terpakai" id="durasi_terpakai" value="1 menit">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-dark mb-0">
                    <i class="bi bi-mortarboard text-success me-2"></i>Lembar Ujian Seleksi Online
                </h5>
                <span class="badge bg-secondary">Total: {{ count($pertanyaan) }} Soal</span>
            </div>

            @foreach($pertanyaan as $idx => $q)
                <div class="card card-pmb border-0 p-4 mb-4 shadow-sm" id="soal-card-{{ $idx + 1 }}">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-bold">
                            Nomor Soal {{ $idx + 1 }}
                        </span>
                        @if($q->soal)
                            <span class="badge bg-light text-muted border small">{{ $q->soal->nama_soal }}</span>
                        @endif
                    </div>

                    <div class="fs-6 fw-semibold text-dark mb-4 lh-base" style="white-space: pre-line;">
                        {{ $q->pertanyaan }}
                    </div>

                    <!-- Choices A, B, C, D -->
                    <div class="cbt-options-group">
                        <!-- Option A -->
                        <div>
                            <input type="radio" class="form-check-input d-none q-radio" name="jawaban[{{ $q->id_pertanyaan }}]" id="opt_{{ $q->id_pertanyaan }}_a" value="a" data-question-num="{{ $idx + 1 }}">
                            <label class="cbt-option" for="opt_{{ $q->id_pertanyaan }}_a">
                                <span class="badge bg-light text-dark border px-2 py-1">A</span>
                                <span>{{ $q->pilihan_a }}</span>
                            </label>
                        </div>

                        <!-- Option B -->
                        <div>
                            <input type="radio" class="form-check-input d-none q-radio" name="jawaban[{{ $q->id_pertanyaan }}]" id="opt_{{ $q->id_pertanyaan }}_b" value="b" data-question-num="{{ $idx + 1 }}">
                            <label class="cbt-option" for="opt_{{ $q->id_pertanyaan }}_b">
                                <span class="badge bg-light text-dark border px-2 py-1">B</span>
                                <span>{{ $q->pilihan_b }}</span>
                            </label>
                        </div>

                        <!-- Option C -->
                        <div>
                            <input type="radio" class="form-check-input d-none q-radio" name="jawaban[{{ $q->id_pertanyaan }}]" id="opt_{{ $q->id_pertanyaan }}_c" value="c" data-question-num="{{ $idx + 1 }}">
                            <label class="cbt-option" for="opt_{{ $q->id_pertanyaan }}_c">
                                <span class="badge bg-light text-dark border px-2 py-1">C</span>
                                <span>{{ $q->pilihan_c }}</span>
                            </label>
                        </div>

                        <!-- Option D -->
                        <div>
                            <input type="radio" class="form-check-input d-none q-radio" name="jawaban[{{ $q->id_pertanyaan }}]" id="opt_{{ $q->id_pertanyaan }}_d" value="d" data-question-num="{{ $idx + 1 }}">
                            <label class="cbt-option" for="opt_{{ $q->id_pertanyaan }}_d">
                                <span class="badge bg-light text-dark border px-2 py-1">D</span>
                                <span>{{ $q->pilihan_d }}</span>
                            </label>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Submit Button bottom -->
            <div class="card card-pmb p-4 border-0 shadow-sm text-center mb-5">
                <p class="text-muted small mb-3">Pastikan Anda telah memeriksa semua butir soal sebelum mengakhiri ujian.</p>
                <div>
                    <button type="button" class="btn btn-success btn-lg px-5 py-2 rounded-pill fw-bold" onclick="confirmSubmit()">
                        <i class="bi bi-send-check me-2"></i> Kumpulkan Lembar Jawaban Ujian
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Right Column: Timer & Navigation Grid (Sticky) -->
    <div class="col-lg-4">
        <div class="position-sticky" style="top: 20px;">
            <!-- Timer Card -->
            <div class="card cbt-timer-card p-3 shadow-sm border-0 mb-3 text-center">
                <small class="text-white-50 text-uppercase fw-semibold" style="letter-spacing: 1px;">Sisa Waktu Ujian</small>
                <div class="display-5 fw-bold text-warning font-monospace my-1" id="timerDisplay">30:00</div>
                <small class="text-white-50"><i class="bi bi-shield-lock me-1"></i> Ujian akan otomatis terkirim saat waktu habis</small>
            </div>

            <!-- Question Navigation Grid -->
            <div class="card card-pmb border-0 p-3 shadow-sm mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold mb-0 text-dark small">Nomor Soal</h6>
                    <span class="small text-muted" id="answeredCount">0 / {{ count($pertanyaan) }} Dijawab</span>
                </div>
                <div class="d-flex flex-wrap justify-content-center p-2 bg-light rounded-3 border">
                    @foreach($pertanyaan as $idx => $q)
                        <a href="#soal-card-{{ $idx + 1 }}" class="cbt-nav-btn" id="nav-btn-{{ $idx + 1 }}">
                            {{ $idx + 1 }}
                        </a>
                    @endforeach
                </div>
                <div class="d-flex justify-content-center gap-3 mt-3 small text-muted">
                    <span><span class="badge bg-success me-1">&nbsp;</span> Sudah Dijawab</span>
                    <span><span class="badge bg-white border text-dark me-1">&nbsp;</span> Belum</span>
                </div>
            </div>

            <!-- Candidate Info Mini Card -->
            <div class="card card-pmb border-0 p-3 shadow-sm small text-muted">
                <div class="fw-semibold text-dark mb-1">{{ $user->nama }}</div>
                <div>Token: <span class="font-monospace text-dark">{{ $user->token }}</span></div>
                @if($seleksiProdi && $seleksiProdi->prodiPrimer)
                    <div>Prodi: <span class="text-success fw-semibold">{{ $seleksiProdi->prodiPrimer->nama_prodi }}</span></div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // 30 Minutes countdown timer
    let totalSeconds = {{ $durasiMenit * 60 }};
    let secondsElapsed = 0;
    const timerElement = document.getElementById('timerDisplay');
    const form = document.getElementById('cbtForm');
    const durasiInput = document.getElementById('durasi_terpakai');

    const countdownInterval = setInterval(function () {
        secondsElapsed++;
        totalSeconds--;

        if (totalSeconds <= 0) {
            clearInterval(countdownInterval);
            timerElement.textContent = "00:00";
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'info',
                    iconColor: '#0B6B3A',
                    title: 'Waktu Ujian Telah Habis!',
                    text: 'Waktu pengerjaan 30 menit telah berakhir. Sistem akan otomatis mengumpulkan lembar jawaban Anda sekarang.',
                    timer: 3500,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }).then(() => {
                    submitForm();
                });
            } else {
                alert("Waktu ujian telah habis! Sistem akan mengirimkan lembar jawaban Anda sekarang.");
                submitForm();
            }
            return;
        }

        const minutes = Math.floor(totalSeconds / 60);
        const seconds = totalSeconds % 60;
        timerElement.textContent = 
            (minutes < 10 ? "0" + minutes : minutes) + ":" + 
            (seconds < 10 ? "0" + seconds : seconds);
    }, 1000);

    // Track answered questions for navigation pills
    const radios = document.querySelectorAll('.q-radio');
    radios.forEach(radio => {
        radio.addEventListener('change', function () {
            const num = this.getAttribute('data-question-num');
            const navBtn = document.getElementById('nav-btn-' + num);
            if (navBtn) {
                navBtn.classList.add('answered');
            }
            updateAnsweredCount();
        });
    });

    function updateAnsweredCount() {
        const answeredPills = document.querySelectorAll('.cbt-nav-btn.answered').length;
        const total = {{ count($pertanyaan) }};
        const countSpan = document.getElementById('answeredCount');
        if (countSpan) {
            countSpan.textContent = `${answeredPills} / ${total} Dijawab`;
        }
    }

    function submitForm() {
        const minsUsed = Math.ceil(secondsElapsed / 60);
        durasiInput.value = minsUsed + ' menit';
        form.submit();
    }

    function confirmSubmit() {
        const answeredPills = document.querySelectorAll('.cbt-nav-btn.answered').length;
        const total = {{ count($pertanyaan) }};
        const isComplete = (answeredPills >= total);

        if (typeof Swal !== 'undefined') {
            const title = isComplete ? 'Kumpulkan Ujian Sekarang?' : 'Masih Ada Soal Belum Terjawab!';
            const htmlContent = isComplete
                ? `<p class="text-muted small mb-0">Anda telah menjawab seluruh soal (<strong>${total} butir soal</strong>). Apakah Anda yakin ingin mengakhiri dan mengumpulkan ujian ini?</p>`
                : `<p class="text-muted small mb-2">Anda baru menjawab <strong>${answeredPills}</strong> dari <strong>${total}</strong> soal.</p>
                   <div class="alert alert-warning text-start small py-2 px-3 mb-0 rounded-3 border-0" style="background-color: #fff3cd; color: #664d03;">
                       <i class="bi bi-exclamation-triangle-fill me-1"></i> Masih ada <strong>${total - answeredPills} soal</strong> yang belum dijawab. Apakah Anda yakin tetap ingin mengumpulkan lembar ujian?
                   </div>`;

            Swal.fire({
                title: title,
                html: htmlContent,
                icon: isComplete ? 'question' : 'warning',
                iconColor: isComplete ? '#0B6B3A' : '#f59e0b',
                showCancelButton: true,
                confirmButtonColor: '#0B6B3A',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="bi bi-check-circle me-1"></i> Ya, Kumpulkan Jawaban',
                cancelButtonText: 'Periksa Kembali',
                reverseButtons: true,
                customClass: {
                    confirmButton: 'px-4 py-2 rounded-pill fw-semibold',
                    cancelButton: 'px-4 py-2 rounded-pill'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Mengirimkan Lembar Jawaban...',
                        text: 'Mohon tunggu sebentar, sistem sedang menghitung perolehan skor Anda.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    submitForm();
                }
            });
        } else {
            const msg = answeredPills < total 
                ? `Anda baru menjawab ${answeredPills} dari ${total} soal. Apakah Anda yakin ingin mengumpulkan lembar ujian sekarang?`
                : `Anda telah menjawab seluruh soal (${total} soal). Apakah Anda yakin ingin mengumpulkan lembar ujian?`;
            
            if (confirm(msg)) {
                submitForm();
            }
        }
    }
</script>
@endpush
