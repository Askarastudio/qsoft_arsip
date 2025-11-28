<?php

namespace App\Http\Controllers;

use App\Models\InstrumentKlasifikasi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InstrumentKlasifikasiController extends Controller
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
        $items = InstrumentKlasifikasi::orderBy('urusan', 'asc')->get();
        return view('instrument-klasifikasi.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('instrument-klasifikasi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'urusan' => 'required|string|max:255',
            'kode_klasifikasi' => 'required|string|max:50|unique:instrument_klasifikasi',
            'hak_akses' => 'required|string|max:50',
            'retensi_aktif' => 'required|integer|min:0',
            'retensi_inaktif' => 'required|integer|min:0',
            'keterangan_akhir' => 'required|string|max:100',
        ]);
        
        InstrumentKlasifikasi::create($validated);
        
        return redirect()->route('instrument-klasifikasi.index')
            ->with('success', 'Instrument Klasifikasi berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(InstrumentKlasifikasi $instrumentKlasifikasi)
    {
        return view('instrument-klasifikasi.show', compact('instrumentKlasifikasi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(InstrumentKlasifikasi $instrumentKlasifikasi)
    {
        return view('instrument-klasifikasi.edit', compact('instrumentKlasifikasi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, InstrumentKlasifikasi $instrumentKlasifikasi)
    {
        $validated = $request->validate([
            'urusan' => 'required|string|max:255',
            'kode_klasifikasi' => ['required', 'string', 'max:50', Rule::unique('instrument_klasifikasi')->ignore($instrumentKlasifikasi->id)],
            'hak_akses' => 'required|string|max:50',
            'retensi_aktif' => 'required|integer|min:0',
            'retensi_inaktif' => 'required|integer|min:0',
            'keterangan_akhir' => 'required|string|max:100',
        ]);
        
        $instrumentKlasifikasi->update($validated);
        
        return redirect()->route('instrument-klasifikasi.index')
            ->with('success', 'Instrument Klasifikasi berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(InstrumentKlasifikasi $instrumentKlasifikasi)
    {
        // Check if has related berkas (will be implemented in Phase 4)
        // For now, just delete
        
        $instrumentKlasifikasi->delete();
        
        return redirect()->route('instrument-klasifikasi.index')
            ->with('success', 'Instrument Klasifikasi berhasil dihapus!');
    }
}
