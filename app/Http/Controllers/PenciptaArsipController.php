<?php

namespace App\Http\Controllers;

use App\Models\PenciptaArsip;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenciptaArsipController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin,petugas']);
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = PenciptaArsip::orderBy('nama_bagian', 'asc')->get();
        return view('pencipta-arsip.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pencipta-arsip.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bagian' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);
        
        PenciptaArsip::create($validated);
        
        return redirect()->route('pencipta-arsip.index')
            ->with('success', 'Pencipta Arsip berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(PenciptaArsip $penciptaArsip)
    {
        return view('pencipta-arsip.show', compact('penciptaArsip'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PenciptaArsip $penciptaArsip)
    {
        return view('pencipta-arsip.edit', compact('penciptaArsip'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PenciptaArsip $penciptaArsip)
    {
        $validated = $request->validate([
            'nama_bagian' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);
        
        $penciptaArsip->update($validated);
        
        return redirect()->route('pencipta-arsip.index')
            ->with('success', 'Pencipta Arsip berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PenciptaArsip $penciptaArsip)
    {
        // Check if has related berkas/arsip (will be implemented in Phase 4-5)
        // For now, just delete
        
        $penciptaArsip->delete();
        
        return redirect()->route('pencipta-arsip.index')
            ->with('success', 'Pencipta Arsip berhasil dihapus!');
    }
}
