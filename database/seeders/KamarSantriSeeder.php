<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kamar;

class KamarSantriSeeder extends Seeder
{
    public function run(): void
    {
        Kamar::create([
            'nama_kamar' => 'A1',
            'kapasitas' => 10
        ]);

        Kamar::create([
            'nama_kamar' => 'B1',
            'kapasitas' => 8
        ]);
    }
}
