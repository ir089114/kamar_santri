<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Jalankan seeder Kamar lebih dulu
        $this->call([
            KamarSantriSeeder::class,
            SantriSeeder::class,
        ]);
    }
}
