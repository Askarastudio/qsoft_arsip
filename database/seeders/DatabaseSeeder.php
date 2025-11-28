<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            InstrumentKlasifikasiSeeder::class,
            JenisNaskahDinasSeeder::class,
            PenciptaArsipSeeder::class,
            GudangSeeder::class,
            RakSeeder::class,
            SubrakSeeder::class,
            BerkasSeeder::class,
            ArsipSeeder::class,
            PeminjamanArsipSeeder::class,
        ]);
    }
}
