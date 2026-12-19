<?php

namespace App\Http\Controllers;

use App\Models\PmbApprove;
use App\Models\PmbFormulir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class PmbFormulirController extends Controller
{
    protected function isApprovedLocked(string $token): bool
    {
        return PmbApprove::where('token', $token)->where('status', 'setuju')->exists();
    }

    public function index()
    {
        $user = Auth::user();
        if ($this->isApprovedLocked($user->token)) {
            return redirect()->route('pmb.dashboard')
                ->with('info', 'Akun Anda telah diterima sebagai Mahasiswa Baru STAINAA sehingga fitur Formulir & Berkas telah dikunci.');
        }

        $formulir = PmbFormulir::where('token', $user->token)->first() ?? new PmbFormulir();

        // Master data
        $jalurPendaftaran = DB::table('tb_jalur_pendaftaran')->get();
        $jenisPendaftaran = DB::table('tb_jenis_pendaftaran')->get();
        $pekerjaan = DB::table('tb_pekerjaan')->get();
        $penghasilan = DB::table('tb_penghasilan')->get();
        $pendidikan = DB::table('tb_pendidikan')->get();
        $alatTransportasi = DB::table('tb_alat_transportasi')->get();
        $jenisTinggal = DB::table('tb_jenis_tinggal')->get();
        $provinsi = DB::table('tb_provinsi')->orderBy('nama_provinsi')->get();

        // Wilayah cascaded data if already selected
        $kabupaten = [];
        $kecamatan = [];
        $desa = [];

        if (!empty($formulir->provinsi)) {
            $kabupaten = DB::table('tb_kabupaten')->where('code_provinsi', $formulir->provinsi)->orderBy('nama_kabupaten')->get();
        }
        if (!empty($formulir->kabupaten)) {
            $kecamatan = DB::table('tb_kecamatan')->where('code_kabupaten', $formulir->kabupaten)->orderBy('nama_kecamatan')->get();
        }
        if (!empty($formulir->kecamatan)) {
            $desa = DB::table('tb_desa')->where('code_kecamatan', $formulir->kecamatan)->orderBy('nama_desa')->get();
        }

        return view('pmb.formulir', compact(
            'user',
            'formulir',
            'jalurPendaftaran',
            'jenisPendaftaran',
            'pekerjaan',
            'penghasilan',
            'pendidikan',
            'alatTransportasi',
            'jenisTinggal',
            'provinsi',
            'kabupaten',
            'kecamatan',
            'desa'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $token = $user->token;
        if ($this->isApprovedLocked($token)) {
            return redirect()->route('pmb.dashboard')
                ->with('info', 'Akun Anda telah diterima sebagai Mahasiswa Baru STAINAA sehingga fitur Formulir & Berkas telah dikunci.');
        }

        $request->validate([
            // Data Diri
            'nama' => 'required|string|max:255',
            'nik' => 'required|string|max:30',
            'no_kk' => 'required|string|max:30',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:l,p',
            'jalur_pendaftaran' => 'nullable|string',
            'jenis_pendaftaran' => 'nullable|string',
            'no_hp' => 'required|string|max:20',
            'no_telepon' => 'required|string|max:20',
            'npwp' => 'nullable|string|max:25',
            'penerima_kps' => 'required|in:ya,tidak',
            'no_kps' => 'nullable|required_if:penerima_kps,ya|string|max:50',
            
            // Uploads (optional if already uploaded)
            'foto_diri' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
            'foto_ktp' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'foto_kk' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'foto_ijazah' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:3072',
            'foto_suket_santri' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nik.required' => 'NIK wajib diisi sesuai KTP/KK.',
            'no_kk.required' => 'Nomor Kartu Keluarga wajib diisi.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'no_hp.required' => 'Nomor HP/WhatsApp aktif wajib diisi.',
            'no_telepon.required' => 'Nomor telepon wajib diisi.',
            'penerima_kps.required' => 'Status penerima KPS / KIP wajib dipilih.',
            'no_kps.required_if' => 'Nomor KPS / KIP wajib diisi jika status penerima KPS/KIP adalah Ya.',
            'foto_diri.mimes' => 'Pas foto harus berformat JPG, JPEG, atau PNG.',
            'foto_diri.max' => 'Ukuran pas foto maksimal 2MB.',
        ]);

        $formulir = PmbFormulir::firstOrNew(['token' => $token]);

        // Upload directory
        $uploadPath = public_path('uploads/pmb/berkas');
        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0777, true, true);
        }

        $files = ['foto_diri', 'foto_ktp', 'foto_kk', 'foto_ijazah', 'foto_suket_santri'];
        $uploadedData = [];

        foreach ($files as $fileKey) {
            if ($request->hasFile($fileKey)) {
                $file = $request->file($fileKey);
                $ext = $file->getClientOriginalExtension();
                $filename = $fileKey . '_' . $token . '_' . md5(time() . rand(100, 999)) . '.' . $ext;
                $file->move($uploadPath, $filename);
                $uploadedData[$fileKey] = $filename;
            }
        }

        // Fill data
        $formulir->token = $token;
        $formulir->nama = strtoupper($request->nama);
        $formulir->nik = $request->nik;
        $formulir->no_kk = $request->no_kk;
        $formulir->penerima_kps = $request->penerima_kps ?? 'tidak';
        $formulir->no_kps = ($formulir->penerima_kps === 'ya') ? ($request->no_kps ?? '') : '';
        $formulir->nisn = $request->nisn ?? '';
        $formulir->npwp = $request->npwp ?? '';
        $formulir->tempat_lahir = strtoupper($request->tempat_lahir);
        $formulir->tanggal_lahir = $request->tanggal_lahir;
        $formulir->jenis_kelamin = $request->jenis_kelamin;
        $formulir->jalur_pendaftaran = $request->jalur_pendaftaran ?? '';
        $formulir->jenis_pendaftaran = $request->jenis_pendaftaran ?? '';
        $formulir->email = $user->email;
        $formulir->no_hp = $request->no_hp;
        $formulir->no_telepon = $request->no_telepon ?? $request->no_hp;
        $formulir->penerima_kps = $request->penerima_kps ?? 'tidak';

        // Alamat
        $formulir->jalan = strtoupper($request->jalan) ?? '';
        $formulir->dusun = strtoupper($request->dusun) ?? '';
        $formulir->rt = (int) ($request->rt ?? 0);
        $formulir->rw = (int) ($request->rw ?? 0);
        $formulir->kode_pos = (int) ($request->kode_pos ?? 0);
        $formulir->provinsi = $request->provinsi ?? '';
        $formulir->kabupaten = $request->kabupaten ?? '';
        $formulir->kecamatan = $request->kecamatan ?? '';
        $formulir->desa = $request->desa ?? '';
        $formulir->negara = strtoupper($request->negara ?? 'INDONESIA');
        $formulir->alat_transportasi = $request->alat_transportasi ?? '';
        $formulir->jenis_tinggal = $request->jenis_tinggal ?? '';

        // Orang tua - Ayah
        $formulir->nik_ayah = $request->nik_ayah ?? '';
        $formulir->nama_ayah = strtoupper($request->nama_ayah) ?? '';
        $formulir->tanggal_lahir_ayah = $request->tanggal_lahir_ayah ?? '';
        $formulir->pekerjaan_ayah = $request->pekerjaan_ayah ?? '';
        $formulir->penghasilan_ayah = $request->penghasilan_ayah ?? '';
        $formulir->pendidikan_ayah = $request->pendidikan_ayah ?? '';

        // Orang tua - Ibu
        $formulir->nik_ibu = $request->nik_ibu ?? '';
        $formulir->nama_ibu = strtoupper($request->nama_ibu) ?? '';
        $formulir->tanggal_lahir_ibu = $request->tanggal_lahir_ibu ?? '';
        $formulir->pekerjaan_ibu = $request->pekerjaan_ibu ?? '';
        $formulir->penghasilan_ibu = $request->penghasilan_ibu ?? '';
        $formulir->pendidikan_ibu = $request->pendidikan_ibu ?? '';

        // Wali
        $formulir->nik_wali = $request->nik_wali ?? '';
        $formulir->nama_wali = strtoupper($request->nama_wali) ?? '';
        $formulir->tanggal_lahir_wali = $request->tanggal_lahir_wali ?? '';
        $formulir->pekerjaan_wali = $request->pekerjaan_wali ?? '';
        $formulir->penghasilan_wali = $request->penghasilan_wali ?? '';
        $formulir->pendidikan_wali = $request->pendidikan_wali ?? '';

        if (empty($formulir->tanggal_daftar)) {
            $formulir->tanggal_daftar = date('Y-m-d H:i:s');
        }

        // Apply uploaded files
        foreach ($uploadedData as $key => $filename) {
            $formulir->$key = $filename;
        }

        // Default empty string for any not yet uploaded fields if new
        foreach ($files as $f) {
            if (!isset($formulir->$f)) {
                $formulir->$f = '';
            }
        }

        $formulir->save();

        // Update name in user account if changed
        $user->nama = $request->nama;
        $user->save();

        // Update status_formulir to 'selesai' in tb_pmb_approve
        PmbApprove::updateOrCreate(
            ['token' => $token],
            ['status_formulir' => 'selesai']
        );

        return redirect()->route('pmb.dashboard')->with('success', 'Formulir pendaftaran dan berkas berhasil disimpan!');
    }

    /**
     * Simpan data formulir secara bertahap per-step ke database (AJAX)
     */
    public function saveStep(Request $request)
    {
        $user = Auth::user();
        $token = $user->token;
        if ($this->isApprovedLocked($token)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akun Anda telah diterima sebagai Mahasiswa Baru STAINAA sehingga fitur Formulir & Berkas telah dikunci.',
            ], 403);
        }
        $step = $request->input('step', 'tab-diri');

        $formulir = PmbFormulir::firstOrNew(['token' => $token]);

        if (empty($formulir->token)) {
            $formulir->token = $token;
        }
        if (empty($formulir->tanggal_daftar)) {
            $formulir->tanggal_daftar = date('Y-m-d H:i:s');
        }

        // 1. Step 1: Data Diri
        if ($step === 'tab-diri' || $step === '1') {
            $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
                'nama' => 'required|string|max:255',
                'nik' => 'required|string|min:16|max:30',
                'no_kk' => 'required|string|min:16|max:30',
                'nisn' => 'required|string|max:20',
                'tempat_lahir' => 'required|string|max:100',
                'tanggal_lahir' => 'required|date',
                'jenis_kelamin' => 'required|in:l,p',
                'no_hp' => 'required|string|min:10|max:20',
                'no_telepon' => 'required|string|min:8|max:20',
                'npwp' => 'nullable|string|max:25',
                'penerima_kps' => 'required|in:ya,tidak',
                'no_kps' => 'nullable|required_if:penerima_kps,ya|string|max:50',
            ], [
                'nama.required' => 'Nama lengkap wajib diisi.',
                'nik.required' => 'NIK wajib diisi sesuai KTP/KK.',
                'nik.min' => 'NIK harus 16 digit angka.',
                'no_kk.required' => 'Nomor Kartu Keluarga wajib diisi.',
                'no_kk.min' => 'Nomor Kartu Keluarga harus 16 digit angka.',
                'nisn.required' => 'NISN wajib diisi.',
                'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
                'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
                'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
                'no_hp.required' => 'Nomor HP / WhatsApp aktif wajib diisi.',
                'no_hp.min' => 'Nomor HP / WhatsApp minimal 10 digit.',
                'no_telepon.required' => 'Nomor telepon wajib diisi.',
                'no_telepon.min' => 'Nomor telepon minimal 8 digit.',
                'penerima_kps.required' => 'Status penerima KPS / KIP wajib dipilih.',
                'no_kps.required_if' => 'Nomor KPS / KIP wajib diisi jika status penerima KPS/KIP adalah Ya.',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors()
                ], 422);
            }

            $formulir->nama = strtoupper($request->nama);
            $formulir->nik = $request->nik;
            $formulir->no_kk = $request->no_kk;
            $formulir->nisn = $request->nisn ?? '';
            $formulir->npwp = $request->npwp ?? '';
            $formulir->tempat_lahir = strtoupper($request->tempat_lahir);
            $formulir->tanggal_lahir = $request->tanggal_lahir;
            $formulir->jenis_kelamin = $request->jenis_kelamin;
            $formulir->no_hp = $request->no_hp;
            $formulir->no_telepon = $request->no_telepon ?? $request->no_hp;
            $formulir->email = $user->email;
            $formulir->jalur_pendaftaran = $request->jalur_pendaftaran ?? '';
            $formulir->jenis_pendaftaran = $request->jenis_pendaftaran ?? '';
            $formulir->penerima_kps = $request->penerima_kps ?? 'tidak';
            $formulir->no_kps = ($formulir->penerima_kps === 'ya') ? ($request->no_kps ?? '') : '';

            $formulir->save();

            // Update nama user jika ada perubahan
            if ($user->nama !== $request->nama) {
                $user->nama = $request->nama;
                $user->save();
            }

            return response()->json([
                'success' => true,
                'message' => 'Data Diri berhasil disimpan ke database!',
                'step' => 'tab-diri'
            ]);
        }

        // 2. Step 2: Alamat Domisili
        if ($step === 'tab-alamat' || $step === '2') {
            $formulir->jalan = strtoupper($request->jalan ?? '');
            $formulir->dusun = strtoupper($request->dusun ?? '');
            $formulir->rt = (int) ($request->rt ?? 0);
            $formulir->rw = (int) ($request->rw ?? 0);
            $formulir->kode_pos = (int) ($request->kode_pos ?? 0);
            $formulir->provinsi = $request->provinsi ?? '';
            $formulir->kabupaten = $request->kabupaten ?? '';
            $formulir->kecamatan = $request->kecamatan ?? '';
            $formulir->desa = $request->desa ?? '';
            $formulir->negara = strtoupper($request->negara ?? 'INDONESIA');
            $formulir->alat_transportasi = $request->alat_transportasi ?? '';
            $formulir->jenis_tinggal = $request->jenis_tinggal ?? '';

            $formulir->save();

            return response()->json([
                'success' => true,
                'message' => 'Data Alamat Domisili berhasil disimpan ke database!',
                'step' => 'tab-alamat'
            ]);
        }

        // 3. Step 3: Orang Tua / Wali
        if ($step === 'tab-ortu' || $step === '3') {
            $formulir->nama_ayah = strtoupper($request->nama_ayah ?? '');
            $formulir->nik_ayah = $request->nik_ayah ?? '';
            $formulir->tanggal_lahir_ayah = $request->tanggal_lahir_ayah ?? '';
            $formulir->pendidikan_ayah = $request->pendidikan_ayah ?? '';
            $formulir->pekerjaan_ayah = $request->pekerjaan_ayah ?? '';
            $formulir->penghasilan_ayah = $request->penghasilan_ayah ?? '';

            $formulir->nama_ibu = strtoupper($request->nama_ibu ?? '');
            $formulir->nik_ibu = $request->nik_ibu ?? '';
            $formulir->tanggal_lahir_ibu = $request->tanggal_lahir_ibu ?? '';
            $formulir->pendidikan_ibu = $request->pendidikan_ibu ?? '';
            $formulir->pekerjaan_ibu = $request->pekerjaan_ibu ?? '';
            $formulir->penghasilan_ibu = $request->penghasilan_ibu ?? '';

            $formulir->nama_wali = strtoupper($request->nama_wali ?? '');
            $formulir->nik_wali = $request->nik_wali ?? '';
            $formulir->tanggal_lahir_wali = $request->tanggal_lahir_wali ?? '';
            $formulir->pendidikan_wali = $request->pendidikan_wali ?? '';
            $formulir->pekerjaan_wali = $request->pekerjaan_wali ?? '';
            $formulir->penghasilan_wali = $request->penghasilan_wali ?? '';

            $formulir->save();

            return response()->json([
                'success' => true,
                'message' => 'Data Orang Tua/Wali berhasil disimpan ke database!',
                'step' => 'tab-ortu'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Langkah formulir tidak dikenali.'
        ], 400);
    }

    // AJAX API Wilayah
    public function getKabupaten($code_provinsi)
    {
        $kabupaten = DB::table('tb_kabupaten')
            ->where('code_provinsi', $code_provinsi)
            ->orderBy('nama_kabupaten')
            ->get(['code_kabupaten', 'nama_kabupaten']);
        return response()->json($kabupaten);
    }

    public function getKecamatan($code_kabupaten)
    {
        $kecamatan = DB::table('tb_kecamatan')
            ->where('code_kabupaten', $code_kabupaten)
            ->orderBy('nama_kecamatan')
            ->get(['code_kecamatan', 'nama_kecamatan']);
        return response()->json($kecamatan);
    }

    public function getDesa($code_kecamatan)
    {
        $desa = DB::table('tb_desa')
            ->where('code_kecamatan', $code_kecamatan)
            ->orderBy('nama_desa')
            ->get(['code_desa', 'nama_desa']);
        return response()->json($desa);
    }
}
