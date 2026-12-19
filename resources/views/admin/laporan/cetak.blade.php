<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $reportTitle }} - Tahun {{ $tahunDipilih }} - STAINAA</title>
    <link rel="stylesheet" href="{{ asset('assets_portal/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets_portal/icons/bootstrap-icons.css') }}">
    <style>
        @page {
            size: A4 landscape;
            margin: 10mm 12mm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            background-color: #f1f5f9;
            color: #000;
            margin: 0;
        }
        .print-container {
            max-width: 1080px;
            margin: 18px auto 36px auto;
            background: #fff;
            padding: 24px 30px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        .kop-banner {
            width: 100%;
            height: auto;
            display: block;
            margin-bottom: 12px;
        }
        .report-header {
            text-align: center;
            margin-bottom: 14px;
        }
        .report-title {
            font-size: 1.05rem;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
        }
        .report-subtitle {
            font-size: 0.88rem;
            margin: 2px 0 0 0;
        }
        .table-report {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.82rem;
        }
        .table-report th,
        .table-report td {
            border: 1px solid #222;
            padding: 5px 7px;
            vertical-align: middle;
        }
        .table-report thead th {
            background-color: #e6f4ea;
            font-weight: bold;
            text-align: center;
        }
        .table-report tfoot td {
            background-color: #f8faf9;
            font-weight: bold;
        }
        .signature-section {
            margin-top: 24px;
            font-size: 0.86rem;
            page-break-inside: avoid;
            break-inside: avoid;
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
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="container text-center my-3 no-print">
        <button type="button" class="btn btn-success px-4 py-2 fw-semibold shadow-sm me-2" onclick="window.print()">
            <i class="bi bi-printer-fill me-1"></i> Cetak / Simpan sebagai PDF
        </button>
        <button type="button" class="btn btn-outline-secondary px-4 py-2 shadow-sm" onclick="window.close(); setTimeout(function(){ window.location.href='{{ route('admin.laporan', ['tab' => $activeTab, 'tahun' => $tahunDipilih]) }}'; }, 150);">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Laporan
        </button>
    </div>

    <div class="print-container">
        <img src="{{ asset('assets_mhs/images/kop.png') }}" alt="Kop Surat STAINAA" class="kop-banner">

        <div class="report-header">
            <h5 class="report-title">{{ $reportTitle }}</h5>
            <p class="report-subtitle">
                STAI Nurul Abror Al-Robbaniyin (STAINAA) &mdash; Periode Tahun {{ $tahunDipilih }}/{{ ((int) $tahunDipilih) + 1 }}
            </p>
            <div style="font-size: 0.78rem; color: #444; margin-top: 2px;">
                Dicetak pada: {{ date('d-m-Y H:i') }} WIB
            </div>
        </div>

        @if($activeTab === 'pendaftar')
            <table class="table-report">
                <thead>
                    <tr>
                        <th style="width: 35px;">No</th>
                        <th>Token</th>
                        <th>Nama Lengkap</th>
                        <th>NIK</th>
                        <th>L/P</th>
                        <th>No. HP / WA</th>
                        <th>Pilihan Prodi 1</th>
                        <th>Pilihan Prodi 2</th>
                        <th>CBT</th>
                        <th>Pembayaran</th>
                        <th>Status / NIM</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $i => $r)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td class="text-center">{{ $r['token'] }}</td>
                            <td><strong>{{ $r['nama'] }}</strong></td>
                            <td>{{ $r['nik'] }}</td>
                            <td class="text-center">{{ strtoupper($r['jk'] ?: '-') }}</td>
                            <td>{{ $r['no_hp'] }}</td>
                            <td>{{ $r['prodi_1_nama'] }}</td>
                            <td>{{ $r['prodi_2_nama'] }}</td>
                            <td class="text-center">{{ $r['skor_cbt'] }}</td>
                            <td class="text-center">{{ $r['status_bayar_label'] }}</td>
                            <td class="text-center">{{ $r['is_approved'] ? 'Diterima (' . $r['nim'] . ')' : 'Belum Approve' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="11" class="text-center py-3">Tidak ada data pendaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>

        @elseif($activeTab === 'keuangan')
            <table class="table-report">
                <thead>
                    <tr>
                        <th style="width: 35px;">No</th>
                        <th>Token</th>
                        <th>NIM</th>
                        <th>Nama Calon Mahasiswa</th>
                        <th>Program Studi</th>
                        <th>Total Tagihan</th>
                        <th>Terverifikasi</th>
                        <th>Sisa Tagihan</th>
                        <th>Status Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $i => $r)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td class="text-center">{{ $r['token'] }}</td>
                            <td class="text-center">{{ $r['nim'] }}</td>
                            <td><strong>{{ $r['nama'] }}</strong></td>
                            <td>{{ $r['prodi_fix_nama'] }}</td>
                            <td class="text-end">Rp {{ number_format($r['total_tagihan'], 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($r['total_terverifikasi'], 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($r['sisa_tagihan'], 0, ',', '.') }}</td>
                            <td class="text-center">{{ $r['status_bayar_label'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center py-3">Tidak ada data keuangan.</td></tr>
                    @endforelse
                </tbody>
                @if($rows->isNotEmpty())
                    <tfoot>
                        <tr>
                            <td colspan="5" class="text-end">TOTAL ({{ $rows->count() }} Pendaftar)</td>
                            <td class="text-end">Rp {{ number_format($rows->sum('total_tagihan'), 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($rows->sum('total_terverifikasi'), 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($rows->sum('sisa_tagihan'), 0, ',', '.') }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                @endif
            </table>

        @elseif($activeTab === 'diterima')
            <table class="table-report">
                <thead>
                    <tr>
                        <th style="width: 35px;">No</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa Baru</th>
                        <th>NIK</th>
                        <th>L/P</th>
                        <th>No. HP / WA</th>
                        <th>Program Studi Diterima</th>
                        <th>CBT</th>
                        <th>Status Bayar</th>
                        <th>Sisa Tagihan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $i => $r)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td class="text-center"><strong>{{ $r['nim'] }}</strong></td>
                            <td><strong>{{ $r['nama'] }}</strong></td>
                            <td>{{ $r['nik'] }}</td>
                            <td class="text-center">{{ strtoupper($r['jk'] ?: '-') }}</td>
                            <td>{{ $r['no_hp'] }}</td>
                            <td>{{ $r['prodi_fix_nama'] }}</td>
                            <td class="text-center">{{ $r['skor_cbt'] }}</td>
                            <td class="text-center">{{ $r['status_bayar_label'] }}</td>
                            <td class="text-end">Rp {{ number_format($r['sisa_tagihan'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="text-center py-3">Belum ada mahasiswa diterima.</td></tr>
                    @endforelse
                </tbody>
            </table>

        @else
            <table class="table-report">
                <thead>
                    <tr>
                        <th style="width: 35px;">No</th>
                        <th>Program Studi</th>
                        <th>Jenjang</th>
                        <th>Total Pendaftar</th>
                        <th>L</th>
                        <th>P</th>
                        <th>Diterima (NIM)</th>
                        <th>Lunas</th>
                        <th>Mengangsur</th>
                        <th>Dana Terverifikasi</th>
                        <th>Sisa Angsuran</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($statistikProdi as $i => $st)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td><strong>{{ $st['nama_prodi'] }}</strong></td>
                            <td class="text-center">{{ $st['jenjang'] }}</td>
                            <td class="text-center">{{ $st['total'] }}</td>
                            <td class="text-center">{{ $st['laki'] }}</td>
                            <td class="text-center">{{ $st['perempuan'] }}</td>
                            <td class="text-center"><strong>{{ $st['diterima'] }}</strong></td>
                            <td class="text-center">{{ $st['lunas'] }}</td>
                            <td class="text-center">{{ $st['mengangsur'] }}</td>
                            <td class="text-end">Rp {{ number_format($st['dana_terverifikasi'], 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($st['sisa_tagihan'], 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end">GRAND TOTAL</td>
                        <td class="text-center">{{ collect($statistikProdi)->sum('total') }}</td>
                        <td class="text-center">{{ collect($statistikProdi)->sum('laki') }}</td>
                        <td class="text-center">{{ collect($statistikProdi)->sum('perempuan') }}</td>
                        <td class="text-center">{{ collect($statistikProdi)->sum('diterima') }}</td>
                        <td class="text-center">{{ collect($statistikProdi)->sum('lunas') }}</td>
                        <td class="text-center">{{ collect($statistikProdi)->sum('mengangsur') }}</td>
                        <td class="text-end">Rp {{ number_format(collect($statistikProdi)->sum('dana_terverifikasi'), 0, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format(collect($statistikProdi)->sum('sisa_tagihan'), 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        @endif

        <div class="row text-center signature-section">
            <div class="col-6">
                <div>Mengetahui,</div>
                <div>Ketua STAI Nurul Abror Al-Robbaniyin</div>
                <div style="height: 58px;"></div>
                <div class="fw-bold text-decoration-underline">( ....................................................... )</div>
            </div>
            <div class="col-6">
                <div>Banyuwangi, {{ date('d F Y') }}</div>
                <div>Ketua Panitia PMB STAINAA,</div>
                <div style="height: 58px;"></div>
                <div class="fw-bold text-decoration-underline">( ....................................................... )</div>
            </div>
        </div>
    </div>
</body>
</html>
