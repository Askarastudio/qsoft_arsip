<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\Berkas;
use App\Models\PeminjamanArsip;
use App\Services\ReportService;
use App\Services\PdfExportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    protected $reportService;
    protected $pdfService;

    public function __construct(ReportService $reportService, PdfExportService $pdfService)
    {
        $this->reportService = $reportService;
        $this->pdfService = $pdfService;
    }

    // Archive Report Methods
    public function arsipReport()
    {
        $berkas = Berkas::orderBy('nama_berkas')->get();
        
        return view('laporan.arsip', compact('berkas'));
    }

    public function generateArsipReport(Request $request)
    {
        try {
            $filters = $request->only([
                'berkas_id',
                'jenis_naskah_dinas_id',
                'pencipta_arsip_id',
                'start_date',
                'end_date'
            ]);

            $data = $this->reportService->getArsipReportData($filters);
            $berkas = Berkas::orderBy('nama_berkas')->get();

            return view('laporan.arsip', compact('data', 'filters', 'berkas'));
        } catch (\Exception $e) {
            \Log::error('Archive report generation failed', [
                'error' => $e->getMessage(),
                'filters' => $request->all()
            ]);

            return redirect()->back()->with('error', 'Gagal membuat laporan: ' . $e->getMessage());
        }
    }

    public function exportArsipReportPdf(Request $request)
    {
        try {
            $filters = $request->only([
                'berkas_id',
                'jenis_naskah_dinas_id',
                'pencipta_arsip_id',
                'start_date',
                'end_date'
            ]);

            $data = $this->reportService->getArsipReportData($filters);
            $pdf = $this->pdfService->generateArsipReport($data, $filters);

            return $pdf->download('laporan-arsip-' . date('Y-m-d') . '.pdf');
        } catch (\Exception $e) {
            \Log::error('Archive report PDF export failed', [
                'error' => $e->getMessage(),
                'filters' => $request->all()
            ]);

            return redirect()->back()->with('error', 'Gagal export PDF: ' . $e->getMessage());
        }
    }

    // Retention Report Methods
    public function retensiReport()
    {
        $berkas = Berkas::orderBy('nama_berkas')->get();
        
        return view('laporan.retensi', compact('berkas'));
    }

    public function generateRetensiReport(Request $request)
    {
        try {
            $filters = $request->only([
                'status',
                'start_date',
                'end_date',
                'berkas_id'
            ]);

            $data = $this->reportService->getRetensiReportData($filters);
            $berkas = Berkas::orderBy('nama_berkas')->get();

            return view('laporan.retensi', compact('data', 'filters', 'berkas'));
        } catch (\Exception $e) {
            \Log::error('Retention report generation failed', [
                'error' => $e->getMessage(),
                'filters' => $request->all()
            ]);

            return redirect()->back()->with('error', 'Gagal membuat laporan: ' . $e->getMessage());
        }
    }

    public function exportRetensiReportPdf(Request $request)
    {
        try {
            $filters = $request->only([
                'status',
                'start_date',
                'end_date',
                'berkas_id'
            ]);

            $data = $this->reportService->getRetensiReportData($filters);
            $pdf = $this->pdfService->generateRetensiReport($data, $filters);

            return $pdf->download('laporan-retensi-' . date('Y-m-d') . '.pdf');
        } catch (\Exception $e) {
            \Log::error('Retention report PDF export failed', [
                'error' => $e->getMessage(),
                'filters' => $request->all()
            ]);

            return redirect()->back()->with('error', 'Gagal export PDF: ' . $e->getMessage());
        }
    }

    // Borrowing Report Methods
    public function peminjamanReport()
    {
        return view('laporan.peminjaman');
    }

    public function generatePeminjamanReport(Request $request)
    {
        try {
            $filters = $request->only([
                'start_date',
                'end_date',
                'peminjam_nama',
                'status',
                'arsip_id'
            ]);

            $data = $this->reportService->getPeminjamanReportData($filters);

            return view('laporan.peminjaman', compact('data', 'filters'));
        } catch (\Exception $e) {
            \Log::error('Borrowing report generation failed', [
                'error' => $e->getMessage(),
                'filters' => $request->all()
            ]);

            return redirect()->back()->with('error', 'Gagal membuat laporan: ' . $e->getMessage());
        }
    }

    public function exportPeminjamanReportPdf(Request $request)
    {
        try {
            $filters = $request->only([
                'start_date',
                'end_date',
                'peminjam_nama',
                'status',
                'arsip_id'
            ]);

            $data = $this->reportService->getPeminjamanReportData($filters);
            $pdf = $this->pdfService->generatePeminjamanReport($data, $filters);

            return $pdf->download('laporan-peminjaman-' . date('Y-m-d') . '.pdf');
        } catch (\Exception $e) {
            \Log::error('Borrowing report PDF export failed', [
                'error' => $e->getMessage(),
                'filters' => $request->all()
            ]);

            return redirect()->back()->with('error', 'Gagal export PDF: ' . $e->getMessage());
        }
    }
}
