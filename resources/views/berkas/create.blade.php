@extends('layouts.app')

@section('title', 'Tambah Berkas')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Tambah Berkas</h3>
                <p class="text-subtitle text-muted">Form tambah data berkas baru</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('berkas.index') }}">Daftar Berkas</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Tambah</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Form Tambah Berkas</h5>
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

                <form action="{{ route('berkas.store') }}" method="POST">
                    @csrf

                    <!-- Informasi Dasar -->
                    <div class="row">
                        <div class="col-12">
                            <h6 class="text-primary mb-3"><i class="bi bi-info-circle"></i> Informasi Dasar</h6>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="nomor_berkas" class="form-label">Nomor Berkas <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nomor_berkas') is-invalid @enderror" 
                                       id="nomor_berkas" name="nomor_berkas" value="{{ old('nomor_berkas') }}" 
                                       placeholder="Contoh: (2024) 001 - Vital" required>
                                @error('nomor_berkas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Format: (Tahun) Nomor - Kategori</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="pencipta_arsip_id" class="form-label">Pencipta Arsip / Nama Bidang <span class="text-danger">*</span></label>
                                <select class="form-select @error('pencipta_arsip_id') is-invalid @enderror" 
                                        id="pencipta_arsip_id" name="pencipta_arsip_id" required>
                                    <option value="">-- Pilih Pencipta Arsip --</option>
                                    @foreach($pencipta as $p)
                                        <option value="{{ $p->id }}" {{ old('pencipta_arsip_id') == $p->id ? 'selected' : '' }}>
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
                        <div class="col-12">
                            <div class="form-group mb-3">
                                <label for="nama_berkas" class="form-label">Nama Berkas <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_berkas') is-invalid @enderror" 
                                       id="nama_berkas" name="nama_berkas" value="{{ old('nama_berkas') }}" 
                                       placeholder="Contoh: (2024) Penyusutan Arsip Sekretariat DPRD" required>
                                @error('nama_berkas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="form-group mb-3">
                                <label for="uraian_informasi" class="form-label">Uraian Informasi <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('uraian_informasi') is-invalid @enderror" 
                                          id="uraian_informasi" name="uraian_informasi" rows="3" required>{{ old('uraian_informasi') }}</textarea>
                                @error('uraian_informasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Klasifikasi -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h6 class="text-primary mb-3"><i class="bi bi-folder"></i> Klasifikasi & Retensi</h6>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="instrument_id" class="form-label">Instrument Klasifikasi <span class="text-danger">*</span></label>
                                <select class="form-select @error('instrument_id') is-invalid @enderror" 
                                        id="instrument_id" name="instrument_id" required>
                                    <option value="">-- Pilih Instrument Klasifikasi --</option>
                                    @foreach($instrument as $i)
                                        <option value="{{ $i->id }}" {{ old('instrument_id') == $i->id ? 'selected' : '' }}>
                                            {{ $i->kode_klasifikasi }} - {{ $i->urusan }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('instrument_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="hak_akses" class="form-label">Hak Akses</label>
                                <input type="text" class="form-control" id="hak_akses" name="hak_akses" 
                                       value="{{ old('hak_akses') }}" readonly>
                                <small class="text-muted">Otomatis terisi dari instrument klasifikasi</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="retensi_aktif" class="form-label">Retensi Aktif (Tahun)</label>
                                <input type="number" class="form-control" id="retensi_aktif" name="retensi_aktif" 
                                       value="{{ old('retensi_aktif') }}" min="0" readonly>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="retensi_inaktif" class="form-label">Retensi Inaktif (Tahun)</label>
                                <input type="number" class="form-control" id="retensi_inaktif" name="retensi_inaktif" 
                                       value="{{ old('retensi_inaktif') }}" min="0" readonly>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="ket_jra" class="form-label">Keterangan JRA</label>
                                <input type="text" class="form-control" id="ket_jra" name="ket_jra" 
                                       value="{{ old('ket_jra') }}" readonly>
                            </div>
                        </div>
                    </div>

                    <!-- Detail Berkas -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h6 class="text-primary mb-3"><i class="bi bi-file-earmark-text"></i> Detail Berkas</h6>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="kurun_waktu" class="form-label">Kurun Waktu</label>
                                <input type="text" class="form-control @error('kurun_waktu') is-invalid @enderror" 
                                       id="kurun_waktu" name="kurun_waktu" value="{{ old('kurun_waktu') }}" 
                                       placeholder="Contoh: 2024-2025">
                                @error('kurun_waktu')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="tahun_closed_file" class="form-label">Tahun Closed File</label>
                                <input type="number" class="form-control @error('tahun_closed_file') is-invalid @enderror" 
                                       id="tahun_closed_file" name="tahun_closed_file" value="{{ old('tahun_closed_file') }}" 
                                       min="1900" max="{{ date('Y') + 10 }}">
                                @error('tahun_closed_file')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="tingkat_perkembangan" class="form-label">Tingkat Perkembangan</label>
                                <select class="form-select @error('tingkat_perkembangan') is-invalid @enderror" 
                                        id="tingkat_perkembangan" name="tingkat_perkembangan">
                                    <option value="">-- Pilih --</option>
                                    <option value="Asli" {{ old('tingkat_perkembangan') == 'Asli' ? 'selected' : '' }}>Asli</option>
                                    <option value="Copy" {{ old('tingkat_perkembangan') == 'Copy' ? 'selected' : '' }}>Copy</option>
                                    <option value="Tembusan" {{ old('tingkat_perkembangan') == 'Tembusan' ? 'selected' : '' }}>Tembusan</option>
                                </select>
                                @error('tingkat_perkembangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="kategori_arsip" class="form-label">Kategori Arsip</label>
                                <select class="form-select @error('kategori_arsip') is-invalid @enderror" 
                                        id="kategori_arsip" name="kategori_arsip">
                                    <option value="">-- Pilih --</option>
                                    <option value="Vital" {{ old('kategori_arsip') == 'Vital' ? 'selected' : '' }}>Vital</option>
                                    <option value="Umum" {{ old('kategori_arsip') == 'Umum' ? 'selected' : '' }}>Umum</option>
                                    <option value="Terjaga" {{ old('kategori_arsip') == 'Terjaga' ? 'selected' : '' }}>Terjaga</option>
                                    <option value="Berguna" {{ old('kategori_arsip') == 'Berguna' ? 'selected' : '' }}>Berguna</option>
                                </select>
                                @error('kategori_arsip')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="status_berkas" class="form-label">Status Berkas <span class="text-danger">*</span></label>
                                <select class="form-select @error('status_berkas') is-invalid @enderror" 
                                        id="status_berkas" name="status_berkas" required>
                                    <option value="Open" {{ old('status_berkas') == 'Open' ? 'selected' : '' }}>Open</option>
                                    <option value="Closed" {{ old('status_berkas') == 'Closed' ? 'selected' : '' }}>Closed</option>
                                    <option value="Dipindahkan" {{ old('status_berkas') == 'Dipindahkan' ? 'selected' : '' }}>Dipindahkan</option>
                                    <option value="Dimusnahkan" {{ old('status_berkas') == 'Dimusnahkan' ? 'selected' : '' }}>Dimusnahkan</option>
                                </select>
                                @error('status_berkas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="alih_media" class="form-label">Status Alih Media</label>
                                <select class="form-select @error('alih_media') is-invalid @enderror" 
                                        id="alih_media" name="alih_media">
                                    <option value="">-- Pilih --</option>
                                    <option value="Belum" {{ old('alih_media') == 'Belum' ? 'selected' : '' }}>Belum</option>
                                    <option value="Proses" {{ old('alih_media') == 'Proses' ? 'selected' : '' }}>Proses</option>
                                    <option value="Sudah" {{ old('alih_media') == 'Sudah' ? 'selected' : '' }}>Sudah</option>
                                </select>
                                @error('alih_media')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Lokasi Penyimpanan -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h6 class="text-primary mb-3"><i class="bi bi-geo-alt"></i> Lokasi Penyimpanan</h6>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="gudang_id" class="form-label">Gudang</label>
                                <select class="form-select" id="gudang_id" name="gudang_id">
                                    <option value="">-- Pilih Gudang --</option>
                                    @foreach($gudang as $g)
                                        <option value="{{ $g->id }}">{{ $g->nama_gudang }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="rak_id" class="form-label">Rak</label>
                                <select class="form-select" id="rak_id" name="rak_id" disabled>
                                    <option value="">-- Pilih Rak --</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="subrak_id" class="form-label">Subrak</label>
                                <select class="form-select @error('subrak_id') is-invalid @enderror" 
                                        id="subrak_id" name="subrak_id" disabled>
                                    <option value="">-- Pilih Subrak --</option>
                                </select>
                                @error('subrak_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Tambahan -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h6 class="text-primary mb-3"><i class="bi bi-info-square"></i> Informasi Tambahan</h6>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="waktu_pemindahan" class="form-label">Waktu Pemindahan</label>
                                <input type="date" class="form-control @error('waktu_pemindahan') is-invalid @enderror" 
                                       id="waktu_pemindahan" name="waktu_pemindahan" value="{{ old('waktu_pemindahan') }}">
                                @error('waktu_pemindahan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="tujuan_uk" class="form-label">Tujuan UK</label>
                                <input type="text" class="form-control @error('tujuan_uk') is-invalid @enderror" 
                                       id="tujuan_uk" name="tujuan_uk" value="{{ old('tujuan_uk') }}" 
                                       placeholder="Contoh: UK II - Unit Kearsipan Pusat">
                                @error('tujuan_uk')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="waktu_penilaian" class="form-label">Waktu Penilaian</label>
                                <input type="date" class="form-control @error('waktu_penilaian') is-invalid @enderror" 
                                       id="waktu_penilaian" name="waktu_penilaian" value="{{ old('waktu_penilaian') }}">
                                @error('waktu_penilaian')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                          id="keterangan" name="keterangan" rows="2">{{ old('keterangan') }}</textarea>
                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan
                            </button>
                            <a href="{{ route('berkas.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    console.log('jQuery loaded:', typeof jQuery !== 'undefined');
    
    // Auto-fill from instrument klasifikasi
    $('#instrument_id').on('change', function() {
        var instrumentId = $(this).val();
        console.log('Instrument ID selected:', instrumentId);
        
        if (instrumentId) {
            $.ajax({
                url: '{{ url("berkas-instrument-details") }}/' + instrumentId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log('Instrument data received:', data);
                    $('#hak_akses').val(data.hak_akses || '');
                    $('#retensi_aktif').val(data.retensi_aktif || '');
                    $('#retensi_inaktif').val(data.retensi_inaktif || '');
                    $('#ket_jra').val(data.ket_jra || '');
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching instrument details:', error);
                    console.error('Response:', xhr.responseText);
                    alert('Gagal mengambil data instrument klasifikasi');
                }
            });
        } else {
            $('#hak_akses, #retensi_aktif, #retensi_inaktif, #ket_jra').val('');
        }
    });

    // Cascading dropdown: Gudang -> Rak
    $('#gudang_id').on('change', function() {
        var gudangId = $(this).val();
        console.log('Gudang ID selected:', gudangId);
        
        $('#rak_id').prop('disabled', true).html('<option value="">-- Pilih Rak --</option>');
        $('#subrak_id').prop('disabled', true).html('<option value="">-- Pilih Subrak --</option>');
        
        if (gudangId) {
            $.ajax({
                url: '{{ url("berkas-rak-by-gudang") }}/' + gudangId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log('Rak data received:', data);
                    $('#rak_id').prop('disabled', false);
                    
                    if (data.length > 0) {
                        $.each(data, function(key, rak) {
                            $('#rak_id').append('<option value="' + rak.id + '">' + rak.nama_rak + '</option>');
                        });
                    } else {
                        $('#rak_id').append('<option value="">Tidak ada rak tersedia</option>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching rak:', error);
                    console.error('Response:', xhr.responseText);
                    alert('Gagal mengambil data rak');
                }
            });
        }
    });

    // Cascading dropdown: Rak -> Subrak
    $('#rak_id').on('change', function() {
        var rakId = $(this).val();
        console.log('Rak ID selected:', rakId);
        
        $('#subrak_id').prop('disabled', true).html('<option value="">-- Pilih Subrak --</option>');
        
        if (rakId) {
            $.ajax({
                url: '{{ url("berkas-subrak-by-rak") }}/' + rakId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log('Subrak data received:', data);
                    $('#subrak_id').prop('disabled', false);
                    
                    if (data.length > 0) {
                        $.each(data, function(key, subrak) {
                            $('#subrak_id').append('<option value="' + subrak.id + '">' + subrak.nama_subrak + '</option>');
                        });
                    } else {
                        $('#subrak_id').append('<option value="">Tidak ada subrak tersedia</option>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching subrak:', error);
                    console.error('Response:', xhr.responseText);
                    alert('Gagal mengambil data subrak');
                }
            });
        }
    });
});
</script>
@endpush
