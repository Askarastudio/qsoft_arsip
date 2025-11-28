@extends('layouts.app')

@section('title', 'Instrument Klasifikasi')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Instrument Klasifikasi</h4>
        <a href="{{ route('instrument-klasifikasi.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Data
        </a>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Main Card -->
    <div class="card shadow-sm">
        <div class="card-body">
            <!-- Table -->
            <div class="table-responsive">
                <table id="dataTable" class="table table-hover table-striped">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Urusan</th>
                            <th width="12%">Kode Klasifikasi</th>
                            <th width="10%">Hak Akses</th>
                            <th width="10%">Retensi Aktif</th>
                            <th width="10%">Retensi Inaktif</th>
                            <th width="13%">Keterangan Akhir</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->urusan }}</td>
                            <td><span class="badge bg-info">{{ $item->kode_klasifikasi }}</span></td>
                            <td>
                                @if($item->hak_akses == 'Rahasia')
                                    <span class="badge bg-danger">{{ $item->hak_akses }}</span>
                                @elseif($item->hak_akses == 'Terbatas')
                                    <span class="badge bg-warning">{{ $item->hak_akses }}</span>
                                @else
                                    <span class="badge bg-success">{{ $item->hak_akses }}</span>
                                @endif
                            </td>
                            <td>{{ $item->retensi_aktif }} tahun</td>
                            <td>{{ $item->retensi_inaktif }} tahun</td>
                            <td>
                                @if($item->keterangan_akhir == 'Permanen')
                                    <span class="badge bg-primary">{{ $item->keterangan_akhir }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ $item->keterangan_akhir }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('instrument-klasifikasi.edit', $item->id) }}" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('instrument-klasifikasi.destroy', $item->id) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        new DataTable('#dataTable', {
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
            },
            responsive: true,
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
            order: [[1, 'asc']],
            columnDefs: [
                { orderable: false, targets: [7] }
            ]
        });
    });
</script>
@endpush
@endsection
