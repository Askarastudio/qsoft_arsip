<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PeminjamanArsip;
use App\Models\Arsip;
use App\Models\User;
use Carbon\Carbon;

class PeminjamanArsipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $arsips = Arsip::all();
        $users = User::all();

        if ($arsips->isEmpty() || $users->isEmpty()) {
            $this->command->warn('Tidak ada data arsip atau user. Seeder dibatalkan.');
            return;
        }

        $peminjamNames = [
            'Ahmad Fauzi',
            'Siti Nurhaliza',
            'Budi Santoso',
            'Dewi Lestari',
            'Eko Prasetyo',
            'Fitri Handayani',
            'Gunawan Wijaya',
            'Hesti Purnamasari',
            'Indra Kusuma',
            'Joko Widodo',
            'Kartika Sari',
            'Lukman Hakim',
            'Maya Sari',
            'Nugroho Adi',
            'Olivia Tan',
        ];

        $units = [
            'Bagian Umum',
            'Bagian Humas',
            'Bagian Persidangan',
            'Bagian Keuangan',
            'Bagian Kepegawaian',
            'Bagian Perencanaan',
            'Bagian Hukum',
            'Bagian IT',
        ];

        $keteranganTemplates = [
            'Untuk keperluan rapat koordinasi',
            'Diperlukan untuk audit internal',
            'Referensi penyusunan laporan',
            'Keperluan penelitian',
            'Verifikasi data historis',
            'Keperluan administrasi',
            'Untuk arsip duplikat',
            'Keperluan legal',
        ];

        $keteranganKembaliTemplates = [
            'Arsip dikembalikan dalam kondisi baik',
            'Sudah selesai digunakan',
            'Dokumen sudah difotokopi',
            'Arsip lengkap dan tidak ada kerusakan',
            'Terima kasih atas peminjamannya',
        ];

        $statuses = ['Dipinjam', 'Dikembalikan', 'Hilang'];
        $statusWeights = [40, 55, 5]; // 40% Dipinjam, 55% Dikembalikan, 5% Hilang

        $this->command->info('Membuat data peminjaman arsip...');

        // Create 30 peminjaman records
        for ($i = 0; $i < 30; $i++) {
            $arsip = $arsips->random();
            $user = $users->random();
            
            // Random date within last 6 months
            $tanggalPinjam = Carbon::now()->subDays(rand(1, 180));
            
            // Weighted random status
            $rand = rand(1, 100);
            if ($rand <= 40) {
                $status = 'Dipinjam';
            } elseif ($rand <= 95) {
                $status = 'Dikembalikan';
            } else {
                $status = 'Hilang';
            }

            $data = [
                'arsip_id' => $arsip->id,
                'peminjam_nama' => $peminjamNames[array_rand($peminjamNames)],
                'peminjam_unit' => $units[array_rand($units)],
                'tanggal_pinjam' => $tanggalPinjam,
                'keterangan' => $keteranganTemplates[array_rand($keteranganTemplates)],
                'status' => $status,
                'created_by' => $user->id,
                'created_at' => $tanggalPinjam,
            ];

            // If returned or lost, add return date and info
            if ($status === 'Dikembalikan') {
                $tanggalKembali = $tanggalPinjam->copy()->addDays(rand(1, 30));
                $data['tanggal_kembali'] = $tanggalKembali;
                $data['keterangan_kembali'] = $keteranganKembaliTemplates[array_rand($keteranganKembaliTemplates)];
                $data['returned_by'] = $user->id;
                $data['updated_at'] = $tanggalKembali;
            } elseif ($status === 'Hilang') {
                $data['returned_by'] = $user->id;
                $data['updated_at'] = $tanggalPinjam->copy()->addDays(rand(30, 60));
            } else {
                $data['updated_at'] = $tanggalPinjam;
            }

            PeminjamanArsip::create($data);
        }

        $this->command->info('Seeder PeminjamanArsip selesai! 30 data peminjaman berhasil dibuat.');
    }
}
