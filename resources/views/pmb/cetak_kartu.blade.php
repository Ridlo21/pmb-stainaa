<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Peserta PMB - {{ $user->nama }} - STAINAA</title>
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="{{ asset('assets_portal/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets_portal/icons/bootstrap-icons.css') }}">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            background-color: #f1f5f9;
            color: #000;
        }
        .print-container {
            max-width: 800px;
            margin: 20px auto;
            background: #fff;
            padding: 30px 40px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        .header-kop {
            border-bottom: 3px double #000;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .kop-logo {
            width: 85px;
            height: auto;
        }
        .kop-title {
            font-size: 1.15rem;
            font-weight: bold;
            margin: 0;
            letter-spacing: 0.5px;
        }
        .kop-subtitle {
            font-size: 1.35rem;
            font-weight: 800;
            margin: 0;
            color: #065f46;
        }
        .kop-address {
            font-size: 0.85rem;
            margin: 0;
            color: #333;
        }
        .card-title-box {
            background-color: #f8fafc;
            border: 2px solid #000;
            padding: 8px;
            text-align: center;
            font-weight: bold;
            font-size: 1.1rem;
            margin-bottom: 20px;
            letter-spacing: 0.5px;
        }
        .pas-foto {
            width: 120px;
            height: 160px;
            object-fit: cover;
            border: 2px solid #333;
            background-color: #e2e8f0;
        }
        .table-biodata td {
            padding: 5px 8px;
            font-size: 0.95rem;
            vertical-align: top;
        }
        @media print {
            body {
                background: #fff;
            }
            .print-container {
                box-shadow: none;
                margin: 0;
                padding: 10px;
                max-width: 100%;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <!-- Print Action Bar -->
    <div class="container text-center my-3 no-print">
        <button type="button" class="btn btn-success btn-lg px-4 me-2 shadow-sm" onclick="window.print()">
            <i class="bi bi-printer-fill me-1"></i> Cetak Kartu Peserta
        </button>
        <a href="{{ route('pmb.dashboard') }}" class="btn btn-outline-secondary btn-lg px-4 shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    </div>

    <!-- Official Card Container -->
    <div class="print-container">
        <!-- Kop Surat Resmi -->
        <div class="header-kop text-center position-relative">
            <div class="row align-items-center">
                <div class="col-2 text-center">
                    <img src="{{ asset('assets_portal/images/stainaa.png') }}" alt="Logo STAINAA" class="kop-logo">
                </div>
                <div class="col-10 text-center pe-4">
                    <div class="kop-title text-uppercase">Yayasan Nurul Abror Al-Robbaniyin</div>
                    <div class="kop-subtitle text-uppercase">STAI NURUL ABROR AL-Robbaniyin (STAINAA)</div>
                    <div class="kop-title text-uppercase" style="font-size: 0.95rem;">Banyuwangi - Jawa Timur</div>
                    <div class="kop-address mt-1">
                        Jl. KH. Agus Salim No. 01 Alasbuluh, Wongsorejo, Banyuwangi 68453 | Website: stainaa.ac.id
                    </div>
                </div>
            </div>
        </div>

        <!-- Judul Kartu -->
        <div class="card-title-box text-uppercase">
            KARTU TANDA PESERTA PENERIMAAN MAHASISWA BARU (PMB)<br>
            <span style="font-size: 0.9rem; font-weight: normal;">TAHUN AKADEMIK {{ date('Y') }}/{{ date('Y')+1 }}</span>
        </div>

        <!-- Content Row -->
        <div class="row g-3">
            <!-- Left: Foto Diri & Token Barcode -->
            <div class="col-4 text-center">
                @if($formulir && $formulir->foto_diri)
                    <img src="{{ asset('uploads/pmb/berkas/' . $formulir->foto_diri) }}" alt="Foto Calon Mahasiswa" class="pas-foto mb-2">
                @else
                    <div class="pas-foto d-flex align-items-center justify-content-center text-muted mb-2 mx-auto small">
                        <span>Pas Foto<br>3 x 4</span>
                    </div>
                @endif

                <div class="border p-2 bg-light rounded text-center">
                    <small class="text-muted text-uppercase d-block" style="font-size: 0.72rem;">Nomor Registrasi / Token</small>
                    <div class="fw-bold fs-5 font-monospace text-dark">{{ $user->token }}</div>
                </div>

                @if($seleksi)
                    <div class="border p-2 mt-2 bg-light rounded text-center">
                        <small class="text-muted d-block" style="font-size: 0.72rem;">Nilai Ujian CBT</small>
                        <strong class="fs-5 text-success">{{ $seleksi->score }}</strong>
                        <div class="text-muted" style="font-size: 0.7rem;">Benar: {{ $seleksi->total_benar }} / Salah: {{ $seleksi->total_salah }}</div>
                    </div>
                @endif
            </div>

            <!-- Right: Biodata Mahasiswa -->
            <div class="col-8">
                <table class="table-biodata w-100">
                    <tr>
                        <td style="width: 160px;"><strong>Nama Lengkap</strong></td>
                        <td style="width: 10px;">:</td>
                        <td><strong>{{ strtoupper($formulir ? $formulir->nama : $user->nama) }}</strong></td>
                    </tr>
                    <tr>
                        <td><strong>NIK</strong></td>
                        <td>:</td>
                        <td>{{ $formulir && $formulir->nik ? $formulir->nik : '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>NISN</strong></td>
                        <td>:</td>
                        <td>{{ $formulir && $formulir->nisn ? $formulir->nisn : '-' }}</td>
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
                        <td><strong>Jenis Kelamin</strong></td>
                        <td>:</td>
                        <td>
                            @if($formulir && $formulir->jenis_kelamin)
                                {{ $formulir->jenis_kelamin === 'l' ? 'Laki-laki' : 'Perempuan' }}
                            @else
                                -
                            @endif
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
                        <td colspan="3" class="pt-2"><hr class="my-1"></td>
                    </tr>
                    <tr>
                        <td><strong>Pilihan Prodi 1</strong></td>
                        <td>:</td>
                        <td>
                            <strong class="text-success">
                                {{ $seleksiProdi && $seleksiProdi->prodiPrimer ? $seleksiProdi->prodiPrimer->nama_prodi : 'Belum memilih' }}
                            </strong>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Pilihan Prodi 2</strong></td>
                        <td>:</td>
                        <td>
                            {{ $seleksiProdi && $seleksiProdi->prodiSekunder ? $seleksiProdi->prodiSekunder->nama_prodi : 'Belum memilih' }}
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Status Pendaftaran</strong></td>
                        <td>:</td>
                        <td>
                            @if($approve && $approve->status === 'setuju')
                                <span class="badge bg-success">DITERIMA SEBAGAI MAHASISWA BARU</span>
                            @else
                                <span class="badge bg-secondary">DALAM PROSES SELEKSI</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Perhatian & Jadwal -->
        <div class="mt-3 p-2 border bg-light small" style="font-size: 0.8rem;">
            <strong>Catatan untuk Peserta:</strong>
            <ol class="mb-0 ps-3">
                <li>Kartu tanda peserta ini wajib dicetak dan dibawa saat verifikasi berkas fisik atau orientasi kampus (PBAK).</li>
                <li>Peserta wajib mematuhi seluruh tata tertib dan memantau pengumuman di portal resmi PMB STAINAA.</li>
            </ol>
        </div>

        <!-- Tanda Tangan Section -->
        <div class="row mt-4 pt-2 text-center" style="font-size: 0.9rem;">
            <div class="col-6">
                <div>Banyuwangi, {{ date('d F Y') }}</div>
                <div>Calon Mahasiswa,</div>
                <div style="height: 60px;"></div>
                <div class="fw-bold text-decoration-underline">{{ strtoupper($formulir ? $formulir->nama : $user->nama) }}</div>
            </div>
            <div class="col-6">
                <div>Mengetahui,</div>
                <div>Panitia PMB STAINAA,</div>
                <div style="height: 60px;"></div>
                <div class="fw-bold text-decoration-underline">PANITIA PMB STAINAA</div>
            </div>
        </div>
    </div>

</body>
</html>
