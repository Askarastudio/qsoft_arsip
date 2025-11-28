@extends('layouts.app')

@section('title', 'Daftar Arsip')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Daftar Arsip</h3>
                <p class="text-subtitle text-muted">Manajemen data arsip dokumen</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Daftar Arsip</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Data Arsip</h5>
                    <a href="{{ route('arsip.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Arsip
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Filter Section -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Berkas</label>
                        <select id="filter-berkas" class="form-select">
                            <option value="">Semua Berkas</option>
                            @foreach($berkas as $b)
                                <option value="{{ $b->id }}">{{ $b->nomor_berkas }} - {{ $b->nama_berkas }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Jenis Naskah</label>
                        <select id="filter-jenis" class="form-select">
                            <option value="">Semua Jenis</option>
                            @foreach($jenisNaskah as $jn)
                                <option value="{{ $jn->id }}">{{ $jn->nama_jenis }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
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
                    <table class="table table-striped" id="arsip-table">
                        <thead>
                            <tr>
                                <th>Nomor Arsip</th>
                                <th>Nama Arsip</th>
                                <th>Berkas</th>
                                <th>Jenis Naskah</th>
                                <th>Pencipta</th>
                                <th>Tanggal</th>
                                <th>Media</th>
                                <th>Jumlah</th>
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
    var table = $('#arsip-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route('arsip.data') }}',
            data: function(d) {
                d.berkas_id = $('#filter-berkas').val();
                d.jenis_naskah_dinas_id = $('#filter-jenis').val();
                d.pencipta_arsip_id = $('#filter-pencipta').val();
            }
        },
        columns: [
            { data: 'nomor_arsip', name: 'nomor_arsip' },
            { data: 'nama_arsip', name: 'nama_arsip' },
            { data: 'berkas_nama', name: 'berkas.nama_berkas' },
            { data: 'jenis_naskah', name: 'jenisNaskahDinas.nama_naskah' },
            { data: 'pencipta_nama', name: 'pencipta.nama_bagian' },
            { 
                data: 'tanggal_arsip', 
                name: 'tanggal_arsip',
                render: function(data) {
                    if (data) {
                        return new Date(data).toLocaleDateString('id-ID');
                    }
                    return '-';
                }
            },
            { data: 'media_arsip', name: 'media_arsip' },
            { data: 'jumlah', name: 'jumlah' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[0, 'desc']],
        pageLength: 25,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        }
    });

    // Filter change events
    $('#filter-berkas, #filter-jenis, #filter-pencipta').change(function() {
        table.ajax.reload();
    });
});

function deleteData(id) {
    if (confirm('Apakah Anda yakin ingin menghapus arsip ini?')) {
        var form = $('#delete-form');
        form.attr('action', '{{ url('arsip') }}/' + id);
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
