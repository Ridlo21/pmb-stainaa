<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class PmbUser extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'tb_pmb_user';
    protected $primaryKey = 'id_pmb';
    public $timestamps = false;

    protected $fillable = [
        'token',
        'nama',
        'email',
        'password',
        'role',
        'verifikasi_kode',
        'status',
        'remember_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function getAuthPassword()
    {
        return $this->password;
    }

    public function setNamaAttribute($value)
    {
        $this->attributes['nama'] = mb_strtoupper(trim($value), 'UTF-8');
    }

    public function formulir()
    {
        return $this->hasOne(PmbFormulir::class, 'token', 'token');
    }

    public function approve()
    {
        return $this->hasOne(PmbApprove::class, 'token', 'token');
    }

    public function seleksiProdi()
    {
        return $this->hasOne(PmbSeleksiProdi::class, 'token', 'token');
    }

    public function seleksi()
    {
        return $this->hasOne(PmbSeleksi::class, 'token', 'token');
    }

    public function transaksiPembayaran()
    {
        return $this->hasMany(PmbTransaksiPembayaran::class, 'token', 'token');
    }

    public function informasi()
    {
        return $this->hasMany(PmbInformasi::class, 'token', 'token');
    }

    /**
     * Scope data calon mahasiswa hanya untuk tahun aktif berjalan (tahun sebelumnya jadi arsip di DB).
     */
    public function scopeTahunAktif($query, ?string $tahun = null)
    {
        $tahun = $tahun ?? date('Y');

        return $query->where(function ($q) use ($tahun) {
            $q->whereHas('formulir', function ($fq) use ($tahun) {
                $fq->where('tanggal_daftar', 'like', "%{$tahun}%");
            })
            ->orWhereHas('transaksiPembayaran', function ($tq) use ($tahun) {
                $tq->where('status_transaksi', '!=', 'belum')
                   ->tahunAktif($tahun);
            })
            ->orWhereHas('seleksi', function ($sq) use ($tahun) {
                $sq->tahunAktif($tahun);
            })
            ->orWhereHas('approve', function ($aq) use ($tahun) {
                $aq->where('tanggal_approve', 'like', "%{$tahun}%");
            })
            ->orWhere(function ($fresh) {
                $fresh->whereDoesntHave('formulir')
                      ->whereDoesntHave('seleksi')
                      ->whereDoesntHave('transaksiPembayaran', function ($tq) {
                          $tq->where('status_transaksi', '!=', 'belum');
                      })
                      ->whereDoesntHave('approve', function ($aq) {
                          $aq->where('tanggal_approve', '!=', '');
                      });
            });
        });
    }
}
