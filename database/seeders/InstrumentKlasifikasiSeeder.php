<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\InstrumentKlasifikasi;

class InstrumentKlasifikasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'urusan' => 'Kearsipan',
                'kode_klasifikasi' => 'KA.02.04',
                'hak_akses' => 'Terbatas',
                'retensi_aktif' => 5,
                'retensi_inaktif' => 10,
                'keterangan_akhir' => 'Permanen'
            ],
            [
                'urusan' => 'Kepegawaian',
                'kode_klasifikasi' => 'KP.01.01',
                'hak_akses' => 'Rahasia',
                'retensi_aktif' => 10,
                'retensi_inaktif' => 5,
                'keterangan_akhir' => 'Permanen'
            ],
            [
                'urusan' => 'Keuangan',
                'kode_klasifikasi' => 'KU.03.02',
                'hak_akses' => 'Terbatas',
                'retensi_aktif' => 5,
                'retensi_inaktif' => 10,
                'keterangan_akhir' => 'Permanen'
            ],
            [
                'urusan' => 'Umum',
                'kode_klasifikasi' => 'UM.00.01',
                'hak_akses' => 'Umum',
                'retensi_aktif' => 2,
                'retensi_inaktif' => 3,
                'keterangan_akhir' => 'Musnah'
            ],
            [
                'urusan' => 'Persidangan',
                'kode_klasifikasi' => 'PS.04.01',
                'hak_akses' => 'Terbatas',
                'retensi_aktif' => 10,
                'retensi_inaktif' => 15,
                'keterangan_akhir' => 'Permanen'
            ],
            [
                'urusan' => 'Humas',
                'kode_klasifikasi' => 'HM.05.02',
                'hak_akses' => 'Umum',
                'retensi_aktif' => 3,
                'retensi_inaktif' => 5,
                'keterangan_akhir' => 'Musnah'
            ],
            [
                'urusan' => 'Perlengkapan',
                'kode_klasifikasi' => 'PL.06.01',
                'hak_akses' => 'Terbatas',
                'retensi_aktif' => 5,
                'retensi_inaktif' => 5,
                'keterangan_akhir' => 'Musnah'
            ],
            [
                'urusan' => 'Organisasi',
                'kode_klasifikasi' => 'OR.07.03',
                'hak_akses' => 'Terbatas',
                'retensi_aktif' => 10,
                'retensi_inaktif' => 10,
                'keterangan_akhir' => 'Permanen'
            ]
        ];

        foreach ($data as $item) {
            InstrumentKlasifikasi::create($item);
        }
        
        $this->command->info('Instrument Klasifikasi seeded successfully!');
    }
}
