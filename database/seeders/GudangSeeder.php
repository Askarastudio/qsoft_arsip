<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gudang;

class GudangSeeder extends Seeder
{
    public function run(): void
    {
        $gudangs = [
            ['nama_gudang' => 'Office Lantai 8', 'lokasi' => 'Gedung DPRD Lantai 8', 'keterangan' => 'Ruang arsip di lantai 8'],
            ['nama_gudang' => 'Gudang Arsip Utama', 'lokasi' => 'Gedung Arsip Blok A', 'keterangan' => 'Gudang penyimpanan arsip utama'],
            ['nama_gudang' => 'Ruang Penyimpanan A', 'lokasi' => 'Gedung DPRD Lantai 5', 'keterangan' => 'Ruang penyimpanan tambahan'],
        ];

        foreach ($gudangs as $gudang) {
            Gudang::create($gudang);
        }

        $this->command->info('Gudang seeded successfully! (3 warehouses)');
    }
}
