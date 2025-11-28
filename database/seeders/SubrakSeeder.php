<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subrak;
use App\Models\Rak;

class SubrakSeeder extends Seeder
{
    public function run(): void
    {
        $raks = Rak::all();
        
        foreach ($raks as $rak) {
            Subrak::create([
                'rak_id' => $rak->id,
                'nama_subrak' => 'Subrak 1',
                'kode_label' => 'SR-1',
                'keterangan' => 'Subrak bagian 1 di ' . $rak->nama_rak
            ]);
            
            Subrak::create([
                'rak_id' => $rak->id,
                'nama_subrak' => 'Subrak 2',
                'kode_label' => 'SR-2',
                'keterangan' => 'Subrak bagian 2 di ' . $rak->nama_rak
            ]);
            
            Subrak::create([
                'rak_id' => $rak->id,
                'nama_subrak' => 'Boks No. 1',
                'kode_label' => 'BX-1',
                'keterangan' => 'Boks penyimpanan di ' . $rak->nama_rak
            ]);
        }

        $this->command->info('Subrak seeded successfully! (27 sub-shelves for 9 shelves)');
    }
}
