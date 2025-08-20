<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Santri;
use App\Models\Kamar;
use App\Models\RiwayatPerpindahan;

class SantriController extends Controller
{
    // ✅ Tampilkan daftar santri
    public function index()
    {
        $santris = Santri::with('kamar')->get();
        return view('santri.index', compact('santris'));
    }

    // ✅ Form pindah kamar
    public function pindahForm($id)
    {
        $santri = Santri::with('kamar')->findOrFail($id);
        $kamars = Kamar::all();

        return view('santri.pindah', compact('santri', 'kamars'));
    }

    // ✅ Proses pindah kamar
    public function pindah(Request $request, $id)
    {
        $santri = Santri::findOrFail($id);

        $request->validate([
            'kamar_id' => 'required|exists:kamars,id',
        ]);

        $kamarLama = $santri->kamar_id;
        $kamarBaru = $request->kamar_id;

        // Update kamar santri
        $santri->kamar_id = $kamarBaru;
        $santri->save();

        // Simpan riwayat perpindahan
        RiwayatPerpindahan::create([
            'santri_id' => $santri->id,
            'dari_kamar_id' => $kamarLama,
            'ke_kamar_id' => $kamarBaru,
            'waktu_pindah' => now(),
        ]);

        return redirect()->route('santri.index')->with('success', 'Santri berhasil dipindahkan.');
    }

    // ✅ Lihat riwayat perpindahan santri
    public function riwayat($id)
    {
        $santri = Santri::findOrFail($id);
        $riwayats = RiwayatPerpindahan::with(['dariKamar', 'keKamar'])
    ->where('santri_id', $id)
    ->orderBy('waktu_pindah', 'desc')
    ->get();

        return view('santri.riwayat', compact('santri', 'riwayats'));
    }
}
