@extends('layouts.app')

@section('title', 'Peminjaman Arsip')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Peminjaman Arsip</h3>
                <p class="text-subtitle text-muted">Manajemen peminjaman dan pengembalian arsip</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Peminjaman Arsip</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Data Peminjaman</h5>
                    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Pinjam Arsip Baru
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Filter Section -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select id="filter-status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="Dipinjam">Dipinjam</option>
                            <option value="Dikembalikan">Dikembalikan</option>
                            <option value="Hilang">Hilang</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" id="filter-start-date" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" id="filter-end-date" class="form-control">
                    </div>
                </div>

                <!-- DataTable -->
                <div class="table-responsive">
                    <table class="table table-striped" id="peminjaman-table">
                        <thead>
                            <tr>
                                <th>Nomor Arsip</th>
                                <th>Nama Arsip</th>
                                <th>Peminjam</th>
                                <th>Unit</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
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

<!-- Return Modal -->
<div class="modal fade" id="returnModal" tabindex="-1" aria-labelledby="returnModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="returnModalLabel">Kembalikan Arsip</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="return-form" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tanggal_kembali" class="form-label">Tanggal Kembali <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tanggal_kembali" name="tanggal_kembali" required>
                    </div>
                    <div class="mb-3">
                        <label for="keterangan_kembali" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan_kembali" name="keterangan_kembali" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Proses Pengembalian</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Mark as Lost Modal -->
<div class="modal fade" id="lostModal" tabindex="-1" aria-labelledby="lostModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="lostModalLabel">Tandai Sebagai Hilang</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="lost-form" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        <strong>Peringatan!</strong> Tindakan ini akan mengubah status arsip menjadi Hilang.
                    </div>
                    <p>Apakah Anda yakin ingin menandai arsip ini sebagai hilang?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Tandai Hilang</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    // Set default date to today
    $('#tanggal_kembali').val(new Date().toISOString().split('T')[0]);

    var table = $('#peminjaman-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route('peminjaman.data') }}',
            data: function(d) {
                d.status = $('#filter-status').val();
                d.start_date = $('#filter-start-date').val();
                d.end_date = $('#filter-end-date').val();
            }
        },
        columns: [
            { data: 'nomor_arsip', name: 'nomor_arsip' },
            { data: 'nama_arsip', name: 'nama_arsip' },
            { data: 'peminjam_nama', name: 'peminjam_nama' },
            { data: 'peminjam_unit', name: 'peminjam_unit' },
            { 
                data: 'tanggal_pinjam', 
                name: 'tanggal_pinjam',
                render: function(data) {
                    if (data) {
                        return new Date(data).toLocaleDateString('id-ID');
                    }
                    return '-';
                }
            },
            { 
                data: 'tanggal_kembali', 
                name: 'tanggal_kembali',
                render: function(data) {
                    if (data) {
                        return new Date(data).toLocaleDateString('id-ID');
                    }
                    return '-';
                }
            },
            { data: 'status_badge', name: 'status', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[4, 'desc']],
        pageLength: 25,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        }
    });

    // Filter change events
    $('#filter-status, #filter-start-date, #filter-end-date').change(function() {
        table.ajax.reload();
    });

    // Return button click
    $(document).on('click', '.btn-return', function() {
        var id = $(this).data('id');
        var form = $('#return-form');
        form.attr('action', '{{ url('peminjaman') }}/' + id + '/process-return');
        $('#returnModal').modal('show');
    });

    // Lost button click
    $(document).on('click', '.btn-lost', function() {
        var id = $(this).data('id');
        var form = $('#lost-form');
        form.attr('action', '{{ url('peminjaman') }}/' + id + '/mark-as-lost');
        $('#lostModal').modal('show');
    });
});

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
