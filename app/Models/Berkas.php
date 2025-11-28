<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Berkas extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'berkas';

    protected $fillable = [
        'nama_berkas',
        'pencipta_arsip_id',
        'nomor_berkas',
        'instrument_id',
        'uraian_informasi',
        'kurun_waktu',
        'tahun_closed_file',
        'jumlah_arsip',
        'tingkat_perkembangan',
        'hak_akses',
        'retensi_aktif',
        'retensi_inaktif',
        'ket_jra',
        'kategori_arsip',
        'keterangan',
        'status_berkas',
        'waktu_pemindahan',
        'tujuan_uk',
        'waktu_penilaian',
        'subrak_id',
        'alih_media',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'tahun_closed_file' => 'integer',
        'jumlah_arsip' => 'integer',
        'retensi_aktif' => 'integer',
        'retensi_inaktif' => 'integer',
        'waktu_pemindahan' => 'date',
        'waktu_penilaian' => 'date',
    ];

    public function pencipta()
    {
        return $this->belongsTo(PenciptaArsip::class, 'pencipta_arsip_id');
    }

    public function instrument()
    {
        return $this->belongsTo(InstrumentKlasifikasi::class, 'instrument_id');
    }

    public function subrak()
    {
        return $this->belongsTo(Subrak::class, 'subrak_id');
    }

    public function arsip()
    {
        return $this->hasMany(Arsip::class, 'berkas_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
