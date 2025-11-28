<?php

namespace App\Http\Controllers;

use App\Models\Rak;
use App\Models\Gudang;
use Illuminate\Http\Request;

class RakController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin,petugas']);
    }
    
    public function index()
    {
        $items = Rak::with('gudang')->orderBy('nama_rak', 'asc')->get();
        return view('rak.index', compact('items'));
    }

    public function create()
    {
        $gudangs = Gudang::orderBy('nama_gudang')->get();
        return view('rak.create', compact('gudangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'gudang_id' => 'required|exists:gudang,id',
            'nama_rak' => 'required|string|max:100',
            'keterangan' => 'nullable|string',
        ]);
        
        Rak::create($validated);
        
        return redirect()->route('rak.index')
            ->with('success', 'Rak berhasil ditambahkan!');
    }

    public function edit(Rak $rak)
    {
        $gudangs = Gudang::orderBy('nama_gudang')->get();
        return view('rak.edit', compact('rak', 'gudangs'));
    }

    public function update(Request $request, Rak $rak)
    {
        $validated = $request->validate([
            'gudang_id' => 'required|exists:gudang,id',
            'nama_rak' => 'required|string|max:100',
            'keterangan' => 'nullable|string',
        ]);
        
        $rak->update($validated);
        
        return redirect()->route('rak.index')
            ->with('success', 'Rak berhasil diupdate!');
    }

    public function destroy(Rak $rak)
    {
        if ($rak->subrak()->count() > 0) {
            return redirect()->route('rak.index')
                ->with('error', 'Rak tidak dapat dihapus karena masih memiliki subrak!');
        }
        
        $rak->delete();
        
        return redirect()->route('rak.index')
            ->with('success', 'Rak berhasil dihapus!');
    }
}
