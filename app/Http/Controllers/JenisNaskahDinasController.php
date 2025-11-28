<?php

namespace App\Http\Controllers;

use App\Models\JenisNaskahDinas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JenisNaskahDinasController extends Controller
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
        $items = JenisNaskahDinas::orderBy('nama_jenis', 'asc')->get();
        return view('jenis-naskah-dinas.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jenis-naskah-dinas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_jenis' => 'required|string|max:100|unique:jenis_naskah_dinas',
            'deskripsi' => 'nullable|string',
        ]);
        
        JenisNaskahDinas::create($validated);
        
        return redirect()->route('jenis-naskah-dinas.index')
            ->with('success', 'Jenis Naskah Dinas berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(JenisNaskahDinas $jenisNaskahDina)
    {
        return view('jenis-naskah-dinas.show', compact('jenisNaskahDina'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JenisNaskahDinas $jenisNaskahDina)
    {
        return view('jenis-naskah-dinas.edit', compact('jenisNaskahDina'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, JenisNaskahDinas $jenisNaskahDina)
    {
        $validated = $request->validate([
            'nama_jenis' => ['required', 'string', 'max:100', Rule::unique('jenis_naskah_dinas')->ignore($jenisNaskahDina->id)],
            'deskripsi' => 'nullable|string',
        ]);
        
        $jenisNaskahDina->update($validated);
        
        return redirect()->route('jenis-naskah-dinas.index')
            ->with('success', 'Jenis Naskah Dinas berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JenisNaskahDinas $jenisNaskahDina)
    {
        // Check if has related arsip (will be implemented in Phase 5)
        // For now, just delete
        
        $jenisNaskahDina->delete();
        
        return redirect()->route('jenis-naskah-dinas.index')
            ->with('success', 'Jenis Naskah Dinas berhasil dihapus!');
    }
}
