@extends('pmb.layouts.app')

@section('title', 'Pembayaran Biaya Pendaftaran PMB')

@push('styles')
<style>
    .method-option-card {
        border: 2px solid #e2e8f0;
        border-radius: 14px;
        padding: 1.1rem 1.25rem;
        cursor: pointer;
        transition: all 0.2s ease;
        background: #ffffff;
        height: 100%;
        display: block;
    }

    .method-option-card:hover {
        border-color: #198754;
        background-color: #f8fdf9;
    }

    .method-radio:checked + .method-option-card {
        border-color: #0B6B3A;
        background-color: #e6f4ea;
        box-shadow: 0 4px 14px rgba(11, 107, 58, 0.12);
    }

    .method-option-card .check-indicator {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        border: 2px solid #cbd5e1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: transparent;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }

    .method-radio:checked + .method-option-card .check-indicator {
        background-color: #0B6B3A;
        border-color: #0B6B3A;
        color: #ffffff;
    }

    .flow-step-box {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 1rem 1.1rem;
        background: #fafcfb;
        height: 100%;
    }

    .flow-step-number {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background-color: #0B6B3A;
        color: #ffffff;
        font-weight: 700;
        font-size: 0.82rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1 text-dark">
                    <i class="bi bi-credit-card-2-front-fill text-warning me-2"></i>Pembayaran Pendaftaran PMB
                </h4>
                <p class="text-muted small mb-0">Unduh bukti pendaftaran, lakukan pembayaran di Lembaga Keuangan Nurul Abror Al-Robbaniyin, lalu unggah bukti pembayaran Anda untuk divalidasi Admin.</p>
            </div>
            <a href="{{ route('pmb.dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Dashboard
            </a>
        </div>

        @if(!$pembayaran)
            <div class="alert alert-warning border-0 shadow-sm rounded-3 p-4 mb-4">
                <div class="d-flex align-items-start gap-3">
                    <i class="bi bi-exclamation-triangle-fill fs-3 text-warning"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Biaya Pendaftaran Tahun {{ date('Y') }} Belum Diatur</h6>
                        <p class="mb-0 small">Saat ini pengaturan nominal biaya pendaftaran dari pihak Admin belum aktif. Silakan hubungi panitia PMB STAINAA untuk informasi lebih lanjut.</p>
                    </div>
                </div>
            </div>
        @else
            @php
                $persenTerverifikasi = $totalTagihan > 0 ? min(100, round(($totalTerverifikasi / $totalTagihan) * 100)) : 0;
                $persenProses = $totalTagihan > 0 ? min(100 - $persenTerverifikasi, round(($totalProses / $totalTagihan) * 100)) : 0;
                $isLunasTerverifikasi = ($totalTagihan > 0 && $totalTerverifikasi >= $totalTagihan);
                $defaultMetode = old('metode_pembayaran', $bisaBerangsur ? 'berangsur' : 'langsung');
                if (!$bisaBerangsur) {
                    $defaultMetode = 'langsung';
                }
                $initialDownloadNominal = $isPembayaranPertama
                    ? ($defaultMetode === 'langsung' ? $totalTagihan : $minimalPembayaran)
                    : $sisaTagihan;
            @endphp

            <!-- Summary Billing Cards -->
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <div class="card card-pmb border-0 p-3 bg-light shadow-sm h-100">
                        <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.72rem;">Total Biaya Pendaftaran</small>
                        <div class="fs-4 fw-bold text-dark my-1">
                            Rp {{ number_format($totalTagihan, 0, ',', '.') }}
                        </div>
                        <small class="text-muted">
                            Tahun {{ $pembayaran->tahun }} &bull;
                            @if($bisaBerangsur)
                                Bisa diangsur maks. <strong>{{ $maxAngsuran }}x</strong>
                            @else
                                <strong>Bayar Langsung (1x)</strong>
                            @endif
                        </small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-pmb border-0 p-3 bg-light shadow-sm h-100">
                        <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.72rem;">Total Sudah Dibayarkan</small>
                        <div class="fs-4 fw-bold text-success my-1">
                            Rp {{ number_format($totalNominal, 0, ',', '.') }}
                        </div>
                        <small class="text-muted">
                            <span class="text-success fw-semibold">Terverifikasi: Rp {{ number_format($totalTerverifikasi, 0, ',', '.') }}</span>
                            @if($totalProses > 0)
                                <br><span class="text-warning-emphasis fw-semibold">Menunggu Validasi: Rp {{ number_format($totalProses, 0, ',', '.') }}</span>
                            @endif
                        </small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-pmb border-0 p-3 bg-light shadow-sm h-100">
                        <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.72rem;">Sisa Tagihan</small>
                        <div class="fs-4 fw-bold {{ $sisaTagihan > 0 ? 'text-danger' : 'text-success' }} my-1">
                            Rp {{ number_format($sisaTagihan, 0, ',', '.') }}
                        </div>
                        @if($isLunasTerverifikasi)
                            <small class="text-success fw-semibold"><i class="bi bi-patch-check-fill me-1"></i> Lunas & Terverifikasi</small>
                        @elseif($sisaTagihan <= 0)
                            <small class="text-warning-emphasis fw-semibold"><i class="bi bi-clock-fill me-1"></i> Menunggu Validasi Pelunasan</small>
                        @else
                            <small class="text-danger fw-semibold">
                                Belum Lunas (Terpakai {{ $validTransaksiCount }}/{{ $maxAngsuran }}x)
                            </small>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Payment Progress Bar -->
            <div class="card card-pmb border-0 p-3 shadow-sm mb-4">
                <div class="d-flex justify-content-between align-items-center small mb-1">
                    <span class="fw-semibold text-dark">Progres Pelunasan Pembayaran</span>
                    <span class="fw-bold text-success">{{ $persenTerverifikasi + $persenProses }}%</span>
                </div>
                <div class="progress" style="height: 10px; border-radius: 99px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $persenTerverifikasi }}%" title="Terverifikasi"></div>
                    <div class="progress-bar bg-warning progress-bar-striped" role="progressbar" style="width: {{ $persenProses }}%" title="Menunggu Validasi"></div>
                </div>
                <div class="d-flex gap-3 mt-2 small text-muted" style="font-size: 0.75rem;">
                    <span><i class="bi bi-circle-fill text-success me-1"></i>Terverifikasi ({{ $persenTerverifikasi }}%)</span>
                    <span><i class="bi bi-circle-fill text-warning me-1"></i>Menunggu Validasi ({{ $persenProses }}%)</span>
                </div>
            </div>

            <!-- Alur Pembayaran Resmi (Lembaga Keuangan Nurul Abror Al-Robbaniyin) -->
            <div class="card card-pmb border-0 p-4 shadow-sm mb-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 border-bottom pb-2 mb-3">
                    <h6 class="fw-bold text-dark mb-0">
                        <i class="bi bi-building-check text-success me-2"></i>Tata Cara Pembayaran — Lembaga Keuangan Nurul Abror Al-Robbaniyin
                    </h6>
                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">Pembayaran Langsung di Lembaga Keuangan</span>
                </div>

                <!-- 3 Langkah Alur -->
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <div class="flow-step-box">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="flow-step-number">1</span>
                                <span class="fw-bold text-dark small">Unduh Bukti Pendaftaran</span>
                            </div>
                            <p class="text-muted small mb-0">
                                Pilih metode pembayaran (<strong>Langsung</strong> atau <strong>Berangsur</strong>), lalu unduh <strong>Bukti Pendaftaran</strong> yang memuat nominal wajib dibayarkan.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="flow-step-box">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="flow-step-number">2</span>
                                <span class="fw-bold text-dark small">Bayar di Lembaga Keuangan</span>
                            </div>
                            <p class="text-muted small mb-0">
                                Serahkan Bukti Pendaftaran tersebut ke <strong>Lembaga Keuangan Nurul Abror Al-Robbaniyin</strong> untuk melakukan pembayaran dan menerima bukti pembayaran resmi.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="flow-step-box">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="flow-step-number">3</span>
                                <span class="fw-bold text-dark small">Upload Bukti Pembayaran</span>
                            </div>
                            <p class="text-muted small mb-0">
                                Input nominal bayar dan unggah foto/PDF <strong>Bukti Pembayaran</strong> dari Lembaga Keuangan Nurul Abror Al-Robbaniyin agar divalidasi oleh Admin.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="alert alert-warning border-0 small mb-0 d-flex align-items-start gap-2">
                    <i class="bi bi-shield-exclamation fs-5 mt-1"></i>
                    <div>
                        <strong>Ketentuan Pembayaran Tahun {{ $pembayaran->tahun }}:</strong>
                        @if($bisaBerangsur)
                            Anda dapat memilih membayar <strong>secara langsung (lunas)</strong> sebesar <strong>Rp {{ number_format($totalTagihan, 0, ',', '.') }}</strong>,
                            atau <strong>secara berangsur</strong> maksimal <strong>{{ $maxAngsuran }} kali</strong>.
                            Khusus pembayaran berangsur, <strong>pembayaran pertama wajib sebesar Rp {{ number_format($minimalPembayaran, 0, ',', '.') }}</strong> sesuai ketetapan Admin.
                        @else
                            Pembayaran biaya pendaftaran tahun {{ $pembayaran->tahun }} dilakukan <strong>secara langsung (lunas sekaligus)</strong> sebesar <strong>Rp {{ number_format($totalTagihan, 0, ',', '.') }}</strong>.
                        @endif
                    </div>
                </div>
            </div>

            <!-- Langkah 1 & 3: Download Bukti Pendaftaran + Form Upload Bukti Pembayaran -->
            @if($isLunasTerverifikasi)
                <div class="card card-pmb border-0 p-4 shadow-sm bg-success-subtle text-center mb-4">
                    <div class="mb-2">
                        <i class="bi bi-patch-check-fill text-success display-5"></i>
                    </div>
                    <h5 class="fw-bold text-success mb-1">Pembayaran Anda Telah Lunas &amp; Terverifikasi!</h5>
                    <p class="text-muted small mb-3">Seluruh tagihan pendaftaran sebesar <strong>Rp {{ number_format($totalTagihan, 0, ',', '.') }}</strong> telah divalidasi oleh Admin PMB STAINAA.</p>
                    <div class="d-flex justify-content-center flex-wrap gap-2">
                        <a href="{{ route('pmb.pembayaran.bukti-pendaftaran') }}" target="_blank" class="btn btn-success rounded-pill px-4 fw-semibold">
                            <i class="bi bi-file-earmark-text me-1"></i> Lihat Bukti Pendaftaran
                        </a>
                        <a href="{{ route('pmb.dashboard') }}" class="btn btn-outline-success rounded-pill px-4 fw-semibold">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            @elseif(!$canSubmit)
                <div class="card card-pmb border-0 p-4 shadow-sm bg-warning-subtle text-center mb-4">
                    <div class="mb-2">
                        <i class="bi bi-hourglass-split text-warning-emphasis display-5"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-1">Pembayaran Sedang Divalidasi Admin</h5>
                    <p class="text-muted small mb-3">
                        Total pembayaran yang Anda unggah telah memenuhi seluruh tagihan (<strong>Rp {{ number_format($totalTagihan, 0, ',', '.') }}</strong>).
                        Mohon tunggu validasi dari Admin PMB STAINAA.
                    </p>
                    <div>
                        <a href="{{ route('pmb.pembayaran.bukti-pendaftaran') }}" target="_blank" class="btn btn-outline-dark btn-sm rounded-pill px-4 fw-semibold">
                            <i class="bi bi-file-earmark-arrow-down me-1"></i> Download Ulang Bukti Pendaftaran
                        </a>
                    </div>
                </div>
            @else
                <!-- Card Langkah 1: Pilih Metode & Download Bukti Pendaftaran -->
                <div class="card card-pmb border-0 p-4 shadow-sm mb-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 border-bottom pb-2 mb-3">
                        <h6 class="fw-bold text-dark mb-0">
                            <i class="bi bi-file-earmark-arrow-down-fill text-success me-2"></i>
                            Langkah 1: Pilih Metode &amp; Download Bukti Pendaftaran
                        </h6>
                        <span class="badge {{ $hasDownloadedBukti ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }} rounded-pill px-3 py-1" id="badgeDownloadStatus">
                            @if($hasDownloadedBukti)
                                <i class="bi bi-check-circle-fill me-1"></i> Bukti Pendaftaran Sudah Diunduh
                            @else
                                <i class="bi bi-exclamation-circle-fill me-1"></i> Wajib Unduh Terlebih Dahulu
                            @endif
                        </span>
                    </div>

                    @if($isPembayaranPertama)
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark mb-2">
                                Pilih Metode Pembayaran yang Akan Dicantumkan pada Bukti Pendaftaran <span class="text-danger">*</span>
                            </label>
                            <div class="row g-3">
                                <!-- Opsi 1: Bayar Langsung -->
                                <div class="{{ $bisaBerangsur ? 'col-md-6' : 'col-12' }}">
                                    <input type="radio"
                                           class="d-none method-radio"
                                           name="pilih_metode_ui"
                                           id="metodeLangsung"
                                           value="langsung"
                                           {{ $defaultMetode === 'langsung' ? 'checked' : '' }}>
                                    <label for="metodeLangsung" class="method-option-card">
                                        <div class="d-flex justify-content-between align-items-start gap-2">
                                            <div>
                                                <div class="fw-bold text-dark">
                                                    <i class="bi bi-lightning-charge-fill text-success me-1"></i>Bayar Langsung (Lunas)
                                                </div>
                                                <div class="fs-5 fw-bold text-success my-1">
                                                    Rp {{ number_format($totalTagihan, 0, ',', '.') }}
                                                </div>
                                                <small class="text-muted">Bayar penuh 100% sekaligus di Lembaga Keuangan Nurul Abror Al-Robbaniyin.</small>
                                            </div>
                                            <span class="check-indicator"><i class="bi bi-check-lg small"></i></span>
                                        </div>
                                    </label>
                                </div>

                                <!-- Opsi 2: Bayar Berangsur -->
                                @if($bisaBerangsur)
                                    <div class="col-md-6">
                                        <input type="radio"
                                               class="d-none method-radio"
                                               name="pilih_metode_ui"
                                               id="metodeBerangsur"
                                               value="berangsur"
                                               {{ $defaultMetode === 'berangsur' ? 'checked' : '' }}>
                                        <label for="metodeBerangsur" class="method-option-card">
                                            <div class="d-flex justify-content-between align-items-start gap-2">
                                                <div>
                                                    <div class="fw-bold text-dark">
                                                        <i class="bi bi-layers-fill text-primary me-1"></i>Bayar Berangsur (Maks. {{ $maxAngsuran }}x)
                                                    </div>
                                                    <div class="fs-5 fw-bold text-primary my-1">
                                                        Rp {{ number_format($minimalPembayaran, 0, ',', '.') }}
                                                        <span class="badge bg-primary-subtle text-primary fw-normal" style="font-size: 0.68rem;">Bayar Ke-1 Wajib</span>
                                                    </div>
                                                    <small class="text-muted">
                                                        Sisa Rp {{ number_format($totalTagihan - $minimalPembayaran, 0, ',', '.') }} dapat diangsur maks. {{ $maxAngsuran - 1 }}x lagi.
                                                    </small>
                                                </div>
                                                <span class="check-indicator"><i class="bi bi-check-lg small"></i></span>
                                            </div>
                                        </label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @elseif($isAngsuranTerakhir)
                        <div class="alert alert-info border-0 small rounded-3 mb-3">
                            <i class="bi bi-info-circle-fill me-1"></i>
                            Ini adalah kesempatan angsuran terakhir Anda (<strong>Pembayaran Ke-{{ $targetKe }} dari {{ $maxAngsuran }}x</strong>).
                            Nominal yang tertera pada Bukti Pendaftaran adalah pelunasan sisa tagihan sebesar <strong>Rp {{ number_format($sisaTagihan, 0, ',', '.') }}</strong>.
                        </div>
                    @else
                        <div class="alert alert-light border small rounded-3 mb-3">
                            <i class="bi bi-layers text-success me-1"></i>
                            Anda sedang pada tahap <strong>Angsuran Ke-{{ $targetKe }}</strong> dari maksimal <strong>{{ $maxAngsuran }} kali</strong>.
                            Silakan unduh Bukti Pendaftaran untuk diserahkan ke <strong>Lembaga Keuangan Nurul Abror Al-Robbaniyin</strong> (nominal pada bukti mengikuti nominal bayar yang Anda isi di bawah).
                        </div>
                    @endif

                    <div class="p-3 bg-light rounded-3 border d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                        <div>
                            <div class="small text-muted">Nominal yang tertulis di Bukti Pendaftaran Anda:</div>
                            <div class="fs-4 fw-bold text-success" id="downloadNominalPreview">
                                Rp {{ number_format($initialDownloadNominal, 0, ',', '.') }}
                            </div>
                            <small class="text-muted">
                                Serahkan dokumen ini ke <strong>Lembaga Keuangan Nurul Abror Al-Robbaniyin</strong> saat melakukan pembayaran.
                            </small>
                        </div>
                        <a href="{{ route('pmb.pembayaran.bukti-pendaftaran', ['metode' => $isPembayaranPertama ? $defaultMetode : 'berangsur', 'nominal' => $initialDownloadNominal]) }}"
                           target="_blank"
                           id="btnDownloadBuktiPendaftaran"
                           class="btn btn-success px-4 py-2 rounded-pill fw-semibold shadow-sm text-nowrap">
                            <i class="bi bi-file-earmark-arrow-down-fill me-1"></i> Download / Cetak Bukti Pendaftaran
                        </a>
                    </div>
                </div>

                <!-- Card Langkah 3: Form Input Nominal & Upload Bukti Pembayaran dari LK-NAA -->
                <div class="card card-pmb border-0 p-4 shadow-sm mb-4" id="formPembayaranCard">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 border-bottom pb-2 mb-3">
                        <h6 class="fw-bold text-dark mb-0">
                            <i class="bi bi-cloud-arrow-up-fill text-success me-2"></i>
                            @if($modeForm === 'resubmit')
                                Langkah 3: Unggah Ulang Bukti Pembayaran Ke-{{ $targetKe }}
                            @elseif($isPembayaranPertama)
                                Langkah 3: Input Nominal &amp; Upload Bukti Pembayaran
                            @else
                                Langkah 3: Upload Bukti Pembayaran Angsuran Ke-{{ $targetKe }} (Maks. {{ $maxAngsuran }}x)
                            @endif
                        </h6>
                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">
                            Sisa Tagihan: Rp {{ number_format($sisaTagihan, 0, ',', '.') }}
                        </span>
                    </div>

                    @if($modeForm === 'resubmit' && $transaksiDitolak)
                        <div class="alert alert-danger border-0 small rounded-3 mb-3">
                            <i class="bi bi-exclamation-octagon-fill me-1"></i>
                            <strong>Pembayaran Ke-{{ $transaksiDitolak->pembayaran_ke }} sebelumnya ditolak Admin.</strong>
                            @if($transaksiDitolak->keterangan)
                                <div class="mt-1">Catatan: <em>{{ $transaksiDitolak->keterangan }}</em></div>
                            @endif
                            Silakan unggah ulang bukti pembayaran yang valid dari Lembaga Keuangan Nurul Abror Al-Robbaniyin di bawah ini.
                        </div>
                    @endif

                    <!-- Notice jika user belum klik Download Bukti Pendaftaran -->
                    <div id="lockedUploadNotice" class="alert alert-warning border-0 rounded-3 p-4 text-center mb-0 {{ $hasDownloadedBukti ? 'd-none' : '' }}">
                        <i class="bi bi-lock-fill fs-2 text-warning-emphasis d-block mb-2"></i>
                        <h6 class="fw-bold text-dark mb-1">Unduh Bukti Pendaftaran Terlebih Dahulu</h6>
                        <p class="small text-muted mb-3">
                            Sebelum menginput nominal dan mengunggah bukti pembayaran, Anda wajib mengunduh <strong>Bukti Pendaftaran</strong> pada <strong>Langkah 1</strong> di atas, kemudian menyerahkannya ke <strong>Lembaga Keuangan Nurul Abror Al-Robbaniyin</strong> untuk melakukan pembayaran.
                        </p>
                        <a href="#btnDownloadBuktiPendaftaran" class="btn btn-warning btn-sm rounded-pill px-4 fw-semibold" onclick="document.getElementById('btnDownloadBuktiPendaftaran').scrollIntoView({behavior:'smooth', block:'center'}); return false;">
                            <i class="bi bi-arrow-up-circle me-1"></i> Ke Langkah 1 (Download Bukti Pendaftaran)
                        </a>
                    </div>

                    <!-- Form Upload Bukti Pembayaran -->
                    <form action="{{ route('pmb.pembayaran.upload') }}"
                          method="POST"
                          enctype="multipart/form-data"
                          id="uploadBuktiForm"
                          class="{{ $hasDownloadedBukti ? '' : 'd-none' }}">
                        @csrf
                        @if($modeForm === 'resubmit' && $transaksiDitolak)
                            <input type="hidden" name="resubmit_id_transaksi" value="{{ $transaksiDitolak->id_transaksi }}">
                        @endif
                        @if($isPembayaranPertama)
                            <input type="hidden" name="metode_pembayaran" id="hiddenMetodePembayaran" value="{{ $defaultMetode }}">
                        @endif

                        <div class="alert alert-light border small rounded-3 mb-3">
                            <i class="bi bi-info-circle-fill text-success me-1"></i>
                            Pastikan Anda telah melakukan pembayaran di <strong>Lembaga Keuangan Nurul Abror Al-Robbaniyin</strong> dan memegang kwitansi / bukti pembayaran resmi untuk diunggah di bawah ini.
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Nominal yang Dibayarkan (Rp) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light fw-bold">Rp</span>
                                    @if($isPembayaranPertama)
                                        <input type="number"
                                               id="inputNominal"
                                               name="nominal"
                                               class="form-control bg-light fw-bold @error('nominal') is-invalid @enderror"
                                               value="{{ $defaultMetode === 'langsung' ? $totalTagihan : $minimalPembayaran }}"
                                               readonly
                                               required>
                                    @elseif($isAngsuranTerakhir)
                                        <input type="number"
                                               id="inputNominal"
                                               name="nominal"
                                               class="form-control bg-light fw-bold @error('nominal') is-invalid @enderror"
                                               value="{{ $sisaTagihan }}"
                                               readonly
                                               required>
                                    @else
                                        <input type="number"
                                               id="inputNominal"
                                               name="nominal"
                                               class="form-control fw-bold @error('nominal') is-invalid @enderror"
                                               min="{{ min(10000, $sisaTagihan) }}"
                                               max="{{ $sisaTagihan }}"
                                               value="{{ old('nominal', $sisaTagihan) }}"
                                               placeholder="Masukkan nominal pembayaran"
                                               required>
                                    @endif
                                </div>

                                @if($isPembayaranPertama)
                                    <small class="text-primary fw-semibold d-block mt-1" id="nominalHelperText">
                                        @if($defaultMetode === 'langsung')
                                            Nominal terkunci sesuai total biaya pendaftaran (Bayar Langsung / Lunas 100%).
                                        @else
                                            Nominal pembayaran pertama terkunci wajib sesuai ketentuan Admin (Rp {{ number_format($minimalPembayaran, 0, ',', '.') }}).
                                        @endif
                                    </small>
                                @elseif($isAngsuranTerakhir)
                                    <small class="text-primary fw-semibold d-block mt-1">
                                        Nominal terkunci untuk pelunasan sisa tagihan pada angsuran terakhir.
                                    </small>
                                @else
                                    <div class="d-flex justify-content-between align-items-center mt-1">
                                        <small class="text-muted" id="sisaAfterPreview">Sisa setelah bayar ini: Rp 0</small>
                                        <button type="button" class="btn btn-link btn-sm p-0 text-success fw-semibold text-decoration-none" id="btnLunasiSisa">
                                            Lunasi Semua (Rp {{ number_format($sisaTagihan, 0, ',', '.') }})
                                        </button>
                                    </div>
                                @endif

                                @error('nominal')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Tanggal Pembayaran (sesuai Kwitansi) <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_transaksi" class="form-control @error('tanggal_transaksi') is-invalid @enderror" value="{{ old('tanggal_transaksi', date('Y-m-d')) }}" required>
                                @error('tanggal_transaksi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Upload Bukti Pembayaran dari Lembaga Keuangan <span class="text-danger">*</span></label>
                                <input type="file" name="bukti_transaksi" class="form-control @error('bukti_transaksi') is-invalid @enderror" accept="image/*,.pdf" required>
                                <small class="text-muted">Unggah foto/scan kwitansi dari Lembaga Keuangan Nurul Abror Al-Robbaniyin (JPG, PNG, PDF, maks. 2MB).</small>
                                @error('bukti_transaksi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Keterangan / Nomor Kwitansi (Opsional)</label>
                                <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan') }}" placeholder="Contoh: Kwitansi No. 012/LK-NAA/{{ date('Y') }} - Tunai">
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-pmb px-4 py-2 shadow-sm">
                                <i class="bi bi-upload me-1"></i>
                                {{ $modeForm === 'resubmit' ? 'Unggah Ulang Bukti Pembayaran' : 'Kirim Bukti Pembayaran untuk Validasi' }}
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            <!-- Daftar Riwayat Transaksi Pembayaran -->
            <div class="card card-pmb border-0 p-4 shadow-sm">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-list-columns-reverse text-success me-2"></i>Riwayat Transaksi Pembayaran Anda
                </h6>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Pembayaran</th>
                                <th>Tanggal Bayar</th>
                                <th>Nominal</th>
                                <th>Bukti</th>
                                <th>Status Validasi</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksi as $t)
                                @php
                                    $nom = is_numeric($t->nominal) ? (int) $t->nominal : 0;
                                    $isLunasLangsung = ((int) $t->pembayaran_ke === 1 && $totalTagihan > 0 && $nom >= $totalTagihan);
                                @endphp
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark">
                                            {{ $isLunasLangsung ? 'Bayar Langsung (Lunas)' : 'Pembayaran Ke-' . $t->pembayaran_ke }}
                                        </div>
                                        <small class="text-muted font-monospace">{{ $t->kode_transaksi ?: '-' }}</small>
                                    </td>
                                    <td class="small text-muted">{{ $t->tanggal_transaksi ?: '-' }}</td>
                                    <td class="fw-bold text-dark">
                                        Rp {{ number_format($nom, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        @if($t->bukti_transaksi)
                                            <a href="{{ asset('uploads/pmb/pembayaran/' . $t->bukti_transaksi) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill py-0 px-2 small">
                                                <i class="bi bi-receipt me-1"></i> Lihat Bukti
                                            </a>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($t->status_transaksi === 'selesai')
                                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Tervalidasi</span>
                                        @elseif($t->status_transaksi === 'proses')
                                            <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i> Menunggu Validasi</span>
                                        @elseif($t->status_transaksi === 'ditolak')
                                            <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i> Ditolak</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($t->status_transaksi) }}</span>
                                        @endif
                                    </td>
                                    <td class="small text-muted">
                                        {{ $t->keterangan ?: '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        Belum ada riwayat pembayaran. Unduh bukti pendaftaran terlebih dahulu dan lakukan pembayaran di Lembaga Keuangan Nurul Abror Al-Robbaniyin.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputNominal = document.getElementById('inputNominal');
        const helperText = document.getElementById('nominalHelperText');
        const hiddenMetode = document.getElementById('hiddenMetodePembayaran');
        const downloadBtn = document.getElementById('btnDownloadBuktiPendaftaran');
        const downloadPreview = document.getElementById('downloadNominalPreview');
        const lockedNotice = document.getElementById('lockedUploadNotice');
        const uploadForm = document.getElementById('uploadBuktiForm');
        const badgeStatus = document.getElementById('badgeDownloadStatus');

        const baseDownloadUrl = "{{ route('pmb.pembayaran.bukti-pendaftaran') }}";
        const totalTagihan = {{ (int) $totalTagihan }};
        const minimalPembayaran = {{ (int) $minimalPembayaran }};
        const sisaTagihan = {{ (int) $sisaTagihan }};
        const isPembayaranPertama = {{ $isPembayaranPertama ? 'true' : 'false' }};

        function formatRp(val) {
            const n = parseInt(val || 0, 10);
            return 'Rp ' + (isNaN(n) ? 0 : n).toLocaleString('id-ID');
        }

        function updateDownloadLink(metode, nominal) {
            if (downloadBtn) {
                downloadBtn.href = `${baseDownloadUrl}?metode=${encodeURIComponent(metode)}&nominal=${encodeURIComponent(nominal)}`;
            }
            if (downloadPreview) {
                downloadPreview.textContent = formatRp(nominal);
            }
        }

        // Pembayaran Pertama: Sinkron pilihan metode (Langsung vs Berangsur) ke tombol download & form upload
        const radioLangsung = document.getElementById('metodeLangsung');
        const radioBerangsur = document.getElementById('metodeBerangsur');

        function updateMetodePertama() {
            if (!isPembayaranPertama) return;
            const isBerangsur = radioBerangsur && radioBerangsur.checked;
            const metode = isBerangsur ? 'berangsur' : 'langsung';
            const nominal = isBerangsur ? minimalPembayaran : totalTagihan;

            if (inputNominal) inputNominal.value = nominal;
            if (hiddenMetode) hiddenMetode.value = metode;
            if (helperText) {
                helperText.textContent = isBerangsur
                    ? 'Nominal pembayaran pertama terkunci wajib sesuai ketentuan Admin (' + formatRp(minimalPembayaran) + ').'
                    : 'Nominal terkunci sesuai total biaya pendaftaran (Bayar Langsung / Lunas 100% — ' + formatRp(totalTagihan) + ').';
            }

            updateDownloadLink(metode, nominal);
        }

        if (radioLangsung) radioLangsung.addEventListener('change', updateMetodePertama);
        if (radioBerangsur) radioBerangsur.addEventListener('change', updateMetodePertama);
        if (isPembayaranPertama) updateMetodePertama();

        // Angsuran Tengah: Preview sisa, tombol cepat lunasi, dan sinkron nominal ke link Download Bukti Pendaftaran
        const sisaPreview = document.getElementById('sisaAfterPreview');
        const btnLunasi = document.getElementById('btnLunasiSisa');

        function updateSisaPreview() {
            if (!inputNominal || !sisaPreview) return;
            const val = parseInt(inputNominal.value || 0, 10);
            const cleanVal = isNaN(val) ? 0 : Math.min(sisaTagihan, Math.max(0, val));
            const sisa = Math.max(0, sisaTagihan - cleanVal);
            sisaPreview.textContent = sisa === 0
                ? 'Pembayaran ini akan melunasi seluruh sisa tagihan!'
                : 'Sisa tagihan setelah bayar ini: ' + formatRp(sisa);
            updateDownloadLink('berangsur', cleanVal > 0 ? cleanVal : sisaTagihan);
        }

        if (sisaPreview && inputNominal) {
            inputNominal.addEventListener('input', updateSisaPreview);
            updateSisaPreview();
        }

        if (btnLunasi && inputNominal) {
            btnLunasi.addEventListener('click', function () {
                inputNominal.value = sisaTagihan;
                updateSisaPreview();
            });
        }

        // Saat user klik Download Bukti Pendaftaran, buka form upload langkah 3 secara langsung
        if (downloadBtn) {
            downloadBtn.addEventListener('click', function () {
                if (lockedNotice) lockedNotice.classList.add('d-none');
                if (uploadForm) uploadForm.classList.remove('d-none');
                if (badgeStatus) {
                    badgeStatus.className = 'badge bg-success-subtle text-success rounded-pill px-3 py-1';
                    badgeStatus.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Bukti Pendaftaran Sudah Diunduh';
                }
            });
        }
    });
</script>
@endpush
