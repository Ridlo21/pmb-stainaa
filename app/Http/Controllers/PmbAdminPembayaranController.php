<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\PmbApprove;
use App\Models\PmbInformasi;
use App\Models\PmbPembayaran;
use App\Models\PmbTransaksiPembayaran;
use App\Models\PmbUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PmbAdminPembayaranController extends Controller
{
    /**
     * Cabang 1: Pengaturan Harga / Nominal Pembayaran PMB (Per Tahun).
     */
    public function index(Request $request)
    {
        $tahunSekarang = date('Y');

        $query = PmbPembayaran::withCount([
            'transaksi as transaksi_submitted_count' => function ($q) {
                $q->where('status_transaksi', '!=', 'belum');
            },
        ]);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('tahun', 'like', "%{$search}%")
                  ->orWhere('kode_pembayaran', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pembayaranList = $query->orderByDesc('tahun')
            ->orderByDesc('id_pembayaran')
            ->get();

        $tarifTahunIni = PmbPembayaran::where('tahun', $tahunSekarang)
            ->where('status', 'aktif')
            ->orderByDesc('id_pembayaran')
            ->first();

        $tarifAktif = $tarifTahunIni ?? PmbPembayaran::getAktif($tahunSekarang);

        $totalPengaturan = PmbPembayaran::count();
        $pengaturanAktif = PmbPembayaran::where('status', 'aktif')->count();
        $pendingTransaksiCount = PmbTransaksiPembayaran::tahunAktif($tahunSekarang)
            ->where('status_transaksi', 'proses')
            ->count();

        return view('admin.pembayaran.index', compact(
            'pembayaranList',
            'tarifTahunIni',
            'tarifAktif',
            'tahunSekarang',
            'totalPengaturan',
            'pengaturanAktif',
            'pendingTransaksiCount'
        ));
    }

    /**
     * Simpan Pengaturan Nominal Pembayaran Baru.
     */
    public function store(Request $request)
    {
        $validated = $this->validatePengaturan($request);

        $jumlahPembayaran = (int) $validated['jumlah_pembayaran'];
        $jumlahAnsuran = (int) $validated['jumlah_ansuran'];
        $minimalPembayaran = $jumlahAnsuran === 1
            ? $jumlahPembayaran
            : (int) $validated['minimal_pembayaran'];
        $tahun = (string) trim($validated['tahun']);
        $status = $validated['status'];

        // Jika diaktifkan, nonaktifkan tarif lain di tahun yang sama agar tidak bentrok
        if ($status === 'aktif') {
            PmbPembayaran::where('tahun', $tahun)
                ->where('status', 'aktif')
                ->update(['status' => 'tidak']);
        }

        $kode = 'PMB-' . $tahun . '-' . mt_rand(100000, 999999);

        PmbPembayaran::create([
            'kode_pembayaran' => $kode,
            'jumlah_pembayaran' => (string) $jumlahPembayaran,
            'minimal_pembayaran' => (string) $minimalPembayaran,
            'jumlah_ansuran' => $jumlahAnsuran,
            'tahun' => $tahun,
            'status' => $status,
        ]);

        return redirect()->route('admin.pembayaran')
            ->with('success', "Pengaturan biaya pembayaran tahun {$tahun} (Rp " . number_format($jumlahPembayaran, 0, ',', '.') . ") berhasil ditambahkan!");
    }

    /**
     * Perbarui Pengaturan Nominal Pembayaran.
     */
    public function update(Request $request, $id)
    {
        $pembayaran = PmbPembayaran::findOrFail($id);
        $validated = $this->validatePengaturan($request);

        $jumlahPembayaran = (int) $validated['jumlah_pembayaran'];
        $jumlahAnsuran = (int) $validated['jumlah_ansuran'];
        $minimalPembayaran = $jumlahAnsuran === 1
            ? $jumlahPembayaran
            : (int) $validated['minimal_pembayaran'];
        $tahun = (string) trim($validated['tahun']);
        $status = $validated['status'];

        if ($status === 'aktif') {
            PmbPembayaran::where('tahun', $tahun)
                ->where('id_pembayaran', '!=', $pembayaran->id_pembayaran)
                ->where('status', 'aktif')
                ->update(['status' => 'tidak']);
        }

        $pembayaran->update([
            'jumlah_pembayaran' => (string) $jumlahPembayaran,
            'minimal_pembayaran' => (string) $minimalPembayaran,
            'jumlah_ansuran' => $jumlahAnsuran,
            'tahun' => $tahun,
            'status' => $status,
        ]);

        return redirect()->route('admin.pembayaran')
            ->with('success', "Pengaturan biaya pembayaran tahun {$tahun} berhasil diperbarui!");
    }

    /**
     * Hapus Pengaturan Pembayaran (cegah hapus jika sudah dipakai transaksi user).
     */
    public function destroy($id)
    {
        $pembayaran = PmbPembayaran::findOrFail($id);

        $usedCount = PmbTransaksiPembayaran::where('id_pembayaran', (string) $pembayaran->id_pembayaran)
            ->where('status_transaksi', '!=', 'belum')
            ->count();

        if ($usedCount > 0) {
            return redirect()->route('admin.pembayaran')
                ->with('error', "Pengaturan pembayaran tahun {$pembayaran->tahun} tidak dapat dihapus karena sudah memiliki {$usedCount} data transaksi dari pendaftar. Anda dapat menonaktifkannya saja.");
        }

        // Bersihkan baris placeholder 'belum' jika ada
        PmbTransaksiPembayaran::where('id_pembayaran', (string) $pembayaran->id_pembayaran)
            ->where('status_transaksi', 'belum')
            ->delete();

        $tahun = $pembayaran->tahun;
        $pembayaran->delete();

        return redirect()->route('admin.pembayaran')
            ->with('success', "Pengaturan biaya pembayaran tahun {$tahun} berhasil dihapus!");
    }

    /**
     * Toggle Status Aktif / Nonaktif Pengaturan Pembayaran.
     */
    public function toggleStatus($id)
    {
        $pembayaran = PmbPembayaran::findOrFail($id);
        $newStatus = $pembayaran->status === 'aktif' ? 'tidak' : 'aktif';

        if ($newStatus === 'aktif') {
            PmbPembayaran::where('tahun', $pembayaran->tahun)
                ->where('id_pembayaran', '!=', $pembayaran->id_pembayaran)
                ->where('status', 'aktif')
                ->update(['status' => 'tidak']);
        }

        $pembayaran->status = $newStatus;
        $pembayaran->save();

        $label = $newStatus === 'aktif' ? 'Aktif' : 'Nonaktif';

        return redirect()->route('admin.pembayaran')
            ->with('success', "Status pengaturan biaya tahun {$pembayaran->tahun} diubah menjadi {$label}!");
    }

    /**
     * Cabang 2: Data Hasil Transaksi Pembayaran User.
     */
    public function transaksi(Request $request)
    {
        $tahunSekarang = date('Y');

        $query = PmbTransaksiPembayaran::with([
            'user.formulir',
            'user.approve',
            'user.seleksiProdi.prodiPrimer',
            'pembayaran',
        ])->where('status_transaksi', '!=', 'belum')
          ->tahunAktif($tahunSekarang);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('token', 'like', "%{$search}%")
                  ->orWhere('kode_transaksi', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('nama', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status_transaksi', $request->status);
        }

        $transaksiList = $query->orderByRaw("FIELD(status_transaksi, 'proses', 'selesai', 'ditolak', 'habis', 'belum')")
            ->orderByDesc('id_transaksi')
            ->paginate(15)
            ->withQueryString();

        // Hitung progres pembayaran per token pada halaman ini agar bebas N+1 query
        $tokensOnPage = $transaksiList->pluck('token')->unique()->filter()->values();
        $userSummaries = [];

        if ($tokensOnPage->isNotEmpty()) {
            $allUserTx = PmbTransaksiPembayaran::with('pembayaran')
                ->whereIn('token', $tokensOnPage)
                ->where('status_transaksi', '!=', 'belum')
                ->tahunAktif($tahunSekarang)
                ->get()
                ->groupBy('token');

            foreach ($tokensOnPage as $tk) {
                $txGroup = $allUserTx->get($tk, collect());
                $tarif = optional($txGroup->first())->pembayaran ?? PmbPembayaran::getAktif();
                $totalTagihan = $tarif ? (int) $tarif->jumlah_pembayaran : 0;

                $terverifikasi = 0;
                $proses = 0;
                foreach ($txGroup as $tx) {
                    $nom = is_numeric($tx->nominal) ? (int) $tx->nominal : 0;
                    if ($tx->status_transaksi === 'selesai') {
                        $terverifikasi += $nom;
                    } elseif ($tx->status_transaksi === 'proses') {
                        $proses += $nom;
                    }
                }

                $userSummaries[$tk] = [
                    'total_tagihan' => $totalTagihan,
                    'terverifikasi' => $terverifikasi,
                    'proses' => $proses,
                    'sisa_verifikasi' => max(0, $totalTagihan - $terverifikasi),
                    'is_lunas' => $totalTagihan > 0 && $terverifikasi >= $totalTagihan,
                    'max_angsuran' => $tarif ? max(1, (int) $tarif->jumlah_ansuran) : 1,
                ];
            }
        }

        // Metrik Ringkasan Transaksi (Khusus Tahun Berjalan)
        $verifiedRows = PmbTransaksiPembayaran::tahunAktif($tahunSekarang)
            ->where('status_transaksi', 'selesai')
            ->pluck('nominal');
        $totalDanaTerverifikasi = $verifiedRows->reduce(function ($carry, $val) {
            return $carry + (is_numeric($val) ? (int) $val : 0);
        }, 0);

        $pendingTransaksiCount = PmbTransaksiPembayaran::tahunAktif($tahunSekarang)
            ->where('status_transaksi', 'proses')
            ->count();
        $verifiedTransaksiCount = PmbTransaksiPembayaran::tahunAktif($tahunSekarang)
            ->where('status_transaksi', 'selesai')
            ->count();
        $totalPesertaLunas = PmbApprove::tahunAktif($tahunSekarang)
            ->where('status_pembayaran', 'selesai')
            ->count();

        return view('admin.pembayaran.transaksi', compact(
            'transaksiList',
            'userSummaries',
            'totalDanaTerverifikasi',
            'pendingTransaksiCount',
            'verifiedTransaksiCount',
            'totalPesertaLunas',
            'tahunSekarang'
        ));
    }

    /**
     * Detail Riwayat Transaksi Lengkap per Calon Mahasiswa (AJAX JSON).
     */
    public function detailUserTransaksi($token)
    {
        $user = PmbUser::where('token', $token)
            ->with(['formulir', 'approve', 'seleksiProdi.prodiPrimer'])
            ->firstOrFail();

        $transaksi = PmbTransaksiPembayaran::with('pembayaran')
            ->where('token', $token)
            ->where('status_transaksi', '!=', 'belum')
            ->orderByRaw('CAST(pembayaran_ke AS UNSIGNED) ASC')
            ->orderBy('id_transaksi', 'asc')
            ->get();

        $tarif = optional($transaksi->first())->pembayaran ?? PmbPembayaran::getAktif();
        $totalTagihan = $tarif ? (int) $tarif->jumlah_pembayaran : 0;
        $minimalPembayaran = $tarif ? (int) $tarif->minimal_pembayaran : 0;
        $maxAngsuran = $tarif ? max(1, (int) $tarif->jumlah_ansuran) : 1;

        $totalTerverifikasi = 0;
        $totalProses = 0;

        $items = $transaksi->map(function ($t) use (&$totalTerverifikasi, &$totalProses, $totalTagihan) {
            $nom = is_numeric($t->nominal) ? (int) $t->nominal : 0;
            if ($t->status_transaksi === 'selesai') {
                $totalTerverifikasi += $nom;
            } elseif ($t->status_transaksi === 'proses') {
                $totalProses += $nom;
            }

            $isLunasLangsung = ((int) $t->pembayaran_ke === 1 && $totalTagihan > 0 && $nom >= $totalTagihan);

            return [
                'id_transaksi' => $t->id_transaksi,
                'kode_transaksi' => $t->kode_transaksi ?: '-',
                'pembayaran_ke' => (int) $t->pembayaran_ke,
                'metode_label' => $isLunasLangsung ? 'Bayar Langsung (Lunas)' : 'Angsuran Ke-' . $t->pembayaran_ke,
                'tanggal_transaksi' => $t->tanggal_transaksi ?: '-',
                'nominal' => $nom,
                'bukti_url' => $t->bukti_transaksi ? asset('uploads/pmb/pembayaran/' . $t->bukti_transaksi) : null,
                'bukti_file' => $t->bukti_transaksi,
                'status_transaksi' => $t->status_transaksi,
                'keterangan' => $t->keterangan ?: '-',
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'nama' => $user->nama,
                    'email' => $user->email,
                    'token' => $user->token,
                    'no_hp' => optional($user->formulir)->no_hp ?: '-',
                    'prodi' => optional(optional($user->seleksiProdi)->prodiPrimer)->nama_prodi ?: '-',
                ],
                'tarif' => [
                    'tahun' => $tarif ? $tarif->tahun : date('Y'),
                    'kode_pembayaran' => $tarif ? $tarif->kode_pembayaran : '-',
                    'total_tagihan' => $totalTagihan,
                    'minimal_pembayaran' => $minimalPembayaran,
                    'max_angsuran' => $maxAngsuran,
                ],
                'ringkasan' => [
                    'total_terverifikasi' => $totalTerverifikasi,
                    'total_proses' => $totalProses,
                    'sisa_verifikasi' => max(0, $totalTagihan - $totalTerverifikasi),
                    'is_lunas' => $totalTagihan > 0 && $totalTerverifikasi >= $totalTagihan,
                ],
                'transaksi' => $items,
            ],
        ]);
    }

    /**
     * Verifikasi / Setujui Transaksi Pembayaran User.
     */
    public function verifikasiTransaksi($id)
    {
        $transaksi = PmbTransaksiPembayaran::with('pembayaran')->findOrFail($id);

        if ($transaksi->status_transaksi === 'belum') {
            return redirect()->route('admin.pembayaran.transaksi')
                ->with('error', 'Transaksi belum memiliki bukti pembayaran yang diunggah.');
        }

        // Bersihkan catatan penolakan lama jika sebelumnya pernah ditolak
        $cleanNote = preg_replace('/\s*\[Ditolak Admin:.*?\]$/', '', (string) $transaksi->keterangan);

        $transaksi->status_transaksi = 'selesai';
        $transaksi->status_tombol = '1';
        $transaksi->keterangan = trim($cleanNote);
        $transaksi->save();

        $summary = $this->syncApproveStatus($transaksi->token, $transaksi->id_pembayaran);

        $nominalFormatted = number_format((int) $transaksi->nominal, 0, ',', '.');
        $pesanLunas = $summary['is_lunas']
            ? 'Seluruh tagihan biaya pendaftaran Anda kini telah LUNAS sepenuhnya. Silakan memantau informasi registrasi ulang dari panitia PMB STAINAA.'
            : 'Sisa tagihan yang perlu dilunasi adalah sebesar Rp ' . number_format($summary['sisa_verifikasi'], 0, ',', '.') . '.';

        PmbInformasi::create([
            'judul' => 'Pembayaran Terverifikasi',
            'isi' => "Pembayaran ke-{$transaksi->pembayaran_ke} sebesar Rp {$nominalFormatted} telah diverifikasi dan disetujui oleh Bagian Keuangan PMB STAINAA. {$pesanLunas}",
            'token' => $transaksi->token,
            'tanggal' => date('n/j/Y'),
        ]);

        return redirect()->route('admin.pembayaran.transaksi')
            ->with('success', "Transaksi pembayaran ke-{$transaksi->pembayaran_ke} (Rp {$nominalFormatted}) berhasil diverifikasi!");
    }

    /**
     * Tolak Transaksi Pembayaran User dengan Alasan.
     */
    public function tolakTransaksi(Request $request, $id)
    {
        $request->validate([
            'alasan_penolakan' => 'nullable|string|max:255',
        ]);

        $transaksi = PmbTransaksiPembayaran::with('pembayaran')->findOrFail($id);

        if ($transaksi->status_transaksi === 'belum') {
            return redirect()->route('admin.pembayaran.transaksi')
                ->with('error', 'Transaksi belum memiliki bukti pembayaran.');
        }

        $alasan = trim((string) $request->input('alasan_penolakan', 'Bukti pembayaran tidak valid atau nominal tidak sesuai.'));
        if ($alasan === '') {
            $alasan = 'Bukti pembayaran tidak valid atau nominal tidak sesuai.';
        }

        $baseNote = trim((string) preg_replace('/\s*\[Ditolak Admin:.*?\]$/', '', (string) $transaksi->keterangan));
        $transaksi->keterangan = $baseNote !== ''
            ? "{$baseNote} [Ditolak Admin: {$alasan}]"
            : "[Ditolak Admin: {$alasan}]";
        $transaksi->status_transaksi = 'ditolak';
        $transaksi->status_tombol = '1';
        $transaksi->save();

        $this->syncApproveStatus($transaksi->token, $transaksi->id_pembayaran);

        $nominalFormatted = number_format((int) $transaksi->nominal, 0, ',', '.');
        PmbInformasi::create([
            'judul' => 'Bukti Pembayaran Ditolak',
            'isi' => "Mohon maaf, bukti pembayaran ke-{$transaksi->pembayaran_ke} sebesar Rp {$nominalFormatted} ditolak oleh admin dengan keterangan: \"{$alasan}\". Silakan unggah ulang bukti pembayaran yang valid pada menu Pembayaran.",
            'token' => $transaksi->token,
            'tanggal' => date('n/j/Y'),
        ]);

        return redirect()->route('admin.pembayaran.transaksi')
            ->with('success', "Transaksi pembayaran ke-{$transaksi->pembayaran_ke} telah ditolak dan notifikasi dikirim ke pendaftar.");
    }

    /**
     * Sinkronisasi status_pembayaran pada tb_pmb_approve berdasarkan total transaksi terverifikasi.
     */
    protected function syncApproveStatus(string $token, $idPembayaran = null): array
    {
        $tarif = null;
        if (!empty($idPembayaran)) {
            $tarif = PmbPembayaran::find($idPembayaran);
        }
        if (!$tarif) {
            $tarif = PmbPembayaran::getAktif();
        }

        $totalTagihan = $tarif ? (int) $tarif->jumlah_pembayaran : 0;

        $verifiedNominals = PmbTransaksiPembayaran::where('token', $token)
            ->where('status_transaksi', 'selesai')
            ->pluck('nominal');

        $totalTerverifikasi = $verifiedNominals->reduce(function ($carry, $val) {
            return $carry + (is_numeric($val) ? (int) $val : 0);
        }, 0);

        $isLunas = $totalTagihan > 0 && $totalTerverifikasi >= $totalTagihan;

        PmbApprove::updateOrCreate(
            ['token' => $token],
            ['status_pembayaran' => $isLunas ? 'selesai' : 'belum']
        );

        // Jika calon mahasiswa sudah di-approve ke tb_mahasiswa, sinkronkan status pembayaran di tb_history_mahasiswa
        $pmbUser = PmbUser::where('token', $token)->with('formulir')->first();
        if ($pmbUser) {
            $mhs = Mahasiswa::findByPmbUser($pmbUser, $pmbUser->formulir);
            if ($mhs && !empty($mhs->nim)) {
                DB::table('tb_history_mahasiswa')
                    ->where('nim', $mhs->nim)
                    ->where('code_semester', $mhs->code_semester)
                    ->update(['pembayaran' => $isLunas ? 'lunas' : 'tidak']);
            }
        }

        return [
            'total_tagihan' => $totalTagihan,
            'total_terverifikasi' => $totalTerverifikasi,
            'sisa_verifikasi' => max(0, $totalTagihan - $totalTerverifikasi),
            'is_lunas' => $isLunas,
        ];
    }

    /**
     * Validasi input pengaturan tarif pembayaran.
     */
    protected function validatePengaturan(Request $request): array
    {
        return $request->validate([
            'tahun' => 'required|digits:4|integer|min:2020|max:2099',
            'jumlah_pembayaran' => 'required|integer|min:1000',
            'jumlah_ansuran' => 'required|integer|min:1|max:12',
            'minimal_pembayaran' => 'required|integer|min:1000|lte:jumlah_pembayaran',
            'status' => 'required|in:aktif,tidak',
        ], [
            'tahun.required' => 'Tahun pendaftaran wajib diisi.',
            'tahun.digits' => 'Tahun harus terdiri dari 4 digit angka (contoh: ' . date('Y') . ').',
            'jumlah_pembayaran.required' => 'Total nominal biaya pendaftaran wajib diisi.',
            'jumlah_pembayaran.integer' => 'Total nominal biaya harus berupa angka bulat.',
            'jumlah_pembayaran.min' => 'Total nominal biaya minimal Rp 1.000.',
            'jumlah_ansuran.required' => 'Maksimal jumlah angsuran wajib diisi.',
            'jumlah_ansuran.min' => 'Jumlah angsuran minimal 1 kali (bayar langsung).',
            'jumlah_ansuran.max' => 'Jumlah angsuran maksimal 12 kali.',
            'minimal_pembayaran.required' => 'Nominal wajib pembayaran pertama harus diisi.',
            'minimal_pembayaran.integer' => 'Nominal pembayaran pertama harus berupa angka bulat.',
            'minimal_pembayaran.min' => 'Nominal pembayaran pertama minimal Rp 1.000.',
            'minimal_pembayaran.lte' => 'Nominal pembayaran pertama tidak boleh melebihi total nominal biaya.',
            'status.required' => 'Status pengaturan wajib dipilih.',
        ]);
    }
}
