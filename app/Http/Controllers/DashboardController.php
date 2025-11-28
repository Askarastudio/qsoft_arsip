<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\InstrumentKlasifikasi;
use App\Models\JenisNaskahDinas;
use App\Models\PenciptaArsip;
use App\Models\Gudang;
use App\Models\Rak;
use App\Models\Subrak;
use App\Models\Berkas;
use App\Models\Arsip;
use App\Models\PeminjamanArsip;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Show the application dashboard.
     */
    public function index()
    {
        $user = auth()->user();
        
        // Statistics data
        $stats = [
            'total_berkas' => Berkas::count(),
            'total_arsip' => Arsip::count(),
            'arsip_vital' => Berkas::where('kategori_arsip', 'Vital')->count(),
            'arsip_dipinjam' => PeminjamanArsip::active()->count(),
            'total_klasifikasi' => InstrumentKlasifikasi::count(),
            'total_jenis_naskah' => JenisNaskahDinas::count(),
            'total_pencipta' => PenciptaArsip::count(),
            'total_gudang' => Gudang::count(),
            'total_rak' => Rak::count(),
            'total_subrak' => Subrak::count(),
        ];
        
        // Peminjaman statistics
        $peminjaman_stats = [
            'total_dipinjam' => PeminjamanArsip::active()->count(),
            'total_dikembalikan' => PeminjamanArsip::returned()->count(),
            'total_hilang' => PeminjamanArsip::lost()->count(),
        ];
        
        // Recent borrowing activities
        $recent_peminjaman = PeminjamanArsip::with(['arsip', 'creator'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return view('dashboard', compact('user', 'stats', 'peminjaman_stats', 'recent_peminjaman'));
    }
}
