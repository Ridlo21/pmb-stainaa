<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Mahasiswa extends Model
{
    protected $table = 'tb_mahasiswa';
    protected $primaryKey = 'id_mahasiswa';
    public $timestamps = false;

    protected $guarded = ['id_mahasiswa'];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'code_prodi', 'code_prodi');
    }

    /**
     * Mapping kode prodi 2 digit untuk format NIM 10 digit:
     * - 01: Pendidikan Agama Islam
     * - 02: Hukum Ekonomi Syari'ah
     * - 03: Manajemen Pendidikan Islam
     */
    public static function resolveKodeProdiNim(Prodi $prodi): string
    {
        $nama = mb_strtoupper((string) $prodi->nama_prodi, 'UTF-8');
        $code = mb_strtoupper((string) $prodi->code_prodi, 'UTF-8');

        if ((int) $prodi->id_prodi === 1 || $code === 'S1FAIPAI' || str_contains($nama, 'PENDIDIKAN AGAMA ISLAM')) {
            return '01';
        }

        if ((int) $prodi->id_prodi === 2 || $code === 'S1FMUHES' || str_contains($nama, 'HUKUM EKONOMI')) {
            return '02';
        }

        if ((int) $prodi->id_prodi === 4 || $code === 'S1FAI' || str_contains($nama, 'MANAJEMEN PENDIDIKAN')) {
            return '03';
        }

        return str_pad((string) $prodi->id_prodi, 2, '0', STR_PAD_LEFT);
    }

    /**
     * Generate NIM 10 digit otomatis:
     * YY (2 digit tahun masuk) + 09 (tetap) + PP (2 digit kode prodi) + NNNN (4 digit urutan per prodi & tahun).
     * Contoh: 2209020002.
     */
    public static function generateNim(string $tahunMasuk, Prodi $prodi, bool $lock = false): string
    {
        $yy = substr(preg_replace('/\D/', '', $tahunMasuk) ?: date('Y'), -2);
        $pp = static::resolveKodeProdiNim($prodi);
        $prefix = $yy . '09' . $pp;

        $query = DB::table('tb_mahasiswa')
            ->where('nim', 'like', $prefix . '%')
            ->whereRaw('CHAR_LENGTH(nim) = 10');

        if ($lock) {
            $query->lockForUpdate();
        }

        $existingNims = $query->pluck('nim');

        $maxSeq = 0;
        foreach ($existingNims as $nim) {
            $seqPart = substr((string) $nim, 6, 4);
            if (ctype_digit($seqPart)) {
                $seqNum = (int) $seqPart;
                if ($seqNum > $maxSeq) {
                    $maxSeq = $seqNum;
                }
            }
        }

        $nextSeq = $maxSeq + 1;

        return $prefix . str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Cari data tb_mahasiswa yang terhubung dengan akun PMB (prioritas email, fallback NIK).
     */
    public static function findByPmbUser(PmbUser $user, ?PmbFormulir $formulir = null): ?self
    {
        $email = strtolower(trim((string) $user->email));
        if ($email !== '') {
            $byEmail = static::whereRaw('LOWER(email) = ?', [$email])
                ->orderByDesc('id_mahasiswa')
                ->first();
            if ($byEmail) {
                return $byEmail;
            }
        }

        $nik = trim((string) ($formulir->nik ?? ''));
        if ($nik !== '') {
            $byNik = static::where('nik', $nik)
                ->whereRaw('UPPER(nama) = ?', [mb_strtoupper(trim((string) ($formulir->nama ?? $user->nama)), 'UTF-8')])
                ->orderByDesc('id_mahasiswa')
                ->first();
            if ($byNik) {
                return $byNik;
            }
        }

        return null;
    }
}
