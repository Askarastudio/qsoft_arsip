<?php

namespace App\Services;

use App\Models\Arsip;
use App\Models\PeminjamanArsip;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class ReportService
{
    public function getArsipReportData(array $filters): Collection
    {
        $query = Arsip::query()->with([
            'berkas.subrak.rak.gudang',
            'jenisNaskahDinas',
            'pencipta',
            'creator'
        ]);

        $this->applyArsipFilters($query, $filters);

        return $query->get();
    }

    public function getRetensiReportData(array $filters): Collection
    {
        $query = Arsip::query()->with([
            'berkas',
            'jenisNaskahDinas',
            'pencipta'
        ])->whereNotNull('retensi');

        $this->applyRetensiFilters($query, $filters);

        $data = $query->get();

        // Calculate retention status for each archive
        $data = $data->map(function ($arsip) {
            $retensiData = $this->calculateRetensiStatus($arsip);
            $arsip->retention_due_date = $retensiData['retention_due_date'];
            $arsip->retention_status = $retensiData['retention_status'];
            $arsip->days_until_due = $retensiData['days_until_due'];
            return $arsip;
        });

        // Apply status filter after calculation
        if (!empty($filters['status'])) {
            $data = $data->filter(function ($arsip) use ($filters) {
                return $arsip->retention_status === $filters['status'];
            });
        }

        return $data;
    }

    public function getPeminjamanReportData(array $filters): Collection
    {
        $query = PeminjamanArsip::query()->with([
            'arsip.berkas',
            'creator',
            'returner'
        ]);

        $this->applyPeminjamanFilters($query, $filters);

        return $query->get();
    }

    protected function applyArsipFilters(Builder $query, array $filters): Builder
    {
        if (!empty($filters['berkas_id'])) {
            $query->where('berkas_id', $filters['berkas_id']);
        }

        if (!empty($filters['jenis_naskah_dinas_id'])) {
            $query->where('jenis_naskah_dinas_id', $filters['jenis_naskah_dinas_id']);
        }

        if (!empty($filters['pencipta_arsip_id'])) {
            $query->where('pencipta_arsip_id', $filters['pencipta_arsip_id']);
        }

        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $query->whereBetween('tanggal_arsip', [
                $filters['start_date'],
                $filters['end_date']
            ]);
        }

        return $query;
    }

    protected function applyRetensiFilters(Builder $query, array $filters): Builder
    {
        if (!empty($filters['berkas_id'])) {
            $query->where('berkas_id', $filters['berkas_id']);
        }

        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $query->whereBetween('tanggal_arsip', [
                $filters['start_date'],
                $filters['end_date']
            ]);
        }

        // Note: Status filtering is applied after calculation in getRetensiReportData
        return $query;
    }

    protected function applyPeminjamanFilters(Builder $query, array $filters): Builder
    {
        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $query->whereBetween('tanggal_pinjam', [
                $filters['start_date'],
                $filters['end_date']
            ]);
        }

        if (!empty($filters['peminjam_nama'])) {
            $query->where('peminjam_nama', 'LIKE', '%' . $filters['peminjam_nama'] . '%');
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['arsip_id'])) {
            $query->where('arsip_id', $filters['arsip_id']);
        }

        return $query;
    }

    public function calculateRetensiStatus(Arsip $arsip): array
    {
        $creationDate = Carbon::parse($arsip->tanggal_arsip ?? $arsip->created_at);
        $retentionPeriod = $arsip->retensi; // in years
        
        $retentionDueDate = $creationDate->copy()->addYears($retentionPeriod);
        $now = Carbon::now();
        
        $daysUntilDue = $now->diffInDays($retentionDueDate, false);
        $status = $daysUntilDue < 0 ? 'Jatuh Tempo' : 'Aktif';

        return [
            'retention_period' => $retentionPeriod,
            'creation_date' => $creationDate,
            'retention_due_date' => $retentionDueDate,
            'retention_status' => $status,
            'days_until_due' => (int) $daysUntilDue,
        ];
    }
}
