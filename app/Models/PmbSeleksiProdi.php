<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PmbSeleksiProdi extends Model
{
    protected $table = 'tb_pmb_seleksi_prodi';
    protected $primaryKey = 'id_seleksi_prodi';
    public $timestamps = false;

    protected $guarded = ['id_seleksi_prodi'];

    public function user()
    {
        return $this->belongsTo(PmbUser::class, 'token', 'token');
    }

    public function prodiPrimer()
    {
        return $this->belongsTo(Prodi::class, 'prodi_primer', 'id_prodi');
    }

    public function prodiSekunder()
    {
        return $this->belongsTo(Prodi::class, 'prodi_sekunder', 'id_prodi');
    }

    public function prodiAdmin()
    {
        return $this->belongsTo(Prodi::class, 'prodi_seleksi_admin', 'id_prodi');
    }
}
