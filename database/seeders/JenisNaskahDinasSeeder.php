<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\JenisNaskahDinas;

class JenisNaskahDinasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['nama_jenis' => 'Surat', 'deskripsi' => 'Surat resmi keluar/masuk'],
            ['nama_jenis' => 'Surat Internal', 'deskripsi' => 'Surat internal antar unit'],
            ['nama_jenis' => 'Nota Dinas', 'deskripsi' => 'Nota dinas resmi'],
            ['nama_jenis' => 'Nota Dinas Internal', 'deskripsi' => 'Nota dinas internal'],
            ['nama_jenis' => 'Laporan', 'deskripsi' => 'Laporan kegiatan/keuangan'],
            ['nama_jenis' => 'Surat Tugas', 'deskripsi' => 'Surat penugasan pegawai'],
            ['nama_jenis' => 'Edaran', 'deskripsi' => 'Surat edaran'],
            ['nama_jenis' => 'Instruksi', 'deskripsi' => 'Surat instruksi'],
            ['nama_jenis' => 'Notulen', 'deskripsi' => 'Notulen rapat/sidang'],
            ['nama_jenis' => 'Keputusan', 'deskripsi' => 'Surat keputusan'],
            ['nama_jenis' => 'Surat Keputusan', 'deskripsi' => 'SK resmi'],
            ['nama_jenis' => 'Surat Perintah Kerja (SPK)', 'deskripsi' => 'SPK pengadaan/pekerjaan'],
            ['nama_jenis' => 'Surat Perintah Perjalanan Dinas (SPPD)', 'deskripsi' => 'SPPD pegawai'],
            ['nama_jenis' => 'Berita Acara', 'deskripsi' => 'Berita acara kegiatan'],
            ['nama_jenis' => 'Foto', 'deskripsi' => 'Dokumentasi foto'],
            ['nama_jenis' => 'Video', 'deskripsi' => 'Dokumentasi video'],
            ['nama_jenis' => 'Lain-lain', 'deskripsi' => 'Jenis naskah lainnya']
        ];

        foreach ($data as $item) {
            JenisNaskahDinas::create($item);
        }
        
        $this->command->info('Jenis Naskah Dinas seeded successfully! (17 types)');
    }
}
