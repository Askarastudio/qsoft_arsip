@extends('layouts.app')

@section('title', 'Laporan Peminjaman')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">📊 Laporan Peminjaman Arsip</h5>
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <form action="{{ route('laporan.peminjaman.generate') }}" method="GET" id="filterForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="start_date" class="form-label">Tanggal Mulai</label>
                                <input type="date" class="form-control" id="start_date" name="start_date" 
                                       value="{{ $filters['start_date'] ?? '' }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="end_date" class="form-label">Tanggal Akhir</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" 
                                       value="{{ $filters['end_date'] ?? '' }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="peminjam_nama" class="form-label">Nama Peminjam</label>
                                <input type="text" class="form-control" id="peminjam_nama" name="peminjam_nama" 
                                       placeholder="Cari berdasarkan nama peminjam..."
                                       value="{{ $filters['peminjam_nama'] ?? '' }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="">-- Semua Status --</option>
                                    <option value="Dipinjam" {{ (isset($filters['status']) && $filters['status'] == 'Dipinjam') ? 'selected' : '' }}>Dipinjam</option>
                                    <option value="Dikembalikan" {{ (isset($filters['status']) && $filters['status'] == 'Dikembalikan') ? 'selected' : '' }}>Dikembalikan</option>
                                    <option value="Hilang" {{ (isset($filters['status']) && $filters['status'] == 'Hilang') ? 'selected' : '' }}>Hilang</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-file-earmark-text"></i> Generate Laporan
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="window.location.href='{{ route('laporan.peminjaman') }}'">
                                <i class="bi bi-arrow-clockwise"></i> Reset
                            </button>
                            @if(isset($data) && $data->count() > 0)
                                <a href="{{ route('laporan.peminjaman.export-pdf') }}?{{ http_build_query($filters ?? []) }}" 
                                   class="btn btn-danger" target="_blank">
                                    <i class="bi bi-file-pdf"></i> Export PDF
                                </a>
                            @endif
                        </div>
                    </form>

                    @if(isset($data))
                        <hr class="my-4">
                        
                        @if($data->count() > 0)
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0">Total Peminjaman: <span class="badge bg-primary">{{ $data->count() }}</span></h6>
                                <div>
                                    <span class="badge bg-warning text-dark me-2">Dipinjam: {{ $data->where('status', 'Dipinjam')->count() }}</span>
                                    <span class="badge bg-success me-2">Dikembalikan: {{ $data->where('status', 'Dikembalikan')->count() }}</span>
                                    <span class="badge bg-danger">Hilang: {{ $data->where('status', 'Hilang')->count() }}</span>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped table-hover table-bordered">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>No</th>
                                            <th>Arsip</th>
                                            <th>Peminjam</th>
                                            <th>Unit</th>
                                            <th>Tanggal Pinjam</th>
                                            <th>Tanggal Kembali</th>
                                            <th>Durasi</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($data as $index => $peminjaman)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>
                                                    <strong>{{ $peminjaman->arsip->nomor_arsip }}</strong><br>
                                                    <small>{{ $peminjaman->arsip->nama_arsip }}</small>
                                                </td>
                                                <td>{{ $peminjaman->peminjam_nama }}</td>
                                                <td>{{ $peminjaman->peminjam_unit }}</td>
                                                <td>{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</td>
                                                <td>{{ $peminjaman->tanggal_kembali ? $peminjaman->tanggal_kembali->format('d/m/Y') : '-' }}</td>
                                                <td>{{ $peminjaman->duration }} hari</td>
                                                <td>
                                                    @if($peminjaman->status == 'Dipinjam')
                                                        <span class="badge bg-warning text-dark">Dipinjam</span>
                                                    @elseif($peminjaman->status == 'Dikembalikan')
                                                        <span class="badge bg-success">Dikembalikan</span>
                                                    @else
                                                        <span class="badge bg-danger">Hilang</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> Tidak ada data peminjaman yang sesuai dengan filter yang dipilih.
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
