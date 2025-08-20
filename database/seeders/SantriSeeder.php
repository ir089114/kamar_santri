<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Santri;
use App\Models\Kamar;

class SantriSeeder extends Seeder
{
    public function run(): void
    {
        // Cari kamar A1
        $kamarA1 = Kamar::where('nama_kamar', 'A1')->first();

        // Pastikan tidak null
        if ($kamarA1) {
            Santri::create([
                'nama' => 'Ahmad Fauzi',
                'nis' => '2025001',
                'tanggal_lahir' => '2005-01-01', // ✅ tambahkan ini
                'alamat' => 'Jl. Pesantren No.1',
                'kamar_id' => $kamarA1->id,
            ]);
        }
    }
}
