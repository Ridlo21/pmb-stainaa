<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pendaftaran & Tagihan PMB - {{ $user->nama }} - STAINAA</title>
    <link rel="stylesheet" href="{{ asset('assets_portal/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets_portal/icons/bootstrap-icons.css') }}">
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm 12mm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            background-color: #f1f5f9;
            color: #000;
            margin: 0;
        }
        .print-container {
            max-width: 794px;
            margin: 16px auto 32px auto;
            background: #fff;
            padding: 22px 28px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        .header-kop {
            margin-bottom: 10px;
        }
        .kop-banner {
            width: 100%;
            height: auto;
            display: block;
        }
        .doc-title-box {
            background-color: #f8fafc;
            border: 1.8px solid #000;
            padding: 5px 10px;
            text-align: center;
            font-weight: bold;
            font-size: 0.96rem;
            margin-bottom: 12px;
            letter-spacing: 0.3px;
            line-height: 1.3;
        }
        .pas-foto {
            width: 100px;
            height: 132px;
            object-fit: cover;
            border: 1.5px solid #333;
            background-color: #e2e8f0;
        }
        .table-biodata td {
            padding: 2.5px 5px;
            font-size: 0.88rem;
            line-height: 1.32;
            vertical-align: top;
        }
        .payment-box {
            border: 1.8px solid #065f46;
            border-radius: 6px;
            overflow: hidden;
            margin-top: 10px;
        }
        .payment-box-header {
            background-color: #065f46;
            color: #fff;
            padding: 6px 12px;
            font-weight: bold;
            font-size: 0.86rem;
            letter-spacing: 0.3px;
        }
        .payment-box-body {
            padding: 10px 12px;
            background-color: #fff;
        }
        .table-payment td {
            padding: 2px 4px;
            font-size: 0.86rem;
            line-height: 1.3;
            vertical-align: top;
        }
        .nominal-highlight {
            background-color: #ecfdf5;
            border: 1.5px dashed #065f46;
            padding: 7px 12px;
            border-radius: 6px;
            margin-top: 6px;
        }
        .guide-box {
            margin-top: 10px;
            padding: 8px 12px;
            border: 1px solid #dee2e6;
            background-color: #f8f9fa;
            font-size: 0.78rem;
            line-height: 1.38;
        }
        .signature-section {
            margin-top: 16px;
            font-size: 0.84rem;
            line-height: 1.3;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .signature-space {
            height: 46px;
        }
        @media print {
            html, body {
                background: #fff !important;
                margin: 0 !important;
                padding: 0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .print-container {
                box-shadow: none !important;
                border-radius: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                max-width: 100% !important;
                width: 100% !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <!-- Action Bar (Hidden when printing/saving PDF) -->
    <div class="container text-center my-3 no-print">
        <div class="d-inline-flex flex-wrap justify-content-center gap-2">
            <button type="button" class="btn btn-success px-4 py-2 shadow-sm fw-semibold" onclick="window.print()">
                <i class="bi bi-file-earmark-arrow-down-fill me-1"></i> Download PDF / Cetak Bukti Pendaftaran
            </button>
            <a href="{{ route('pmb.pembayaran') }}" class="btn btn-outline-secondary px-4 py-2 shadow-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Menu Pembayaran
            </a>
        </div>
        <div class="small text-muted mt-2" style="font-family: sans-serif;">
            Tips: Pada jendela cetak, pilih tujuan <strong>"Save as PDF / Simpan sebagai PDF"</strong> untuk menyimpan file PDF, atau cetak langsung untuk diserahkan ke <strong>Lembaga Keuangan Nurul Abror Al-Robbaniyin</strong>.
        </div>
    </div>

    <!-- Printable Document Container (Pas 1 Halaman A4) -->
    <div class="print-container">
        <!-- Kop Surat Resmi -->
        <div class="header-kop">
            <img src="{{ asset('assets_mhs/images/kop.png') }}" alt="Kop Surat STAINAA" class="kop-banner">
        </div>

        <!-- Judul Dokumen -->
        <div class="doc-title-box text-uppercase">
            BUKTI PENDAFTARAN &amp; RINCIAN TAGIHAN PEMBAYARAN PMB<br>
            <span style="font-size: 0.82rem; font-weight: normal;">
                TAHUN AKADEMIK {{ $pembayaran ? $pembayaran->tahun : date('Y') }}/{{ ($pembayaran ? (int) $pembayaran->tahun : (int) date('Y')) + 1 }}
            </span>
        </div>

        <!-- Data Calon Mahasiswa -->
        <div class="row g-2 align-items-start">
            <div class="col-3 text-center">
                @if($formulir && $formulir->foto_diri)
                    <img src="{{ asset('uploads/pmb/berkas/' . $formulir->foto_diri) }}" alt="Foto Calon Mahasiswa" class="pas-foto mb-1">
                @else
                    <div class="pas-foto d-flex align-items-center justify-content-center text-muted mb-1 mx-auto small">
                        <span>Pas Foto<br>3 x 4</span>
                    </div>
                @endif

                <div class="border p-1 bg-light rounded text-center">
                    <small class="text-muted text-uppercase d-block" style="font-size: 0.64rem;">No. Registrasi / Token</small>
                    <div class="fw-bold font-monospace text-dark" style="font-size: 0.88rem;">{{ $user->token }}</div>
                </div>
            </div>

            <div class="col-9">
                <table class="table-biodata w-100">
                    <tr>
                        <td style="width: 145px;"><strong>Nama Lengkap</strong></td>
                        <td style="width: 10px;">:</td>
                        <td><strong>{{ strtoupper($formulir ? $formulir->nama : $user->nama) }}</strong></td>
                    </tr>
                    <tr>
                        <td><strong>NIK</strong></td>
                        <td>:</td>
                        <td>{{ $formulir && $formulir->nik ? $formulir->nik : '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Tempat, Tgl Lahir</strong></td>
                        <td>:</td>
                        <td>
                            {{ $formulir && $formulir->tempat_lahir ? $formulir->tempat_lahir : '-' }},
                            {{ $formulir && $formulir->tanggal_lahir ? date('d-m-Y', strtotime($formulir->tanggal_lahir)) : '-' }}
                        </td>
                    </tr>
                    <tr>
                        <td><strong>No. Handphone / WA</strong></td>
                        <td>:</td>
                        <td>{{ $formulir && $formulir->no_hp ? $formulir->no_hp : '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Email</strong></td>
                        <td>:</td>
                        <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <td><strong>Pilihan Prodi 1</strong></td>
                        <td>:</td>
                        <td>
                            <strong>{{ $seleksiProdi && $seleksiProdi->prodiPrimer ? $seleksiProdi->prodiPrimer->nama_prodi : 'Belum memilih' }}</strong>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Pilihan Prodi 2</strong></td>
                        <td>:</td>
                        <td>
                            {{ $seleksiProdi && $seleksiProdi->prodiSekunder ? $seleksiProdi->prodiSekunder->nama_prodi : '-' }}
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Cetak</strong></td>
                        <td>:</td>
                        <td>{{ date('d-m-Y H:i') }} WIB</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Kotak Rincian Pembayaran untuk Lembaga Keuangan Nurul Abror Al-Robbaniyin -->
        <div class="payment-box">
            <div class="payment-box-header text-uppercase">
                RINCIAN TAGIHAN PEMBAYARAN — LEMBAGA KEUANGAN NURUL ABROR AL-ROBBANIYIN
            </div>
            <div class="payment-box-body">
                <table class="table-payment w-100 mb-1">
                    <tr>
                        <td style="width: 215px;"><strong>Kode Tarif / Tahun</strong></td>
                        <td style="width: 10px;">:</td>
                        <td>{{ $pembayaran->kode_pembayaran }} (Tahun {{ $pembayaran->tahun }})</td>
                    </tr>
                    <tr>
                        <td><strong>Metode Pembayaran Dipilih</strong></td>
                        <td>:</td>
                        <td><strong>{{ $metodeLabel }}</strong></td>
                    </tr>
                    <tr>
                        <td><strong>Total Biaya Pendaftaran</strong></td>
                        <td>:</td>
                        <td>Rp {{ number_format($totalTagihan, 0, ',', '.') }}</td>
                    </tr>
                    @if($bisaBerangsur)
                        <tr>
                            <td><strong>Ketentuan Angsuran</strong></td>
                            <td>:</td>
                            <td>Maksimal {{ $maxAngsuran }}x angsuran (Wajib pembayaran pertama: Rp {{ number_format($minimalPembayaran, 0, ',', '.') }})</td>
                        </tr>
                    @endif
                    @if($totalNominal > 0)
                        <tr>
                            <td><strong>Sudah Dibayarkan Sebelumnya</strong></td>
                            <td>:</td>
                            <td>Rp {{ number_format($totalNominal, 0, ',', '.') }} (Sisa sebelum bayar ini: Rp {{ number_format($sisaTagihan, 0, ',', '.') }})</td>
                        </tr>
                    @endif
                </table>

                <div class="nominal-highlight d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <div class="text-uppercase fw-bold" style="font-size: 0.76rem; color: #065f46;">
                            Nominal Yang Harus Dibayarkan Saat Ini
                        </div>
                        <div style="font-size: 0.76rem; color: #333;">
                            @if($sisaSetelahBayar > 0)
                                Sisa tagihan setelah pembayaran ini: <strong>Rp {{ number_format($sisaSetelahBayar, 0, ',', '.') }}</strong>
                            @else
                                Status setelah pembayaran ini: <strong>LUNAS (Sisa Rp 0)</strong>
                            @endif
                        </div>
                    </div>
                    <div class="fw-bold" style="font-size: 1.38rem; color: #065f46;">
                        Rp {{ number_format($nominalHarusBayar, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Petunjuk Penyerahan ke Lembaga Keuangan -->
        <div class="guide-box">
            <strong>Alur Pembayaran Resmi PMB STAINAA:</strong>
            <ol class="mb-0 ps-3 mt-1">
                <li>Serahkan <strong>Bukti Pendaftaran</strong> ini kepada petugas <strong>Lembaga Keuangan Nurul Abror Al-Robbaniyin</strong> untuk melakukan pembayaran sesuai nominal yang tertera di atas.</li>
                <li>Mintalah dan simpan <strong>Kwitansi / Bukti Pembayaran resmi</strong> yang diberikan oleh <strong>Lembaga Keuangan Nurul Abror Al-Robbaniyin</strong>.</li>
                <li>Buka kembali portal PMB STAINAA pada menu <strong>Pembayaran</strong>, lalu input nominal bayar dan unggah foto/scan bukti pembayaran dari Lembaga Keuangan agar divalidasi oleh Admin.</li>
            </ol>
        </div>

        <!-- Tanda Tangan & Validasi Petugas Lembaga Keuangan -->
        <div class="row text-center signature-section">
            <div class="col-6">
                <div>Banyuwangi, {{ date('d F Y') }}</div>
                <div>Calon Mahasiswa,</div>
                <div class="signature-space"></div>
                <div class="fw-bold text-decoration-underline">{{ strtoupper($formulir ? $formulir->nama : $user->nama) }}</div>
                <div style="font-size: 0.75rem;">Token: {{ $user->token }}</div>
            </div>
            <div class="col-6">
                <div>Mengetahui / Penerima Pembayaran,</div>
                <div><strong>Lembaga Keuangan Nurul Abror Al-Robbaniyin</strong></div>
                <div class="signature-space"></div>
                <div class="fw-bold text-decoration-underline">( ....................................................... )</div>
                <div style="font-size: 0.75rem;">Tanda Tangan &amp; Stempel Petugas</div>
            </div>
        </div>
    </div>

</body>
</html>
