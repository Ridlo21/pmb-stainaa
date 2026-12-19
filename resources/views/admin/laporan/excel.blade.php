<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; font-size: 11pt; }
        th, td { border: 1px solid #333; padding: 6px 8px; }
        th { background-color: #0B6B3A; color: #ffffff; font-weight: bold; }
        .text-str { mso-number-format: "\@"; }
        .text-num { mso-number-format: "#,##0"; }
    </style>
</head>
<body>
    <h3>{{ $reportTitle }} — TAHUN {{ $tahunDipilih }}</h3>
    <p>STAI Nurul Abror Al-Robbaniyin (STAINAA) | Diekspor: {{ date('d-m-Y H:i') }} WIB</p>

    @if($activeTab === 'pendaftar')
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Token</th>
                    <th>Nama Lengkap</th>
                    <th>NIK</th>
                    <th>NISN</th>
                    <th>Jenis Kelamin</th>
                    <th>No. HP / WA</th>
                    <th>Email</th>
                    <th>Pilihan Prodi 1</th>
                    <th>Pilihan Prodi 2</th>
                    <th>Skor CBT</th>
                    <th>Status Pembayaran</th>
                    <th>Status Kelulusan</th>
                    <th>NIM</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $i => $r)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td class="text-str">{{ $r['token'] }}</td>
                        <td>{{ $r['nama'] }}</td>
                        <td class="text-str">{{ $r['nik'] }}</td>
                        <td class="text-str">{{ $r['nisn'] }}</td>
                        <td>{{ $r['jk_label'] }}</td>
                        <td class="text-str">{{ $r['no_hp'] }}</td>
                        <td>{{ $r['email'] }}</td>
                        <td>{{ $r['prodi_1_nama'] }}</td>
                        <td>{{ $r['prodi_2_nama'] }}</td>
                        <td>{{ $r['skor_cbt'] }}</td>
                        <td>{{ $r['status_bayar_label'] }}</td>
                        <td>{{ $r['is_approved'] ? 'Diterima' : 'Belum Approve' }}</td>
                        <td class="text-str">{{ $r['nim'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @elseif($activeTab === 'keuangan')
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Token</th>
                    <th>NIM</th>
                    <th>Nama Calon Mahasiswa</th>
                    <th>No. HP / WA</th>
                    <th>Program Studi</th>
                    <th>Total Tagihan (Rp)</th>
                    <th>Terverifikasi (Rp)</th>
                    <th>Sisa Tagihan (Rp)</th>
                    <th>Status Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $i => $r)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td class="text-str">{{ $r['token'] }}</td>
                        <td class="text-str">{{ $r['nim'] }}</td>
                        <td>{{ $r['nama'] }}</td>
                        <td class="text-str">{{ $r['no_hp'] }}</td>
                        <td>{{ $r['prodi_fix_nama'] }}</td>
                        <td class="text-num">{{ $r['total_tagihan'] }}</td>
                        <td class="text-num">{{ $r['total_terverifikasi'] }}</td>
                        <td class="text-num">{{ $r['sisa_tagihan'] }}</td>
                        <td>{{ $r['status_bayar_label'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @elseif($activeTab === 'diterima')
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama Mahasiswa Baru</th>
                    <th>NIK</th>
                    <th>Jenis Kelamin</th>
                    <th>No. HP / WA</th>
                    <th>Email</th>
                    <th>Program Studi Diterima</th>
                    <th>Skor CBT</th>
                    <th>Status Pembayaran</th>
                    <th>Sisa Tagihan (Rp)</th>
                    <th>Tanggal Approve</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $i => $r)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td class="text-str">{{ $r['nim'] }}</td>
                        <td>{{ $r['nama'] }}</td>
                        <td class="text-str">{{ $r['nik'] }}</td>
                        <td>{{ $r['jk_label'] }}</td>
                        <td class="text-str">{{ $r['no_hp'] }}</td>
                        <td>{{ $r['email'] }}</td>
                        <td>{{ $r['prodi_fix_nama'] }}</td>
                        <td>{{ $r['skor_cbt'] }}</td>
                        <td>{{ $r['status_bayar_label'] }}</td>
                        <td class="text-num">{{ $r['sisa_tagihan'] }}</td>
                        <td>{{ $r['tanggal_approve'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @else
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Program Studi</th>
                    <th>Jenjang</th>
                    <th>Total Pendaftar</th>
                    <th>Laki-laki</th>
                    <th>Perempuan</th>
                    <th>Diterima (NIM)</th>
                    <th>Lunas</th>
                    <th>Mengangsur</th>
                    <th>Dana Terverifikasi (Rp)</th>
                    <th>Sisa Angsuran (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($statistikProdi as $i => $st)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $st['nama_prodi'] }}</td>
                        <td>{{ $st['jenjang'] }}</td>
                        <td>{{ $st['total'] }}</td>
                        <td>{{ $st['laki'] }}</td>
                        <td>{{ $st['perempuan'] }}</td>
                        <td>{{ $st['diterima'] }}</td>
                        <td>{{ $st['lunas'] }}</td>
                        <td>{{ $st['mengangsur'] }}</td>
                        <td class="text-num">{{ $st['dana_terverifikasi'] }}</td>
                        <td class="text-num">{{ $st['sisa_tagihan'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
