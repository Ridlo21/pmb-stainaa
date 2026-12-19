<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PmbTransaksiPembayaran extends Model
{
    protected $table = 'tb_pmb_transaksi_pembayaran';
    protected $primaryKey = 'id_transaksi';
    public $timestamps = false;

    protected $guarded = ['id_transaksi'];

    public function user()
    {
        return $this->belongsTo(PmbUser::class, 'token', 'token');
    }

    public function pembayaran()
    {
        return $this->belongsTo(PmbPembayaran::class, 'id_pembayaran', 'id_pembayaran');
    }

    /**
     * Scope transaksi pembayaran hanya untuk tahun aktif berjalan (prioritas tahun tarif, fallback tanggal transaksi).
     */
    public function scopeTahunAktif($query, ?string $tahun = null)
    {
        $tahun = $tahun ?? date('Y');

        return $query->where(function ($q) use ($tahun) {
            $q->whereHas('pembayaran', function ($pq) use ($tahun) {
                $pq->where('tahun', $tahun);
            })->orWhere(function ($fallback) use ($tahun) {
                $fallback->whereDoesntHave('pembayaran')
                         ->where('tanggal_transaksi', 'like', "%{$tahun}%");
            });
        });
    }
}
