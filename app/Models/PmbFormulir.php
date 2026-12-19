<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PmbFormulir extends Model
{
    protected $table = 'tb_pmb_formulir';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $guarded = ['id'];

    protected $attributes = [
        'no_kps' => '',
        'nisn' => '',
        'npwp' => '',
        'jalan' => '',
        'dusun' => '',
        'rt' => 0,
        'rw' => 0,
        'kode_pos' => 0,
        'desa' => '',
        'kecamatan' => '',
        'kabupaten' => '',
        'provinsi' => '',
        'negara' => '360',
        'alat_transportasi' => '1',
        'jenis_tinggal' => '1',
        'nik_ayah' => '',
        'nama_ayah' => '',
        'tanggal_lahir_ayah' => '',
        'pekerjaan_ayah' => '',
        'penghasilan_ayah' => '',
        'pendidikan_ayah' => '',
        'nik_ibu' => '',
        'nama_ibu' => '',
        'tanggal_lahir_ibu' => '',
        'pekerjaan_ibu' => '',
        'penghasilan_ibu' => '',
        'pendidikan_ibu' => '',
        'nik_wali' => '',
        'nama_wali' => '',
        'tanggal_lahir_wali' => '',
        'pekerjaan_wali' => '',
        'penghasilan_wali' => '',
        'pendidikan_wali' => '',
        'foto_diri' => '',
        'foto_ktp' => '',
        'foto_kk' => '',
        'foto_ijazah' => '',
        'foto_suket_santri' => '',
    ];

    public function user()
    {
        return $this->belongsTo(PmbUser::class, 'token', 'token');
    }

    public function setNamaAttribute($value)
    {
        $this->attributes['nama'] = mb_strtoupper(trim($value), 'UTF-8');
    }
}
