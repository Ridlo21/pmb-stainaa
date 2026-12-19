<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\PmbApprove;
use App\Models\PmbInformasi;
use App\Models\PmbPembayaran;
use App\Models\PmbSeleksiProdi;
use App\Models\PmbTransaksiPembayaran;
use App\Models\PmbUser;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PmbAdminKelulusanController extends Controller
{
    /**
     * Halaman Kelulusan & Approve Calon Mahasiswa.
     * Menampilkan calon mahasiswa yang sudah menyelesaikan formulir, ujian seleksi,
     * dan minimal pembayaran pertama terverifikasi (baik bayar langsung maupun angsuran pertama).
     */
    public function index(Request $request)
    {
        $tahunSekarang = date('Y');

        $query = PmbUser::where('role', 'user')
            ->tahunAktif($tahunSekarang)
            ->whereHas('approve', function ($q) {
                $q->where('status_formulir', 'selesai')
                  ->where('status_seleksi', 'selesai');
            })
            ->where(function ($q) use ($tahunSekarang) {
                // Sudah punya minimal 1 pembayaran terverifikasi ('selesai') tahun ini ATAU sudah di-approve
                $q->whereHas('transaksiPembayaran', function ($tq) use ($tahunSekarang) {
                    $tq->where('status_transaksi', 'selesai')->tahunAktif($tahunSekarang);
                })->orWhereHas('approve', function ($aq) {
                    $aq->where('status', 'setuju');
                });
            })
            ->with([
                'formulir',
                'approve',
                'seleksi',
                'seleksiProdi.prodiPrimer',
                'seleksiProdi.prodiSekunder',
                'seleksiProdi.prodiAdmin',
                'transaksiPembayaran.pembayaran',
            ]);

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

        if ($request->filled('status_approve')) {
            $statusApprove = $request->status_approve;
            $query->whereHas('approve', function ($aq) use ($statusApprove) {
                $aq->where('status', $statusApprove);
            });
        }

        if ($request->filled('prodi')) {
            $prodiId = $request->prodi;
            $query->whereHas('seleksiProdi', function ($sq) use ($prodiId) {
                $sq->where('prodi_primer', $prodiId)
                   ->orWhere('prodi_sekunder', $prodiId)
                   ->orWhere('prodi_seleksi_admin', $prodiId);
            });
        }

        $kandidatList = $query->orderByDesc('id_pmb')
            ->paginate(15)
            ->withQueryString();

        // Hitung data pembayaran, status lunas, dan NIM existing/preview per kandidat
        $tarifDefault = PmbPembayaran::getAktif();
        $tahunMasukDefault = $tarifDefault ? (string) $tarifDefault->tahun : date('Y');

        // Preview NIM berikutnya untuk setiap prodi aktif (untuk ditampilkan di modal pilih prodi)
        $prodis = Prodi::where('status', 'aktif')->get();
        $nimPreviewByProdi = [];
        foreach ($prodis as $pr) {
            $nimPreviewByProdi[$pr->id_prodi] = Mahasiswa::generateNim($tahunMasukDefault, $pr);
        }

        $kandidatMeta = [];
        foreach ($kandidatList as $maba) {
            $txAll = $maba->transaksiPembayaran->where('status_transaksi', '!=', 'belum');
            $tarif = optional($txAll->first())->pembayaran ?? $tarifDefault;
            $totalTagihan = $tarif ? (int) $tarif->jumlah_pembayaran : 0;
            $tahunTarif = $tarif ? (string) $tarif->tahun : date('Y');

            $totalTerverifikasi = 0;
            $totalProses = 0;
            foreach ($txAll as $tx) {
                $nom = is_numeric($tx->nominal) ? (int) $tx->nominal : 0;
                if ($tx->status_transaksi === 'selesai') {
                    $totalTerverifikasi += $nom;
                } elseif ($tx->status_transaksi === 'proses') {
                    $totalProses += $nom;
                }
            }

            $sisaTagihan = max(0, $totalTagihan - $totalTerverifikasi);
            $isLunas = $totalTagihan > 0 && $totalTerverifikasi >= $totalTagihan;
            $mahasiswaRow = $maba->approve && $maba->approve->status === 'setuju'
                ? Mahasiswa::findByPmbUser($maba, $maba->formulir)
                : null;

            // Preview NIM spesifik tahun tarif pendaftar untuk prodi 1 & 2
            $previewProdi1 = null;
            $previewProdi2 = null;
            if ($maba->seleksiProdi && $maba->seleksiProdi->prodiPrimer) {
                $previewProdi1 = Mahasiswa::generateNim($tahunTarif, $maba->seleksiProdi->prodiPrimer);
            }
            if ($maba->seleksiProdi && $maba->seleksiProdi->prodiSekunder) {
                $previewProdi2 = Mahasiswa::generateNim($tahunTarif, $maba->seleksiProdi->prodiSekunder);
            }

            $kandidatMeta[$maba->token] = [
                'total_tagihan' => $totalTagihan,
                'total_terverifikasi' => $totalTerverifikasi,
                'total_proses' => $totalProses,
                'sisa_tagihan' => $sisaTagihan,
                'is_lunas' => $isLunas,
                'tahun_masuk' => $tahunTarif,
                'mahasiswa' => $mahasiswaRow,
                'preview_nim_1' => $previewProdi1,
                'preview_nim_2' => $previewProdi2,
            ];
        }

        // Metrik Ringkasan (Khusus Tahun Berjalan)
        $totalSiapApprove = PmbUser::where('role', 'user')
            ->tahunAktif($tahunSekarang)
            ->whereHas('approve', function ($q) {
                $q->where('status_formulir', 'selesai')
                  ->where('status_seleksi', 'selesai')
                  ->where('status', 'tidak');
            })
            ->whereHas('transaksiPembayaran', function ($tq) use ($tahunSekarang) {
                $tq->where('status_transaksi', 'selesai')->tahunAktif($tahunSekarang);
            })
            ->count();

        $totalSudahApprove = PmbApprove::tahunAktif($tahunSekarang)->where('status', 'setuju')->count();
        $totalLunasApproved = PmbApprove::tahunAktif($tahunSekarang)
            ->where('status', 'setuju')
            ->where('status_pembayaran', 'selesai')
            ->count();
        $totalAngsurApproved = PmbApprove::tahunAktif($tahunSekarang)
            ->where('status', 'setuju')
            ->where('status_pembayaran', 'belum')
            ->count();

        return view('admin.kelulusan.index', compact(
            'kandidatList',
            'kandidatMeta',
            'prodis',
            'nimPreviewByProdi',
            'totalSiapApprove',
            'totalSudahApprove',
            'totalLunasApproved',
            'totalAngsurApproved',
            'tahunSekarang'
        ));
    }

    /**
     * Proses Approve Calon Mahasiswa:
     * 1. Validasi syarat (formulir selesai, seleksi selesai, minimal pembayaran pertama terverifikasi).
     * 2. Validasi pilihan prodi admin (harus sesuai Pilihan 1 atau Pilihan 2 calon mahasiswa).
     * 3. Generate NIM 10 digit otomatis sesuai tahun masuk & kode prodi (01 PAI, 02 HES, 03 MPI).
     * 4. Pindahkan data lengkap calon mahasiswa ke tb_mahasiswa.
     * 5. Buat akun login SIAMDOS di tb_login (username = NIM, password = NIM argon2id, role = mahasiswa).
     * 6. Catat riwayat semester 1 di tb_history_mahasiswa.
     * 7. Update tb_pmb_approve (status = setuju) & tb_pmb_seleksi_prodi (prodi_seleksi_admin).
     * 8. Kirim pengumuman resmi penerimaan + link SIAMDOS + NIM login (+ sisa tagihan jika belum lunas) ke tb_pmb_informasi.
     */
    public function approve(Request $request, string $token)
    {
        $request->validate([
            'id_prodi' => 'required|integer|exists:tb_prodi,id_prodi',
        ], [
            'id_prodi.required' => 'Program studi penempatan wajib dipilih.',
            'id_prodi.exists' => 'Program studi yang dipilih tidak valid.',
        ]);

        $user = PmbUser::where('role', 'user')
            ->where('token', $token)
            ->with([
                'formulir',
                'approve',
                'seleksiProdi.prodiPrimer',
                'seleksiProdi.prodiSekunder',
                'transaksiPembayaran.pembayaran',
            ])
            ->firstOrFail();

        $approve = $user->approve;
        if (!$approve || $approve->status_formulir !== 'selesai' || $approve->status_seleksi !== 'selesai') {
            return redirect()->route('admin.kelulusan')
                ->with('error', 'Calon mahasiswa belum menyelesaikan Formulir atau Ujian Seleksi.');
        }

        if ($approve->status === 'setuju') {
            return redirect()->route('admin.kelulusan')
                ->with('info', "Calon mahasiswa {$user->nama} sudah pernah di-approve sebelumnya.");
        }

        // Cek minimal 1 pembayaran sudah terverifikasi (bayar langsung ataupun angsuran pertama)
        $verifiedTx = $user->transaksiPembayaran->where('status_transaksi', 'selesai');
        if ($verifiedTx->isEmpty()) {
            return redirect()->route('admin.kelulusan')
                ->with('error', 'Calon mahasiswa belum memiliki pembayaran yang terverifikasi. Verifikasi minimal pembayaran pertama terlebih dahulu.');
        }

        $seleksiProdi = $user->seleksiProdi;
        if (!$seleksiProdi) {
            return redirect()->route('admin.kelulusan')
                ->with('error', 'Data pilihan program studi calon mahasiswa tidak ditemukan.');
        }

        $chosenProdiId = (int) $request->id_prodi;
        $allowedProdiIds = array_filter([
            (int) $seleksiProdi->prodi_primer,
            (int) $seleksiProdi->prodi_sekunder,
        ]);

        if (!in_array($chosenProdiId, $allowedProdiIds, true)) {
            return redirect()->route('admin.kelulusan')
                ->with('error', 'Program studi yang dipilih admin harus sesuai dengan Pilihan 1 atau Pilihan 2 calon mahasiswa.');
        }

        $prodi = Prodi::findOrFail($chosenProdiId);
        $formulir = $user->formulir;
        if (!$formulir) {
            return redirect()->route('admin.kelulusan')
                ->with('error', 'Data formulir biodata calon mahasiswa tidak ditemukan.');
        }

        // Hitung status pelunasan pembayaran & tahun masuk
        $tarif = optional($verifiedTx->first())->pembayaran ?? PmbPembayaran::getAktif();
        $totalTagihan = $tarif ? (int) $tarif->jumlah_pembayaran : 0;
        $tahunMasuk = $tarif ? (string) $tarif->tahun : date('Y');

        $totalTerverifikasi = $verifiedTx->reduce(function ($carry, $tx) {
            return $carry + (is_numeric($tx->nominal) ? (int) $tx->nominal : 0);
        }, 0);

        $sisaTagihan = max(0, $totalTagihan - $totalTerverifikasi);
        $isLunas = $totalTagihan > 0 && $totalTerverifikasi >= $totalTagihan;

        // Tentukan code_tahun_ajaran & code_semester (Semester 1 Ganjil sesuai tahun masuk)
        $yy = substr(preg_replace('/\D/', '', $tahunMasuk) ?: date('Y'), -2);
        $tahunAjaranRow = DB::table('tb_tahun_ajaran')
            ->where('code_tahun_ajaran', 'like', $yy . '%gnj%')
            ->where('status', 'aktif')
            ->orderByDesc('id_tahun_ajaran')
            ->first();

        if (!$tahunAjaranRow) {
            $tahunAjaranRow = DB::table('tb_tahun_ajaran')
                ->where('status', 'aktif')
                ->orderByDesc('id_tahun_ajaran')
                ->first();
        }

        $nextYy = str_pad((string) (((int) $yy + 1) % 100), 2, '0', STR_PAD_LEFT);
        $codeTahunAjaran = $tahunAjaranRow ? $tahunAjaranRow->code_tahun_ajaran : ($yy . $nextYy . 'gnj');

        $semesterRow = DB::table('tb_semester')
            ->where('code_tahun_ajaran', $codeTahunAjaran)
            ->where('semester', '1')
            ->orderByDesc('id_semester')
            ->first();

        $codeSemester = $semesterRow ? $semesterRow->code_semester : ($codeTahunAjaran . '1');

        $nimGenerated = '';

        DB::transaction(function () use (
            $user,
            $formulir,
            $approve,
            $seleksiProdi,
            $prodi,
            $tahunMasuk,
            $codeTahunAjaran,
            $codeSemester,
            $isLunas,
            $sisaTagihan,
            &$nimGenerated
        ) {
            // Cek jika entah bagaimana mahasiswa sudah ada di tb_mahasiswa agar tidak duplikat
            $existingMhs = Mahasiswa::findByPmbUser($user, $formulir);

            if ($existingMhs && !empty($existingMhs->nim)) {
                $nimGenerated = $existingMhs->nim;
            } else {
                $nimGenerated = Mahasiswa::generateNim($tahunMasuk, $prodi, true);

                $emailClean = strtolower(trim((string) ($user->email ?: $formulir->email)));

                // 1. Pindahkan data lengkap ke tb_mahasiswa
                Mahasiswa::create([
                    'nim' => $nimGenerated,
                    'no_kk' => (string) ($formulir->no_kk ?? ''),
                    'nik' => (string) ($formulir->nik ?? ''),
                    'no_kps' => (string) ($formulir->no_kps ?? ''),
                    'nisn' => (string) ($formulir->nisn ?? ''),
                    'npwp' => (string) ($formulir->npwp ?? ''),
                    'nama' => mb_strtoupper(trim((string) ($formulir->nama ?: $user->nama)), 'UTF-8'),
                    'tanggal_lahir' => (string) ($formulir->tanggal_lahir ?? ''),
                    'tempat_lahir' => (string) ($formulir->tempat_lahir ?? ''),
                    'jenis_kelamin' => in_array($formulir->jenis_kelamin, ['l', 'p'], true) ? $formulir->jenis_kelamin : 'l',
                    'jalan' => (string) ($formulir->jalan ?? ''),
                    'dusun' => (string) ($formulir->dusun ?? ''),
                    'rt' => (int) ($formulir->rt ?? 0),
                    'rw' => (int) ($formulir->rw ?? 0),
                    'kode_pos' => (int) ($formulir->kode_pos ?? 0),
                    'desa' => (string) ($formulir->desa ?? ''),
                    'kecamatan' => (string) ($formulir->kecamatan ?? ''),
                    'kabupaten' => (string) ($formulir->kabupaten ?? ''),
                    'provinsi' => (string) ($formulir->provinsi ?? ''),
                    'negara' => (string) ($formulir->negara ?: '360'),
                    'alat_transportasi' => (string) ($formulir->alat_transportasi ?: '1'),
                    'jalur_pendaftaran' => (string) ($formulir->jalur_pendaftaran ?: '1'),
                    'jenis_pendaftaran' => (string) ($formulir->jenis_pendaftaran ?: '1'),
                    'jenis_tinggal' => (string) ($formulir->jenis_tinggal ?: '1'),
                    'penerima_kps' => in_array($formulir->penerima_kps, ['ya', 'tidak'], true) ? $formulir->penerima_kps : 'tidak',
                    'tanggal_masuk_kuliah' => date('Y-m-d H:i:s'),
                    'email' => $emailClean,
                    'no_hp' => (string) ($formulir->no_hp ?? ''),
                    'no_telepon' => (string) ($formulir->no_telepon ?? ''),
                    'nik_ayah' => (string) ($formulir->nik_ayah ?? ''),
                    'nama_ayah' => (string) ($formulir->nama_ayah ?? ''),
                    'tanggal_lahir_ayah' => (string) ($formulir->tanggal_lahir_ayah ?? ''),
                    'pekerjaan_ayah' => (string) ($formulir->pekerjaan_ayah ?? ''),
                    'penghasilan_ayah' => (string) ($formulir->penghasilan_ayah ?? ''),
                    'pendidikan_ayah' => (string) ($formulir->pendidikan_ayah ?? ''),
                    'nik_ibu' => (string) ($formulir->nik_ibu ?? ''),
                    'nama_ibu' => (string) ($formulir->nama_ibu ?? ''),
                    'tanggal_lahir_ibu' => (string) ($formulir->tanggal_lahir_ibu ?? ''),
                    'pekerjaan_ibu' => (string) ($formulir->pekerjaan_ibu ?? ''),
                    'penghasilan_ibu' => (string) ($formulir->penghasilan_ibu ?? ''),
                    'pendidikan_ibu' => (string) ($formulir->pendidikan_ibu ?? ''),
                    'nik_wali' => (string) ($formulir->nik_wali ?? ''),
                    'nama_wali' => (string) ($formulir->nama_wali ?? ''),
                    'tanggal_lahir_wali' => (string) ($formulir->tanggal_lahir_wali ?? ''),
                    'pekerjaan_wali' => (string) ($formulir->pekerjaan_wali ?? ''),
                    'penghasilan_wali' => (string) ($formulir->penghasilan_wali ?? ''),
                    'pendidikan_wali' => (string) ($formulir->pendidikan_wali ?? ''),
                    'code_tahun_ajaran' => $codeTahunAjaran,
                    'code_semester' => $codeSemester,
                    'code_jenjang_pendidikan' => (string) ($prodi->code_jenjang_pendidikan ?: 'S1'),
                    'code_fakultas' => (string) ($prodi->code_fakultas ?? ''),
                    'code_prodi' => (string) ($prodi->code_prodi ?? ''),
                    'foto_diri' => (string) ($formulir->foto_diri ?? ''),
                    'foto_kk' => (string) ($formulir->foto_kk ?? ''),
                    'foto_ktp' => (string) ($formulir->foto_ktp ?? ''),
                    'foto_ijazah' => (string) ($formulir->foto_ijazah ?? ''),
                    'foto_kip' => '',
                    'foto_ktm' => '',
                    'qrcode' => '',
                    'status' => 'aktif',
                ]);

                // 2. Buat akun login SIAMDOS di tb_login (username & password = NIM)
                $existsLogin = DB::table('tb_login')->where('username', $nimGenerated)->exists();
                if (!$existsLogin) {
                    DB::table('tb_login')->insert([
                        'username' => $nimGenerated,
                        'email' => $emailClean,
                        'password' => password_hash($nimGenerated, PASSWORD_ARGON2ID),
                        'role' => 'mahasiswa',
                        'verify_code' => '',
                        'status' => 'aktif',
                    ]);
                }

                // 3. Catat riwayat mahasiswa semester 1 di tb_history_mahasiswa
                $existsHistory = DB::table('tb_history_mahasiswa')
                    ->where('nim', $nimGenerated)
                    ->where('code_semester', $codeSemester)
                    ->exists();
                if (!$existsHistory) {
                    DB::table('tb_history_mahasiswa')->insert([
                        'code_history' => (string) mt_rand(100000000000, 999999999999) . $codeSemester,
                        'nim' => $nimGenerated,
                        'code_tahun_ajaran' => $codeTahunAjaran,
                        'code_semester' => $codeSemester,
                        'code_jenjang_pendidikan' => (string) ($prodi->code_jenjang_pendidikan ?: 'S1'),
                        'code_fakultas' => (string) ($prodi->code_fakultas ?? ''),
                        'code_prodi' => (string) ($prodi->code_prodi ?? ''),
                        'status' => 'aktif',
                        'pembayaran' => $isLunas ? 'lunas' : 'tidak',
                    ]);
                }
            }

            // 4. Simpan prodi penetapan admin di tb_pmb_seleksi_prodi
            $seleksiProdi->prodi_seleksi_admin = (string) $prodi->id_prodi;
            $seleksiProdi->save();

            // 5. Update status approve pada tb_pmb_approve
            $approve->status = 'setuju';
            $approve->status_pembayaran = $isLunas ? 'selesai' : 'belum';
            $approve->tanggal_approve = date('Y-m-d H:i:s');
            $approve->save();

            // 6. Kirim pengumuman resmi kelulusan ke tb_pmb_informasi
            $pesan = "Selamat! Anda telah DITERIMA sebagai Mahasiswa Baru di Sekolah Tinggi Agama Islam Nurul Abror Al-Robbaniyin (STAINAA) pada Program Studi {$prodi->nama_prodi}.\n"
                . "Silakan masuk ke aplikasi SIAMDOS melalui tautan https://siamdos.stainaa.ac.id menggunakan akun berikut:\n"
                . "Username: {$nimGenerated}\n"
                . "Password: {$nimGenerated}";

            if (!$isLunas && $sisaTagihan > 0) {
                $pesan .= "\nCatatan Tagihan: Anda masih memiliki sisa tagihan angsuran sebesar Rp "
                    . number_format($sisaTagihan, 0, ',', '.')
                    . ". Menu Pembayaran tetap terbuka agar Anda dapat menyelesaikan pelunasan.";
            }

            PmbInformasi::create([
                'judul' => 'Selamat! Anda Diterima di STAINAA',
                'isi' => $pesan,
                'token' => $user->token,
                'tanggal' => date('n/j/Y'),
            ]);
        });

        return redirect()->route('admin.kelulusan')
            ->with('success', "Calon mahasiswa {$user->nama} berhasil di-approve pada Prodi {$prodi->nama_prodi} dan dipindahkan ke Data Mahasiswa dengan NIM {$nimGenerated}!");
    }
}
