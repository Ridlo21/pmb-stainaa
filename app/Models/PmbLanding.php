<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PmbLanding extends Model
{
    protected $table = 'tb_pmb_landing';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $guarded = ['id'];

    /**
     * Ambil baris pengaturan landing page utama (auto-init jika kosong).
     */
    public static function getSettings(): self
    {
        $row = static::first();
        if ($row) {
            return $row;
        }

        return static::create([
            'tahun_akademik' => date('Y') . '/' . ((int) date('Y') + 1),
            'brosur_file' => 'pdf/BROSUR_PMB_STAINAA_2026.pdf',
            'video_url' => 'https://www.youtube.com/watch?v=i0_A51oDgpk',
            'tentang_judul' => 'Tentang STAINAA',
            'tentang_deskripsi' => 'STAINAA adalah Sekolah Tinggi Agama Islam Nurul Abror Al-Robbaniyin yang berada di Alasbuluh Wongsorejo Banyuwangi',
            'visi' => '',
            'misi' => '',
            'email_kontak' => 'stainaa@stainaa.ac.id',
            'alamat_footer' => "Sekolah Tinggi\nAgama Islam\nNurul Abror Al-Robbaniyin",
            'maps_embed_url' => '',
            'maps_arah_url' => '',
            'updated_at' => now(),
        ]);
    }

    /**
     * Pecah daftar Visi per baris tidak kosong.
     */
    public function getVisiListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->visi))));
    }

    /**
     * Pecah daftar Misi per baris tidak kosong.
     */
    public function getMisiListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->misi))));
    }
}
