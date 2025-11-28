<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\Berkas;
use App\Models\Gudang;
use App\Models\Rak;
use App\Models\Subrak;
use Illuminate\Http\Request;

class ArsipSearchController extends Controller
{
    public function index()
    {
        $berkas = Berkas::orderBy('nama_berkas')->get();
        $gudang = Gudang::orderBy('nama_gudang')->get();
        
        return view('pencarian-arsip.index', compact('berkas', 'gudang'));
    }

    public function search(Request $request)
    {
        try {
            $query = Arsip::query()->withFullRelations();

            // Apply search filters
            if ($request->filled('nomor_arsip')) {
                $query->searchByCode($request->nomor_arsip);
            }

            if ($request->filled('nama_arsip')) {
                $query->searchByTitle($request->nama_arsip);
            }

            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->filterByDateRange($request->start_date, $request->end_date);
            }

            if ($request->filled('berkas_id')) {
                $query->filterByBerkas($request->berkas_id);
            }

            if ($request->filled('gudang_id') || $request->filled('rak_id') || $request->filled('subrak_id')) {
                $query->filterByLocation(
                    $request->gudang_id,
                    $request->rak_id,
                    $request->subrak_id
                );
            }

            $results = $query->paginate(50);

            return response()->json([
                'success' => true,
                'data' => $results->items(),
                'pagination' => [
                    'current_page' => $results->currentPage(),
                    'last_page' => $results->lastPage(),
                    'per_page' => $results->perPage(),
                    'total' => $results->total(),
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Archive search failed', [
                'error' => $e->getMessage(),
                'filters' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Pencarian gagal: ' . $e->getMessage()
            ], 500);
        }
    }
}
