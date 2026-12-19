<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PmbInformasi extends Model
{
    protected $table = 'tb_pmb_informasi';
    protected $primaryKey = 'id_informasi';
    public $timestamps = false;

    protected $guarded = ['id_informasi'];

    public function user()
    {
        return $this->belongsTo(PmbUser::class, 'token', 'token');
    }
}
