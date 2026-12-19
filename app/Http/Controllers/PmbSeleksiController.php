<?php

namespace App\Http\Controllers;

use App\Models\PmbApprove;
use App\Models\PmbInformasi;
use App\Models\PmbJawaban;
use App\Models\PmbPertanyaan;
use App\Models\PmbSeleksi;
use App\Models\PmbSeleksiProdi;
use App\Models\PmbSoal;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PmbSeleksiController extends Controller
{
    protected function isApprovedLocked(string $token): bool
    {
        return PmbApprove::where('token', $token)->where('status', 'setuju')->exists();
    }

    public function index()
    {
        $user = Auth::user();
        $token = $user->token;
        if ($this->isApprovedLocked($token)) {
            return redirect()->route('pmb.dashboard')
                ->with('info', 'Akun Anda telah diterima sebagai Mahasiswa Baru STAINAA sehingga fitur Seleksi & Ujian telah dikunci.');
        }

        $prodiList = Prodi::where('status', 'aktif')->get();
        $seleksiProdi = PmbSeleksiProdi::with(['prodiPrimer', 'prodiSekunder'])->where('token', $token)->first();
        $seleksi = PmbSeleksi::where('token', $token)->first();
        $approve = PmbApprove::where('token', $token)->first();

        // Count total active questions
        $activeSoalIds = PmbSoal::where('status', 'aktif')->pluck('id_soal');
        $totalPertanyaan = PmbPertanyaan::whereIn('id_soal', $activeSoalIds)->where('status', 'aktif')->count();

        // If exam was taken, fetch answers breakdown
        $jawabanUser = [];
        if ($seleksi) {
            $jawabanUser = PmbJawaban::with('pertanyaan')
                ->where('id_seleksi', $seleksi->id_seleksi)
                ->get();
        }

        return view('pmb.seleksi', compact(
            'user',
            'prodiList',
            'seleksiProdi',
            'seleksi',
            'approve',
            'totalPertanyaan',
            'jawabanUser'
        ));
    }

    public function storeProdi(Request $request)
    {
        $user = Auth::user();
        $token = $user->token;
        if ($this->isApprovedLocked($token)) {
            return redirect()->route('pmb.dashboard')
                ->with('info', 'Akun Anda telah diterima sebagai Mahasiswa Baru STAINAA sehingga fitur Seleksi & Ujian telah dikunci.');
        }

        $request->validate([
            'prodi_primer' => 'required|different:prodi_sekunder|exists:tb_prodi,id_prodi',
            'prodi_sekunder' => 'required|exists:tb_prodi,id_prodi',
        ], [
            'prodi_primer.required' => 'Pilihan program studi ke-1 wajib dipilih.',
            'prodi_primer.different' => 'Pilihan program studi ke-1 dan ke-2 tidak boleh sama.',
            'prodi_sekunder.required' => 'Pilihan program studi ke-2 wajib dipilih.',
        ]);

        $seleksiProdi = PmbSeleksiProdi::firstOrNew(['token' => $token]);
        if (empty($seleksiProdi->kode_seleksi_prodi)) {
            $seleksiProdi->kode_seleksi_prodi = (string) mt_rand(100000000000, 999999999999);
        }
        $seleksiProdi->token = $token;
        $seleksiProdi->prodi_primer = (string) $request->prodi_primer;
        $seleksiProdi->prodi_sekunder = (string) $request->prodi_sekunder;
        $seleksiProdi->prodi_seleksi_admin = (string) $request->prodi_primer;
        $seleksiProdi->save();

        return redirect()->route('pmb.seleksi')->with('success', 'Pilihan Program Studi berhasil disimpan! Silakan lanjutkan ke ujian seleksi.');
    }

    public function mulaiUjian()
    {
        $user = Auth::user();
        $token = $user->token;
        if ($this->isApprovedLocked($token)) {
            return redirect()->route('pmb.dashboard')
                ->with('info', 'Akun Anda telah diterima sebagai Mahasiswa Baru STAINAA sehingga fitur Seleksi & Ujian telah dikunci.');
        }

        // Check if prodi has been chosen
        $seleksiProdi = PmbSeleksiProdi::where('token', $token)->first();
        if (!$seleksiProdi) {
            return redirect()->route('pmb.seleksi')->with('error', 'Silakan pilih program studi terlebih dahulu sebelum memulai ujian.');
        }

        // Check if already completed
        $existingSeleksi = PmbSeleksi::where('token', $token)->first();
        if ($existingSeleksi) {
            return redirect()->route('pmb.seleksi')->with('info', 'Anda telah menyelesaikan ujian seleksi PMB.');
        }

        // Fetch questions from active question packages
        $activeSoalIds = PmbSoal::where('status', 'aktif')->pluck('id_soal');
        $pertanyaan = PmbPertanyaan::with('soal')
            ->whereIn('id_soal', $activeSoalIds)
            ->where('status', 'aktif')
            ->orderBy('id_pertanyaan')
            ->get();

        if ($pertanyaan->isEmpty()) {
            return redirect()->route('pmb.seleksi')->with('error', 'Soal ujian belum tersedia saat ini. Silakan hubungi panitia PMB.');
        }

        $durasiMenit = 30; // 30 minutes duration

        return view('pmb.ujian', compact('user', 'pertanyaan', 'durasiMenit', 'seleksiProdi'));
    }

    public function submitUjian(Request $request)
    {
        $user = Auth::user();
        $token = $user->token;
        if ($this->isApprovedLocked($token)) {
            return redirect()->route('pmb.dashboard')
                ->with('info', 'Akun Anda telah diterima sebagai Mahasiswa Baru STAINAA sehingga fitur Seleksi & Ujian telah dikunci.');
        }

        // Ensure not submitted already
        $existingSeleksi = PmbSeleksi::where('token', $token)->first();
        if ($existingSeleksi) {
            return redirect()->route('pmb.seleksi')->with('info', 'Ujian Anda telah tercatat sebelumnya.');
        }

        $activeSoalIds = PmbSoal::where('status', 'aktif')->pluck('id_soal');
        $questions = PmbPertanyaan::whereIn('id_soal', $activeSoalIds)
            ->where('status', 'aktif')
            ->get();

        $inputJawaban = $request->input('jawaban', []);
        $durasiPengerjaan = $request->input('durasi_terpakai', '15 menit');

        $totalSoal = $questions->count();
        $totalBenar = 0;
        $totalSalah = 0;
        $totalSelesai = 0;

        $evaluatedAnswers = [];

        foreach ($questions as $q) {
            $userAns = isset($inputJawaban[$q->id_pertanyaan]) ? strtolower($inputJawaban[$q->id_pertanyaan]) : null;
            $isCorrect = false;

            if ($userAns !== null && in_array($userAns, ['a', 'b', 'c', 'd'])) {
                $totalSelesai++;
                if ($userAns === strtolower($q->kunci_jawaban)) {
                    $totalBenar++;
                    $isCorrect = true;
                } else {
                    $totalSalah++;
                }
            } else {
                $totalSalah++;
            }

            $evaluatedAnswers[] = [
                'id_pertanyaan' => $q->id_pertanyaan,
                'jawaban' => $userAns ?? 'a',
                'status' => $isCorrect ? 'benar' : 'salah',
            ];
        }

        $totalBelum = $totalSoal - $totalSelesai;
        $score = $totalSoal > 0 ? (int) round(($totalBenar / $totalSoal) * 100) : 0;

        $kodeSeleksi = (string) mt_rand(100000000000, 999999999999);
        $todayStr = date('n/j/Y');

        // Create Seleksi record
        $seleksi = PmbSeleksi::create([
            'kode_seleksi' => $kodeSeleksi,
            'token' => $token,
            'tanggal_mulai' => $todayStr,
            'tanggal_akhir' => $todayStr,
            'total_soal' => (string) $totalSoal,
            'total_selesai' => (string) $totalSelesai,
            'total_belum' => (string) $totalBelum,
            'total_benar' => (string) $totalBenar,
            'total_salah' => (string) $totalSalah,
            'total_durasi' => $durasiPengerjaan,
            'score' => (string) $score,
            'status_info' => '0',
        ]);

        // Insert individual answers
        foreach ($evaluatedAnswers as $ans) {
            PmbJawaban::create([
                'kode_jawaban' => (string) mt_rand(100000000000, 999999999999),
                'id_pertanyaan' => $ans['id_pertanyaan'],
                'id_seleksi' => $seleksi->id_seleksi,
                'jawaban' => $ans['jawaban'],
                'status' => $ans['status'],
            ]);
        }

        // Pastikan record tb_pmb_approve tersedia; status_seleksi tetap 'belum' hingga di-approve oleh Admin
        PmbApprove::firstOrCreate(
            ['token' => $token],
            [
                'status_formulir' => 'selesai',
                'status_pembayaran' => 'belum',
                'status_seleksi' => 'belum',
                'tanggal_approve' => '',
                'status' => 'tidak',
            ]
        );

        // Fetch prodi primer name
        $seleksiProdi = PmbSeleksiProdi::with('prodiPrimer')->where('token', $token)->first();
        $prodiNama = $seleksiProdi && $seleksiProdi->prodiPrimer ? $seleksiProdi->prodiPrimer->nama_prodi : 'Pilihan Anda';

        // Add notice to tb_pmb_informasi
        PmbInformasi::create([
            'judul' => 'Ujian Seleksi Selesai — Menunggu Persetujuan Admin',
            'isi' => "Anda telah menyelesaikan ujian seleksi online PMB STAINAA. Skor akhir Anda: {$score} (Benar: {$totalBenar}, Salah: {$totalSalah} dari {$totalSoal} soal). Pilihan Program Studi Utama: {$prodiNama}. Hasil ujian Anda sedang menunggu verifikasi dan persetujuan (approve) dari panitia PMB sebelum tahap pembayaran dibuka.",
            'token' => $token,
            'tanggal' => $todayStr,
        ]);

        return redirect()->route('pmb.seleksi')->with('success', "Ujian selesai! Nilai Anda: {$score} ({$totalBenar} benar, {$totalSalah} salah). Hasil ujian menunggu approve panitia PMB.");
    }
}
