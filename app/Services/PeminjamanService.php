<?php

namespace App\Services;

use App\Models\PeminjamanArsip;
use App\Models\Arsip;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeminjamanService
{
    /**
     * Create a new borrowing transaction
     */
    public function createBorrowing(array $data): PeminjamanArsip
    {
        return DB::transaction(function () use ($data) {
            try {
                // Validate arsip is available
                $arsip = Arsip::findOrFail($data['arsip_id']);
                
                if ($arsip->status_peminjaman !== 'Tersedia') {
                    throw new \Exception("Arsip tidak tersedia untuk dipinjam. Status saat ini: {$arsip->status_peminjaman}");
                }

                // Create peminjaman record
                $peminjaman = PeminjamanArsip::create([
                    'arsip_id' => $data['arsip_id'],
                    'peminjam_nama' => $data['peminjam_nama'],
                    'peminjam_unit' => $data['peminjam_unit'],
                    'tanggal_pinjam' => $data['tanggal_pinjam'],
                    'keterangan' => $data['keterangan'] ?? null,
                    'status' => 'Dipinjam',
                    'created_by' => Auth::id(),
                ]);

                // Update arsip status
                $arsip->update(['status_peminjaman' => 'Dipinjam']);

                \Log::info('Peminjaman created successfully', [
                    'peminjaman_id' => $peminjaman->id,
                    'arsip_id' => $arsip->id,
                    'user_id' => Auth::id()
                ]);

                return $peminjaman;
            } catch (\Exception $e) {
                \Log::error('Failed to create peminjaman', [
                    'error' => $e->getMessage(),
                    'data' => $data,
                    'user_id' => Auth::id()
                ]);
                throw $e;
            }
        });
    }

    /**
     * Process return of borrowed archive
     */
    public function processReturn(PeminjamanArsip $peminjaman, array $data): bool
    {
        return DB::transaction(function () use ($peminjaman, $data) {
            try {
                // Validate peminjaman is still active
                if ($peminjaman->status !== 'Dipinjam') {
                    throw new \Exception("Peminjaman sudah diproses sebelumnya");
                }

                // Validate return date
                $tanggalKembali = Carbon::parse($data['tanggal_kembali']);
                $tanggalPinjam = Carbon::parse($peminjaman->tanggal_pinjam);
                
                if ($tanggalKembali->lt($tanggalPinjam)) {
                    throw new \Exception("Tanggal kembali harus sama atau setelah tanggal pinjam");
                }

                // Update peminjaman record
                $peminjaman->update([
                    'tanggal_kembali' => $data['tanggal_kembali'],
                    'keterangan_kembali' => $data['keterangan_kembali'] ?? null,
                    'status' => 'Dikembalikan',
                    'returned_by' => Auth::id(),
                ]);

                // Update arsip status
                $peminjaman->arsip->update(['status_peminjaman' => 'Tersedia']);

                \Log::info('Peminjaman returned successfully', [
                    'peminjaman_id' => $peminjaman->id,
                    'arsip_id' => $peminjaman->arsip_id,
                    'user_id' => Auth::id()
                ]);

                return true;
            } catch (\Exception $e) {
                \Log::error('Failed to process return', [
                    'error' => $e->getMessage(),
                    'peminjaman_id' => $peminjaman->id,
                    'user_id' => Auth::id()
                ]);
                throw $e;
            }
        });
    }

    /**
     * Mark archive as lost
     */
    public function markAsLost(PeminjamanArsip $peminjaman): bool
    {
        return DB::transaction(function () use ($peminjaman) {
            try {
                // Validate peminjaman is still active
                if ($peminjaman->status !== 'Dipinjam') {
                    throw new \Exception("Peminjaman sudah diproses sebelumnya");
                }

                // Update peminjaman status
                $peminjaman->update([
                    'status' => 'Hilang',
                    'returned_by' => Auth::id(),
                ]);

                // Update arsip status
                $peminjaman->arsip->update(['status_peminjaman' => 'Hilang']);

                \Log::warning('Arsip marked as lost', [
                    'peminjaman_id' => $peminjaman->id,
                    'arsip_id' => $peminjaman->arsip_id,
                    'user_id' => Auth::id()
                ]);

                return true;
            } catch (\Exception $e) {
                \Log::error('Failed to mark as lost', [
                    'error' => $e->getMessage(),
                    'peminjaman_id' => $peminjaman->id,
                    'user_id' => Auth::id()
                ]);
                throw $e;
            }
        });
    }

    /**
     * Calculate duration of borrowing in days
     */
    public function calculateDuration(PeminjamanArsip $peminjaman): int
    {
        if ($peminjaman->tanggal_kembali) {
            return $peminjaman->tanggal_pinjam->diffInDays($peminjaman->tanggal_kembali);
        }
        
        return $peminjaman->tanggal_pinjam->diffInDays(Carbon::now());
    }

    /**
     * Get statistics for dashboard
     */
    public function getStatistics(): array
    {
        return [
            'total_dipinjam' => PeminjamanArsip::active()->count(),
            'total_dikembalikan' => PeminjamanArsip::returned()->count(),
            'total_hilang' => PeminjamanArsip::lost()->count(),
            'recent_activities' => PeminjamanArsip::with(['arsip', 'creator'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get(),
        ];
    }

    /**
     * Get borrowing history for an archive
     */
    public function getBorrowingHistory(Arsip $arsip)
    {
        return PeminjamanArsip::where('arsip_id', $arsip->id)
            ->with(['creator', 'returner'])
            ->orderBy('tanggal_pinjam', 'desc')
            ->get();
    }
}
