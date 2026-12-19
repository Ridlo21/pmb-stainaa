<?php

use App\Http\Controllers\PmbAdminController;
use App\Http\Controllers\PmbAdminKelulusanController;
use App\Http\Controllers\PmbAdminLaporanController;
use App\Http\Controllers\PmbAdminPembayaranController;
use App\Http\Controllers\PmbAdminPengaturanController;
use App\Http\Controllers\PmbAdminSeleksiController;
use App\Http\Controllers\PmbAuthController;
use App\Http\Controllers\PmbDashboardController;
use App\Http\Controllers\PmbFormulirController;
use App\Http\Controllers\PmbPembayaranController;
use App\Http\Controllers\PmbSeleksiController;
use App\Models\PmbLanding;
use App\Models\PmbLandingAlur;
use App\Models\PmbLandingFooterProdi;
use App\Models\PmbLandingJadwal;
use App\Models\PmbLandingKontak;
use App\Models\PmbPembayaran;
use App\Models\Prodi;
use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', function () {
    $prodis = Prodi::where('status', 'aktif')->get();
    $pembayaran = PmbPembayaran::getAktif();
    $landing = PmbLanding::getSettings();
    $jadwalList = PmbLandingJadwal::where('status', 'aktif')->orderBy('urutan')->orderBy('id')->get();
    $alurList = PmbLandingAlur::where('status', 'aktif')->orderBy('urutan')->orderBy('id')->get();
    $kontakList = PmbLandingKontak::where('status', 'aktif')->orderBy('urutan')->orderBy('id')->get();
    $footerProdiGrouped = PmbLandingFooterProdi::where('status', 'aktif')
        ->orderBy('urutan')
        ->orderBy('id')
        ->get()
        ->groupBy('nama_fakultas');

    return view('welcome', compact(
        'prodis',
        'pembayaran',
        'landing',
        'jadwalList',
        'alurList',
        'kontakList',
        'footerProdiGrouped'
    ));
})->name('home');

// Guest PMB Routes
Route::middleware('guest')->group(function () {
    Route::get('/daftar', [PmbAuthController::class, 'showRegister'])->name('pmb.register');
    Route::post('/daftar', [PmbAuthController::class, 'register'])->name('pmb.register.post');
    Route::get('/login', [PmbAuthController::class, 'showLogin'])->name('pmb.login');
    Route::post('/login', [PmbAuthController::class, 'login'])->name('pmb.login.post');
});

// Authenticated Calon Mahasiswa Routes
Route::middleware('auth')->group(function () {
    Route::match(['get', 'post'], '/logout', [PmbAuthController::class, 'logout'])->name('pmb.logout');

    // Dashboard
    Route::get('/dashboard', [PmbDashboardController::class, 'index'])->name('pmb.dashboard');

    // Formulir & Berkas
    Route::get('/formulir', [PmbFormulirController::class, 'index'])->name('pmb.formulir');
    Route::post('/formulir', [PmbFormulirController::class, 'store'])->name('pmb.formulir.store');
    Route::post('/formulir/save-step', [PmbFormulirController::class, 'saveStep'])->name('pmb.formulir.save-step');

    // Cascading Address API
    Route::get('/wilayah/kabupaten/{code_provinsi}', [PmbFormulirController::class, 'getKabupaten'])->name('pmb.wilayah.kabupaten');
    Route::get('/wilayah/kecamatan/{code_kabupaten}', [PmbFormulirController::class, 'getKecamatan'])->name('pmb.wilayah.kecamatan');
    Route::get('/wilayah/desa/{code_kecamatan}', [PmbFormulirController::class, 'getDesa'])->name('pmb.wilayah.desa');

    // Seleksi & Ujian Masuk
    Route::get('/seleksi', [PmbSeleksiController::class, 'index'])->name('pmb.seleksi');
    Route::post('/seleksi/prodi', [PmbSeleksiController::class, 'storeProdi'])->name('pmb.seleksi.prodi');
    Route::get('/seleksi/ujian', [PmbSeleksiController::class, 'mulaiUjian'])->name('pmb.seleksi.ujian');
    Route::post('/seleksi/submit', [PmbSeleksiController::class, 'submitUjian'])->name('pmb.seleksi.submit');

    // Pembayaran
    Route::get('/pembayaran', [PmbPembayaranController::class, 'index'])->name('pmb.pembayaran');
    Route::get('/pembayaran/bukti-pendaftaran', [PmbPembayaranController::class, 'buktiPendaftaran'])->name('pmb.pembayaran.bukti-pendaftaran');
    Route::post('/pembayaran/upload', [PmbPembayaranController::class, 'uploadBukti'])->name('pmb.pembayaran.upload');
});

// ==========================================
// Admin Portal Routes
// ==========================================
Route::prefix('admin')->group(function () {
    // Guest Admin Routes
    Route::get('/login', [PmbAdminController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [PmbAdminController::class, 'login'])->name('admin.login.post');
    Route::get('/captcha', [PmbAdminController::class, 'captcha'])->name('admin.captcha');

    // Fallback named route for standard Laravel components
    Route::get('/auth/login-redirect', function () {
        return redirect()->route('pmb.login');
    })->name('login');

    // Authenticated Admin Routes
    Route::middleware(['admin'])->group(function () {
        Route::post('/logout', [PmbAdminController::class, 'logout'])->name('admin.logout');
        Route::get('/dashboard', [PmbAdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/pendaftar', [PmbAdminController::class, 'pendaftar'])->name('admin.pendaftar');
        Route::get('/pendaftar/{token}', [PmbAdminController::class, 'detailPendaftar'])->name('admin.pendaftar.detail');

        // Seleksi & Bank Soal (Paket Soal & Butir Pertanyaan)
        Route::get('/seleksi', [PmbAdminSeleksiController::class, 'index'])->name('admin.seleksi');
        Route::post('/seleksi/paket', [PmbAdminSeleksiController::class, 'storePaket'])->name('admin.seleksi.paket.store');
        Route::put('/seleksi/paket/{id}', [PmbAdminSeleksiController::class, 'updatePaket'])->name('admin.seleksi.paket.update');
        Route::delete('/seleksi/paket/{id}', [PmbAdminSeleksiController::class, 'destroyPaket'])->name('admin.seleksi.paket.destroy');
        Route::post('/seleksi/paket/{id}/toggle-status', [PmbAdminSeleksiController::class, 'toggleStatusPaket'])->name('admin.seleksi.paket.toggle');

        // Kelola Butir Pertanyaan di dalam Paket (Setting)
        Route::get('/seleksi/paket/{id_soal}/pertanyaan', [PmbAdminSeleksiController::class, 'pertanyaan'])->name('admin.seleksi.pertanyaan');
        Route::post('/seleksi/paket/{id_soal}/pertanyaan', [PmbAdminSeleksiController::class, 'storePertanyaan'])->name('admin.seleksi.pertanyaan.store');
        Route::put('/seleksi/pertanyaan/{id}', [PmbAdminSeleksiController::class, 'updatePertanyaan'])->name('admin.seleksi.pertanyaan.update');
        Route::delete('/seleksi/pertanyaan/{id}', [PmbAdminSeleksiController::class, 'destroyPertanyaan'])->name('admin.seleksi.pertanyaan.destroy');

        // Hasil Seleksi Ujian Peserta
        Route::get('/seleksi/hasil', [PmbAdminSeleksiController::class, 'hasilSeleksi'])->name('admin.seleksi.hasil');
        Route::get('/seleksi/hasil/{id_seleksi}', [PmbAdminSeleksiController::class, 'detailHasilSeleksi'])->name('admin.seleksi.hasil.detail');
        Route::post('/seleksi/hasil/{id_seleksi}/approve', [PmbAdminSeleksiController::class, 'approveHasilSeleksi'])->name('admin.seleksi.hasil.approve');
        Route::post('/seleksi/hasil/{id_seleksi}/batal', [PmbAdminSeleksiController::class, 'batalApproveHasilSeleksi'])->name('admin.seleksi.hasil.batal');

        // Pembayaran (2 Cabang: Pengaturan Biaya & Data Transaksi User)
        Route::get('/pembayaran', [PmbAdminPembayaranController::class, 'index'])->name('admin.pembayaran');
        Route::post('/pembayaran', [PmbAdminPembayaranController::class, 'store'])->name('admin.pembayaran.store');
        Route::put('/pembayaran/{id}', [PmbAdminPembayaranController::class, 'update'])->name('admin.pembayaran.update');
        Route::delete('/pembayaran/{id}', [PmbAdminPembayaranController::class, 'destroy'])->name('admin.pembayaran.destroy');
        Route::post('/pembayaran/{id}/toggle-status', [PmbAdminPembayaranController::class, 'toggleStatus'])->name('admin.pembayaran.toggle');

        // Data Hasil Transaksi Pembayaran User
        Route::get('/pembayaran/transaksi', [PmbAdminPembayaranController::class, 'transaksi'])->name('admin.pembayaran.transaksi');
        Route::get('/pembayaran/transaksi/user/{token}', [PmbAdminPembayaranController::class, 'detailUserTransaksi'])->name('admin.pembayaran.transaksi.detail');
        Route::post('/pembayaran/transaksi/{id}/verifikasi', [PmbAdminPembayaranController::class, 'verifikasiTransaksi'])->name('admin.pembayaran.transaksi.verifikasi');
        Route::post('/pembayaran/transaksi/{id}/tolak', [PmbAdminPembayaranController::class, 'tolakTransaksi'])->name('admin.pembayaran.transaksi.tolak');

        // Kelulusan & Approve Calon Mahasiswa -> tb_mahasiswa (NIM Otomatis)
        Route::get('/kelulusan', [PmbAdminKelulusanController::class, 'index'])->name('admin.kelulusan');
        Route::post('/kelulusan/{token}/approve', [PmbAdminKelulusanController::class, 'approve'])->name('admin.kelulusan.approve');

        // Laporan & Cetak PMB (4 Tab + Cetak PDF Kop Surat + Export Excel)
        Route::get('/laporan', [PmbAdminLaporanController::class, 'index'])->name('admin.laporan');
        Route::get('/laporan/cetak', [PmbAdminLaporanController::class, 'cetak'])->name('admin.laporan.cetak');
        Route::get('/laporan/export', [PmbAdminLaporanController::class, 'exportExcel'])->name('admin.laporan.export');

        // Pengaturan Profil Administrator
        Route::get('/profil', [PmbAdminController::class, 'profil'])->name('admin.profil');
        Route::put('/profil', [PmbAdminController::class, 'updateProfil'])->name('admin.profil.update');
        Route::put('/profil/password', [PmbAdminController::class, 'updatePassword'])->name('admin.profil.password');

        // Pengaturan PMB (Konten Landing Page Dinamis)
        Route::get('/pengaturan', [PmbAdminPengaturanController::class, 'index'])->name('admin.pengaturan');
        Route::put('/pengaturan/umum', [PmbAdminPengaturanController::class, 'updateUmum'])->name('admin.pengaturan.umum');
        Route::put('/pengaturan/visimisi', [PmbAdminPengaturanController::class, 'updateVisiMisi'])->name('admin.pengaturan.visimisi');
        Route::put('/pengaturan/footer', [PmbAdminPengaturanController::class, 'updateFooter'])->name('admin.pengaturan.footer');

        Route::post('/pengaturan/jadwal', [PmbAdminPengaturanController::class, 'storeJadwal'])->name('admin.pengaturan.jadwal.store');
        Route::put('/pengaturan/jadwal/{id}', [PmbAdminPengaturanController::class, 'updateJadwal'])->name('admin.pengaturan.jadwal.update');
        Route::delete('/pengaturan/jadwal/{id}', [PmbAdminPengaturanController::class, 'destroyJadwal'])->name('admin.pengaturan.jadwal.destroy');

        Route::post('/pengaturan/alur', [PmbAdminPengaturanController::class, 'storeAlur'])->name('admin.pengaturan.alur.store');
        Route::put('/pengaturan/alur/{id}', [PmbAdminPengaturanController::class, 'updateAlur'])->name('admin.pengaturan.alur.update');
        Route::delete('/pengaturan/alur/{id}', [PmbAdminPengaturanController::class, 'destroyAlur'])->name('admin.pengaturan.alur.destroy');

        Route::post('/pengaturan/kontak', [PmbAdminPengaturanController::class, 'storeKontak'])->name('admin.pengaturan.kontak.store');
        Route::put('/pengaturan/kontak/{id}', [PmbAdminPengaturanController::class, 'updateKontak'])->name('admin.pengaturan.kontak.update');
        Route::delete('/pengaturan/kontak/{id}', [PmbAdminPengaturanController::class, 'destroyKontak'])->name('admin.pengaturan.kontak.destroy');

        Route::post('/pengaturan/footer-prodi', [PmbAdminPengaturanController::class, 'storeFooterProdi'])->name('admin.pengaturan.footer-prodi.store');
        Route::put('/pengaturan/footer-prodi/{id}', [PmbAdminPengaturanController::class, 'updateFooterProdi'])->name('admin.pengaturan.footer-prodi.update');
        Route::delete('/pengaturan/footer-prodi/{id}', [PmbAdminPengaturanController::class, 'destroyFooterProdi'])->name('admin.pengaturan.footer-prodi.destroy');

        Route::get('/', function () {
            return redirect()->route('admin.dashboard');
        });
    });
});

