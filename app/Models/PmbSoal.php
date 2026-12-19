<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PmbSoal extends Model
{
    protected $table = 'tb_pmb_soal';
    protected $primaryKey = 'id_soal';
    public $timestamps = false;

    protected $guarded = ['id_soal'];

    public function pertanyaan()
    {
        return $this->hasMany(PmbPertanyaan::class, 'id_soal', 'id_soal');
    }
}
