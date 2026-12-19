<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\PmbApprove;
use App\Models\PmbFormulir;
use App\Models\PmbInformasi;
use App\Models\PmbPembayaran;
use App\Models\PmbSeleksi;
use App\Models\PmbSeleksiProdi;
use App\Models\PmbTransaksiPembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PmbDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $token = $user->token;

        // Ensure approve record exists
        $approve = PmbApprove::firstOrCreate(
            ['token' => $token],
            [
                'status_formulir' => 'belum',
                'status_pembayaran' => 'belum',
                'status_seleksi' => 'belum',
                'tanggal_approve' => '',
                'status' => 'tidak',
            ]
        );

        $formulir = PmbFormulir::where('token', $token)->first();
        $seleksiProdi = PmbSeleksiProdi::with(['prodiPrimer', 'prodiSekunder', 'prodiAdmin'])->where('token', $token)->first();
        $seleksi = PmbSeleksi::where('token', $token)->first();
        $transaksi = PmbTransaksiPembayaran::with('pembayaran')
            ->where('token', $token)
            ->where('status_transaksi', '!=', 'belum')
            ->orderByRaw('CAST(pembayaran_ke AS UNSIGNED) ASC')
            ->get();

        $informasi = PmbInformasi::where('token', $token)
            ->orWhere('token', '')
            ->orderBy('id_informasi', 'desc')
            ->get();

        // Hitung rincian tagihan & pelunasan pembayaran
        $tarif = optional($transaksi->first())->pembayaran ?? PmbPembayaran::getAktif();
        $totalTagihan = $tarif ? (int) $tarif->jumlah_pembayaran : 0;

        $totalTerverifikasi = 0;
        $totalProses = 0;
        foreach ($transaksi as $tx) {
            $nom = is_numeric($tx->nominal) ? (int) $tx->nominal : 0;
            if ($tx->status_transaksi === 'selesai') {
                $totalTerverifikasi += $nom;
            } elseif ($tx->status_transaksi === 'proses') {
                $totalProses += $nom;
            }
        }

        $sisaTagihanVerifikasi = max(0, $totalTagihan - $totalTerverifikasi);
        $sisaTagihanEfektif = max(0, $totalTagihan - ($totalTerverifikasi + $totalProses));
        $isApproved = ($approve->status === 'setuju');
        $isPembayaranLunas = ($approve->status_pembayaran === 'selesai') || ($totalTagihan > 0 && $totalTerverifikasi >= $totalTagihan);

        // Data mahasiswa (NIM & Prodi) jika sudah di-approve
        $mahasiswa = $isApproved ? Mahasiswa::findByPmbUser($user, $formulir) : null;

        // Calculate progress percentage
        $steps = [
            'formulir' => $approve->status_formulir === 'selesai',
            'seleksi' => $approve->status_seleksi === 'selesai',
            'pembayaran' => $isPembayaranLunas,
            'kelulusan' => $isApproved,
        ];

        $completedSteps = count(array_filter([$steps['formulir'], $steps['seleksi'], $steps['pembayaran']]));
        $progressPercent = (int) round(($completedSteps / 3) * 100);

        return view('pmb.dashboard', compact(
            'user',
            'approve',
            'formulir',
            'seleksiProdi',
            'seleksi',
            'transaksi',
            'informasi',
            'tarif',
            'totalTagihan',
            'totalTerverifikasi',
            'totalProses',
            'sisaTagihanVerifikasi',
            'sisaTagihanEfektif',
            'isApproved',
            'isPembayaranLunas',
            'mahasiswa',
            'steps',
            'progressPercent'
        ));
    }
}
