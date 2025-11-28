<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\Berkas;
use App\Models\JenisNaskahDinas;
use App\Models\PenciptaArsip;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ArsipController extends Controller
{
    public function index(Request $request)
    {
        $berkas = Berkas::orderBy('nama_berkas')->get();
        $jenisNaskah = JenisNaskahDinas::orderBy('nama_jenis')->get();
        $pencipta = PenciptaArsip::orderBy('nama_bagian')->get();
        
        return view('arsip.index', compact('berkas', 'jenisNaskah', 'pencipta'));
    }

    public function data(Request $request)
    {
        $query = Arsip::with(['berkas', 'jenisNaskahDinas', 'pencipta']);

        // Apply filters
        if ($request->filled('berkas_id')) {
            $query->where('berkas_id', $request->berkas_id);
        }
        if ($request->filled('jenis_naskah_dinas_id')) {
            $query->where('jenis_naskah_dinas_id', $request->jenis_naskah_dinas_id);
        }
        if ($request->filled('pencipta_arsip_id')) {
            $query->where('pencipta_arsip_id', $request->pencipta_arsip_id);
        }

        return DataTables::of($query)
            ->addColumn('berkas_nama', function ($arsip) {
                return $arsip->berkas->nama_berkas ?? '-';
            })
            ->addColumn('jenis_naskah', function ($arsip) {
                return $arsip->jenisNaskahDinas->nama_naskah ?? '-';
            })
            ->addColumn('pencipta_nama', function ($arsip) {
                return $arsip->pencipta->nama_bagian ?? '-';
            })
            ->addColumn('action', function ($arsip) {
                return '
                    <div class="btn-group" role="group">
                        <a href="' . route('arsip.show', $arsip->id) . '" class="btn btn-sm btn-info" title="Detail">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="' . route('arsip.edit', $arsip->id) . '" class="btn btn-sm btn-warning" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="deleteData(' . $arsip->id . ')" title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function create()
    {
        $berkas = Berkas::orderBy('nama_berkas')->get();
        $jenisNaskah = JenisNaskahDinas::orderBy('nama_jenis')->get();
        $pencipta = PenciptaArsip::orderBy('nama_bagian')->get();
        
        return view('arsip.create', compact('berkas', 'jenisNaskah', 'pencipta'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'berkas_id' => 'required|exists:berkas,id',
            'nomor_arsip' => 'required|string|max:100',
            'nama_arsip' => 'required|string|max:500',
            'jenis_naskah_dinas_id' => 'nullable|exists:jenis_naskah_dinas,id',
            'tanggal_arsip' => 'nullable|date',
            'perihal' => 'nullable|string',
            'pencipta_arsip_id' => 'nullable|exists:pencipta_arsip,id',
            'unit_pengolah' => 'nullable|string|max:255',
            'kode_klasifikasi' => 'nullable|string|max:50',
            'tingkat_perkembangan' => 'nullable|string|max:50',
            'media_arsip' => 'nullable|string|max:100',
            'jumlah' => 'nullable|integer|min:1',
            'retensi' => 'nullable|integer|min:0',
            'keterangan' => 'nullable|string',
            'file_upload' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,gif|max:10240',
            'file_url' => 'nullable|url|max:500',
        ]);

        try {
            // Handle file upload
            if ($request->hasFile('file_upload')) {
                $fileService = new \App\Services\FileUploadService();
                $validated['lokasi_file'] = $fileService->upload($request->file('file_upload'));
            }

            $validated['created_by'] = auth()->id();
            
            Arsip::create($validated);

            // Update jumlah arsip di berkas
            $berkas = Berkas::find($validated['berkas_id']);
            $berkas->jumlah_arsip = $berkas->arsip()->count();
            $berkas->save();

            return redirect()->route('arsip.index')->with('success', 'Arsip berhasil ditambahkan');
        } catch (\Exception $e) {
            \Log::error('Arsip store failed', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan arsip: ' . $e->getMessage());
        }
    }

    public function show(Arsip $arsip)
    {
        $arsip->load(['berkas', 'jenisNaskahDinas', 'pencipta']);
        
        return view('arsip.show', compact('arsip'));
    }

    public function edit(Arsip $arsip)
    {
        $berkas = Berkas::orderBy('nama_berkas')->get();
        $jenisNaskah = JenisNaskahDinas::orderBy('nama_jenis')->get();
        $pencipta = PenciptaArsip::orderBy('nama_bagian')->get();
        
        return view('arsip.edit', compact('arsip', 'berkas', 'jenisNaskah', 'pencipta'));
    }

    public function update(Request $request, Arsip $arsip)
    {
        $validated = $request->validate([
            'berkas_id' => 'required|exists:berkas,id',
            'nomor_arsip' => 'required|string|max:100',
            'nama_arsip' => 'required|string|max:500',
            'jenis_naskah_dinas_id' => 'nullable|exists:jenis_naskah_dinas,id',
            'tanggal_arsip' => 'nullable|date',
            'perihal' => 'nullable|string',
            'pencipta_arsip_id' => 'nullable|exists:pencipta_arsip,id',
            'unit_pengolah' => 'nullable|string|max:255',
            'kode_klasifikasi' => 'nullable|string|max:50',
            'tingkat_perkembangan' => 'nullable|string|max:50',
            'media_arsip' => 'nullable|string|max:100',
            'jumlah' => 'nullable|integer|min:1',
            'retensi' => 'nullable|integer|min:0',
            'keterangan' => 'nullable|string',
            'file_upload' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,gif|max:10240',
            'file_url' => 'nullable|url|max:500',
        ]);

        try {
            // Handle file upload and replacement
            if ($request->hasFile('file_upload')) {
                $fileService = new \App\Services\FileUploadService();
                
                // Delete old file if exists
                if ($arsip->lokasi_file) {
                    $fileService->delete($arsip->lokasi_file);
                }
                
                // Upload new file
                $validated['lokasi_file'] = $fileService->upload($request->file('file_upload'));
            }

            $validated['updated_by'] = auth()->id();
            
            $oldBerkasId = $arsip->berkas_id;
            $arsip->update($validated);

            // Update jumlah arsip di berkas lama dan baru jika berkas berubah
            if ($oldBerkasId != $validated['berkas_id']) {
                $oldBerkas = Berkas::find($oldBerkasId);
                if ($oldBerkas) {
                    $oldBerkas->jumlah_arsip = $oldBerkas->arsip()->count();
                    $oldBerkas->save();
                }
            }
            
            $newBerkas = Berkas::find($validated['berkas_id']);
            $newBerkas->jumlah_arsip = $newBerkas->arsip()->count();
            $newBerkas->save();

            return redirect()->route('arsip.index')->with('success', 'Arsip berhasil diperbarui');
        } catch (\Exception $e) {
            \Log::error('Arsip update failed', [
                'user_id' => auth()->id(),
                'arsip_id' => $arsip->id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui arsip: ' . $e->getMessage());
        }
    }

    public function destroy(Arsip $arsip)
    {
        try {
            // Check if arsip has borrowing history
            if ($arsip->peminjaman()->count() > 0) {
                return redirect()->route('arsip.index')
                    ->with('error', 'Arsip tidak dapat dihapus karena memiliki riwayat peminjaman');
            }
            
            $berkasId = $arsip->berkas_id;
            $lokasiFile = $arsip->lokasi_file;
            
            // Delete the arsip record
            $arsip->delete();
            
            // Delete associated file if exists
            if ($lokasiFile) {
                $fileService = new \App\Services\FileUploadService();
                $deleted = $fileService->delete($lokasiFile);
                
                if (!$deleted) {
                    \Log::warning('File deletion failed during arsip destroy', [
                        'arsip_id' => $arsip->id,
                        'file_path' => $lokasiFile
                    ]);
                }
            }
            
            // Update jumlah arsip di berkas
            $berkas = Berkas::find($berkasId);
            if ($berkas) {
                $berkas->jumlah_arsip = $berkas->arsip()->count();
                $berkas->save();
            }
            
            return redirect()->route('arsip.index')->with('success', 'Arsip berhasil dihapus');
        } catch (\Exception $e) {
            \Log::error('Arsip destroy failed', [
                'arsip_id' => $arsip->id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->route('arsip.index')->with('error', 'Gagal menghapus arsip: ' . $e->getMessage());
        }
    }

    public function download(Arsip $arsip)
    {
        try {
            // Check if file exists
            if (!$arsip->lokasi_file) {
                return redirect()->back()->with('error', 'File tidak ditemukan');
            }

            $fileService = new \App\Services\FileUploadService();
            
            if (!$fileService->exists($arsip->lokasi_file)) {
                return redirect()->back()->with('error', 'File tidak ditemukan di server');
            }

            // Download file
            return \Storage::disk('public')->download($arsip->lokasi_file, basename($arsip->lokasi_file));
        } catch (\Exception $e) {
            \Log::error('File download failed', [
                'user_id' => auth()->id(),
                'arsip_id' => $arsip->id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()->with('error', 'Gagal mengunduh file: ' . $e->getMessage());
        }
    }

    public function preview(Arsip $arsip)
    {
        try {
            // Check if file exists
            if (!$arsip->lokasi_file) {
                return redirect()->back()->with('error', 'File tidak ditemukan');
            }

            $fileService = new \App\Services\FileUploadService();
            
            if (!$fileService->exists($arsip->lokasi_file)) {
                return redirect()->back()->with('error', 'File tidak ditemukan di server');
            }

            // Get file extension
            $extension = strtolower(pathinfo($arsip->lokasi_file, PATHINFO_EXTENSION));
            
            // Only allow preview for PDF and images
            $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png', 'gif'];
            
            if (!in_array($extension, $allowedExtensions)) {
                return redirect()->back()->with('error', 'Preview hanya tersedia untuk file PDF dan gambar');
            }

            // Get file URL
            $fileUrl = $fileService->getUrl($arsip->lokasi_file);
            
            // Return inline response
            return response()->file(storage_path('app/public/' . $arsip->lokasi_file));
        } catch (\Exception $e) {
            \Log::error('File preview failed', [
                'user_id' => auth()->id(),
                'arsip_id' => $arsip->id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()->with('error', 'Gagal menampilkan preview: ' . $e->getMessage());
        }
    }
}
