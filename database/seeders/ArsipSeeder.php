<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Arsip;
use App\Models\Berkas;
use App\Models\JenisNaskahDinas;
use App\Models\PenciptaArsip;

class ArsipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil data referensi
        $berkasList = Berkas::all();
        $jenisNaskahList = JenisNaskahDinas::all();
        $penciptaList = PenciptaArsip::all();

        if ($berkasList->isEmpty() || $jenisNaskahList->isEmpty() || $penciptaList->isEmpty()) {
            $this->command->warn('Pastikan data Berkas, Jenis Naskah Dinas, dan Pencipta Arsip sudah ada!');
            return;
        }

        $mediaArsip = ['Kertas', 'Digital', 'Video', 'Audio', 'Foto'];
        $tingkatPerkembangan = ['Asli', 'Copy', 'Tembusan'];

        $arsipData = [];

        // Generate 50 sample arsip
        for ($i = 1; $i <= 50; $i++) {
            $berkas = $berkasList->random();
            $jenisNaskah = $jenisNaskahList->random();
            $pencipta = $penciptaList->random();
            $tahun = rand(2020, 2024);
            $bulan = str_pad(rand(1, 12), 2, '0', STR_PAD_LEFT);
            $hari = str_pad(rand(1, 28), 2, '0', STR_PAD_LEFT);

            $arsipData[] = [
                'berkas_id' => $berkas->id,
                'nomor_arsip' => sprintf('%03d/%s/%s/%d', $i, $jenisNaskah->kode_jenis ?? 'DOC', $pencipta->kode_bagian ?? 'UM', $tahun),
                'nama_arsip' => $this->generateNamaArsip($jenisNaskah->nama_jenis, $i),
                'jenis_naskah_dinas_id' => $jenisNaskah->id,
                'tanggal_arsip' => "$tahun-$bulan-$hari",
                'perihal' => $this->generatePerihal($jenisNaskah->nama_jenis),
                'pencipta_arsip_id' => $pencipta->id,
                'unit_pengolah' => $pencipta->nama_bagian,
                'kode_klasifikasi' => $berkas->instrument->kode_klasifikasi ?? '000',
                'tingkat_perkembangan' => $tingkatPerkembangan[array_rand($tingkatPerkembangan)],
                'media_arsip' => $mediaArsip[array_rand($mediaArsip)],
                'jumlah' => rand(1, 5),
                'retensi' => rand(2, 10),
                'keterangan' => rand(0, 1) ? 'Arsip ' . $jenisNaskah->nama_jenis . ' tahun ' . $tahun : null,
                'lokasi_file' => rand(0, 1) ? "/storage/arsip/$tahun/" . sprintf('%03d', $i) . '.pdf' : null,
                'created_by' => 1,
                'created_at' => now()->subDays(rand(1, 365)),
                'updated_at' => now()->subDays(rand(0, 30)),
            ];
        }

        // Insert data
        foreach ($arsipData as $data) {
            Arsip::create($data);
        }

        // Update jumlah_arsip di tabel berkas
        foreach ($berkasList as $berkas) {
            $jumlah = Arsip::where('berkas_id', $berkas->id)->count();
            $berkas->update(['jumlah_arsip' => $jumlah]);
        }

        $this->command->info('50 sample arsip berhasil dibuat!');
        $this->command->info('Jumlah arsip di setiap berkas telah diupdate.');
    }

    private function generateNamaArsip($namaJenis, $index)
    {
        $templates = [
            'Surat' => [
                'Surat Permohonan Izin Kegiatan',
                'Surat Undangan Rapat Koordinasi',
                'Surat Pemberitahuan Kegiatan',
                'Surat Pengantar Dokumen',
                'Surat Keterangan',
            ],
            'Surat Keputusan' => [
                'SK Pengangkatan Pegawai',
                'SK Pemberhentian Pegawai',
                'SK Penetapan Tim Kerja',
                'SK Pembentukan Panitia',
                'SK Mutasi Pegawai',
            ],
            'Nota Dinas' => [
                'Nota Dinas Permintaan Data',
                'Nota Dinas Koordinasi Kegiatan',
                'Nota Dinas Laporan Pelaksanaan',
                'Nota Dinas Usulan Program',
                'Nota Dinas Evaluasi',
            ],
            'Laporan' => [
                'Laporan Kegiatan Bulanan',
                'Laporan Keuangan Triwulan',
                'Laporan Pelaksanaan Program',
                'Laporan Evaluasi Kinerja',
                'Laporan Tahunan',
            ],
            'Berita Acara' => [
                'Berita Acara Serah Terima',
                'Berita Acara Rapat',
                'Berita Acara Pemeriksaan',
                'Berita Acara Pelaksanaan Kegiatan',
                'Berita Acara Pemusnahan Arsip',
            ],
        ];

        if (isset($templates[$namaJenis])) {
            $template = $templates[$namaJenis][array_rand($templates[$namaJenis])];
            return $template . ' ' . ($index % 10 + 1);
        }

        return $namaJenis . ' Nomor ' . $index;
    }

    private function generatePerihal($namaJenis)
    {
        $perihals = [
            'Surat' => 'Perihal permohonan dan pemberitahuan terkait kegiatan operasional',
            'Surat Keputusan' => 'Perihal penetapan dan pengangkatan dalam struktur organisasi',
            'Nota Dinas' => 'Perihal koordinasi dan komunikasi internal antar unit',
            'Laporan' => 'Perihal pertanggungjawaban pelaksanaan kegiatan dan program',
            'Berita Acara' => 'Perihal dokumentasi pelaksanaan kegiatan resmi',
            'SPPD' => 'Perihal perjalanan dinas pegawai',
            'Edaran' => 'Perihal pemberitahuan kebijakan kepada seluruh unit',
        ];

        foreach ($perihals as $key => $value) {
            if (stripos($namaJenis, $key) !== false) {
                return $value;
            }
        }

        return 'Perihal ' . strtolower($namaJenis) . ' dalam rangka pelaksanaan tugas dan fungsi';
    }
}
