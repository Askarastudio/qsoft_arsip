# DataTables Template untuk Semua Modul

## Template View Index dengan DataTables

```blade
@extends('layouts.app')

@section('title', 'Nama Module')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Nama Module</h4>
        <a href="{{ route('route.create') }}" class="btn btn-primary">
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
                            <th>No</th>
                            <!-- Add your columns here -->
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <!-- Add your data columns here -->
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('route.edit', $item->id) }}" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('route.destroy', $item->id) }}" 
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
            order: [[1, 'asc']], // Change column index as needed
            columnDefs: [
                { orderable: false, targets: [-1] } // Disable sorting on last column (Actions)
            ]
        });
    });
</script>
@endpush
@endsection
```

## Template Controller Index Method

```php
public function index()
{
    $items = ModelName::orderBy('column_name', 'asc')->get();
    return view('folder.index', compact('items'));
}
```

## Modules to Update:

1. ✅ Instrument Klasifikasi - DONE
2. ⏳ Jenis Naskah Dinas
3. ⏳ Pencipta Arsip
4. ⏳ Gudang
5. ⏳ Rak
6. ⏳ Subrak

## Steps for Each Module:

1. Update Controller index() method - remove pagination, use ->get()
2. Update View index.blade.php:
   - Remove search form
   - Add id="dataTable" to table
   - Change @forelse to @foreach
   - Remove pagination links
   - Add @push('scripts') with DataTable initialization
3. Test in browser

## DataTable Features Enabled:

- ✅ Search (global)
- ✅ Sorting (per column)
- ✅ Pagination (10, 25, 50, 100, All)
- ✅ Responsive design
- ✅ Indonesian language
- ✅ Length menu
- ✅ Info display
- ✅ Disable sorting on action column
