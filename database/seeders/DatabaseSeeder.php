<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        fake()->seed(2026); // hasil acak jadi sama setiap dijalankan
        $this->call([
            ProdiSeeder::class,
            DosenSeeder::class,
            MahasiswaSeeder::class,
            MataKuliahSeeder::class,
            NilaiSeeder::class,
            UkmSeeder::class,
            // KeanggotaanSeeder::class,
        ]);
    }
}
