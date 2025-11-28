<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class PdfExportService
{
    public function generateArsipReport(Collection $data, array $filters)
    {
        $title = 'Laporan Arsip';
        $generatedDate = Carbon::now()->format('d/m/Y H:i:s');
        
        $pdf = Pdf::loadView('laporan.pdf.arsip', [
            'title' => $title,
            'data' => $data,
            'filters' => $filters,
            'generatedDate' => $generatedDate
        ]);

        $pdf->setPaper('a4', 'landscape');
        
        return $pdf;
    }

    public function generateRetensiReport(Collection $data, array $filters)
    {
        $title = 'Laporan Retensi Arsip';
        $generatedDate = Carbon::now()->format('d/m/Y H:i:s');
        
        $pdf = Pdf::loadView('laporan.pdf.retensi', [
            'title' => $title,
            'data' => $data,
            'filters' => $filters,
            'generatedDate' => $generatedDate
        ]);

        $pdf->setPaper('a4', 'landscape');
        
        return $pdf;
    }

    public function generatePeminjamanReport(Collection $data, array $filters)
    {
        $title = 'Laporan Peminjaman Arsip';
        $generatedDate = Carbon::now()->format('d/m/Y H:i:s');
        
        $pdf = Pdf::loadView('laporan.pdf.peminjaman', [
            'title' => $title,
            'data' => $data,
            'filters' => $filters,
            'generatedDate' => $generatedDate
        ]);

        $pdf->setPaper('a4', 'landscape');
        
        return $pdf;
    }

    protected function formatPdfHeader(string $title, array $filters): string
    {
        $header = "<h2 style='text-align: center; margin-bottom: 10px;'>{$title}</h2>";
        
        if (!empty($filters)) {
            $header .= "<div style='margin-bottom: 20px; font-size: 12px;'>";
            $header .= "<strong>Filter:</strong> ";
            
            $filterTexts = [];
            foreach ($filters as $key => $value) {
                if (!empty($value)) {
                    $filterTexts[] = ucfirst(str_replace('_', ' ', $key)) . ": {$value}";
                }
            }
            
            $header .= implode(', ', $filterTexts);
            $header .= "</div>";
        }
        
        return $header;
    }

    protected function formatPdfFooter(int $pageNumber): string
    {
        return "<div style='text-align: center; font-size: 10px;'>Halaman {$pageNumber}</div>";
    }
}
