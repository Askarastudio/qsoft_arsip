<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Berkas;

class BerkasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $penciptaIds = DB::table('pencipta_arsip')->pluck('id')->toArray();
        $instrumentIds = DB::table('instrument_klasifikasi')->pluck('id')->toArray();
        $subrakIds = DB::table('subrak')->pluck('id')->toArray();

        if (empty($penciptaIds) || empty($instrumentIds)) {
            return;
        }

        $kategoriOptions = ['Vital', 'Umum', 'Terjaga', 'Berguna'];
        $statusOptions = ['Open', 'Closed', 'Dipindahkan'];
        $tingkatOptions = ['Asli', 'Copy', 'Tembusan'];
        $alihMediaOptions = ['Belum', 'Proses', 'Sudah'];

        for ($i = 1; $i <= 30; $i++) {
            $tahun = rand(2018, 2024);
            $kategori = $kategoriOptions[array_rand($kategoriOptions)];
            $status = $statusOptions[array_rand($statusOptions)];
            
            // Get instrument data for auto-fill
            $instrument = DB::table('instrument_klasifikasi')->find($instrumentIds[array_rand($instrumentIds)]);
            
            Berkas::create([
                'nomor_berkas' => "({$tahun}) " . str_pad($i, 3, '0', STR_PAD_LEFT) . " - {$kategori}",
                'nama_berkas' => "({$tahun}) Sample Berkas {$i} - " . $instrument->urusan,
                'pencipta_arsip_id' => $penciptaIds[array_rand($penciptaIds)],
                'instrument_id' => $instrument->id,
                'uraian_informasi' => "Uraian informasi lengkap untuk berkas {$i}. Berisi dokumen-dokumen terkait {$instrument->urusan}.",
                'kurun_waktu' => $tahun . '-' . ($tahun + rand(1, 3)),
                'tahun_closed_file' => $status === 'Closed' ? $tahun + rand(1, 2) : null,
                'jumlah_arsip' => rand(5, 50),
                'tingkat_perkembangan' => $tingkatOptions[array_rand($tingkatOptions)],
                'hak_akses' => $instrument->hak_akses,
                'retensi_aktif' => $instrument->retensi_aktif,
                'retensi_inaktif' => $instrument->retensi_inaktif,
                'ket_jra' => $instrument->keterangan_akhir,
                'kategori_arsip' => $kategori,
                'keterangan' => "Keterangan tambahan untuk berkas {$i}",
                'status_berkas' => $status,
                'waktu_pemindahan' => $status === 'Dipindahkan' ? date('Y-m-d', strtotime("-" . rand(30, 365) . " days")) : null,
                'tujuan_uk' => $status === 'Dipindahkan' ? 'UK II - Unit Kearsipan Pusat' : null,
                'waktu_penilaian' => $status === 'Closed' ? date('Y-m-d', strtotime("-" . rand(10, 100) . " days")) : null,
                'subrak_id' => !empty($subrakIds) ? $subrakIds[array_rand($subrakIds)] : null,
                'alih_media' => $alihMediaOptions[array_rand($alihMediaOptions)],
                'created_by' => 1,
            ]);
        }

        echo "Berkas seeded successfully! (30 sample records)\n";
    }
}
