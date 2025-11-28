@extends('layouts.app')

@section('title', 'Edit Subrak')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Edit Subrak</h4>
        <a href="{{ route('subrak.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('subrak.update', $subrak->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="gudang_id" class="form-label">Gudang <span class="text-danger">*</span></label>
                        <select class="form-select @error('gudang_id') is-invalid @enderror" 
                                id="gudang_id" 
                                name="gudang_id" 
                                required>
                            <option value="">-- Pilih Gudang --</option>
                            @foreach($gudangs as $gudang)
                                <option value="{{ $gudang->id }}" 
                                    {{ old('gudang_id', $subrak->rak->gudang_id) == $gudang->id ? 'selected' : '' }}>
                                    {{ $gudang->nama_gudang }}
                                </option>
                            @endforeach
                        </select>
                        @error('gudang_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="rak_id" class="form-label">Rak <span class="text-danger">*</span></label>
                        <select class="form-select @error('rak_id') is-invalid @enderror" 
                                id="rak_id" 
                                name="rak_id" 
                                required>
                            @foreach($raks as $rak)
                                <option value="{{ $rak->id }}" 
                                    {{ old('rak_id', $subrak->rak_id) == $rak->id ? 'selected' : '' }}>
                                    {{ $rak->nama_rak }}
                                </option>
                            @endforeach
                        </select>
                        @error('rak_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="nama_subrak" class="form-label">Nama Subrak <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('nama_subrak') is-invalid @enderror" 
                               id="nama_subrak" 
                               name="nama_subrak" 
                               value="{{ old('nama_subrak', $subrak->nama_subrak) }}"
                               placeholder="Contoh: Subrak 1"
                               required>
                        @error('nama_subrak')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="kode_label" class="form-label">Kode Label</label>
                        <input type="text" 
                               class="form-control @error('kode_label') is-invalid @enderror" 
                               id="kode_label" 
                               name="kode_label" 
                               value="{{ old('kode_label', $subrak->kode_label) }}"
                               placeholder="Contoh: SR-1">
                        @error('kode_label')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                  id="keterangan" 
                                  name="keterangan" 
                                  rows="3"
                                  placeholder="Deskripsi singkat tentang subrak ini">{{ old('keterangan', $subrak->keterangan) }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('subrak.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('gudang_id').addEventListener('change', function() {
    const gudangId = this.value;
    const rakSelect = document.getElementById('rak_id');
    
    rakSelect.innerHTML = '<option value="">Loading...</option>';
    
    if (gudangId) {
        fetch(`/rak-by-gudang/${gudangId}`)
            .then(response => response.json())
            .then(data => {
                rakSelect.innerHTML = '<option value="">-- Pilih Rak --</option>';
                data.forEach(rak => {
                    rakSelect.innerHTML += `<option value="${rak.id}">${rak.nama_rak}</option>`;
                });
            })
            .catch(error => {
                console.error('Error:', error);
                rakSelect.innerHTML = '<option value="">Error loading data</option>';
            });
    } else {
        rakSelect.innerHTML = '<option value="">-- Pilih Gudang Terlebih Dahulu --</option>';
    }
});
</script>
@endsection
