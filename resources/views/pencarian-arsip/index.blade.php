@extends('layouts.app')

@section('title', 'Pencarian Arsip')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">🔍 Pencarian Arsip</h5>
                </div>
                <div class="card-body">
                    <!-- Search Form -->
                    <form id="searchForm">
                        <div class="row">
                            <!-- Basic Search -->
                            <div class="col-md-6 mb-3">
                                <label for="nomor_arsip" class="form-label">Nomor Arsip</label>
                                <input type="text" class="form-control" id="nomor_arsip" name="nomor_arsip" 
                                       placeholder="Cari berdasarkan nomor arsip...">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="nama_arsip" class="form-label">Nama Arsip</label>
                                <input type="text" class="form-control" id="nama_arsip" name="nama_arsip" 
                                       placeholder="Cari berdasarkan nama arsip...">
                            </div>
                        </div>

                        <!-- Advanced Filters (Collapsible) -->
                        <div class="accordion mb-3" id="advancedFilters">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" 
                                            data-bs-toggle="collapse" data-bs-target="#collapseFilters">
                                        Filter Lanjutan
                                    </button>
                                </h2>
                                <div id="collapseFilters" class="accordion-collapse collapse" 
                                     data-bs-parent="#advancedFilters">
                                    <div class="accordion-body">
                                        <div class="row">
                                            <!-- Date Range -->
                                            <div class="col-md-6 mb-3">
                                                <label for="start_date" class="form-label">Tanggal Mulai</label>
                                                <input type="date" class="form-control" id="start_date" name="start_date">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="end_date" class="form-label">Tanggal Akhir</label>
                                                <input type="date" class="form-control" id="end_date" name="end_date">
                                            </div>

                                            <!-- Berkas Filter -->
                                            <div class="col-md-6 mb-3">
                                                <label for="berkas_id" class="form-label">Berkas</label>
                                                <select class="form-select" id="berkas_id" name="berkas_id">
                                                    <option value="">-- Semua Berkas --</option>
                                                    @foreach($berkas as $b)
                                                        <option value="{{ $b->id }}">{{ $b->nama_berkas }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <!-- Location Filters -->
                                            <div class="col-md-6 mb-3">
                                                <label for="gudang_id" class="form-label">Gudang</label>
                                                <select class="form-select" id="gudang_id" name="gudang_id">
                                                    <option value="">-- Semua Gudang --</option>
                                                    @foreach($gudang as $g)
                                                        <option value="{{ $g->id }}">{{ $g->nama_gudang }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="rak_id" class="form-label">Rak</label>
                                                <select class="form-select" id="rak_id" name="rak_id" disabled>
                                                    <option value="">-- Pilih Gudang Terlebih Dahulu --</option>
                                                </select>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="subrak_id" class="form-label">Subrak</label>
                                                <select class="form-select" id="subrak_id" name="subrak_id" disabled>
                                                    <option value="">-- Pilih Rak Terlebih Dahulu --</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Search Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i> Cari
                            </button>
                            <button type="button" class="btn btn-secondary" id="resetBtn">
                                <i class="bi bi-arrow-clockwise"></i> Reset
                            </button>
                        </div>
                    </form>

                    <!-- Loading Indicator -->
                    <div id="loadingIndicator" class="text-center my-4" style="display: none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Mencari arsip...</p>
                    </div>

                    <!-- Results Section -->
                    <div id="resultsSection" style="display: none;">
                        <hr class="my-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">Hasil Pencarian: <span id="resultCount" class="badge bg-primary">0</span></h6>
                        </div>

                        <!-- Results Table -->
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nomor Arsip</th>
                                        <th>Nama Arsip</th>
                                        <th>Berkas</th>
                                        <th>Tanggal</th>
                                        <th>Lokasi</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="resultsTableBody">
                                    <!-- Results will be inserted here -->
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div id="paginationSection" class="d-flex justify-content-center mt-3">
                            <!-- Pagination will be inserted here -->
                        </div>
                    </div>

                    <!-- Empty Results Message -->
                    <div id="emptyResults" class="alert alert-info mt-4" style="display: none;">
                        <i class="bi bi-info-circle"></i> Tidak ada arsip yang ditemukan dengan kriteria pencarian tersebut.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    let currentPage = 1;

    // Handle gudang change
    $('#gudang_id').change(function() {
        const gudangId = $(this).val();
        const rakSelect = $('#rak_id');
        const subrakSelect = $('#subrak_id');

        rakSelect.prop('disabled', true).html('<option value="">Loading...</option>');
        subrakSelect.prop('disabled', true).html('<option value="">-- Pilih Rak Terlebih Dahulu --</option>');

        if (gudangId) {
            $.get(`/berkas-rak-by-gudang/${gudangId}`, function(data) {
                rakSelect.html('<option value="">-- Semua Rak --</option>');
                data.forEach(function(rak) {
                    rakSelect.append(`<option value="${rak.id}">${rak.nama_rak}</option>`);
                });
                rakSelect.prop('disabled', false);
            });
        } else {
            rakSelect.html('<option value="">-- Pilih Gudang Terlebih Dahulu --</option>');
        }
    });

    // Handle rak change
    $('#rak_id').change(function() {
        const rakId = $(this).val();
        const subrakSelect = $('#subrak_id');

        subrakSelect.prop('disabled', true).html('<option value="">Loading...</option>');

        if (rakId) {
            $.get(`/berkas-subrak-by-rak/${rakId}`, function(data) {
                subrakSelect.html('<option value="">-- Semua Subrak --</option>');
                data.forEach(function(subrak) {
                    subrakSelect.append(`<option value="${subrak.id}">${subrak.nama_subrak}</option>`);
                });
                subrakSelect.prop('disabled', false);
            });
        } else {
            subrakSelect.html('<option value="">-- Pilih Rak Terlebih Dahulu --</option>');
        }
    });

    // Handle form submission
    $('#searchForm').submit(function(e) {
        e.preventDefault();
        currentPage = 1;
        performSearch();
    });

    // Reset button
    $('#resetBtn').click(function() {
        $('#searchForm')[0].reset();
        $('#rak_id').prop('disabled', true).html('<option value="">-- Pilih Gudang Terlebih Dahulu --</option>');
        $('#subrak_id').prop('disabled', true).html('<option value="">-- Pilih Rak Terlebih Dahulu --</option>');
        $('#resultsSection').hide();
        $('#emptyResults').hide();
    });

    function performSearch(page = 1) {
        const formData = $('#searchForm').serialize() + '&page=' + page;

        $('#loadingIndicator').show();
        $('#resultsSection').hide();
        $('#emptyResults').hide();

        $.ajax({
            url: '{{ route("pencarian-arsip.search") }}',
            method: 'GET',
            data: formData,
            success: function(response) {
                $('#loadingIndicator').hide();

                if (response.success && response.data.length > 0) {
                    displayResults(response.data, response.pagination);
                    $('#resultsSection').show();
                } else {
                    $('#emptyResults').show();
                }
            },
            error: function(xhr) {
                $('#loadingIndicator').hide();
                alert('Terjadi kesalahan saat mencari arsip: ' + (xhr.responseJSON?.message || 'Unknown error'));
            }
        });
    }

    function displayResults(data, pagination) {
        const tbody = $('#resultsTableBody');
        tbody.empty();

        const startNum = (pagination.current_page - 1) * pagination.per_page;

        data.forEach(function(arsip, index) {
            const lokasi = arsip.berkas?.subrak ? 
                `${arsip.berkas.subrak.rak.gudang.nama_gudang} / ${arsip.berkas.subrak.rak.nama_rak} / ${arsip.berkas.subrak.nama_subrak}` : 
                '-';

            tbody.append(`
                <tr>
                    <td>${startNum + index + 1}</td>
                    <td>${arsip.nomor_arsip}</td>
                    <td>${arsip.nama_arsip}</td>
                    <td>${arsip.berkas?.nama_berkas || '-'}</td>
                    <td>${arsip.tanggal_arsip || '-'}</td>
                    <td>${lokasi}</td>
                    <td>
                        <a href="/arsip/${arsip.id}" class="btn btn-sm btn-info" title="Detail">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
            `);
        });

        $('#resultCount').text(pagination.total);
        displayPagination(pagination);
    }

    function displayPagination(pagination) {
        const paginationDiv = $('#paginationSection');
        paginationDiv.empty();

        if (pagination.last_page > 1) {
            let paginationHtml = '<nav><ul class="pagination">';

            // Previous button
            paginationHtml += `
                <li class="page-item ${pagination.current_page === 1 ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${pagination.current_page - 1}">Previous</a>
                </li>
            `;

            // Page numbers
            for (let i = 1; i <= pagination.last_page; i++) {
                paginationHtml += `
                    <li class="page-item ${i === pagination.current_page ? 'active' : ''}">
                        <a class="page-link" href="#" data-page="${i}">${i}</a>
                    </li>
                `;
            }

            // Next button
            paginationHtml += `
                <li class="page-item ${pagination.current_page === pagination.last_page ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${pagination.current_page + 1}">Next</a>
                </li>
            `;

            paginationHtml += '</ul></nav>';
            paginationDiv.html(paginationHtml);

            // Handle pagination clicks
            $('.page-link').click(function(e) {
                e.preventDefault();
                const page = $(this).data('page');
                if (page && page !== pagination.current_page) {
                    performSearch(page);
                }
            });
        }
    }
});
</script>
@endpush
@endsection
