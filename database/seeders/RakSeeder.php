<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rak;
use App\Models\Gudang;

class RakSeeder extends Seeder
{
    public function run(): void
    {
        $gudangs = Gudang::all();
        
        foreach ($gudangs as $gudang) {
            Rak::create([
                'gudang_id' => $gudang->id,
                'nama_rak' => 'Rak A',
                'keterangan' => 'Rak bagian A di ' . $gudang->nama_gudang
            ]);
            
            Rak::create([
                'gudang_id' => $gudang->id,
                'nama_rak' => 'Rak B',
                'keterangan' => 'Rak bagian B di ' . $gudang->nama_gudang
            ]);
            
            Rak::create([
                'gudang_id' => $gudang->id,
                'nama_rak' => 'Rak C',
                'keterangan' => 'Rak bagian C di ' . $gudang->nama_gudang
            ]);
        }

        $this->command->info('Rak seeded successfully! (9 shelves for 3 warehouses)');
    }
}
