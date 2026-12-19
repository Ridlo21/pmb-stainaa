<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PmbPertanyaan extends Model
{
    protected $table = 'tb_pmb_pertanyaan';
    protected $primaryKey = 'id_pertanyaan';
    public $timestamps = false;

    protected $guarded = ['id_pertanyaan'];

    public function soal()
    {
        return $this->belongsTo(PmbSoal::class, 'id_soal', 'id_soal');
    }
}
