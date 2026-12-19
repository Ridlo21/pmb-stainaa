<?php

namespace App\Http\Controllers;

use App\Models\PmbApprove;
use App\Models\PmbFormulir;
use App\Models\PmbSeleksi;
use App\Models\PmbSeleksiProdi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PmbCetakController extends Controller
{
    public function cetakKartu()
    {
        $user = Auth::user();
        $token = $user->token;

        $formulir = PmbFormulir::where('token', $token)->first();
        $seleksiProdi = PmbSeleksiProdi::with(['prodiPrimer', 'prodiSekunder'])->where('token', $token)->first();
        $seleksi = PmbSeleksi::where('token', $token)->first();
        $approve = PmbApprove::where('token', $token)->first();

        return view('pmb.cetak_kartu', compact(
            'user',
            'formulir',
            'seleksiProdi',
            'seleksi',
            'approve'
        ));
    }
}
