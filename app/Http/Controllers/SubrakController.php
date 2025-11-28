<?php

namespace App\Http\Controllers;

use App\Models\Subrak;
use App\Models\Gudang;
use App\Models\Rak;
use Illuminate\Http\Request;

class SubrakController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin,petugas']);
    }
    
    public function index()
    {
        $items = Subrak::with(['rak.gudang'])->orderBy('nama_subrak', 'asc')->get();
        return view('subrak.index', compact('items'));
    }

    public function create()
    {
        $gudangs = Gudang::orderBy('nama_gudang')->get();
        return view('subrak.create', compact('gudangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'rak_id' => 'required|exists:rak,id',
            'nama_subrak' => 'required|string|max:100',
            'kode_label' => 'nullable|string|max:50',
            'keterangan' => 'nullable|string',
        ]);
        
        Subrak::create($validated);
        
        return redirect()->route('subrak.index')
            ->with('success', 'Subrak berhasil ditambahkan!');
    }

    public function edit(Subrak $subrak)
    {
        $gudangs = Gudang::orderBy('nama_gudang')->get();
        $raks = Rak::where('gudang_id', $subrak->rak->gudang_id)->orderBy('nama_rak')->get();
        return view('subrak.edit', compact('subrak', 'gudangs', 'raks'));
    }

    public function update(Request $request, Subrak $subrak)
    {
        $validated = $request->validate([
            'rak_id' => 'required|exists:rak,id',
            'nama_subrak' => 'required|string|max:100',
            'kode_label' => 'nullable|string|max:50',
            'keterangan' => 'nullable|string',
        ]);
        
        $subrak->update($validated);
        
        return redirect()->route('subrak.index')
            ->with('success', 'Subrak berhasil diupdate!');
    }

    public function destroy(Subrak $subrak)
    {
        $subrak->delete();
        
        return redirect()->route('subrak.index')
            ->with('success', 'Subrak berhasil dihapus!');
    }
    
    public function getRakByGudang($gudangId)
    {
        $raks = Rak::where('gudang_id', $gudangId)->orderBy('nama_rak')->get();
        return response()->json($raks);
    }
}
