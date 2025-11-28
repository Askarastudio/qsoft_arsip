@extends('layouts.app')

@section('title', 'Daftar Berkas')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Daftar Berkas</h3>
                <p class="text-subtitle text-muted">Manajemen data berkas arsip</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Daftar Berkas</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Data Berkas</h5>
                    <a href="{{ route('berkas.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Berkas
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Filter Section -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="form-label">Tahun Closed File</label>
                        <select id="filter-tahun" class="form-select">
                            <option value="">Semua Tahun</option>
                            @foreach($years as $year)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Kategori Arsip</label>
                        <select id="filter-kategori" class="form-select">
                            <option value="">Semua Kategori</option>
                            <option value="Vital">Vital</option>
                            <option value="Umum">Umum</option>
                            <option value="Terjaga">Terjaga</option>
                            <option value="Berguna">Berguna</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Status Berkas</label>
                        <select id="filter-status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="Open">Open</option>
                            <option value="Closed">Closed</option>
                            <option value="Dipindahkan">Dipindahkan</option>
                            <option value="Dimusnahkan">Dimusnahkan</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Pencipta Arsip</label>
                        <select id="filter-pencipta" class="form-select">
                            <option value="">Semua Pencipta</option>
                            @foreach($pencipta as $p)
                                <option value="{{ $p->id }}">{{ $p->nama_bagian }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- DataTable -->
                <div class="table-responsive">
                    <table class="table table-striped" id="berkas-table">
                        <thead>
                            <tr>
                                <th>Nomor Berkas</th>
                                <th>Nama Berkas</th>
                                <th>Pencipta</th>
                                <th>Kode Klasifikasi</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Tahun Closed</th>
                                <th>Jumlah Arsip</th>
                                <th>Lokasi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Delete Form -->
<form id="delete-form" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    var table = $('#berkas-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route('berkas.data') }}',
            data: function(d) {
                d.tahun_closed_file = $('#filter-tahun').val();
                d.kategori_arsip = $('#filter-kategori').val();
                d.status_berkas = $('#filter-status').val();
                d.pencipta_arsip_id = $('#filter-pencipta').val();
            }
        },
        columns: [
            { data: 'nomor_berkas', name: 'nomor_berkas' },
            { data: 'nama_berkas', name: 'nama_berkas' },
            { data: 'pencipta_nama', name: 'pencipta.nama_bagian' },
            { data: 'kode_klasifikasi', name: 'instrument.kode_klasifikasi' },
            { data: 'kategori_arsip', name: 'kategori_arsip' },
            { 
                data: 'status_berkas', 
                name: 'status_berkas',
                render: function(data) {
                    var badgeClass = '';
                    switch(data) {
                        case 'Open': badgeClass = 'bg-success'; break;
                        case 'Closed': badgeClass = 'bg-secondary'; break;
                        case 'Dipindahkan': badgeClass = 'bg-warning'; break;
                        case 'Dimusnahkan': badgeClass = 'bg-danger'; break;
                        default: badgeClass = 'bg-info';
                    }
                    return '<span class="badge ' + badgeClass + '">' + data + '</span>';
                }
            },
            { data: 'tahun_closed_file', name: 'tahun_closed_file' },
            { data: 'jumlah_arsip', name: 'jumlah_arsip' },
            { data: 'lokasi', name: 'lokasi', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[0, 'desc']],
        pageLength: 25,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        }
    });

    // Filter change events
    $('#filter-tahun, #filter-kategori, #filter-status, #filter-pencipta').change(function() {
        table.ajax.reload();
    });
});

function deleteData(id) {
    if (confirm('Apakah Anda yakin ingin menghapus berkas ini?')) {
        var form = $('#delete-form');
        form.attr('action', '{{ url('berkas') }}/' + id);
        form.submit();
    }
}

@if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        timer: 3000,
        showConfirmButton: false
    });
@endif

@if(session('error'))
    Swal.fire({
        icon: 'error',
        title: 'Error!',
        text: '{{ session('error') }}',
        timer: 3000,
        showConfirmButton: false
    });
@endif
</script>
@endpush
