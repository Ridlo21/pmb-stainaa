<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PmbPembayaran extends Model
{
    protected $table = 'tb_pmb_pembayaran';
    protected $primaryKey = 'id_pembayaran';
    public $timestamps = false;

    protected $guarded = ['id_pembayaran'];

    public function transaksi()
    {
        return $this->hasMany(PmbTransaksiPembayaran::class, 'id_pembayaran', 'id_pembayaran');
    }

    /**
     * Ambil pengaturan pembayaran aktif sesuai tahun sekarang (fallback ke tarif aktif terbaru).
     */
    public static function getAktif(?string $tahun = null): ?self
    {
        $tahunTarget = $tahun ?? date('Y');

        $aktifTahunIni = static::where('tahun', $tahunTarget)
            ->where('status', 'aktif')
            ->orderByDesc('id_pembayaran')
            ->first();

        if ($aktifTahunIni) {
            return $aktifTahunIni;
        }

        return static::where('status', 'aktif')
            ->orderByDesc('tahun')
            ->orderByDesc('id_pembayaran')
            ->first();
    }
}
