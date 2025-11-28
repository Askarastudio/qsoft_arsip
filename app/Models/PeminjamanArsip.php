<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PeminjamanArsip extends Model
{
    use HasFactory;

    protected $table = 'peminjaman_arsip';

    protected $fillable = [
        'arsip_id',
        'peminjam_nama',
        'peminjam_unit',
        'tanggal_pinjam',
        'tanggal_kembali',
        'keterangan',
        'keterangan_kembali',
        'status',
        'created_by',
        'returned_by',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
    ];

    protected $appends = [
        'duration'
    ];

    // Relationships
    public function arsip()
    {
        return $this->belongsTo(Arsip::class, 'arsip_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function returner()
    {
        return $this->belongsTo(User::class, 'returned_by');
    }

    // Accessors
    public function getDurationAttribute()
    {
        if ($this->tanggal_kembali) {
            return $this->tanggal_pinjam->diffInDays($this->tanggal_kembali);
        }
        
        return $this->tanggal_pinjam->diffInDays(Carbon::now());
    }

    // Query Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'Dipinjam');
    }

    public function scopeReturned($query)
    {
        return $query->where('status', 'Dikembalikan');
    }

    public function scopeLost($query)
    {
        return $query->where('status', 'Hilang');
    }
}
