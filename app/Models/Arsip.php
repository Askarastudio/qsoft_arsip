<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Arsip extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'arsip';

    protected $fillable = [
        'berkas_id',
        'nomor_arsip',
        'nama_arsip',
        'jenis_naskah_dinas_id',
        'tanggal_arsip',
        'perihal',
        'pencipta_arsip_id',
        'unit_pengolah',
        'kode_klasifikasi',
        'tingkat_perkembangan',
        'media_arsip',
        'jumlah',
        'retensi',
        'keterangan',
        'lokasi_file',
        'file_url',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'tanggal_arsip' => 'date',
        'jumlah' => 'integer',
        'retensi' => 'integer',
    ];

    public function berkas()
    {
        return $this->belongsTo(Berkas::class, 'berkas_id');
    }

    public function jenisNaskahDinas()
    {
        return $this->belongsTo(JenisNaskahDinas::class, 'jenis_naskah_dinas_id');
    }

    public function pencipta()
    {
        return $this->belongsTo(PenciptaArsip::class, 'pencipta_arsip_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function peminjaman()
    {
        return $this->hasMany(PeminjamanArsip::class, 'arsip_id');
    }

    // Query Scopes for Search and Filtering
    public function scopeSearchByCode($query, $code)
    {
        return $query->where('nomor_arsip', 'LIKE', '%' . $code . '%');
    }

    public function scopeSearchByTitle($query, $title)
    {
        return $query->where('nama_arsip', 'LIKE', '%' . $title . '%');
    }

    public function scopeFilterByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('tanggal_arsip', [$startDate, $endDate]);
    }

    public function scopeFilterByBerkas($query, $berkasId)
    {
        return $query->where('berkas_id', $berkasId);
    }

    public function scopeFilterByLocation($query, $gudangId = null, $rakId = null, $subrakId = null)
    {
        return $query->whereHas('berkas', function ($q) use ($gudangId, $rakId, $subrakId) {
            $q->whereHas('subrak', function ($sq) use ($gudangId, $rakId, $subrakId) {
                if ($subrakId) {
                    $sq->where('id', $subrakId);
                } elseif ($rakId) {
                    $sq->where('rak_id', $rakId);
                } elseif ($gudangId) {
                    $sq->whereHas('rak', function ($rq) use ($gudangId) {
                        $rq->where('gudang_id', $gudangId);
                    });
                }
            });
        });
    }

    public function scopeWithFullRelations($query)
    {
        return $query->with([
            'berkas.subrak.rak.gudang',
            'jenisNaskahDinas',
            'pencipta',
            'creator'
        ]);
    }
}
