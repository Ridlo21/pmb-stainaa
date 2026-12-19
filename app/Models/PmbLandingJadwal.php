<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PmbLandingJadwal extends Model
{
    protected $table = 'tb_pmb_landing_jadwal';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $guarded = ['id'];
}
