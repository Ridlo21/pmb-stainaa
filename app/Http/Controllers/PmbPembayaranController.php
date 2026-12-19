<?php

namespace App\Http\Controllers;

use App\Models\PmbApprove;
use App\Models\PmbFormulir;
use App\Models\PmbInformasi;
use App\Models\PmbPembayaran;
use App\Models\PmbSeleksiProdi;
use App\Models\PmbTransaksiPembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class PmbPembayaranController extends Controller
{
    /**
     * Helper hitung state pembayaran calon mahasiswa agar konsisten di halaman pembayaran, bukti pendaftaran, & upload.
     */
    protected function resolvePaymentState(string $token): array
    {
        $transaksi = PmbTransaksiPembayaran::with('pembayaran')
            ->where('token', $token)
            ->where('status_transaksi', '!=', 'belum')
            ->orderByRaw('CAST(pembayaran_ke AS UNSIGNED) ASC')
            ->orderBy('id_transaksi', 'asc')
            ->get();

        $pembayaran = null;
        if ($transaksi->isNotEmpty() && !empty($transaksi->first()->id_pembayaran)) {
            $pembayaran = PmbPembayaran::find($transaksi->first()->id_pembayaran);
        }
        if (!$pembayaran) {
            $pembayaran = PmbPembayaran::getAktif();
        }

        $totalTagihan = $pembayaran ? (int) $pembayaran->jumlah_pembayaran : 0;
        $minimalPembayaran = $pembayaran ? (int) $pembayaran->minimal_pembayaran : 0;
        $maxAngsuran = $pembayaran ? max(1, (int) $pembayaran->jumlah_ansuran) : 1;
        $bisaBerangsur = $pembayaran && $maxAngsuran > 1 && $minimalPembayaran > 0 && $minimalPembayaran < $totalTagihan;

        $totalTerverifikasi = 0;
        $totalProses = 0;
        foreach ($transaksi as $t) {
            $nom = is_numeric($t->nominal) ? (int) $t->nominal : 0;
            if ($t->status_transaksi === 'selesai') {
                $totalTerverifikasi += $nom;
            } elseif ($t->status_transaksi === 'proses') {
                $totalProses += $nom;
            }
        }

        $totalNominal = $totalTerverifikasi + $totalProses;
        $sisaTagihan = max(0, $totalTagihan - $totalNominal);
        $sisaVerifikasi = max(0, $totalTagihan - $totalTerverifikasi);

        $validTransaksiCount = $transaksi->whereIn('status_transaksi', ['selesai', 'proses'])->count();
        $transaksiDitolak = $transaksi->firstWhere('status_transaksi', 'ditolak');

        $modeForm = null;
        $targetKe = $validTransaksiCount + 1;
        $isPembayaranPertama = false;
        $isAngsuranTerakhir = false;
        $canSubmit = false;

        if ($pembayaran && $sisaTagihan > 0) {
            if ($transaksiDitolak) {
                $modeForm = 'resubmit';
                $targetKe = (int) $transaksiDitolak->pembayaran_ke;
                $isPembayaranPertama = ($targetKe === 1 && $validTransaksiCount === 0);
                $isAngsuranTerakhir = (!$isPembayaranPertama && (($validTransaksiCount + 1) >= $maxAngsuran || $targetKe >= $maxAngsuran));
                $canSubmit = true;
            } elseif ($validTransaksiCount < $maxAngsuran) {
                $modeForm = 'baru';
                $targetKe = $validTransaksiCount + 1;
                $isPembayaranPertama = ($validTransaksiCount === 0);
                $isAngsuranTerakhir = (!$isPembayaranPertama && $targetKe >= $maxAngsuran);
                $canSubmit = true;
            }
        }

        // Cek apakah user sudah pernah mengunduh bukti pendaftaran (atau sudah pernah mengunggah transaksi)
        $hasDownloadedBukti = $transaksi->isNotEmpty() || PmbInformasi::where('token', $token)
            ->where('judul', 'Bukti Pendaftaran Diunduh')
            ->exists();

        return compact(
            'pembayaran',
            'transaksi',
            'totalTerverifikasi',
            'totalProses',
            'totalNominal',
            'totalTagihan',
            'minimalPembayaran',
            'maxAngsuran',
            'bisaBerangsur',
            'sisaTagihan',
            'sisaVerifikasi',
            'validTransaksiCount',
            'transaksiDitolak',
            'modeForm',
            'targetKe',
            'isPembayaranPertama',
            'isAngsuranTerakhir',
            'canSubmit',
            'hasDownloadedBukti'
        );
    }

    /**
     * Cek apakah fitur Pembayaran terkunci (hanya dikunci jika sudah di-approve DAN pembayaran sudah LUNAS).
     */
    protected function isPembayaranLocked(string $token): bool
    {
        $approve = PmbApprove::where('token', $token)->first();
        if (!$approve || $approve->status !== 'setuju') {
            return false;
        }

        return $approve->status_pembayaran === 'selesai';
    }

    /**
     * Cek apakah peserta sudah lulus/di-approve tahap ujian seleksinya oleh Admin.
     */
    protected function hasPassedSeleksi(string $token): bool
    {
        $approve = PmbApprove::where('token', $token)->first();

        return $approve && $approve->status_seleksi === 'selesai';
    }

    public function index()
    {
        $user = Auth::user();
        $token = $user->token;

        if ($this->isPembayaranLocked($token)) {
            return redirect()->route('pmb.dashboard')
                ->with('info', 'Anda telah diterima di STAINAA dan seluruh pembayaran telah lunas, sehingga fitur Pembayaran telah dikunci.');
        }

        if (!$this->hasPassedSeleksi($token)) {
            return redirect()->route('pmb.dashboard')
                ->with('info', 'Menu Pembayaran akan terbuka setelah hasil ujian seleksi Anda di-approve (Lulus Seleksi) oleh Admin.');
        }

        $state = $this->resolvePaymentState($token);
        $approve = PmbApprove::where('token', $token)->first();

        return view('pmb.pembayaran', array_merge($state, [
            'user' => $user,
            'approve' => $approve,
        ]));
    }

    /**
     * Halaman Cetak / Download Bukti Pendaftaran & Tagihan untuk Lembaga Keuangan Nurul Abror Al-Robbaniyin.
     */
    public function buktiPendaftaran(Request $request)
    {
        $user = Auth::user();
        $token = $user->token;

        if ($this->isPembayaranLocked($token)) {
            return redirect()->route('pmb.dashboard')
                ->with('info', 'Anda telah diterima di STAINAA dan seluruh pembayaran telah lunas, sehingga fitur Pembayaran telah dikunci.');
        }

        if (!$this->hasPassedSeleksi($token)) {
            return redirect()->route('pmb.dashboard')
                ->with('info', 'Menu Pembayaran akan terbuka setelah hasil ujian seleksi Anda di-approve (Lulus Seleksi) oleh Admin.');
        }

        $state = $this->resolvePaymentState($token);
        if (!$state['pembayaran']) {
            return redirect()->route('pmb.pembayaran')
                ->with('error', 'Pengaturan biaya pendaftaran tahun ini belum diaktifkan oleh Admin.');
        }

        $formulir = PmbFormulir::where('token', $token)->first();
        $seleksiProdi = PmbSeleksiProdi::with(['prodiPrimer', 'prodiSekunder'])
            ->where('token', $token)
            ->first();

        $totalTagihan = $state['totalTagihan'];
        $minimalPembayaran = $state['minimalPembayaran'];
        $maxAngsuran = $state['maxAngsuran'];
        $bisaBerangsur = $state['bisaBerangsur'];
        $sisaTagihan = $state['sisaTagihan'];
        $targetKe = $state['targetKe'];
        $isPembayaranPertama = $state['isPembayaranPertama'];
        $isAngsuranTerakhir = $state['isAngsuranTerakhir'];

        // Tentukan metode & nominal yang tertera pada Bukti Pendaftaran sesuai pilihan calon mahasiswa
        $metodeQuery = $request->query('metode');
        if ($isPembayaranPertama) {
            if ($metodeQuery === 'berangsur' && $bisaBerangsur) {
                $metodeDipilih = 'berangsur';
                $metodeLabel = "Bayar Berangsur (Angsuran Ke-1 dari Maks. {$maxAngsuran}x)";
                $nominalHarusBayar = $minimalPembayaran;
            } else {
                $metodeDipilih = 'langsung';
                $metodeLabel = 'Bayar Langsung (Lunas Sekaligus)';
                $nominalHarusBayar = $totalTagihan;
            }
        } elseif ($sisaTagihan <= 0) {
            $metodeDipilih = 'lunas';
            $metodeLabel = 'Pembayaran Lunas / Menunggu Verifikasi';
            $nominalHarusBayar = 0;
        } elseif ($isAngsuranTerakhir) {
            $metodeDipilih = 'berangsur';
            $metodeLabel = "Bayar Berangsur (Pelunasan Angsuran Ke-{$targetKe} dari {$maxAngsuran}x)";
            $nominalHarusBayar = $sisaTagihan;
        } else {
            $metodeDipilih = 'berangsur';
            $requestedNom = (int) $request->query('nominal', $sisaTagihan);
            $minStep = min(10000, $sisaTagihan);
            if ($requestedNom < $minStep || $requestedNom > $sisaTagihan) {
                $requestedNom = $sisaTagihan;
            }
            $metodeLabel = $requestedNom === $sisaTagihan
                ? "Bayar Berangsur (Pelunasan Angsuran Ke-{$targetKe} dari {$maxAngsuran}x)"
                : "Bayar Berangsur (Angsuran Ke-{$targetKe} dari Maks. {$maxAngsuran}x)";
            $nominalHarusBayar = $requestedNom;
        }

        $sisaSetelahBayar = max(0, $sisaTagihan - $nominalHarusBayar);

        // Simpan catatan unduh bukti pendaftaran (update/create agar tidak duplikat di tb_pmb_informasi)
        $infoText = "Bukti Pendaftaran dengan metode {$metodeLabel} (nominal Rp " . number_format($nominalHarusBayar, 0, ',', '.') . ") telah diunduh. Silakan serahkan bukti pendaftaran ini ke Lembaga Keuangan Nurul Abror Al-Robbaniyin untuk melakukan pembayaran, kemudian unggah bukti pembayarannya di portal PMB.";

        $existingInfo = PmbInformasi::where('token', $token)
            ->where('judul', 'Bukti Pendaftaran Diunduh')
            ->first();

        if ($existingInfo) {
            $existingInfo->isi = $infoText;
            $existingInfo->tanggal = date('n/j/Y');
            $existingInfo->save();
        } else {
            PmbInformasi::create([
                'judul' => 'Bukti Pendaftaran Diunduh',
                'isi' => $infoText,
                'token' => $token,
                'tanggal' => date('n/j/Y'),
            ]);
        }

        return view('pmb.bukti_pendaftaran', array_merge($state, [
            'user' => $user,
            'formulir' => $formulir,
            'seleksiProdi' => $seleksiProdi,
            'metodeDipilih' => $metodeDipilih,
            'metodeLabel' => $metodeLabel,
            'nominalHarusBayar' => $nominalHarusBayar,
            'sisaSetelahBayar' => $sisaSetelahBayar,
        ]));
    }

    public function uploadBukti(Request $request)
    {
        $user = Auth::user();
        $token = $user->token;

        if ($this->isPembayaranLocked($token)) {
            return redirect()->route('pmb.dashboard')
                ->with('info', 'Anda telah diterima di STAINAA dan seluruh pembayaran telah lunas, sehingga fitur Pembayaran telah dikunci.');
        }

        if (!$this->hasPassedSeleksi($token)) {
            return redirect()->route('pmb.dashboard')
                ->with('info', 'Menu Pembayaran akan terbuka setelah hasil ujian seleksi Anda di-approve (Lulus Seleksi) oleh Admin.');
        }

        $request->validate([
            'metode_pembayaran' => 'nullable|in:langsung,berangsur',
            'resubmit_id_transaksi' => 'nullable|integer',
            'nominal' => 'required|integer|min:1',
            'tanggal_transaksi' => 'required|date',
            'bukti_transaksi' => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'nominal.required' => 'Nominal pembayaran wajib diisi.',
            'nominal.integer' => 'Nominal harus berupa angka bulat tanpa titik atau koma.',
            'nominal.min' => 'Nominal pembayaran tidak valid.',
            'tanggal_transaksi.required' => 'Tanggal pembayaran wajib diisi.',
            'bukti_transaksi.required' => 'Bukti pembayaran dari Lembaga Keuangan Nurul Abror Al-Robbaniyin wajib diunggah.',
            'bukti_transaksi.mimes' => 'Bukti pembayaran harus berupa format JPG, PNG, atau PDF.',
            'bukti_transaksi.max' => 'Ukuran file bukti pembayaran maksimal 2MB.',
        ]);

        $state = $this->resolvePaymentState($token);
        $pembayaran = $state['pembayaran'];

        if (!$pembayaran) {
            return redirect()->route('pmb.pembayaran')
                ->with('error', 'Pengaturan biaya pendaftaran tahun ini belum diaktifkan oleh Admin.');
        }

        // Pastikan calon mahasiswa sudah mendownload bukti pendaftaran terlebih dahulu
        if (!$state['hasDownloadedBukti']) {
            return redirect()->route('pmb.pembayaran')
                ->with('error', 'Anda wajib mengunduh Bukti Pendaftaran terlebih dahulu dan menyerahkannya ke Lembaga Keuangan Nurul Abror Al-Robbaniyin sebelum mengunggah bukti pembayaran.');
        }

        $totalTagihan = $state['totalTagihan'];
        $minimalPembayaran = $state['minimalPembayaran'];
        $maxAngsuran = $state['maxAngsuran'];
        $bisaBerangsur = $state['bisaBerangsur'];
        $validCount = $state['validTransaksiCount'];
        $sisaTagihan = $state['sisaTagihan'];

        if ($sisaTagihan <= 0) {
            return redirect()->route('pmb.pembayaran')
                ->with('info', 'Seluruh tagihan pembayaran Anda sudah terpenuhi.');
        }

        // Cek apakah ini unggah ulang dari transaksi yang ditolak
        $resubmitRow = null;
        if ($request->filled('resubmit_id_transaksi')) {
            $resubmitRow = PmbTransaksiPembayaran::where('id_transaksi', $request->resubmit_id_transaksi)
                ->where('token', $token)
                ->where('status_transaksi', 'ditolak')
                ->first();
        }
        if (!$resubmitRow) {
            $resubmitRow = $state['transaksiDitolak'];
        }

        if ($resubmitRow) {
            $targetKe = (int) $resubmitRow->pembayaran_ke;
        } else {
            if ($validCount >= $maxAngsuran) {
                return redirect()->route('pmb.pembayaran')
                    ->with('error', "Batas maksimal angsuran ({$maxAngsuran}x) telah tercapai.");
            }
            $targetKe = $validCount + 1;
        }

        $nominalInput = (int) $request->nominal;
        $isPembayaranPertama = ($targetKe === 1 && $validCount === 0);
        $isAngsuranTerakhir = (!$isPembayaranPertama && (($validCount + 1) >= $maxAngsuran || $targetKe >= $maxAngsuran));

        $metodeLabel = 'Angsuran Ke-' . $targetKe;

        // Validasi ketat nominal berdasarkan aturan admin
        if ($isPembayaranPertama) {
            $metode = $request->input('metode_pembayaran', $bisaBerangsur ? 'berangsur' : 'langsung');
            if (!$bisaBerangsur) {
                $metode = 'langsung';
            }

            if ($metode === 'langsung') {
                if ($nominalInput !== $totalTagihan) {
                    return back()->withInput()->withErrors([
                        'nominal' => 'Untuk metode Bayar Langsung (Lunas), nominal wajib tepat sebesar Rp ' . number_format($totalTagihan, 0, ',', '.') . '.',
                    ]);
                }
                $metodeLabel = 'Bayar Langsung (Lunas)';
            } else {
                if ($nominalInput !== $minimalPembayaran) {
                    return back()->withInput()->withErrors([
                        'nominal' => 'Nominal pembayaran pertama untuk metode berangsur wajib tepat sebesar Rp ' . number_format($minimalPembayaran, 0, ',', '.') . ' sesuai ketentuan Admin.',
                    ]);
                }
                $metodeLabel = 'Angsuran Ke-1 (Pembayaran Awal)';
            }
        } elseif ($isAngsuranTerakhir) {
            if ($nominalInput !== $sisaTagihan) {
                return back()->withInput()->withErrors([
                    'nominal' => "Ini adalah kesempatan angsuran terakhir (ke-{$targetKe} dari {$maxAngsuran}x). Nominal wajib melunasi seluruh sisa tagihan sebesar Rp " . number_format($sisaTagihan, 0, ',', '.') . '.',
                ]);
            }
            $metodeLabel = "Angsuran Ke-{$targetKe} (Pelunasan)";
        } else {
            $minStep = min(10000, $sisaTagihan);
            if ($nominalInput < $minStep) {
                return back()->withInput()->withErrors([
                    'nominal' => 'Nominal angsuran minimal sebesar Rp ' . number_format($minStep, 0, ',', '.') . '.',
                ]);
            }
            if ($nominalInput > $sisaTagihan) {
                return back()->withInput()->withErrors([
                    'nominal' => 'Nominal tidak boleh melebihi sisa tagihan sebesar Rp ' . number_format($sisaTagihan, 0, ',', '.') . '.',
                ]);
            }
            $metodeLabel = $nominalInput === $sisaTagihan
                ? "Angsuran Ke-{$targetKe} (Pelunasan)"
                : "Angsuran Ke-{$targetKe}";
        }

        // Upload file bukti pembayaran dari Lembaga Keuangan Nurul Abror Al-Robbaniyin
        $uploadPath = public_path('uploads/pmb/pembayaran');
        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0777, true, true);
        }

        $file = $request->file('bukti_transaksi');
        $ext = $file->getClientOriginalExtension();
        $filename = 'bukti_' . $token . '_ke' . $targetKe . '_' . md5(time() . rand(100, 999)) . '.' . $ext;
        $file->move($uploadPath, $filename);

        $kodeTransaksi = (string) mt_rand(100000000000, 999999999999);
        $userKeterangan = trim((string) $request->input('keterangan', ''));
        $tenggat = date('n/j/Y', strtotime('+7 days'));

        if ($resubmitRow) {
            if ($resubmitRow->bukti_transaksi && File::exists($uploadPath . DIRECTORY_SEPARATOR . $resubmitRow->bukti_transaksi)) {
                @File::delete($uploadPath . DIRECTORY_SEPARATOR . $resubmitRow->bukti_transaksi);
            }

            $resubmitRow->kode_transaksi = $kodeTransaksi;
            $resubmitRow->id_pembayaran = (string) $pembayaran->id_pembayaran;
            $resubmitRow->tanggal_transaksi = $request->tanggal_transaksi;
            $resubmitRow->nominal = (string) $nominalInput;
            $resubmitRow->bukti_transaksi = $filename;
            $resubmitRow->status_tombol = '1';
            $resubmitRow->status_transaksi = 'proses';
            $resubmitRow->keterangan = $userKeterangan;
            $resubmitRow->save();
        } else {
            PmbTransaksiPembayaran::where('token', $token)
                ->where('status_transaksi', 'belum')
                ->delete();

            PmbTransaksiPembayaran::create([
                'kode_transaksi' => $kodeTransaksi,
                'id_pembayaran' => (string) $pembayaran->id_pembayaran,
                'token' => $token,
                'pembayaran_ke' => (string) $targetKe,
                'tanggal_transaksi' => $request->tanggal_transaksi,
                'tenggat_pembayaran' => $tenggat,
                'nominal' => (string) $nominalInput,
                'bukti_transaksi' => $filename,
                'status_tombol' => '1',
                'status_transaksi' => 'proses',
                'keterangan' => $userKeterangan,
            ]);
        }

        PmbInformasi::create([
            'judul' => 'Bukti Pembayaran Diunggah',
            'isi' => "Bukti pembayaran dari Lembaga Keuangan Nurul Abror Al-Robbaniyin ({$metodeLabel}) sebesar Rp " . number_format($nominalInput, 0, ',', '.') . " telah berhasil diunggah pada {$request->tanggal_transaksi}. Saat ini sedang menunggu validasi Admin PMB STAINAA.",
            'token' => $token,
            'tanggal' => date('n/j/Y'),
        ]);

        return redirect()->route('pmb.pembayaran')
            ->with('success', "Bukti pembayaran ({$metodeLabel}) sebesar Rp " . number_format($nominalInput, 0, ',', '.') . " berhasil diunggah! Menunggu validasi Admin.");
    }
}
