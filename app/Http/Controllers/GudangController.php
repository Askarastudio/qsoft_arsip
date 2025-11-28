<?php

namespace App\Http\Controllers;

use App\Models\Gudang;
use Illuminate\Http\Request;

class GudangController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin,petugas']);
    }
    
    public function index()
    {
        $items = Gudang::orderBy('nama_gudang', 'asc')->get();
        return view('gudang.index', compact('items'));
    }

    public function create()
    {
        return view('gudang.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_gudang' => 'required|string|max:255',
            'lokasi' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);
        
        Gudang::create($validated);
        
        return redirect()->route('gudang.index')
            ->with('success', 'Gudang berhasil ditambahkan!');
    }

    public function edit(Gudang $gudang)
    {
        return view('gudang.edit', compact('gudang'));
    }

    public function update(Request $request, Gudang $gudang)
    {
        $validated = $request->validate([
            'nama_gudang' => 'required|string|max:255',
            'lokasi' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);
        
        $gudang->update($validated);
        
        return redirect()->route('gudang.index')
            ->with('success', 'Gudang berhasil diupdate!');
    }

    public function destroy(Gudang $gudang)
    {
        if ($gudang->rak()->count() > 0) {
            return redirect()->route('gudang.index')
                ->with('error', 'Gudang tidak dapat dihapus karena masih memiliki rak!');
        }
        
        $gudang->delete();
        
        return redirect()->route('gudang.index')
            ->with('success', 'Gudang berhasil dihapus!');
    }
}
