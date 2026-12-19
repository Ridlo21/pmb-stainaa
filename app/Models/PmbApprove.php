<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PmbApprove extends Model
{
    protected $table = 'tb_pmb_approve';
    protected $primaryKey = 'id_approve';
    public $timestamps = false;

    protected $guarded = ['id_approve'];

    public function user()
    {
        return $this->belongsTo(PmbUser::class, 'token', 'token');
    }

    /**
     * Scope record approve hanya untuk calon mahasiswa tahun aktif berjalan.
     */
    public function scopeTahunAktif($query, ?string $tahun = null)
    {
        $tahun = $tahun ?? date('Y');

        return $query->whereHas('user', function ($uq) use ($tahun) {
            $uq->where('role', 'user')->tahunAktif($tahun);
        });
    }
}
