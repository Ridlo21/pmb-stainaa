<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PmbJawaban extends Model
{
    protected $table = 'tb_pmb_jawaban';
    protected $primaryKey = 'id_jawaban';
    public $timestamps = false;

    protected $guarded = ['id_jawaban'];

    public function seleksi()
    {
        return $this->belongsTo(PmbSeleksi::class, 'id_seleksi', 'id_seleksi');
    }

    public function pertanyaan()
    {
        return $this->belongsTo(PmbPertanyaan::class, 'id_pertanyaan', 'id_pertanyaan');
    }
}
