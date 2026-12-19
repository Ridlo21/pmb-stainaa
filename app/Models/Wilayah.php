<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wilayah extends Model
{
    // Utility class or individual models
}

class Provinsi extends Model
{
    protected $table = 'tb_provinsi';
    protected $primaryKey = 'id_provinsi';
    public $timestamps = false;
}

class Kabupaten extends Model
{
    protected $table = 'tb_kabupaten';
    protected $primaryKey = 'id_kabupaten';
    public $timestamps = false;
}

class Kecamatan extends Model
{
    protected $table = 'tb_kecamatan';
    protected $primaryKey = 'id_kecamatan';
    public $timestamps = false;
}

class Desa extends Model
{
    protected $table = 'tb_desa';
    protected $primaryKey = 'id_desa';
    public $timestamps = false;
}
