<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PenciptaArsip;

class PenciptaArsipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'nama_bagian' => 'Bagian Umum',
                'keterangan' => 'Menangani administrasi umum dan perlengkapan'
            ],
            [
                'nama_bagian' => 'Bagian Humas',
                'keterangan' => 'Menangani hubungan masyarakat dan publikasi'
            ],
            [
                'nama_bagian' => 'Bagian Persidangan',
                'keterangan' => 'Menangani administrasi persidangan DPRD'
            ],
            [
                'nama_bagian' => 'Bagian Keuangan',
                'keterangan' => 'Menangani administrasi keuangan dan anggaran'
            ],
            [
                'nama_bagian' => 'Bagian Kepegawaian',
                'keterangan' => 'Menangani administrasi kepegawaian'
            ],
            [
                'nama_bagian' => 'Bagian Hukum',
                'keterangan' => 'Menangani peraturan perundang-undangan'
            ],
            [
                'nama_bagian' => 'Bagian Risalah',
                'keterangan' => 'Menangani risalah dan dokumentasi sidang'
            ],
        ];

        foreach ($data as $item) {
            PenciptaArsip::create($item);
        }
        
        $this->command->info('Pencipta Arsip seeded successfully! (7 units)');
    }
}
