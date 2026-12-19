<?php

namespace App\Http\Controllers;

use App\Models\PmbApprove;
use App\Models\PmbInformasi;
use App\Models\PmbJawaban;
use App\Models\PmbPertanyaan;
use App\Models\PmbSeleksi;
use App\Models\PmbSoal;
use Illuminate\Http\Request;

class PmbAdminSeleksiController extends Controller
{
    /**
     * Halaman Utama Paket Soal Ujian Seleksi PMB.
     */
    public function index(Request $request)
    {
        $query = PmbSoal::withCount('pertanyaan');

        // Filter Pencarian (Nama Soal / Kode)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama_soal', 'like', "%{$search}%")
                  ->orWhere('kode_soal', 'like', "%{$search}%");
            });
        }

        // Filter Kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $paketSoalList = $query->orderBy('id_soal', 'asc')->get();

        // Metrik Ringkasan
        $totalPaket = PmbSoal::count();
        $paketAktif = PmbSoal::where('status', 'aktif')->count();
        $totalPertanyaan = PmbPertanyaan::count();
        $totalPesertaUjian = PmbSeleksi::tahunAktif()->count();
        $pendingSeleksiApprove = PmbSeleksi::tahunAktif()
            ->whereHas('user.approve', function ($aq) {
                $aq->where('status_seleksi', '!=', 'selesai');
            })
            ->count();

        return view('admin.seleksi.index', compact(
            'paketSoalList',
            'totalPaket',
            'paketAktif',
            'totalPertanyaan',
            'totalPesertaUjian',
            'pendingSeleksiApprove'
        ));
    }

    /**
     * Simpan Paket Soal Baru.
     */
    public function storePaket(Request $request)
    {
        $request->validate([
            'nama_soal' => 'required|string|max:255',
            'kategori' => 'required|in:pendahuluan,farduAin,prodi',
            'jumlah_soal' => 'required|integer|min:1|max:100',
            'status' => 'required|in:aktif,tidak',
        ], [
            'nama_soal.required' => 'Nama Paket Soal wajib diisi.',
            'kategori.required' => 'Kategori soal wajib dipilih.',
            'jumlah_soal.required' => 'Kapasitas jumlah soal wajib diisi.',
            'jumlah_soal.min' => 'Kapasitas soal minimal 1 butir.',
            'status.required' => 'Status paket wajib dipilih.',
        ]);

        $kodeSoal = (string) mt_rand(100000000000, 999999999999);

        PmbSoal::create([
            'kode_soal' => $kodeSoal,
            'nama_soal' => trim($request->nama_soal),
            'kategori' => $request->kategori,
            'jumlah_soal' => (int) $request->jumlah_soal,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.seleksi')
            ->with('success', 'Paket Soal "' . $request->nama_soal . '" berhasil ditambahkan!');
    }

    /**
     * Perbarui Paket Soal.
     */
    public function updatePaket(Request $request, $id)
    {
        $paket = PmbSoal::findOrFail($id);

        $request->validate([
            'nama_soal' => 'required|string|max:255',
            'kategori' => 'required|in:pendahuluan,farduAin,prodi',
            'jumlah_soal' => 'required|integer|min:1|max:100',
            'status' => 'required|in:aktif,tidak',
        ], [
            'nama_soal.required' => 'Nama Paket Soal wajib diisi.',
            'kategori.required' => 'Kategori soal wajib dipilih.',
            'jumlah_soal.required' => 'Kapasitas jumlah soal wajib diisi.',
            'status.required' => 'Status paket wajib dipilih.',
        ]);

        $paket->update([
            'nama_soal' => trim($request->nama_soal),
            'kategori' => $request->kategori,
            'jumlah_soal' => (int) $request->jumlah_soal,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.seleksi')
            ->with('success', 'Paket Soal "' . $paket->nama_soal . '" berhasil diperbarui!');
    }

    /**
     * Hapus Paket Soal beserta seluruh butir pertanyaannya.
     */
    public function destroyPaket($id)
    {
        $paket = PmbSoal::findOrFail($id);
        $nama = $paket->nama_soal;

        // Hapus pertanyaan terkait
        $paket->pertanyaan()->delete();
        $paket->delete();

        return redirect()->route('admin.seleksi')
            ->with('success', 'Paket Soal "' . $nama . '" beserta seluruh butir soalnya berhasil dihapus!');
    }

    /**
     * Toggle status aktif/tidak paket soal.
     */
    public function toggleStatusPaket($id)
    {
        $paket = PmbSoal::findOrFail($id);
        $paket->status = $paket->status === 'aktif' ? 'tidak' : 'aktif';
        $paket->save();

        return redirect()->route('admin.seleksi')
            ->with('success', 'Status Paket Soal "' . $paket->nama_soal . '" diubah menjadi ' . ($paket->status === 'aktif' ? 'Aktif' : 'Nonaktif') . '!');
    }

    /**
     * Halaman Kelola Butir Soal / Pertanyaan di dalam Paket (Setting).
     */
    public function pertanyaan(Request $request, $id_soal)
    {
        $paket = PmbSoal::withCount('pertanyaan')->findOrFail($id_soal);
        $pertanyaanList = PmbPertanyaan::where('id_soal', $id_soal)
            ->orderBy('id_pertanyaan', 'asc')
            ->get();

        return view('admin.seleksi.pertanyaan', compact('paket', 'pertanyaanList'));
    }

    /**
     * Simpan Butir Pertanyaan Baru ke dalam Paket.
     */
    public function storePertanyaan(Request $request, $id_soal)
    {
        $paket = PmbSoal::findOrFail($id_soal);

        $request->validate([
            'pertanyaan' => 'required|string',
            'pilihan_a' => 'required|string',
            'pilihan_b' => 'required|string',
            'pilihan_c' => 'required|string',
            'pilihan_d' => 'required|string',
            'kunci_jawaban' => 'required|in:a,b,c,d',
            'status' => 'required|in:aktif,tidak',
        ], [
            'pertanyaan.required' => 'Isi teks pertanyaan wajib diisi.',
            'pilihan_a.required' => 'Pilihan A wajib diisi.',
            'pilihan_b.required' => 'Pilihan B wajib diisi.',
            'pilihan_c.required' => 'Pilihan C wajib diisi.',
            'pilihan_d.required' => 'Pilihan D wajib diisi.',
            'kunci_jawaban.required' => 'Kunci jawaban yang benar wajib dipilih.',
            'status.required' => 'Status butir soal wajib dipilih.',
        ]);

        $kodePertanyaan = (string) mt_rand(100000000000, 999999999999);

        PmbPertanyaan::create([
            'id_soal' => $paket->id_soal,
            'kode_pertanyaan' => $kodePertanyaan,
            'pertanyaan' => trim($request->pertanyaan),
            'pilihan_a' => trim($request->pilihan_a),
            'pilihan_b' => trim($request->pilihan_b),
            'pilihan_c' => trim($request->pilihan_c),
            'pilihan_d' => trim($request->pilihan_d),
            'kunci_jawaban' => strtolower($request->kunci_jawaban),
            'status' => $request->status,
        ]);

        return redirect()->route('admin.seleksi.pertanyaan', $paket->id_soal)
            ->with('success', 'Butir soal baru berhasil ditambahkan ke dalam paket "' . $paket->nama_soal . '"!');
    }

    /**
     * Perbarui Butir Pertanyaan.
     */
    public function updatePertanyaan(Request $request, $id)
    {
        $pertanyaan = PmbPertanyaan::findOrFail($id);

        $request->validate([
            'pertanyaan' => 'required|string',
            'pilihan_a' => 'required|string',
            'pilihan_b' => 'required|string',
            'pilihan_c' => 'required|string',
            'pilihan_d' => 'required|string',
            'kunci_jawaban' => 'required|in:a,b,c,d',
            'status' => 'required|in:aktif,tidak',
        ], [
            'pertanyaan.required' => 'Isi teks pertanyaan wajib diisi.',
            'pilihan_a.required' => 'Pilihan A wajib diisi.',
            'pilihan_b.required' => 'Pilihan B wajib diisi.',
            'pilihan_c.required' => 'Pilihan C wajib diisi.',
            'pilihan_d.required' => 'Pilihan D wajib diisi.',
            'kunci_jawaban.required' => 'Kunci jawaban yang benar wajib dipilih.',
            'status.required' => 'Status butir soal wajib dipilih.',
        ]);

        $pertanyaan->update([
            'pertanyaan' => trim($request->pertanyaan),
            'pilihan_a' => trim($request->pilihan_a),
            'pilihan_b' => trim($request->pilihan_b),
            'pilihan_c' => trim($request->pilihan_c),
            'pilihan_d' => trim($request->pilihan_d),
            'kunci_jawaban' => strtolower($request->kunci_jawaban),
            'status' => $request->status,
        ]);

        return redirect()->route('admin.seleksi.pertanyaan', $pertanyaan->id_soal)
            ->with('success', 'Butir soal berhasil diperbarui!');
    }

    /**
     * Hapus Butir Pertanyaan.
     */
    public function destroyPertanyaan($id)
    {
        $pertanyaan = PmbPertanyaan::findOrFail($id);
        $idSoal = $pertanyaan->id_soal;
        $pertanyaan->delete();

        return redirect()->route('admin.seleksi.pertanyaan', $idSoal)
            ->with('success', 'Butir soal berhasil dihapus!');
    }

    /**
     * Halaman Hasil Ujian & Seleksi Masuk Online Calon Mahasiswa.
     */
    public function hasilSeleksi(Request $request)
    {
        $tahunSekarang = date('Y');

        $query = PmbSeleksi::tahunAktif($tahunSekarang)
            ->with([
                'user.formulir',
                'user.approve',
                'user.seleksiProdi.prodiPrimer',
                'user.seleksiProdi.prodiSekunder',
            ]);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('token', 'like', "%{$search}%")
                  ->orWhere('kode_seleksi', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('nama', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status_seleksi')) {
            $st = $request->status_seleksi;
            if ($st === 'lulus') {
                $query->whereHas('user.approve', fn ($aq) => $aq->where('status_seleksi', 'selesai'));
            } elseif ($st === 'menunggu') {
                $query->where(function ($q) {
                    $q->whereDoesntHave('user.approve')
                      ->orWhereHas('user.approve', fn ($aq) => $aq->where('status_seleksi', '!=', 'selesai'));
                });
            }
        }

        $hasilList = $query->orderBy('id_seleksi', 'desc')->paginate(15)->withQueryString();

        $totalPeserta = PmbSeleksi::tahunAktif($tahunSekarang)->count();
        $avgScore = round(PmbSeleksi::tahunAktif($tahunSekarang)->avg('score') ?? 0, 1);
        $highestScore = PmbSeleksi::tahunAktif($tahunSekarang)->max('score') ?? 0;
        $lowestScore = PmbSeleksi::tahunAktif($tahunSekarang)->min('score') ?? 0;
        $pendingSeleksiApprove = PmbSeleksi::tahunAktif($tahunSekarang)
            ->where(function ($q) {
                $q->whereDoesntHave('user.approve')
                  ->orWhereHas('user.approve', fn ($aq) => $aq->where('status_seleksi', '!=', 'selesai'));
            })
            ->count();

        return view('admin.seleksi.hasil', compact(
            'hasilList',
            'totalPeserta',
            'avgScore',
            'highestScore',
            'lowestScore',
            'pendingSeleksiApprove'
        ));
    }

    /**
     * Approve Khusus Hasil Ujian Seleksi Peserta (meluluskan tahap seleksi & membuka tahap pembayaran).
     */
    public function approveHasilSeleksi($id_seleksi)
    {
        $seleksi = PmbSeleksi::with('user')->findOrFail($id_seleksi);

        $seleksi->status_info = '1';
        $seleksi->save();

        PmbApprove::updateOrCreate(
            ['token' => $seleksi->token],
            ['status_seleksi' => 'selesai']
        );

        $nama = optional($seleksi->user)->nama ?: $seleksi->token;

        PmbInformasi::create([
            'judul' => 'Hasil Ujian Seleksi Disetujui (Lulus)',
            'isi' => "Selamat! Hasil ujian seleksi masuk online Anda (Skor: {$seleksi->score}) telah disetujui dan dinyatakan LULUS SELEKSI oleh Panitia PMB STAINAA. Menu Pembayaran kini telah terbuka, silakan lanjutkan ke tahap pembayaran pendaftaran.",
            'token' => $seleksi->token,
            'tanggal' => date('n/j/Y'),
        ]);

        return redirect()->route('admin.seleksi.hasil')
            ->with('success', "Hasil ujian seleksi atas nama {$nama} (Skor: {$seleksi->score}) berhasil di-approve (Lulus Seleksi)!");
    }

    /**
     * Batalkan Approve Hasil Ujian Seleksi (hanya jika belum di-approve final menjadi mahasiswa).
     */
    public function batalApproveHasilSeleksi($id_seleksi)
    {
        $seleksi = PmbSeleksi::with(['user', 'user.approve'])->findOrFail($id_seleksi);
        $approve = optional($seleksi->user)->approve;

        if ($approve && $approve->status === 'setuju') {
            return redirect()->route('admin.seleksi.hasil')
                ->with('error', 'Approve seleksi tidak dapat dibatalkan karena calon mahasiswa sudah ditetapkan diterima & memiliki NIM.');
        }

        $seleksi->status_info = '0';
        $seleksi->save();

        PmbApprove::updateOrCreate(
            ['token' => $seleksi->token],
            ['status_seleksi' => 'belum']
        );

        $nama = optional($seleksi->user)->nama ?: $seleksi->token;

        PmbInformasi::create([
            'judul' => 'Status Hasil Ujian Seleksi Diperbarui',
            'isi' => "Status kelulusan ujian seleksi Anda (Skor: {$seleksi->score}) saat ini dikembalikan menjadi Menunggu Persetujuan Panitia PMB STAINAA.",
            'token' => $seleksi->token,
            'tanggal' => date('n/j/Y'),
        ]);

        return redirect()->route('admin.seleksi.hasil')
            ->with('success', "Approve hasil seleksi atas nama {$nama} telah dibatalkan (kembali ke status Menunggu Approve).");
    }

    /**
     * Detail Hasil Ujian Peserta (AJAX Modal).
     */
    public function detailHasilSeleksi($id_seleksi)
    {
        $seleksi = PmbSeleksi::with([
            'user.formulir',
            'user.seleksiProdi.prodiPrimer',
            'user.seleksiProdi.prodiSekunder',
            'jawaban.pertanyaan'
        ])->findOrFail($id_seleksi);

        return response()->json([
            'success' => true,
            'data' => $seleksi
        ]);
    }
}
