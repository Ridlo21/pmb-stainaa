<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PmbSeleksi extends Model
{
    protected $table = 'tb_pmb_seleksi';
    protected $primaryKey = 'id_seleksi';
    public $timestamps = false;

    protected $guarded = ['id_seleksi'];

    public function user()
    {
        return $this->belongsTo(PmbUser::class, 'token', 'token');
    }

    public function jawaban()
    {
        return $this->hasMany(PmbJawaban::class, 'id_seleksi', 'id_seleksi');
    }

    /**
     * Scope hasil seleksi CBT hanya untuk tahun aktif berjalan.
     */
    public function scopeTahunAktif($query, ?string $tahun = null)
    {
        $tahun = $tahun ?? date('Y');

        return $query->where(function ($q) use ($tahun) {
            $q->where('tanggal_mulai', 'like', "%{$tahun}%")
              ->orWhere('tanggal_akhir', 'like', "%{$tahun}%");
        });
    }
}
