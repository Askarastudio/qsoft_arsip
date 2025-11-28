<?php

namespace App\Http\Controllers;

use App\Models\PeminjamanArsip;
use App\Models\Arsip;
use App\Http\Requests\StorePeminjamanRequest;
use App\Http\Requests\ReturnPeminjamanRequest;
use App\Services\PeminjamanService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PeminjamanArsipController extends Controller
{
    protected $peminjamanService;

    public function __construct(PeminjamanService $peminjamanService)
    {
        $this->middleware('auth');
        $this->peminjamanService = $peminjamanService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('peminjaman.index');
    }

    /**
     * Get data for DataTables
     */
    public function data(Request $request)
    {
        $query = PeminjamanArsip::with(['arsip', 'creator']);

        // Apply filters
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        if ($request->has('start_date') && $request->start_date != '') {
            $query->whereDate('tanggal_pinjam', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date != '') {
            $query->whereDate('tanggal_pinjam', '<=', $request->end_date);
        }

        return DataTables::of($query)
            ->addColumn('nomor_arsip', function ($peminjaman) {
                return $peminjaman->arsip->nomor_arsip ?? '-';
            })
            ->addColumn('nama_arsip', function ($peminjaman) {
                return $peminjaman->arsip->nama_arsip ?? '-';
            })
            ->addColumn('status_badge', function ($peminjaman) {
                $badges = [
                    'Dipinjam' => 'warning',
                    'Dikembalikan' => 'success',
                    'Hilang' => 'danger',
                ];
                $color = $badges[$peminjaman->status] ?? 'secondary';
                return '<span class="badge bg-' . $color . '">' . $peminjaman->status . '</span>';
            })
            ->addColumn('action', function ($peminjaman) {
                $actions = '<a href="' . route('peminjaman.show', $peminjaman->id) . '" class="btn btn-sm btn-info">
                    <i class="bi bi-eye"></i> Detail
                </a>';

                if ($peminjaman->status === 'Dipinjam') {
                    $actions .= ' <button class="btn btn-sm btn-success btn-return" data-id="' . $peminjaman->id . '">
                        <i class="bi bi-arrow-return-left"></i> Kembalikan
                    </button>';
                    $actions .= ' <button class="btn btn-sm btn-danger btn-lost" data-id="' . $peminjaman->id . '">
                        <i class="bi bi-exclamation-triangle"></i> Hilang
                    </button>';
                }

                return $actions;
            })
            ->filterColumn('nomor_arsip', function ($query, $keyword) {
                $query->whereHas('arsip', function ($q) use ($keyword) {
                    $q->where('nomor_arsip', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('nama_arsip', function ($query, $keyword) {
                $query->whereHas('arsip', function ($q) use ($keyword) {
                    $q->where('nama_arsip', 'like', "%{$keyword}%");
                });
            })
            ->filter(function ($query) use ($request) {
                if ($request->has('search') && $request->search['value'] != '') {
                    $search = $request->search['value'];
                    $query->where(function ($q) use ($search) {
                        $q->where('peminjam_nama', 'like', "%{$search}%")
                          ->orWhere('peminjam_unit', 'like', "%{$search}%")
                          ->orWhereHas('arsip', function ($q) use ($search) {
                              $q->where('nomor_arsip', 'like', "%{$search}%")
                                ->orWhere('nama_arsip', 'like', "%{$search}%");
                          });
                    });
                }
            })
            ->rawColumns(['status_badge', 'action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $availableArsip = Arsip::where('status_peminjaman', 'Tersedia')
            ->orderBy('nomor_arsip')
            ->get();

        return view('peminjaman.create', compact('availableArsip'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePeminjamanRequest $request)
    {
        try {
            $this->peminjamanService->createBorrowing($request->validated());

            return redirect()->route('peminjaman.index')
                ->with('success', 'Peminjaman arsip berhasil dicatat');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal mencatat peminjaman: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(PeminjamanArsip $peminjaman)
    {
        $peminjaman->load(['arsip', 'creator', 'returner']);

        return view('peminjaman.show', compact('peminjaman'));
    }

    /**
     * Show the return form
     */
    public function return(PeminjamanArsip $peminjaman)
    {
        if ($peminjaman->status !== 'Dipinjam') {
            return redirect()->route('peminjaman.show', $peminjaman)
                ->with('error', 'Peminjaman sudah diproses sebelumnya');
        }

        return view('peminjaman.return', compact('peminjaman'));
    }

    /**
     * Process the return
     */
    public function processReturn(ReturnPeminjamanRequest $request, PeminjamanArsip $peminjaman)
    {
        try {
            $this->peminjamanService->processReturn($peminjaman, $request->validated());

            return redirect()->route('peminjaman.show', $peminjaman)
                ->with('success', 'Pengembalian arsip berhasil diproses');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memproses pengembalian: ' . $e->getMessage());
        }
    }

    /**
     * Mark archive as lost
     */
    public function markAsLost(PeminjamanArsip $peminjaman)
    {
        try {
            $this->peminjamanService->markAsLost($peminjaman);

            return redirect()->route('peminjaman.show', $peminjaman)
                ->with('success', 'Arsip berhasil ditandai sebagai hilang');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menandai arsip sebagai hilang: ' . $e->getMessage());
        }
    }
}
