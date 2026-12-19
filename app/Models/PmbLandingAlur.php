<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PmbLandingAlur extends Model
{
    protected $table = 'tb_pmb_landing_alur';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $guarded = ['id'];
}
