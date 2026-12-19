<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\PmbFormulir;
use App\Models\PmbPembayaran;
use App\Models\PmbUser;
use App\Models\Prodi;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class PmbAdminLaporanController extends Controller
{
    /**
     * Halaman Utama Laporan & Cetak PMB (4 Tab).
     */
    public function index(Request $request)
    {
        $data = $this->buildReportData($request);

        return view('admin.laporan.index', $data);
    }

    /**
     * Halaman Cetak / Simpan PDF Resmi (dengan Kop Surat kop.png & Tanda Tangan).
     */
    public function cetak(Request $request)
    {
        $data = $this->buildReportData($request);

        return view('admin.laporan.cetak', $data);
    }

    /**
     * Export Laporan ke File Microsoft Excel Asli (.xlsx) menggunakan PhpSpreadsheet.
     */
    public function exportExcel(Request $request)
    {
        $data = $this->buildReportData($request);
        $tab = $data['activeTab'];
        $tahun = $data['tahunDipilih'];

        $tabLabels = [
            'pendaftar' => 'Data_Pendaftar',
            'keuangan' => 'Keuangan_Pembayaran',
            'diterima' => 'Mahasiswa_Diterima_NIM',
            'statistik' => 'Rekap_Statistik_Prodi',
        ];
        $sheetTitles = [
            'pendaftar' => 'Data Pendaftar',
            'keuangan' => 'Keuangan PMB',
            'diterima' => 'Diterima & NIM',
            'statistik' => 'Statistik Prodi',
        ];

        $filename = 'Laporan_PMB_STAINAA_' . ($tabLabels[$tab] ?? 'Pendaftar') . '_' . $tahun . '.xlsx';

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle($sheetTitles[$tab] ?? 'Laporan PMB');

        // Definisikan header, kolom string (anti-notasi ilmiah), & kolom Rupiah per tab
        if ($tab === 'pendaftar') {
            $headers = [
                'No', 'Token', 'Nama Lengkap', 'NIK', 'NISN', 'Jenis Kelamin',
                'No. HP / WA', 'Email', 'Pilihan Prodi 1', 'Pilihan Prodi 2',
                'Skor CBT', 'Status Pembayaran', 'Status Kelulusan', 'NIM',
            ];
            $stringCols = [2, 4, 5, 7, 14];
            $currencyCols = [];
            $centerCols = [1, 2, 6, 11, 12, 13, 14];
        } elseif ($tab === 'keuangan') {
            $headers = [
                'No', 'Token', 'NIM', 'Nama Calon Mahasiswa', 'No. HP / WA',
                'Program Studi', 'Total Tagihan', 'Terverifikasi', 'Sisa Tagihan', 'Status Pembayaran',
            ];
            $stringCols = [2, 3, 5];
            $currencyCols = [7, 8, 9];
            $centerCols = [1, 2, 3, 10];
        } elseif ($tab === 'diterima') {
            $headers = [
                'No', 'NIM', 'Nama Mahasiswa Baru', 'NIK', 'Jenis Kelamin',
                'No. HP / WA', 'Email', 'Program Studi Diterima', 'Skor CBT',
                'Status Pembayaran', 'Sisa Tagihan', 'Tanggal Approve',
            ];
            $stringCols = [2, 4, 6];
            $currencyCols = [11];
            $centerCols = [1, 2, 5, 9, 10, 12];
        } else {
            $headers = [
                'No', 'Program Studi', 'Jenjang', 'Total Pendaftar', 'Laki-laki',
                'Perempuan', 'Diterima (NIM)', 'Lunas', 'Mengangsur',
                'Dana Terverifikasi', 'Sisa Angsuran',
            ];
            $stringCols = [];
            $currencyCols = [10, 11];
            $centerCols = [1, 3, 4, 5, 6, 7, 8, 9];
        }

        $colCount = count($headers);
        $lastColLetter = Coordinate::stringFromColumnIndex($colCount);

        // Baris 1 & 2: Judul & Subjudul Laporan
        $sheet->mergeCells("A1:{$lastColLetter}1");
        $sheet->setCellValue('A1', $data['reportTitle'] . ' — TAHUN ' . $tahun);
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => '0B6B3A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(24);

        $sheet->mergeCells("A2:{$lastColLetter}2");
        $sheet->setCellValue('A2', 'STAI Nurul Abror Al-Robbaniyin (STAINAA) | Diekspor: ' . date('d-m-Y H:i') . ' WIB');
        $sheet->getStyle('A2')->applyFromArray([
            'font' => ['italic' => true, 'size' => 9.5, 'color' => ['rgb' => '555555']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(18);

        // Baris 4: Header Tabel
        $headerRow = 4;
        foreach ($headers as $idx => $title) {
            $colLetter = Coordinate::stringFromColumnIndex($idx + 1);
            $sheet->setCellValue("{$colLetter}{$headerRow}", $title);
        }
        $sheet->getStyle("A{$headerRow}:{$lastColLetter}{$headerRow}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0B6B3A']],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '08552E']],
            ],
        ]);
        $sheet->getRowDimension($headerRow)->setRowHeight(26);

        // Susun isi data per baris
        $bodyRows = [];
        if ($tab === 'pendaftar') {
            foreach ($data['rows'] as $i => $r) {
                $bodyRows[] = [
                    $i + 1,
                    $r['token'],
                    $r['nama'],
                    $r['nik'],
                    $r['nisn'],
                    $r['jk_label'],
                    $r['no_hp'],
                    $r['email'],
                    $r['prodi_1_nama'],
                    $r['prodi_2_nama'],
                    $r['skor_cbt'],
                    $r['status_bayar_label'],
                    $r['is_approved'] ? 'Diterima' : 'Belum Approve',
                    $r['nim'],
                ];
            }
        } elseif ($tab === 'keuangan') {
            foreach ($data['rows'] as $i => $r) {
                $bodyRows[] = [
                    $i + 1,
                    $r['token'],
                    $r['nim'],
                    $r['nama'],
                    $r['no_hp'],
                    $r['prodi_fix_nama'],
                    $r['total_tagihan'],
                    $r['total_terverifikasi'],
                    $r['sisa_tagihan'],
                    $r['status_bayar_label'],
                ];
            }
        } elseif ($tab === 'diterima') {
            foreach ($data['rows'] as $i => $r) {
                $bodyRows[] = [
                    $i + 1,
                    $r['nim'],
                    $r['nama'],
                    $r['nik'],
                    $r['jk_label'],
                    $r['no_hp'],
                    $r['email'],
                    $r['prodi_fix_nama'],
                    $r['skor_cbt'],
                    $r['status_bayar_label'],
                    $r['sisa_tagihan'],
                    $r['tanggal_approve'],
                ];
            }
        } else {
            foreach ($data['statistikProdi'] as $i => $st) {
                $bodyRows[] = [
                    $i + 1,
                    $st['nama_prodi'],
                    $st['jenjang'],
                    $st['total'],
                    $st['laki'],
                    $st['perempuan'],
                    $st['diterima'],
                    $st['lunas'],
                    $st['mengangsur'],
                    $st['dana_terverifikasi'],
                    $st['sisa_tagihan'],
                ];
            }
        }

        // Tulis baris data ke worksheet
        $currentRow = $headerRow + 1;
        foreach ($bodyRows as $rowIdx => $values) {
            foreach ($values as $colIdx => $val) {
                $colNum = $colIdx + 1;
                $colLetter = Coordinate::stringFromColumnIndex($colNum);
                $cellCoord = "{$colLetter}{$currentRow}";

                if (in_array($colNum, $stringCols, true)) {
                    $sheet->setCellValueExplicit($cellCoord, (string) $val, DataType::TYPE_STRING);
                } else {
                    $sheet->setCellValue($cellCoord, $val);
                }

                if (in_array($colNum, $currencyCols, true)) {
                    $sheet->getStyle($cellCoord)->getNumberFormat()->setFormatCode('"Rp "#,##0');
                    $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                } elseif (in_array($colNum, $centerCols, true)) {
                    $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }
            }

            if ($rowIdx % 2 === 1) {
                $sheet->getStyle("A{$currentRow}:{$lastColLetter}{$currentRow}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('F7FBF8');
            }

            $sheet->getRowDimension($currentRow)->setRowHeight(20);
            $currentRow++;
        }

        // Baris Total untuk Tab Keuangan & Statistik
        if ($tab === 'keuangan' && !empty($bodyRows)) {
            $sheet->mergeCells("A{$currentRow}:F{$currentRow}");
            $sheet->setCellValue("A{$currentRow}", 'TOTAL (' . count($bodyRows) . ' Pendaftar)');
            $sheet->setCellValue("G{$currentRow}", $data['rows']->sum('total_tagihan'));
            $sheet->setCellValue("H{$currentRow}", $data['rows']->sum('total_terverifikasi'));
            $sheet->setCellValue("I{$currentRow}", $data['rows']->sum('sisa_tagihan'));
            $sheet->getStyle("A{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            foreach (['G', 'H', 'I'] as $c) {
                $sheet->getStyle("{$c}{$currentRow}")->getNumberFormat()->setFormatCode('"Rp "#,##0');
                $sheet->getStyle("{$c}{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            }
            $sheet->getStyle("A{$currentRow}:{$lastColLetter}{$currentRow}")->applyFromArray([
                'font' => ['bold' => true],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E6F4EA']],
            ]);
            $sheet->getRowDimension($currentRow)->setRowHeight(22);
            $currentRow++;
        } elseif ($tab === 'statistik' && !empty($bodyRows)) {
            $statCol = collect($data['statistikProdi']);
            $sheet->mergeCells("A{$currentRow}:C{$currentRow}");
            $sheet->setCellValue("A{$currentRow}", 'GRAND TOTAL');
            $sheet->setCellValue("D{$currentRow}", $statCol->sum('total'));
            $sheet->setCellValue("E{$currentRow}", $statCol->sum('laki'));
            $sheet->setCellValue("F{$currentRow}", $statCol->sum('perempuan'));
            $sheet->setCellValue("G{$currentRow}", $statCol->sum('diterima'));
            $sheet->setCellValue("H{$currentRow}", $statCol->sum('lunas'));
            $sheet->setCellValue("I{$currentRow}", $statCol->sum('mengangsur'));
            $sheet->setCellValue("J{$currentRow}", $statCol->sum('dana_terverifikasi'));
            $sheet->setCellValue("K{$currentRow}", $statCol->sum('sisa_tagihan'));
            $sheet->getStyle("A{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("D{$currentRow}:I{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            foreach (['J', 'K'] as $c) {
                $sheet->getStyle("{$c}{$currentRow}")->getNumberFormat()->setFormatCode('"Rp "#,##0');
                $sheet->getStyle("{$c}{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            }
            $sheet->getStyle("A{$currentRow}:{$lastColLetter}{$currentRow}")->applyFromArray([
                'font' => ['bold' => true],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E6F4EA']],
            ]);
            $sheet->getRowDimension($currentRow)->setRowHeight(22);
            $currentRow++;
        }

        // Border seluruh isi tabel + vertical align middle + auto-size kolom + freeze header
        $lastDataRow = max($headerRow, $currentRow - 1);
        $sheet->getStyle("A{$headerRow}:{$lastColLetter}{$lastDataRow}")->applyFromArray([
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
            ],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);

        for ($c = 1; $c <= $colCount; $c++) {
            $colLetter = Coordinate::stringFromColumnIndex($c);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }
        $sheet->freezePane('A5');

        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Bangun dataset laporan konsisten untuk tampilan tabel, cetak PDF, dan export Excel.
     */
    protected function buildReportData(Request $request): array
    {
        $activeTab = $request->query('tab', 'pendaftar');
        if (!in_array($activeTab, ['pendaftar', 'keuangan', 'diterima', 'statistik'], true)) {
            $activeTab = 'pendaftar';
        }

        $tahunSekarang = date('Y');
        $tahunDipilih = preg_replace('/\D/', '', (string) $request->query('tahun', $tahunSekarang));
        if (strlen($tahunDipilih) !== 4) {
            $tahunDipilih = $tahunSekarang;
        }

        // Daftar tahun yang tersedia (default tahun sekarang + tahun dari tarif pembayaran + tahun formulir)
        $tahunOptions = collect([$tahunSekarang]);
        $tahunTarif = PmbPembayaran::select('tahun')->distinct()->pluck('tahun');
        $tahunFormulir = PmbFormulir::selectRaw('LEFT(tanggal_daftar, 4) as th')
            ->where('tanggal_daftar', '!=', '')
            ->distinct()
            ->pluck('th');

        $tahunList = $tahunOptions->merge($tahunTarif)->merge($tahunFormulir)
            ->filter(fn ($y) => preg_match('/^\d{4}$/', (string) $y))
            ->unique()
            ->sortDesc()
            ->values();

        $prodis = Prodi::where('status', 'aktif')->orderBy('id_prodi')->get();
        $tarifTahun = PmbPembayaran::getAktif($tahunDipilih);

        // Ambil seluruh calon mahasiswa pada tahun dipilih
        $users = PmbUser::where('role', 'user')
            ->tahunAktif($tahunDipilih)
            ->with([
                'formulir',
                'approve',
                'seleksi',
                'seleksiProdi.prodiPrimer',
                'seleksiProdi.prodiSekunder',
                'seleksiProdi.prodiAdmin',
                'transaksiPembayaran.pembayaran',
            ])
            ->orderByDesc('id_pmb')
            ->get();

        // Bentuk dataset terstruktur per calon mahasiswa
        $allRows = [];
        foreach ($users as $u) {
            $formulir = $u->formulir;
            $approve = $u->approve;
            $seleksi = $u->seleksi;
            $sp = $u->seleksiProdi;

            $txList = $u->transaksiPembayaran->where('status_transaksi', '!=', 'belum');
            $tarifUser = optional($txList->first())->pembayaran ?? $tarifTahun;
            $totalTagihan = $tarifUser ? (int) $tarifUser->jumlah_pembayaran : 0;

            $totalTerverifikasi = 0;
            $totalProses = 0;
            foreach ($txList as $tx) {
                $nom = is_numeric($tx->nominal) ? (int) $tx->nominal : 0;
                if ($tx->status_transaksi === 'selesai') {
                    $totalTerverifikasi += $nom;
                } elseif ($tx->status_transaksi === 'proses') {
                    $totalProses += $nom;
                }
            }

            $sisaTagihan = max(0, $totalTagihan - $totalTerverifikasi);
            $isLunas = ($approve && $approve->status_pembayaran === 'selesai')
                || ($totalTagihan > 0 && $totalTerverifikasi >= $totalTagihan);

            if ($isLunas) {
                $statusBayarKey = 'lunas';
                $statusBayarLabel = 'Lunas';
            } elseif ($totalTerverifikasi > 0) {
                $statusBayarKey = 'mengangsur';
                $statusBayarLabel = 'Mengangsur';
            } elseif ($totalProses > 0) {
                $statusBayarKey = 'proses';
                $statusBayarLabel = 'Menunggu Validasi';
            } else {
                $statusBayarKey = 'belum';
                $statusBayarLabel = 'Belum Bayar';
            }

            $isApproved = $approve && $approve->status === 'setuju';
            $mhs = $isApproved ? Mahasiswa::findByPmbUser($u, $formulir) : null;

            $prodi1Id = $sp && $sp->prodiPrimer ? (int) $sp->prodiPrimer->id_prodi : null;
            $prodi1Nama = $sp && $sp->prodiPrimer ? $sp->prodiPrimer->nama_prodi : '-';
            $prodi2Id = $sp && $sp->prodiSekunder ? (int) $sp->prodiSekunder->id_prodi : null;
            $prodi2Nama = $sp && $sp->prodiSekunder ? $sp->prodiSekunder->nama_prodi : '-';

            $prodiFixObj = ($sp && $sp->prodiAdmin) ? $sp->prodiAdmin : ($sp ? $sp->prodiPrimer : null);
            $prodiFixId = $prodiFixObj ? (int) $prodiFixObj->id_prodi : null;
            $prodiFixNama = $prodiFixObj ? $prodiFixObj->nama_prodi : '-';

            $jkRaw = $formulir ? strtolower((string) $formulir->jenis_kelamin) : '';

            $allRows[] = [
                'token' => $u->token,
                'nama' => $formulir && $formulir->nama ? $formulir->nama : $u->nama,
                'email' => $u->email,
                'nik' => $formulir && $formulir->nik ? $formulir->nik : '-',
                'nisn' => $formulir && $formulir->nisn ? $formulir->nisn : '-',
                'jk' => $jkRaw,
                'jk_label' => $jkRaw === 'l' ? 'Laki-laki' : ($jkRaw === 'p' ? 'Perempuan' : '-'),
                'no_hp' => $formulir && $formulir->no_hp ? $formulir->no_hp : '-',
                'tanggal_daftar' => $formulir && $formulir->tanggal_daftar ? $formulir->tanggal_daftar : '-',
                'prodi_1_id' => $prodi1Id,
                'prodi_1_nama' => $prodi1Nama,
                'prodi_2_id' => $prodi2Id,
                'prodi_2_nama' => $prodi2Nama,
                'prodi_fix_id' => $prodiFixId,
                'prodi_fix_nama' => $prodiFixNama,
                'skor_cbt' => $seleksi ? $seleksi->score : '-',
                'status_formulir' => $approve ? $approve->status_formulir : 'belum',
                'status_seleksi' => $approve ? $approve->status_seleksi : 'belum',
                'is_approved' => $isApproved,
                'tanggal_approve' => $approve && $approve->tanggal_approve ? $approve->tanggal_approve : '-',
                'nim' => $mhs && $mhs->nim ? $mhs->nim : '-',
                'total_tagihan' => $totalTagihan,
                'total_terverifikasi' => $totalTerverifikasi,
                'total_proses' => $totalProses,
                'sisa_tagihan' => $sisaTagihan,
                'status_bayar_key' => $statusBayarKey,
                'status_bayar_label' => $statusBayarLabel,
                'is_lunas' => $isLunas,
            ];
        }

        // Hitung Ringkasan Global Tahun Dipilih (sebelum filter tabel)
        $summary = [
            'total_pendaftar' => count($allRows),
            'formulir_selesai' => collect($allRows)->where('status_formulir', 'selesai')->count(),
            'diterima' => collect($allRows)->where('is_approved', true)->count(),
            'lunas' => collect($allRows)->where('status_bayar_key', 'lunas')->count(),
            'mengangsur' => collect($allRows)->where('status_bayar_key', 'mengangsur')->count(),
            'belum_bayar' => collect($allRows)->whereIn('status_bayar_key', ['belum', 'proses'])->count(),
            'dana_terverifikasi' => collect($allRows)->sum('total_terverifikasi'),
            'total_piutang' => collect($allRows)->where('total_terverifikasi', '>', 0)->sum('sisa_tagihan'),
        ];

        // Terapkan filter berdasarkan tab & query string
        $search = trim((string) $request->query('search', ''));
        $filterProdi = $request->query('prodi', '');
        $filterJk = $request->query('jk', '');
        $filterBayar = $request->query('status_bayar', '');
        $filterKelulusan = $request->query('status_kelulusan', '');

        $filtered = collect($allRows);

        if ($activeTab === 'diterima') {
            $filtered = $filtered->where('is_approved', true);
        }

        if ($search !== '') {
            $needle = mb_strtolower($search, 'UTF-8');
            $filtered = $filtered->filter(function ($r) use ($needle) {
                return str_contains(mb_strtolower($r['nama'], 'UTF-8'), $needle)
                    || str_contains(mb_strtolower($r['token'], 'UTF-8'), $needle)
                    || str_contains(mb_strtolower($r['nik'], 'UTF-8'), $needle)
                    || str_contains(mb_strtolower($r['email'], 'UTF-8'), $needle)
                    || str_contains(mb_strtolower($r['nim'], 'UTF-8'), $needle);
            });
        }

        if ($filterProdi !== '') {
            $prodiInt = (int) $filterProdi;
            $filtered = $filtered->filter(function ($r) use ($prodiInt, $activeTab) {
                if ($activeTab === 'diterima') {
                    return $r['prodi_fix_id'] === $prodiInt;
                }
                return $r['prodi_1_id'] === $prodiInt || $r['prodi_fix_id'] === $prodiInt;
            });
        }

        if ($filterJk !== '') {
            $filtered = $filtered->where('jk', strtolower($filterJk));
        }

        if ($filterBayar !== '') {
            $filtered = $filtered->where('status_bayar_key', $filterBayar);
        }

        if ($filterKelulusan !== '' && $activeTab !== 'diterima') {
            $filtered = $filtered->where('is_approved', $filterKelulusan === 'setuju');
        }

        $rows = $filtered->values();

        // Hitung Rekap Statistik per Program Studi
        $statistikProdi = [];
        foreach ($prodis as $pr) {
            $pid = (int) $pr->id_prodi;
            $prodiRows = collect($allRows)->filter(function ($r) use ($pid) {
                return ($r['is_approved'] && $r['prodi_fix_id'] === $pid)
                    || (!$r['is_approved'] && $r['prodi_1_id'] === $pid);
            });

            $statistikProdi[] = [
                'nama_prodi' => $pr->nama_prodi,
                'jenjang' => $pr->code_jenjang_pendidikan ?: 'S1',
                'total' => $prodiRows->count(),
                'laki' => $prodiRows->where('jk', 'l')->count(),
                'perempuan' => $prodiRows->where('jk', 'p')->count(),
                'diterima' => $prodiRows->where('is_approved', true)->count(),
                'lunas' => $prodiRows->where('status_bayar_key', 'lunas')->count(),
                'mengangsur' => $prodiRows->where('status_bayar_key', 'mengangsur')->count(),
                'belum_bayar' => $prodiRows->whereIn('status_bayar_key', ['belum', 'proses'])->count(),
                'dana_terverifikasi' => $prodiRows->sum('total_terverifikasi'),
                'sisa_tagihan' => $prodiRows->where('total_terverifikasi', '>', 0)->sum('sisa_tagihan'),
            ];
        }

        // Pendaftar yang belum memilih prodi (jika ada)
        $belumProdiRows = collect($allRows)->filter(fn ($r) => $r['prodi_1_id'] === null && $r['prodi_fix_id'] === null);
        if ($belumProdiRows->isNotEmpty()) {
            $statistikProdi[] = [
                'nama_prodi' => 'Belum Memilih Program Studi',
                'jenjang' => '-',
                'total' => $belumProdiRows->count(),
                'laki' => $belumProdiRows->where('jk', 'l')->count(),
                'perempuan' => $belumProdiRows->where('jk', 'p')->count(),
                'diterima' => 0,
                'lunas' => $belumProdiRows->where('status_bayar_key', 'lunas')->count(),
                'mengangsur' => $belumProdiRows->where('status_bayar_key', 'mengangsur')->count(),
                'belum_bayar' => $belumProdiRows->whereIn('status_bayar_key', ['belum', 'proses'])->count(),
                'dana_terverifikasi' => $belumProdiRows->sum('total_terverifikasi'),
                'sisa_tagihan' => $belumProdiRows->where('total_terverifikasi', '>', 0)->sum('sisa_tagihan'),
            ];
        }

        // Deskripsi judul untuk Cetak / Excel
        $reportTitles = [
            'pendaftar' => 'LAPORAN DATA PENDAFTAR PENERIMAAN MAHASISWA BARU (PMB)',
            'keuangan' => 'LAPORAN KEUANGAN & TUNGGAKAN ANGSURAN PEMBAYARAN PMB',
            'diterima' => 'DAFTAR MAHASISWA BARU DITERIMA & PENETAPAN NIM (LAMPIRAN SK)',
            'statistik' => 'REKAPITULASI STATISTIK PMB PER PROGRAM STUDI',
        ];
        $reportTitle = $reportTitles[$activeTab];

        return compact(
            'activeTab',
            'tahunSekarang',
            'tahunDipilih',
            'tahunList',
            'prodis',
            'summary',
            'rows',
            'statistikProdi',
            'reportTitle',
            'search',
            'filterProdi',
            'filterJk',
            'filterBayar',
            'filterKelulusan'
        );
    }
}
