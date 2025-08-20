<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Santri;
use App\Models\Kamar;
use App\Models\RiwayatPerpindahan;
use Illuminate\Support\Facades\Auth;

class PerpindahanController extends Controller
{
    public function pindahkan(Request $request, $santriId)
    {
        $request->validate([
            'kamar_tujuan_id' => 'required|exists:kamar,id'
        ]);

        $santri = Santri::findOrFail($santriId);

        // ambil kamar asal
        $kamarAsalId = $santri->kamar_id;

        // update kamar santri
        $santri->update([
            'kamar_id' => $request->kamar_tujuan_id
        ]);

        // catat riwayat perpindahan
        RiwayatPerpindahan::create([
            'santri_id'       => $santri->id,
            'kamar_asal_id'   => $kamarAsalId,
            'kamar_tujuan_id' => $request->kamar_tujuan_id,
            'dipindahkan_oleh'=> Auth::id(), // user yang login
            'waktu_pindah'    => now()
        ]);

        return redirect()->back()->with('success', 'Santri berhasil dipindahkan!');
    }
}
