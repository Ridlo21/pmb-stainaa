<?php

namespace App\Http\Controllers;

use App\Models\PmbApprove;
use App\Models\PmbFormulir;
use App\Models\PmbPembayaran;
use App\Models\PmbSeleksiProdi;
use App\Models\PmbUser;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PmbAdminController extends Controller
{
    /**
     * Tampilkan formulir login admin.
     */
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.admin-login');
    }

    /**
     * Proses autentikasi masuk admin.
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'verification_code' => 'required|string',
        ], [
            'username.required' => 'Email atau Username wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'verification_code.required' => 'Kode verifikasi wajib diisi.',
        ]);

        // Validasi Kode Verifikasi (Captcha)
        $sessionCaptcha = session('admin_captcha');
        $inputCaptcha = strtoupper(trim((string) $request->verification_code));

        if (empty($sessionCaptcha) || empty($inputCaptcha) || $inputCaptcha !== strtoupper((string) $sessionCaptcha)) {
            return back()->withInput()->withErrors([
                'verification_code' => 'Kode verifikasi yang Anda masukkan tidak sesuai.',
            ]);
        }

        // Hapus kode captcha yang sudah digunakan
        session()->forget('admin_captcha');

        $loginInput = trim($request->username);

        // Cari akun dengan role admin berdasarkan email atau nama
        $user = PmbUser::where('role', 'admin')
            ->where(function ($query) use ($loginInput) {
                $query->where('email', strtolower($loginInput))
                      ->orWhere('nama', $loginInput);
            })
            ->first();

        if (!$user) {
            return back()->withInput()->withErrors([
                'username' => 'Akun administrator tidak ditemukan atau tidak memiliki hak akses.',
            ]);
        }

        if ($user->status !== 'aktif' && !empty($user->status)) {
            return back()->withInput()->withErrors([
                'username' => 'Akun administrator Anda saat ini tidak aktif.',
            ]);
        }

        // Verifikasi kata sandi (mendukung bcrypt / argon2id)
        if (!password_verify($request->password, $user->password)) {
            return back()->withInput()->withErrors([
                'password' => 'Kata sandi yang Anda masukkan salah.',
            ]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')->with('success', 'Selamat datang di Panel Administrator PMB STAINAA, ' . $user->nama . '!');
    }

    /**
     * Generate visual Captcha SVG.
     */
    public function captcha()
    {
        $chars = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        $code = '';
        for ($i = 0; $i < 5; $i++) {
            $code .= $chars[random_int(0, strlen($chars) - 1)];
        }

        session(['admin_captcha' => $code]);

        $lineY1 = random_int(12, 34);
        $lineY2 = random_int(12, 34);

        $svg = '<?xml version="1.0" encoding="UTF-8"?>' .
            '<svg xmlns="http://www.w3.org/2000/svg" width="120" height="46" viewBox="0 0 120 46">' .
            '<defs>' .
            '<pattern id="grid" width="8" height="8" patternUnits="userSpaceOnUse">' .
            '<path d="M 8 0 L 0 0 0 8" fill="none" stroke="#d5e0ea" stroke-width="1"/>' .
            '</pattern>' .
            '</defs>' .
            '<rect width="100%" height="100%" fill="#f4f7fa" rx="10" stroke="#cbd5e1" stroke-width="1.5"/>' .
            '<rect width="100%" height="100%" fill="url(#grid)" rx="10"/>' .
            '<line x1="6" y1="' . $lineY1 . '" x2="114" y2="' . $lineY2 . '" stroke="#94a3b8" stroke-width="1.5" stroke-dasharray="3,3" opacity="0.6"/>' .
            '<text x="50%" y="31" dominant-baseline="middle" text-anchor="middle" font-family="Consolas, Monaco, Courier, monospace" font-size="22" font-weight="900" font-style="italic" fill="#0f2b48" letter-spacing="4">' . $code . '</text>' .
            '</svg>';

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    /**
     * Keluar dari sesi administrator.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Anda telah berhasil keluar dari sesi Administrator.');
    }

    /**
     * Halaman Dashboard Utama Administrator.
     */
    public function dashboard()
    {
        $tahunSekarang = date('Y');

        // Metrik Ringkasan Utama PMB (Khusus Tahun Berjalan; Tahun Sebelumnya Arsip di DB)
        $totalPendaftar = PmbUser::where('role', 'user')->tahunAktif($tahunSekarang)->count();
        $formulirSelesai = PmbApprove::tahunAktif($tahunSekarang)->where('status_formulir', 'selesai')->count();
        $pembayaranSelesai = PmbApprove::tahunAktif($tahunSekarang)->where('status_pembayaran', 'selesai')->count();
        $lulusSeleksi = PmbApprove::tahunAktif($tahunSekarang)->where('status', 'setuju')->count();

        // 10 Pendaftar Terbaru Tahun Berjalan (Hanya yang sudah menyelesaikan formulir)
        $pendaftarTerbaru = PmbUser::where('role', 'user')
            ->tahunAktif($tahunSekarang)
            ->whereHas('approve', function ($query) {
                $query->where('status_formulir', 'selesai');
            })
            ->with(['formulir', 'approve', 'seleksiProdi.prodiPrimer'])
            ->orderBy('id_pmb', 'desc')
            ->take(10)
            ->get();

        // Statistik Peminatan Program Studi Tahun Berjalan
        $prodis = Prodi::where('status', 'aktif')->get();
        $prodiStats = [];
        foreach ($prodis as $prodi) {
            $count = PmbSeleksiProdi::where('prodi_primer', $prodi->id_prodi)
                ->whereHas('user', function ($uq) use ($tahunSekarang) {
                    $uq->where('role', 'user')->tahunAktif($tahunSekarang);
                })
                ->count();
            $percentage = $totalPendaftar > 0 ? round(($count / $totalPendaftar) * 100, 1) : 0;
            $prodiStats[] = [
                'nama' => $prodi->nama_prodi,
                'jenjang' => $prodi->jenjang ?? 'S1',
                'count' => $count,
                'percentage' => $percentage,
            ];
        }

        return view('admin.dashboard', compact(
            'totalPendaftar',
            'formulirSelesai',
            'pembayaranSelesai',
            'lulusSeleksi',
            'pendaftarTerbaru',
            'prodiStats'
        ));
    }

    /**
     * Halaman Data Pendaftar (Khusus tahun berjalan & default menampilkan yang sudah menyelesaikan formulir).
     */
    public function pendaftar(Request $request)
    {
        $tahunSekarang = date('Y');
        $tahunFilter = preg_replace('/\D/', '', (string) $request->get('tahun', $tahunSekarang));
        if (strlen($tahunFilter) !== 4) {
            $tahunFilter = $tahunSekarang;
        }

        $tahunFormulir = PmbFormulir::selectRaw('LEFT(tanggal_daftar, 4) as th')
            ->where('tanggal_daftar', '!=', '')
            ->distinct()
            ->pluck('th');
        $tahunTarif = PmbPembayaran::select('tahun')->distinct()->pluck('tahun');

        $tahunList = collect([$tahunSekarang])
            ->merge($tahunFormulir)
            ->merge($tahunTarif)
            ->filter(fn ($y) => preg_match('/^\d{4}$/', (string) $y))
            ->unique()
            ->sortDesc()
            ->values();

        $statusFormulirFilter = $request->get('status_formulir', 'selesai');

        $query = PmbUser::where('role', 'user')
            ->tahunAktif($tahunFilter)
            ->with(['formulir', 'approve', 'seleksiProdi.prodiPrimer', 'seleksiProdi.prodiSekunder']);

        // Default: hanya menampilkan yang sudah menyelesaikan formulir
        if ($statusFormulirFilter !== 'semua') {
            $query->whereHas('approve', function ($q) use ($statusFormulirFilter) {
                $q->where('status_formulir', $statusFormulirFilter);
            });
        }

        // Filter Pencarian (Nama, Email, Token/No. Pendaftaran, NIK, No. HP)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('token', 'like', "%{$search}%")
                  ->orWhereHas('formulir', function ($fq) use ($search) {
                      $fq->where('nik', 'like', "%{$search}%")
                         ->orWhere('no_hp', 'like', "%{$search}%");
                  });
            });
        }

        // Filter Program Studi Pilihan 1
        if ($request->filled('prodi')) {
            $prodiId = $request->prodi;
            $query->whereHas('seleksiProdi', function ($sq) use ($prodiId) {
                $sq->where('prodi_primer', $prodiId);
            });
        }

        // Filter Status Pembayaran
        if ($request->filled('bayar')) {
            $statusBayar = $request->bayar;
            $query->whereHas('approve', function ($aq) use ($statusBayar) {
                $aq->where('status_pembayaran', $statusBayar);
            });
        }

        // Filter Kelulusan / Seleksi
        if ($request->filled('status_kelulusan')) {
            $statusLulus = $request->status_kelulusan;
            $query->whereHas('approve', function ($aq) use ($statusLulus) {
                $aq->where('status', $statusLulus);
            });
        }

        $pendaftarList = $query->orderBy('id_pmb', 'desc')->paginate(15)->withQueryString();

        $prodis = Prodi::where('status', 'aktif')->get();

        $countFormulirSelesai = PmbApprove::tahunAktif($tahunFilter)->where('status_formulir', 'selesai')->count();
        $countBayarSelesai = PmbApprove::tahunAktif($tahunFilter)->where('status_formulir', 'selesai')->where('status_pembayaran', 'selesai')->count();
        $countLulus = PmbApprove::tahunAktif($tahunFilter)->where('status_formulir', 'selesai')->where('status', 'setuju')->count();
        $countTotalAkun = PmbUser::where('role', 'user')->tahunAktif($tahunFilter)->count();

        return view('admin.pendaftar', compact(
            'pendaftarList',
            'prodis',
            'countFormulirSelesai',
            'countBayarSelesai',
            'countLulus',
            'countTotalAkun',
            'statusFormulirFilter',
            'tahunList',
            'tahunFilter',
            'tahunSekarang'
        ));
    }

    /**
     * Detail Data Pendaftar (Bisa diakses via AJAX JSON atau halaman detail penuh).
     */
    public function detailPendaftar(Request $request, $token)
    {
        $pendaftar = PmbUser::where('role', 'user')
            ->where('token', $token)
            ->with([
                'formulir',
                'approve',
                'seleksiProdi.prodiPrimer',
                'seleksiProdi.prodiSekunder',
                'seleksi',
                'transaksiPembayaran'
            ])
            ->firstOrFail();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $pendaftar
            ]);
        }

        return view('admin.pendaftar-detail', compact('pendaftar'));
    }

    /**
     * Halaman Pengaturan Profil Administrator.
     */
    public function profil()
    {
        $admin = Auth::user();

        return view('admin.profil', compact('admin'));
    }

    /**
     * Perbarui Nama dan Email Profil Administrator.
     */
    public function updateProfil(Request $request)
    {
        /** @var \App\Models\PmbUser $admin */
        $admin = Auth::user();

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:tb_pmb_user,email,' . $admin->id_pmb . ',id_pmb',
        ], [
            'nama.required' => 'Nama lengkap administrator wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email sudah digunakan oleh akun lain.',
        ]);

        $admin->nama = trim($request->nama);
        $admin->email = strtolower(trim($request->email));
        $admin->save();

        return redirect()->route('admin.profil')
            ->with('success', 'Informasi profil administrator berhasil diperbarui!');
    }

    /**
     * Perbarui Kata Sandi (Password) Administrator.
     */
    public function updatePassword(Request $request)
    {
        /** @var \App\Models\PmbUser $admin */
        $admin = Auth::user();

        $request->validate([
            'password_lama' => 'required|string',
            'password_baru' => 'required|string|min:6|confirmed',
        ], [
            'password_lama.required' => 'Kata sandi saat ini wajib diisi.',
            'password_baru.required' => 'Kata sandi baru wajib diisi.',
            'password_baru.min' => 'Kata sandi baru minimal 6 karakter.',
            'password_baru.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (!password_verify($request->password_lama, $admin->password)) {
            return back()->withErrors([
                'password_lama' => 'Kata sandi saat ini yang Anda masukkan salah.',
            ]);
        }

        $admin->password = password_hash($request->password_baru, PASSWORD_BCRYPT);
        $admin->save();

        return redirect()->route('admin.profil')
            ->with('success', 'Kata sandi administrator berhasil diperbarui!');
    }
}
