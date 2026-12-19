<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PmbLandingSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('tb_pmb_landing')->count() === 0) {
            DB::table('tb_pmb_landing')->insert([
                'tahun_akademik' => '2026/2027',
                'brosur_file' => 'pdf/BROSUR_PMB_STAINAA_2026.pdf',
                'video_url' => 'https://www.youtube.com/watch?v=i0_A51oDgpk',
                'tentang_judul' => 'Tentang STAINAA',
                'tentang_deskripsi' => 'STAINAA adalah Sekolah Tinggi Agama Islam Nurul Abror Al-Robbaniyin yang berada di Alasbuluh Wongsorejo Banyuwangi',
                'visi' => 'Visi STAINAA adalah menjadi Perguruan Tinggi unggul, inovatif, berkeadaban dan berkarakter dalam pengembangan ilmu keislaman, pengetahuan umum dan teknologi.',
                'misi' => implode("\n", [
                    'Menyelenggarakan tridharma perguruan tinggi yang unggul dalam mengembangkan ilmu keislaman, pengetahuan umum dan teknologi.',
                    "Menciptakan lulusan yang berintelektualitas tinggi, berbudi luhur, cerdas spiritual, cerdas emosional, dan mampu bersaing secara global, serta berkarakter ahlussunnah wal jama’ah.",
                    'Menyebarluaskan ilmu keislaman untuk mewujudkan masyarakat yang berkeadaban dalam kerangka kebangsaan.',
                    'Mengembangkan ilmu keislaman yang responsif terhadap kebutuhan masyarakat plural dan mampu menjadi basis pengembangan masyarakat berkeadaban.',
                ]),
                'email_kontak' => 'stainaa@stainaa.ac.id',
                'alamat_footer' => "Sekolah Tinggi\nAgama Islam\nNurul Abror Al-Robbaniyin",
                'maps_embed_url' => 'https://www.google.com/maps/embed?pb=!1m10!1m8!1m3!1d493.8626511728195!2d114.42211112565792!3d-8.00912390233539!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sid!2sid!4v1788091279961!5m2!1sid!2sid',
                'maps_arah_url' => 'https://share.google/DWapiBCGRFR25VRk4',
                'updated_at' => now(),
            ]);
        }

        if (DB::table('tb_pmb_landing_jadwal')->count() === 0) {
            DB::table('tb_pmb_landing_jadwal')->insert([
                [
                    'judul' => 'Gelombang I',
                    'subjudul' => 'Masa Pendaftaran & Seleksi',
                    'tanggal_teks' => '01 April - 30 Juni 2026',
                    'ikon' => 'bi-calendar-event',
                    'urutan' => 1,
                    'status' => 'aktif',
                ],
                [
                    'judul' => 'Gelombang II',
                    'subjudul' => 'Masa Pendaftaran & Seleksi',
                    'tanggal_teks' => '01 - 20 Juli 2026',
                    'ikon' => 'bi-calendar-event',
                    'urutan' => 2,
                    'status' => 'aktif',
                ],
                [
                    'judul' => 'Registrasi Ulang',
                    'subjudul' => 'Daftar Ulang & Administrasi',
                    'tanggal_teks' => '21 - 31 Juli 2026',
                    'ikon' => 'bi-calendar-check',
                    'urutan' => 3,
                    'status' => 'aktif',
                ],
            ]);
        }

        if (DB::table('tb_pmb_landing_alur')->count() === 0) {
            DB::table('tb_pmb_landing_alur')->insert([
                [
                    'urutan' => 1,
                    'judul' => 'Membuat Akun',
                    'deskripsi' => 'Membuat akun calon mahasiswa baru di portal PMB STAINAA menggunakan data aktif untuk mendapatkan akses masuk.',
                    'ikon' => 'bi-person-plus-fill',
                    'status' => 'aktif',
                ],
                [
                    'urutan' => 2,
                    'judul' => 'Mengisi Formulir',
                    'deskripsi' => 'Mengisi formulir pendaftaran secara online dengan biodata diri, data keluarga, dan asal sekolah secara lengkap.',
                    'ikon' => 'bi-file-earmark-text-fill',
                    'status' => 'aktif',
                ],
                [
                    'urutan' => 3,
                    'judul' => 'Upload Berkas',
                    'deskripsi' => 'Mengunggah hasil scan dokumen asli pendukung (KK, KTP, Ijazah/SKL, dll) sesuai persyaratan yang ditetapkan.',
                    'ikon' => 'bi-cloud-upload-fill',
                    'status' => 'aktif',
                ],
                [
                    'urutan' => 4,
                    'judul' => 'Seleksi & Pilihan Prodi',
                    'deskripsi' => 'Calon mahasiswa mengikuti seleksi administrasi serta memilih program studi pilihan utama dan alternatif.',
                    'ikon' => 'bi-clipboard-check-fill',
                    'status' => 'aktif',
                ],
                [
                    'urutan' => 5,
                    'judul' => 'Download Bukti Daftar',
                    'deskripsi' => 'Mengunduh file PDF bukti pendaftaran online dan mencetaknya sebagai dokumen verifikasi pendaftaran resmi.',
                    'ikon' => 'bi-file-earmark-arrow-down-fill',
                    'status' => 'aktif',
                ],
                [
                    'urutan' => 6,
                    'judul' => 'Pengumuman Kelulusan',
                    'deskripsi' => 'Mengecek status kelulusan seleksi berkas/ujian masuk serta penetapan resmi program studi yang diterima calon mahasiswa.',
                    'ikon' => 'bi-megaphone-fill',
                    'status' => 'aktif',
                ],
                [
                    'urutan' => 7,
                    'judul' => 'Pelunasan Pembayaran',
                    'deskripsi' => 'Melakukan pembayaran biaya administrasi pendaftaran melalui Lembaga Keuangan Nurul Abror Al-Robbaniyin sesuai ketentuan.',
                    'ikon' => 'bi-credit-card-fill',
                    'status' => 'aktif',
                ],
                [
                    'urutan' => 8,
                    'judul' => 'Upload Bukti Pelunasan',
                    'deskripsi' => 'Mengunggah bukti kwitansi pembayaran dari Lembaga Keuangan pada halaman portal akun calon mahasiswa.',
                    'ikon' => 'bi-file-earmark-image-fill',
                    'status' => 'aktif',
                ],
                [
                    'urutan' => 9,
                    'judul' => 'Registrasi Ulang',
                    'deskripsi' => 'Melakukan registrasi ulang secara administratif dan menyerahkan berkas fisik asli ke panitia pendaftaran kampus STAINAA.',
                    'ikon' => 'bi-send-check-fill',
                    'status' => 'aktif',
                ],
            ]);
        }

        if (DB::table('tb_pmb_landing_kontak')->count() === 0) {
            DB::table('tb_pmb_landing_kontak')->insert([
                [
                    'label' => 'Putra',
                    'nomor_hp' => '+62 812-1723-6532',
                    'urutan' => 1,
                    'status' => 'aktif',
                ],
                [
                    'label' => 'Putri',
                    'nomor_hp' => '+62 859-5952-7897',
                    'urutan' => 2,
                    'status' => 'aktif',
                ],
            ]);
        }

        if (DB::table('tb_pmb_landing_footer_prodi')->count() === 0) {
            DB::table('tb_pmb_landing_footer_prodi')->insert([
                [
                    'nama_fakultas' => 'Tarbiyah',
                    'nama_prodi' => 'Pendidikan Agama Islam',
                    'url_detail' => 'https://stainaa.ac.id/pendidikan/detail/pendidikan%20agama%20islam',
                    'urutan' => 1,
                    'status' => 'aktif',
                ],
                [
                    'nama_fakultas' => 'Tarbiyah',
                    'nama_prodi' => 'Manajemen Pendidikan Islam',
                    'url_detail' => 'https://stainaa.ac.id/pendidikan/detail/manajemen%20pendidikan%20islam',
                    'urutan' => 2,
                    'status' => 'aktif',
                ],
                [
                    'nama_fakultas' => "Syari'ah",
                    'nama_prodi' => "Hukum Ekonomi Syari'ah",
                    'url_detail' => 'https://stainaa.ac.id/pendidikan/detail/hukum%20ekonomi%20syariah',
                    'urutan' => 3,
                    'status' => 'aktif',
                ],
            ]);
        }
    }
}
