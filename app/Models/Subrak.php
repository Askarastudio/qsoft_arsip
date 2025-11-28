<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subrak extends Model
{
    protected $table = 'subrak';
    
    protected $fillable = [
        'rak_id',
        'nama_subrak',
        'kode_label',
        'keterangan'
    ];

    public function rak()
    {
        return $this->belongsTo(Rak::class);
    }
    
    public function getGudangAttribute()
    {
        return $this->rak->gudang ?? null;
    }
}
