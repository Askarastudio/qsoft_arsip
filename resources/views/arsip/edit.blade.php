@extends('layouts.app')

@section('title', 'Edit Arsip')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Arsip</h3>
                <p class="text-subtitle text-muted">Form edit data arsip</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('arsip.index') }}">Daftar Arsip</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Form Edit Arsip</h5>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <h4 class="alert-heading">Terdapat kesalahan!</h4>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('arsip.update', $arsip->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Informasi Berkas -->
                    <div class="row">
                        <div class="col-12">
                            <h6 class="text-primary mb-3"><i class="bi bi-folder"></i> Informasi Berkas</h6>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label for="berkas_id" class="form-label">Berkas <span class="text-danger">*</span></label>
                                <select class="form-select @error('berkas_id') is-invalid @enderror" 
                                        id="berkas_id" name="berkas_id" required>
                                    <option value="">-- Pilih Berkas --</option>
                                    @foreach($berkas as $b)
                                        <option value="{{ $b->id }}" {{ old('berkas_id', $arsip->berkas_id) == $b->id ? 'selected' : '' }}>
                                            {{ $b->nomor_berkas }} - {{ $b->nama_berkas }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('berkas_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Dasar Arsip -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h6 class="text-primary mb-3"><i class="bi bi-file-earmark-text"></i> Informasi Dasar Arsip</h6>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="nomor_arsip" class="form-label">Nomor Arsip <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nomor_arsip') is-invalid @enderror" 
                                       id="nomor_arsip" name="nomor_arsip" value="{{ old('nomor_arsip', $arsip->nomor_arsip) }}" 
                                       placeholder="Contoh: 001/SK/2024" required>
                                @error('nomor_arsip')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="tanggal_arsip" class="form-label">Tanggal Arsip</label>
                                <input type="date" class="form-control @error('tanggal_arsip') is-invalid @enderror" 
                                       id="tanggal_arsip" name="tanggal_arsip" 
                                       value="{{ old('tanggal_arsip', $arsip->tanggal_arsip ? $arsip->tanggal_arsip->format('Y-m-d') : '') }}">
                                @error('tanggal_arsip')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="form-group mb-3">
                                <label for="nama_arsip" class="form-label">Nama Arsip <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_arsip') is-invalid @enderror" 
                                       id="nama_arsip" name="nama_arsip" value="{{ old('nama_arsip', $arsip->nama_arsip) }}" 
                                       placeholder="Contoh: Surat Keputusan Pengangkatan Pegawai" required>
                                @error('nama_arsip')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="form-group mb-3">
                                <label for="perihal" class="form-label">Perihal / Uraian</label>
                                <textarea class="form-control @error('perihal') is-invalid @enderror" 
                                          id="perihal" name="perihal" rows="3">{{ old('perihal', $arsip->perihal) }}</textarea>
                                @error('perihal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Klasifikasi -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h6 class="text-primary mb-3"><i class="bi bi-tags"></i> Klasifikasi & Pencipta</h6>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="jenis_naskah_dinas_id" class="form-label">Jenis Naskah Dinas</label>
                                <select class="form-select @error('jenis_naskah_dinas_id') is-invalid @enderror" 
                                        id="jenis_naskah_dinas_id" name="jenis_naskah_dinas_id">
                                    <option value="">-- Pilih Jenis Naskah --</option>
                                    @foreach($jenisNaskah as $jn)
                                        <option value="{{ $jn->id }}" {{ old('jenis_naskah_dinas_id', $arsip->jenis_naskah_dinas_id) == $jn->id ? 'selected' : '' }}>
                                            {{ $jn->nama_jenis }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('jenis_naskah_dinas_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="pencipta_arsip_id" class="form-label">Pencipta Arsip</label>
                                <select class="form-select @error('pencipta_arsip_id') is-invalid @enderror" 
                                        id="pencipta_arsip_id" name="pencipta_arsip_id">
                                    <option value="">-- Pilih Pencipta Arsip --</option>
                                    @foreach($pencipta as $p)
                                        <option value="{{ $p->id }}" {{ old('pencipta_arsip_id', $arsip->pencipta_arsip_id) == $p->id ? 'selected' : '' }}>
                                            {{ $p->nama_bagian }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('pencipta_arsip_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="unit_pengolah" class="form-label">Unit Pengolah</label>
                                <input type="text" class="form-control @error('unit_pengolah') is-invalid @enderror" 
                                       id="unit_pengolah" name="unit_pengolah" value="{{ old('unit_pengolah', $arsip->unit_pengolah) }}" 
                                       placeholder="Contoh: Bagian Umum">
                                @error('unit_pengolah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="kode_klasifikasi" class="form-label">Kode Klasifikasi</label>
                                <input type="text" class="form-control @error('kode_klasifikasi') is-invalid @enderror" 
                                       id="kode_klasifikasi" name="kode_klasifikasi" value="{{ old('kode_klasifikasi', $arsip->kode_klasifikasi) }}" 
                                       placeholder="Contoh: 000">
                                @error('kode_klasifikasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Detail Arsip -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h6 class="text-primary mb-3"><i class="bi bi-info-circle"></i> Detail Arsip</h6>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="tingkat_perkembangan" class="form-label">Tingkat Perkembangan</label>
                                <select class="form-select @error('tingkat_perkembangan') is-invalid @enderror" 
                                        id="tingkat_perkembangan" name="tingkat_perkembangan">
                                    <option value="">-- Pilih --</option>
                                    <option value="Asli" {{ old('tingkat_perkembangan', $arsip->tingkat_perkembangan) == 'Asli' ? 'selected' : '' }}>Asli</option>
                                    <option value="Copy" {{ old('tingkat_perkembangan', $arsip->tingkat_perkembangan) == 'Copy' ? 'selected' : '' }}>Copy</option>
                                    <option value="Tembusan" {{ old('tingkat_perkembangan', $arsip->tingkat_perkembangan) == 'Tembusan' ? 'selected' : '' }}>Tembusan</option>
                                </select>
                                @error('tingkat_perkembangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="media_arsip" class="form-label">Media Arsip</label>
                                <select class="form-select @error('media_arsip') is-invalid @enderror" 
                                        id="media_arsip" name="media_arsip">
                                    <option value="">-- Pilih --</option>
                                    <option value="Kertas" {{ old('media_arsip', $arsip->media_arsip) == 'Kertas' ? 'selected' : '' }}>Kertas</option>
                                    <option value="Digital" {{ old('media_arsip', $arsip->media_arsip) == 'Digital' ? 'selected' : '' }}>Digital</option>
                                    <option value="Video" {{ old('media_arsip', $arsip->media_arsip) == 'Video' ? 'selected' : '' }}>Video</option>
                                    <option value="Audio" {{ old('media_arsip', $arsip->media_arsip) == 'Audio' ? 'selected' : '' }}>Audio</option>
                                    <option value="Foto" {{ old('media_arsip', $arsip->media_arsip) == 'Foto' ? 'selected' : '' }}>Foto</option>
                                </select>
                                @error('media_arsip')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="jumlah" class="form-label">Jumlah</label>
                                <input type="number" class="form-control @error('jumlah') is-invalid @enderror" 
                                       id="jumlah" name="jumlah" value="{{ old('jumlah', $arsip->jumlah) }}" min="1">
                                @error('jumlah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="retensi" class="form-label">Retensi (Tahun)</label>
                                <input type="number" class="form-control @error('retensi') is-invalid @enderror" 
                                       id="retensi" name="retensi" value="{{ old('retensi', $arsip->retensi) }}" min="0">
                                @error('retensi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="file_upload" class="form-label">Upload File Dokumen</label>
                                @if($arsip->lokasi_file)
                                    <div class="alert alert-info py-2 mb-2">
                                        <i class="bi bi-file-earmark-check"></i> 
                                        <strong>File saat ini:</strong> {{ basename($arsip->lokasi_file) }}
                                        <br><small>Upload file baru untuk mengganti</small>
                                    </div>
                                @endif
                                <input type="file" class="form-control @error('file_upload') is-invalid @enderror" 
                                       id="file_upload" name="file_upload" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.gif">
                                @error('file_upload')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Max 10MB. Format: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG, GIF</small>
                                <div id="file-preview" class="mt-2 text-muted" style="display: none;">
                                    <i class="bi bi-file-earmark"></i> <span id="file-name"></span> (<span id="file-size"></span>)
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="file_url" class="form-label">Link Google Drive / URL (Opsional)</label>
                                <input type="url" class="form-control @error('file_url') is-invalid @enderror" 
                                       id="file_url" name="file_url" value="{{ old('file_url', $arsip->file_url) }}" 
                                       placeholder="https://drive.google.com/...">
                                @error('file_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Link eksternal sebagai backup</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="form-group mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                          id="keterangan" name="keterangan" rows="2">{{ old('keterangan', $arsip->keterangan) }}</textarea>
                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Update
                            </button>
                            <a href="{{ route('arsip.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('file_upload');
    const filePreview = document.getElementById('file-preview');
    const fileName = document.getElementById('file-name');
    const fileSize = document.getElementById('file-size');

    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            
            if (file) {
                // Display file info
                fileName.textContent = file.name;
                fileSize.textContent = formatFileSize(file.size);
                filePreview.style.display = 'block';

                // Validate file size (10MB = 10485760 bytes)
                if (file.size > 10485760) {
                    alert('Ukuran file terlalu besar! Maksimal 10MB');
                    fileInput.value = '';
                    filePreview.style.display = 'none';
                }
            } else {
                filePreview.style.display = 'none';
            }
        });
    }

    function formatFileSize(bytes) {
        if (bytes >= 1073741824) {
            return (bytes / 1073741824).toFixed(2) + ' GB';
        } else if (bytes >= 1048576) {
            return (bytes / 1048576).toFixed(2) + ' MB';
        } else if (bytes >= 1024) {
            return (bytes / 1024).toFixed(2) + ' KB';
        } else {
            return bytes + ' B';
        }
    }
});
</script>
@endpush

@endsection
