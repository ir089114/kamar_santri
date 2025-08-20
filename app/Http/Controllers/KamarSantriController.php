<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Santri;
use App\Models\RiwayatPerpindahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KamarSantriController extends Controller
{
    public function index()
    {
        $kamars = Kamar::with('santris')->get();
        return view('kamar-santri.index', compact('kamars'));
    }

    public function pindahSantri(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'kamar_id' => 'required|exists:kamars,id',
        ]);

        return DB::transaction(function () use ($request) {
            $santri = Santri::findOrFail($request->santri_id);
            $kamarAsal = $santri->kamar_id;

            // Kalau tidak ada perubahan, jangan simpan riwayat
            if ($kamarAsal == $request->kamar_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Santri sudah berada di kamar ini.'
                ], 200);
            }

            // Update kamar santri
            $santri->kamar_id = $request->kamar_id;
            $santri->save();

            // Simpan riwayat perpindahan
            RiwayatPerpindahan::create([
                'santri_id' => $santri->id,
                'kamar_asal_id' => $kamarAsal,
                'kamar_tujuan_id' => $request->kamar_id,
                'dipindahkan_oleh' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Santri berhasil dipindahkan.',
                'santri'  => $santri,
            ], 200);
        });
    }
}
