<?php

namespace App\Http\Controllers;

use App\Models\PmbLanding;
use App\Models\PmbLandingAlur;
use App\Models\PmbLandingFooterProdi;
use App\Models\PmbLandingJadwal;
use App\Models\PmbLandingKontak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class PmbAdminPengaturanController extends Controller
{
    /**
     * Halaman Utama Pengaturan Landing Page PMB (5 Tab).
     */
    public function index(Request $request)
    {
        $activeTab = $request->query('tab', 'umum');
        if (!in_array($activeTab, ['umum', 'jadwal', 'alur', 'visimisi', 'footer'], true)) {
            $activeTab = 'umum';
        }

        $landing = PmbLanding::getSettings();
        $jadwalList = PmbLandingJadwal::orderBy('urutan')->orderBy('id')->get();
        $alurList = PmbLandingAlur::orderBy('urutan')->orderBy('id')->get();
        $kontakList = PmbLandingKontak::orderBy('urutan')->orderBy('id')->get();
        $footerProdiList = PmbLandingFooterProdi::orderBy('nama_fakultas')->orderBy('urutan')->orderBy('id')->get();

        return view('admin.pengaturan.index', compact(
            'activeTab',
            'landing',
            'jadwalList',
            'alurList',
            'kontakList',
            'footerProdiList'
        ));
    }

    /**
     * Tab 1: Simpan Pengaturan Umum & Upload Brosur PDF.
     */
    public function updateUmum(Request $request)
    {
        $request->validate([
            'tahun_akademik' => 'required|string|max:30',
            'tentang_judul' => 'required|string|max:150',
            'tentang_deskripsi' => 'required|string|max:2000',
            'brosur_file' => 'nullable|file|mimes:pdf|max:10240',
        ], [
            'tahun_akademik.required' => 'Tahun akademik wajib diisi.',
            'tentang_judul.required' => 'Judul bagian Tentang wajib diisi.',
            'tentang_deskripsi.required' => 'Deskripsi singkat STAINAA wajib diisi.',
            'brosur_file.mimes' => 'File brosur harus berformat PDF.',
            'brosur_file.max' => 'Ukuran file brosur maksimal 10MB.',
        ]);

        $landing = PmbLanding::getSettings();

        if ($request->hasFile('brosur_file')) {
            $uploadDir = public_path('uploads/pmb/brosur');
            if (!File::exists($uploadDir)) {
                File::makeDirectory($uploadDir, 0777, true, true);
            }

            // Hapus brosur lama jika berasal dari folder uploads/pmb/brosur
            if ($landing->brosur_file && str_starts_with($landing->brosur_file, 'uploads/pmb/brosur/')) {
                $oldFull = public_path($landing->brosur_file);
                if (File::exists($oldFull)) {
                    @File::delete($oldFull);
                }
            }

            $file = $request->file('brosur_file');
            $safeName = 'BROSUR_PMB_STAINAA_' . date('Ymd_His') . '.pdf';
            $file->move($uploadDir, $safeName);
            $landing->brosur_file = 'uploads/pmb/brosur/' . $safeName;
        }

        $landing->tahun_akademik = trim($request->tahun_akademik);
        $landing->tentang_judul = trim($request->tentang_judul);
        $landing->tentang_deskripsi = trim($request->tentang_deskripsi);
        $landing->updated_at = now();
        $landing->save();

        return redirect()->route('admin.pengaturan', ['tab' => 'umum'])
            ->with('success', 'Pengaturan Brosur & Informasi Umum berhasil diperbarui!');
    }

    /**
     * Tab 4: Simpan Video YouTube, Visi & Misi.
     */
    public function updateVisiMisi(Request $request)
    {
        $request->validate([
            'video_url' => 'required|url|max:500',
            'visi' => 'required|string',
            'misi' => 'required|string',
        ], [
            'video_url.required' => 'Tautan video YouTube wajib diisi.',
            'video_url.url' => 'Format tautan video harus berupa URL yang valid (diawali https://).',
            'visi.required' => 'Isi Visi STAINAA wajib diisi.',
            'misi.required' => 'Isi Misi STAINAA wajib diisi.',
        ]);

        $landing = PmbLanding::getSettings();
        $landing->video_url = trim($request->video_url);
        $landing->visi = trim($request->visi);
        $landing->misi = trim($request->misi);
        $landing->updated_at = now();
        $landing->save();

        return redirect()->route('admin.pengaturan', ['tab' => 'visimisi'])
            ->with('success', 'Tautan Video, Visi & Misi berhasil diperbarui!');
    }

    /**
     * Tab 5a: Simpan Info Footer Umum (Email, Alamat, Maps Embed & Link Petunjuk Arah).
     */
    public function updateFooter(Request $request)
    {
        $request->validate([
            'email_kontak' => 'required|email|max:150',
            'alamat_footer' => 'required|string|max:500',
            'maps_embed_url' => 'required|string|max:2000',
            'maps_arah_url' => 'required|url|max:1000',
        ], [
            'email_kontak.required' => 'Email resmi kontak wajib diisi.',
            'email_kontak.email' => 'Format email tidak valid.',
            'alamat_footer.required' => 'Nama/alamat institusi footer wajib diisi.',
            'maps_embed_url.required' => 'Embed URL Google Maps wajib diisi.',
            'maps_arah_url.required' => 'Tautan tombol Petunjuk Arah wajib diisi.',
            'maps_arah_url.url' => 'Tautan Petunjuk Arah harus berupa URL valid.',
        ]);

        // Ekstrak otomatis src jika admin menempelkan tag <iframe ... src="...">
        $rawEmbed = trim($request->maps_embed_url);
        if (preg_match('/src=["\']([^"\']+)["\']/i', $rawEmbed, $m)) {
            $rawEmbed = trim($m[1]);
        }

        if (!filter_var($rawEmbed, FILTER_VALIDATE_URL)) {
            return redirect()->route('admin.pengaturan', ['tab' => 'footer'])
                ->withInput()
                ->withErrors(['maps_embed_url' => 'Embed URL Google Maps tidak valid. Tempelkan URL embed atau kode iframe dari Google Maps.']);
        }

        $landing = PmbLanding::getSettings();
        $landing->email_kontak = strtolower(trim($request->email_kontak));
        $landing->alamat_footer = trim($request->alamat_footer);
        $landing->maps_embed_url = $rawEmbed;
        $landing->maps_arah_url = trim($request->maps_arah_url);
        $landing->updated_at = now();
        $landing->save();

        return redirect()->route('admin.pengaturan', ['tab' => 'footer'])
            ->with('success', 'Informasi Email, Alamat & Lokasi Maps Footer berhasil diperbarui!');
    }

    // =========================================================================
    // Tab 2: CRUD Waktu Pendaftaran (tb_pmb_landing_jadwal)
    // =========================================================================
    public function storeJadwal(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:100',
            'subjudul' => 'nullable|string|max:150',
            'tanggal_teks' => 'required|string|max:100',
            'ikon' => 'nullable|string|max:60',
            'urutan' => 'required|integer|min:1|max:99',
            'status' => 'required|in:aktif,tidak',
        ]);

        PmbLandingJadwal::create([
            'judul' => trim($data['judul']),
            'subjudul' => trim((string) ($data['subjudul'] ?? '')),
            'tanggal_teks' => trim($data['tanggal_teks']),
            'ikon' => trim((string) ($data['ikon'] ?: 'bi-calendar-event')),
            'urutan' => (int) $data['urutan'],
            'status' => $data['status'],
        ]);

        return redirect()->route('admin.pengaturan', ['tab' => 'jadwal'])
            ->with('success', 'Jadwal waktu pendaftaran berhasil ditambahkan!');
    }

    public function updateJadwal(Request $request, $id)
    {
        $jadwal = PmbLandingJadwal::findOrFail($id);
        $data = $request->validate([
            'judul' => 'required|string|max:100',
            'subjudul' => 'nullable|string|max:150',
            'tanggal_teks' => 'required|string|max:100',
            'ikon' => 'nullable|string|max:60',
            'urutan' => 'required|integer|min:1|max:99',
            'status' => 'required|in:aktif,tidak',
        ]);

        $jadwal->update([
            'judul' => trim($data['judul']),
            'subjudul' => trim((string) ($data['subjudul'] ?? '')),
            'tanggal_teks' => trim($data['tanggal_teks']),
            'ikon' => trim((string) ($data['ikon'] ?: 'bi-calendar-event')),
            'urutan' => (int) $data['urutan'],
            'status' => $data['status'],
        ]);

        return redirect()->route('admin.pengaturan', ['tab' => 'jadwal'])
            ->with('success', 'Jadwal waktu pendaftaran berhasil diperbarui!');
    }

    public function destroyJadwal($id)
    {
        PmbLandingJadwal::findOrFail($id)->delete();

        return redirect()->route('admin.pengaturan', ['tab' => 'jadwal'])
            ->with('success', 'Jadwal waktu pendaftaran berhasil dihapus!');
    }

    // =========================================================================
    // Tab 3: CRUD Alur Pendaftaran (tb_pmb_landing_alur)
    // =========================================================================
    public function storeAlur(Request $request)
    {
        $data = $request->validate([
            'urutan' => 'required|integer|min:1|max:99',
            'judul' => 'required|string|max:120',
            'deskripsi' => 'required|string|max:1000',
            'ikon' => 'nullable|string|max:60',
            'status' => 'required|in:aktif,tidak',
        ]);

        PmbLandingAlur::create([
            'urutan' => (int) $data['urutan'],
            'judul' => trim($data['judul']),
            'deskripsi' => trim($data['deskripsi']),
            'ikon' => trim((string) ($data['ikon'] ?: 'bi-check-circle-fill')),
            'status' => $data['status'],
        ]);

        return redirect()->route('admin.pengaturan', ['tab' => 'alur'])
            ->with('success', 'Langkah alur pendaftaran berhasil ditambahkan!');
    }

    public function updateAlur(Request $request, $id)
    {
        $alur = PmbLandingAlur::findOrFail($id);
        $data = $request->validate([
            'urutan' => 'required|integer|min:1|max:99',
            'judul' => 'required|string|max:120',
            'deskripsi' => 'required|string|max:1000',
            'ikon' => 'nullable|string|max:60',
            'status' => 'required|in:aktif,tidak',
        ]);

        $alur->update([
            'urutan' => (int) $data['urutan'],
            'judul' => trim($data['judul']),
            'deskripsi' => trim($data['deskripsi']),
            'ikon' => trim((string) ($data['ikon'] ?: 'bi-check-circle-fill')),
            'status' => $data['status'],
        ]);

        return redirect()->route('admin.pengaturan', ['tab' => 'alur'])
            ->with('success', 'Langkah alur pendaftaran berhasil diperbarui!');
    }

    public function destroyAlur($id)
    {
        PmbLandingAlur::findOrFail($id)->delete();

        return redirect()->route('admin.pengaturan', ['tab' => 'alur'])
            ->with('success', 'Langkah alur pendaftaran berhasil dihapus!');
    }

    // =========================================================================
    // Tab 5b: CRUD Nomor HP Narahubung (tb_pmb_landing_kontak)
    // =========================================================================
    public function storeKontak(Request $request)
    {
        $data = $request->validate([
            'label' => 'required|string|max:80',
            'nomor_hp' => 'required|string|max:40',
            'urutan' => 'required|integer|min:1|max:99',
            'status' => 'required|in:aktif,tidak',
        ]);

        PmbLandingKontak::create([
            'label' => trim($data['label']),
            'nomor_hp' => trim($data['nomor_hp']),
            'urutan' => (int) $data['urutan'],
            'status' => $data['status'],
        ]);

        return redirect()->route('admin.pengaturan', ['tab' => 'footer'])
            ->with('success', 'Narahubung baru berhasil ditambahkan!');
    }

    public function updateKontak(Request $request, $id)
    {
        $kontak = PmbLandingKontak::findOrFail($id);
        $data = $request->validate([
            'label' => 'required|string|max:80',
            'nomor_hp' => 'required|string|max:40',
            'urutan' => 'required|integer|min:1|max:99',
            'status' => 'required|in:aktif,tidak',
        ]);

        $kontak->update([
            'label' => trim($data['label']),
            'nomor_hp' => trim($data['nomor_hp']),
            'urutan' => (int) $data['urutan'],
            'status' => $data['status'],
        ]);

        return redirect()->route('admin.pengaturan', ['tab' => 'footer'])
            ->with('success', 'Data narahubung berhasil diperbarui!');
    }

    public function destroyKontak($id)
    {
        PmbLandingKontak::findOrFail($id)->delete();

        return redirect()->route('admin.pengaturan', ['tab' => 'footer'])
            ->with('success', 'Narahubung berhasil dihapus!');
    }

    // =========================================================================
    // Tab 5c: CRUD Prodi di Footer (tb_pmb_landing_footer_prodi)
    // =========================================================================
    public function storeFooterProdi(Request $request)
    {
        $data = $request->validate([
            'nama_fakultas' => 'required|string|max:100',
            'nama_prodi' => 'required|string|max:150',
            'url_detail' => 'nullable|url|max:1000',
            'urutan' => 'required|integer|min:1|max:99',
            'status' => 'required|in:aktif,tidak',
        ]);

        PmbLandingFooterProdi::create([
            'nama_fakultas' => trim($data['nama_fakultas']),
            'nama_prodi' => trim($data['nama_prodi']),
            'url_detail' => trim((string) ($data['url_detail'] ?? '')),
            'urutan' => (int) $data['urutan'],
            'status' => $data['status'],
        ]);

        return redirect()->route('admin.pengaturan', ['tab' => 'footer'])
            ->with('success', 'Program studi footer berhasil ditambahkan!');
    }

    public function updateFooterProdi(Request $request, $id)
    {
        $prodi = PmbLandingFooterProdi::findOrFail($id);
        $data = $request->validate([
            'nama_fakultas' => 'required|string|max:100',
            'nama_prodi' => 'required|string|max:150',
            'url_detail' => 'nullable|url|max:1000',
            'urutan' => 'required|integer|min:1|max:99',
            'status' => 'required|in:aktif,tidak',
        ]);

        $prodi->update([
            'nama_fakultas' => trim($data['nama_fakultas']),
            'nama_prodi' => trim($data['nama_prodi']),
            'url_detail' => trim((string) ($data['url_detail'] ?? '')),
            'urutan' => (int) $data['urutan'],
            'status' => $data['status'],
        ]);

        return redirect()->route('admin.pengaturan', ['tab' => 'footer'])
            ->with('success', 'Program studi footer berhasil diperbarui!');
    }

    public function destroyFooterProdi($id)
    {
        PmbLandingFooterProdi::findOrFail($id)->delete();

        return redirect()->route('admin.pengaturan', ['tab' => 'footer'])
            ->with('success', 'Program studi footer berhasil dihapus!');
    }
}
