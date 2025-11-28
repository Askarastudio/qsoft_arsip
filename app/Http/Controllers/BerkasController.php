<?php

namespace App\Http\Controllers;

use App\Models\Berkas;
use App\Models\PenciptaArsip;
use App\Models\InstrumentKlasifikasi;
use App\Models\Gudang;
use App\Models\Rak;
use App\Models\Subrak;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BerkasController extends Controller
{
    public function index()
    {
        $pencipta = PenciptaArsip::orderBy('nama_bagian')->get();
        $years = range(date('Y'), 2015);
        
        return view('berkas.index', compact('pencipta', 'years'));
    }

    public function data(Request $request)
    {
        $query = Berkas::with(['pencipta', 'instrument', 'subrak.rak.gudang']);

        // Apply filters
        if ($request->filled('tahun_closed_file')) {
            $query->where('tahun_closed_file', $request->tahun_closed_file);
        }
        if ($request->filled('kategori_arsip')) {
            $query->where('kategori_arsip', $request->kategori_arsip);
        }
        if ($request->filled('status_berkas')) {
            $query->where('status_berkas', $request->status_berkas);
        }
        if ($request->filled('pencipta_arsip_id')) {
            $query->where('pencipta_arsip_id', $request->pencipta_arsip_id);
        }

        return DataTables::of($query)
            ->addColumn('pencipta_nama', function ($berkas) {
                return $berkas->pencipta->nama_bagian ?? '-';
            })
            ->addColumn('kode_klasifikasi', function ($berkas) {
                return $berkas->instrument->kode_klasifikasi ?? '-';
            })
            ->addColumn('lokasi', function ($berkas) {
                if ($berkas->subrak) {
                    $gudang = $berkas->subrak->rak->gudang->nama_gudang ?? '';
                    $rak = $berkas->subrak->rak->nama_rak ?? '';
                    $subrak = $berkas->subrak->nama_subrak ?? '';
                    return "{$gudang} > {$rak} > {$subrak}";
                }
                return '-';
            })
            ->addColumn('action', function ($berkas) {
                return '
                    <div class="btn-group" role="group">
                        <a href="' . route('berkas.show', $berkas->id) . '" class="btn btn-sm btn-info" title="Detail">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="' . route('berkas.edit', $berkas->id) . '" class="btn btn-sm btn-warning" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="deleteData(' . $berkas->id . ')" title="Hapus">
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
        $pencipta = PenciptaArsip::orderBy('nama_bagian')->get();
        $instrument = InstrumentKlasifikasi::orderBy('kode_klasifikasi')->get();
        $gudang = Gudang::orderBy('nama_gudang')->get();
        
        return view('berkas.create', compact('pencipta', 'instrument', 'gudang'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_berkas' => 'required|string|max:500',
            'pencipta_arsip_id' => 'required|exists:pencipta_arsip,id',
            'nomor_berkas' => 'required|string|max:100',
            'instrument_id' => 'required|exists:instrument_klasifikasi,id',
            'uraian_informasi' => 'required|string',
            'kurun_waktu' => 'nullable|string|max:50',
            'tahun_closed_file' => 'nullable|integer|min:1900|max:' . (date('Y') + 10),
            'tingkat_perkembangan' => 'nullable|string|max:50',
            'hak_akses' => 'nullable|string|max:50',
            'retensi_aktif' => 'nullable|integer|min:0',
            'retensi_inaktif' => 'nullable|integer|min:0',
            'ket_jra' => 'nullable|string|max:100',
            'kategori_arsip' => 'nullable|string|max:50',
            'keterangan' => 'nullable|string',
            'status_berkas' => 'required|in:Open,Closed,Dipindahkan,Dimusnahkan',
            'waktu_pemindahan' => 'nullable|date',
            'tujuan_uk' => 'nullable|string|max:255',
            'waktu_penilaian' => 'nullable|date',
            'subrak_id' => 'nullable|exists:subrak,id',
            'alih_media' => 'nullable|string|max:100',
        ]);

        $validated['created_by'] = auth()->id();
        
        Berkas::create($validated);

        return redirect()->route('berkas.index')->with('success', 'Berkas berhasil ditambahkan');
    }

    public function show(Berkas $berkas)
    {
        $berkas->load(['pencipta', 'instrument', 'subrak.rak.gudang', 'arsip']);
        
        return view('berkas.show', compact('berkas'));
    }

    public function edit(Berkas $berkas)
    {
        $pencipta = PenciptaArsip::orderBy('nama_bagian')->get();
        $instrument = InstrumentKlasifikasi::orderBy('kode_klasifikasi')->get();
        $gudang = Gudang::orderBy('nama_gudang')->get();
        
        // Get rak and subrak if exists
        $rak = [];
        $subrak = [];
        if ($berkas->subrak_id) {
            $selectedSubrak = Subrak::find($berkas->subrak_id);
            if ($selectedSubrak) {
                $rak = Rak::where('gudang_id', $selectedSubrak->rak->gudang_id)->get();
                $subrak = Subrak::where('rak_id', $selectedSubrak->rak_id)->get();
            }
        }
        
        return view('berkas.edit', compact('berkas', 'pencipta', 'instrument', 'gudang', 'rak', 'subrak'));
    }

    public function update(Request $request, Berkas $berkas)
    {
        $validated = $request->validate([
            'nama_berkas' => 'required|string|max:500',
            'pencipta_arsip_id' => 'required|exists:pencipta_arsip,id',
            'nomor_berkas' => 'required|string|max:100',
            'instrument_id' => 'required|exists:instrument_klasifikasi,id',
            'uraian_informasi' => 'required|string',
            'kurun_waktu' => 'nullable|string|max:50',
            'tahun_closed_file' => 'nullable|integer|min:1900|max:' . (date('Y') + 10),
            'tingkat_perkembangan' => 'nullable|string|max:50',
            'hak_akses' => 'nullable|string|max:50',
            'retensi_aktif' => 'nullable|integer|min:0',
            'retensi_inaktif' => 'nullable|integer|min:0',
            'ket_jra' => 'nullable|string|max:100',
            'kategori_arsip' => 'nullable|string|max:50',
            'keterangan' => 'nullable|string',
            'status_berkas' => 'required|in:Open,Closed,Dipindahkan,Dimusnahkan',
            'waktu_pemindahan' => 'nullable|date',
            'tujuan_uk' => 'nullable|string|max:255',
            'waktu_penilaian' => 'nullable|date',
            'subrak_id' => 'nullable|exists:subrak,id',
            'alih_media' => 'nullable|string|max:100',
        ]);

        $validated['updated_by'] = auth()->id();
        
        $berkas->update($validated);

        return redirect()->route('berkas.index')->with('success', 'Berkas berhasil diperbarui');
    }

    public function destroy(Berkas $berkas)
    {
        try {
            $berkas->delete();
            return redirect()->route('berkas.index')->with('success', 'Berkas berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('berkas.index')->with('error', 'Gagal menghapus berkas: ' . $e->getMessage());
        }
    }

    // AJAX Methods for cascading dropdowns
    public function getRakByGudang($gudangId)
    {
        $rak = Rak::where('gudang_id', $gudangId)->orderBy('nama_rak')->get();
        return response()->json($rak);
    }

    public function getSubrakByRak($rakId)
    {
        $subrak = Subrak::where('rak_id', $rakId)->orderBy('nama_subrak')->get();
        return response()->json($subrak);
    }

    // AJAX Method to get instrument details
    public function getInstrumentDetails($instrumentId)
    {
        $instrument = InstrumentKlasifikasi::find($instrumentId);
        if ($instrument) {
            return response()->json([
                'hak_akses' => $instrument->hak_akses,
                'retensi_aktif' => $instrument->retensi_aktif,
                'retensi_inaktif' => $instrument->retensi_inaktif,
                'ket_jra' => $instrument->keterangan_akhir,
            ]);
        }
        return response()->json(['error' => 'Not found'], 404);
    }
}
