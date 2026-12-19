<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PmbLandingKontak extends Model
{
    protected $table = 'tb_pmb_landing_kontak';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $guarded = ['id'];
}
